<?php
/**
 * Update 1.6.5: Footer-Text und IndexNow (neue Seiten sofort an Bing, Yandex und Co. melden).
 */
defined( 'ABSPATH' ) || exit;

/* ------------------------------------------------------------------
 * 1. Footer: "DACH-Raum" passend zur neuen Karte (einmalig)
 * ------------------------------------------------------------------ */
function nrk_v165_run() {
	if ( ! current_user_can( 'manage_options' ) || get_option( 'nrk_v165_done' ) || wp_doing_ajax() ) {
		return;
	}
	global $wpdb;
	$old  = 'Sitzschulung und Neuroathletik im DACH-Raum.';
	$new  = 'Sitzschulung und Neuroathletik in Deutschland und den Nachbarländern.';
	$rows = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT ID, post_content FROM {$wpdb->posts} WHERE post_type IN ('wp_template_part','page','post','wp_block') AND post_content LIKE %s",
			'%' . $wpdb->esc_like( $old ) . '%'
		)
	);
	foreach ( $rows as $r ) {
		$wpdb->update( $wpdb->posts, array( 'post_content' => str_replace( $old, $new, $r->post_content ) ), array( 'ID' => (int) $r->ID ) );
		clean_post_cache( (int) $r->ID );
	}
	$left = (int) $wpdb->get_var(
		$wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type IN ('wp_template_part','page','post','wp_block') AND post_content LIKE %s", '%' . $wpdb->esc_like( $old ) . '%' )
	);
	update_option( 'nrk_v165_footer_ok', 0 === $left ? 1 : 0, false );
	update_option( 'nrk_v165_done', time() );
	nrk_indexnow_submit( nrk_indexnow_all_urls() );
}
add_action( 'admin_init', 'nrk_v165_run', 96 );

/* ------------------------------------------------------------------
 * 2. IndexNow
 * ------------------------------------------------------------------ */
function nrk_indexnow_key() {
	$k = get_option( 'nrk_indexnow_key' );
	if ( ! $k ) {
		$k = strtolower( wp_generate_password( 32, false, false ) );
		update_option( 'nrk_indexnow_key', $k, false );
	}
	return $k;
}

// Schlüsseldatei https://neuro-reitkonzept.de/<schlüssel>.txt ausliefern.
add_action(
	'init',
	function () {
		$k = get_option( 'nrk_indexnow_key' );
		if ( ! $k || empty( $_SERVER['REQUEST_URI'] ) ) {
			return;
		}
		$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ); // phpcs:ignore
		if ( '/' . $k . '.txt' === $path ) {
			header( 'Content-Type: text/plain; charset=utf-8' );
			echo $k; // phpcs:ignore
			exit;
		}
	},
	0
);

function nrk_indexnow_skip( $post ) {
	return ! $post || 'publish' !== $post->post_status || ! in_array( $post->post_type, array( 'post', 'page' ), true )
		|| ! empty( $post->post_password ) || 'warteliste' === $post->post_name;
}

function nrk_indexnow_all_urls() {
	$urls = array( home_url( '/' ) );
	foreach ( get_posts( array( 'post_type' => array( 'post', 'page' ), 'post_status' => 'publish', 'posts_per_page' => 200 ) ) as $p ) {
		if ( ! nrk_indexnow_skip( $p ) ) {
			$urls[] = get_permalink( $p );
		}
	}
	return array_values( array_unique( $urls ) );
}

function nrk_indexnow_submit( $urls ) {
	if ( empty( $urls ) || 'production' !== wp_get_environment_type() ) {
		return;
	}
	$res = wp_remote_post(
		'https://api.indexnow.org/indexnow',
		array(
			'timeout' => 5,
			'headers' => array( 'Content-Type' => 'application/json; charset=utf-8' ),
			'body'    => wp_json_encode(
				array(
					'host'        => wp_parse_url( home_url(), PHP_URL_HOST ),
					'key'         => nrk_indexnow_key(),
					'keyLocation' => home_url( '/' . nrk_indexnow_key() . '.txt' ),
					'urlList'     => array_values( $urls ),
				)
			),
		)
	);
	$code = is_wp_error( $res ) ? $res->get_error_message() : wp_remote_retrieve_response_code( $res );
	update_option( 'nrk_indexnow_last', array( time(), $code, count( $urls ) ), false );
}

// Beim Veröffentlichen oder Ändern einer Seite oder eines Artikels melden.
add_action(
	'transition_post_status',
	function ( $new_status, $old_status, $post ) {
		if ( 'publish' !== $new_status || wp_is_post_revision( $post ) || wp_is_post_autosave( $post ) || nrk_indexnow_skip( $post ) ) {
			return;
		}
		$lock = 'nrk_in_' . $post->ID;
		if ( get_transient( $lock ) ) {
			return;
		}
		set_transient( $lock, 1, 10 * MINUTE_IN_SECONDS );
		nrk_indexnow_submit( array( get_permalink( $post ) ) );
	},
	10,
	3
);

add_filter(
	'nrk_checklist_items',
	function ( $items ) {
		$last  = get_option( 'nrk_indexnow_last' );
		$ok    = is_array( $last ) && in_array( (int) $last[1], array( 200, 202 ), true );
		$items[] = array( (bool) get_option( 'nrk_v165_footer_ok' ), 'Footer: Deutschland und Nachbarländer' );
		$items[] = array( $ok, 'IndexNow: Seiten an Bing und Co. gemeldet' . ( is_array( $last ) && ! $ok ? ' (Antwort: ' . esc_html( (string) $last[1] ) . ')' : '' ) );
		return $items;
	}
);
