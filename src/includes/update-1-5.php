<?php
/**
 * Update 1.5 (einmalig): Quiz, Online-Reiten, Infotelefonat und AGB auf die eigene Seite holen,
 * Alfima-Links ersetzen, Datenschutzerklärung anpassen.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function nrk_v15_data() {
	static $data = null;
	if ( null === $data ) {
		$raw  = file_get_contents( __DIR__ . '/v15.json' ); // phpcs:ignore
		$data = $raw ? json_decode( $raw, true ) : array();
	}
	return is_array( $data ) ? $data : array();
}

/* Formulare (Contact Form 7) anlegen, falls es sie noch nicht gibt. */
function nrk_v15_form_exists( $title ) {
	$found = get_posts(
		array(
			'post_type'      => 'wpcf7_contact_form',
			'title'          => $title,
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	return ! empty( $found );
}

function nrk_v15_forms() {
	if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
		return false;
	}
	$data = nrk_v15_data();
	foreach ( $data['forms'] as $f ) {
		if ( nrk_v15_form_exists( $f['title'] ) ) {
			continue;
		}
		$cf = WPCF7_ContactForm::get_template( array( 'title' => $f['title'], 'locale' => 'de_DE' ) );
		$cf->set_properties(
			array(
				'form'                => $f['form'],
				'mail'                => $f['mail'],
				'mail_2'              => $f['mail_2'],
				'messages'            => array_merge( (array) $cf->prop( 'messages' ), $f['messages'] ),
				'additional_settings' => '',
			)
		);
		$cf->save();
	}
	foreach ( $data['forms'] as $f ) {
		if ( ! nrk_v15_form_exists( $f['title'] ) ) {
			return false;
		}
	}
	return true;
}

/* Neue Seiten anlegen (Inhalt direkt in die Datenbank, damit nichts weggefiltert wird). */
function nrk_v15_pages() {
	global $wpdb;
	foreach ( nrk_v15_data()['pages'] as $pg ) {
		if ( get_page_by_path( $pg['slug'], OBJECT, 'page' ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'post_title'     => $pg['title'],
				'post_name'      => $pg['slug'],
				'post_content'   => '',
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			$wpdb->update( $wpdb->posts, array( 'post_content' => $pg['content'] ), array( 'ID' => $id ) );
			clean_post_cache( $id );
		}
	}
}

/* Texte im Bestand ersetzen. Erst exakt, sonst mit flexiblen Leerzeichen. */
function nrk_v15_apply( $content, &$hits ) {
	foreach ( nrk_v15_data()['replace'] as $i => $r ) {
		if ( false !== strpos( $content, $r[0] ) ) {
			$content    = str_replace( $r[0], $r[1], $content );
			$hits[ $i ] = true;
			continue;
		}
		$parts   = preg_split( '/\s+/u', trim( $r[0] ) );
		$pattern = '#' . implode( '\s*', array_map( function ( $x ) { return preg_quote( $x, '#' ); }, $parts ) ) . '#u';
		$new     = preg_replace( $pattern, str_replace( array( '\\', '$' ), array( '\\\\', '\\$' ), $r[1] ), $content, -1, $n );
		if ( $n && null !== $new ) {
			$content    = $new;
			$hits[ $i ] = true;
		}
	}
	return $content;
}

function nrk_v15_replace() {
	global $wpdb;
	$ids  = get_posts(
		array(
			'post_type'      => array( 'page', 'post', 'wp_template_part', 'wp_navigation' ),
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	$skip = array();
	foreach ( nrk_v15_data()['pages'] as $pg ) {
		$skip[] = $pg['slug'];
	}
	$hits = array();
	foreach ( $ids as $id ) {
		$post = get_post( $id );
		if ( 'page' === $post->post_type && in_array( $post->post_name, $skip, true ) ) {
			continue;
		}
		$new = nrk_v15_apply( $post->post_content, $hits );
		if ( $new !== $post->post_content ) {
			$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => $id ) );
			clean_post_cache( $id );
		}
	}
	$miss = array();
	foreach ( nrk_v15_data()['replace'] as $i => $r ) {
		if ( empty( $hits[ $i ] ) && empty( $r[2] ) ) {
			$miss[] = $i;
		}
	}
	update_option( 'nrk_v15_miss', $miss, false );
}

function nrk_v15_run() {
	if ( ! current_user_can( 'manage_options' ) || get_option( 'nrk_v15_done' ) || ! nrk_find_page( 'start' ) || wp_doing_ajax() ) {
		return;
	}
	if ( ! nrk_v15_forms() ) {
		return; // Contact Form 7 fehlt noch: beim nächsten Aufruf erneut versuchen.
	}
	nrk_v15_pages();
	nrk_v15_replace();
	update_option( 'nrk_v15_done', time() );
}
add_action( 'admin_init', 'nrk_v15_run', 70 );

/* Quiz-Skript nur auf der Quiz-Seite laden. */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( is_page( 'quiz' ) ) {
			wp_enqueue_script( 'nrk-quiz', plugins_url( 'assets/quiz.js', dirname( __FILE__ ) ), array(), NRK_VERSION, true );
		}
	}
);

/* Wer noch eine alte Alfima-Adresse im Kopf hat und /quiz-… aufruft, landet beim Quiz. */
add_action(
	'template_redirect',
	function () {
		if ( ! is_404() ) {
			return;
		}
		$path = isset( $_SERVER['REQUEST_URI'] ) ? strtolower( strtok( wp_unslash( $_SERVER['REQUEST_URI'] ), '?' ) ) : '';
		$map  = array(
			'#^/quiz-#'                => '/quiz/',
			'#^/neuro-?typ#'           => '/quiz/',
			'#^/online-?training/?$#'  => '/online-reiten/',
			'#^/sitzschulung/?$#'      => '/neuro-sitzschulung/',
			'#^/kurs-im-stall/?$#'     => '/kurs-in-deinem-stall/',
			'#^/kurse/?$#'             => '/kurs-in-deinem-stall/',
		);
		foreach ( $map as $pattern => $target ) {
			if ( preg_match( $pattern, $path ) ) {
				wp_safe_redirect( home_url( $target ), 301 );
				exit;
			}
		}
	},
	6
);

/* Checkliste im Dashboard */
add_filter(
	'nrk_checklist_items',
	function ( $items ) {
		$ok_pages = (bool) nrk_find_page( 'quiz' ) && (bool) nrk_find_page( 'online-reiten' ) && (bool) nrk_find_page( 'infotelefonat' ) && (bool) nrk_find_page( 'agb' );
		$items[]  = array( $ok_pages, 'Neue Seiten: Quiz, Online-Reiten, Infotelefonat, AGB' );
		$items[]  = array( class_exists( 'WPCF7_ContactForm' ) && nrk_v15_form_exists( 'Infotelefonat' ) && nrk_v15_form_exists( 'Online-Reiten' ), 'Formulare für Infotelefonat und Online-Reiten angelegt' );
		$miss     = get_option( 'nrk_v15_miss', array() );
		$items[]  = array( get_option( 'nrk_v15_done' ) && empty( $miss ), 'Alfima-Links ersetzt, Texte angepasst' . ( $miss ? ' (offen: ' . implode( ', ', $miss ) . ')' : '' ) );
		return $items;
	}
);
