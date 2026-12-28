<?php
/**
 * Update 1.4: Umzug von der Test-Adresse auf neuro-reitkonzept.de.
 * Läuft automatisch, sobald WordPress unter der echten Domain läuft.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NRK_TEST_HOST', 'neuroreitkonzept9593.live-website.com' );

function nrk_is_live_domain() {
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	return $host && false !== strpos( $host, 'neuro-reitkonzept.de' );
}

function nrk_domain_switch() {
	if ( ! current_user_can( 'manage_options' ) || ! nrk_is_live_domain() ) {
		return;
	}
	global $wpdb;
	$new  = untrailingslashit( home_url() );
	$like = '%' . $wpdb->esc_like( NRK_TEST_HOST ) . '%';
	$ids  = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_content LIKE %s", $like ) );
	if ( empty( $ids ) ) {
		update_option( 'nrk_domain_switched', 1 );
		return;
	}
	foreach ( $ids as $id ) {
		$post    = get_post( (int) $id );
		$content = str_replace(
			array( 'https://' . NRK_TEST_HOST, 'http://' . NRK_TEST_HOST ),
			array( $new, $new ),
			$post->post_content
		);
		$wpdb->update( $wpdb->posts, array( 'post_content' => $content ), array( 'ID' => (int) $id ) );
		clean_post_cache( (int) $id );
	}
	update_option( 'nrk_domain_switched', count( $ids ) );
}
add_action( 'admin_init', 'nrk_domain_switch', 60 );

/* Wer die alte Test-Adresse aufruft, landet auf der echten Domain. */
add_action(
	'template_redirect',
	function () {
		if ( ! nrk_is_live_domain() ) {
			return;
		}
		$host = isset( $_SERVER['HTTP_HOST'] ) ? strtolower( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '';
		if ( NRK_TEST_HOST === $host ) {
			$uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
			wp_safe_redirect( untrailingslashit( home_url() ) . $uri, 301 );
			exit;
		}
	},
	0
);

/* Zusätzliche Punkte in der Dashboard-Checkliste */
add_filter(
	'nrk_checklist_items',
	function ( $items ) {
		$items[] = array( nrk_is_live_domain(), 'Webseite läuft unter neuro-reitkonzept.de' );
		$items[] = array( nrk_is_live_domain() && is_ssl(), 'Sichere Verbindung (Schloss, https) aktiv' );
		$items[] = array( nrk_is_live_domain() && (bool) get_option( 'nrk_domain_switched' ), 'Bild-Adressen auf die echte Domain umgestellt' );
		$items[] = array( '1' === (string) get_option( 'blog_public' ), 'Google und KI dürfen die Seite finden' );
		return $items;
	}
);

/* Alte Adressen der früheren Seite sinnvoll umleiten (nur wenn die Seite sonst nicht existiert). */
add_action(
	'template_redirect',
	function () {
		if ( ! is_404() ) {
			return;
		}
		$path = isset( $_SERVER['REQUEST_URI'] ) ? strtolower( strtok( wp_unslash( $_SERVER['REQUEST_URI'] ), '?' ) ) : '';
		$map  = array(
			'#^/faq-items/#'          => '/mein-konzept/',
			'#^/dankeseite/?$#'       => '/kontakt/',
			'#^/category/allgemein/#' => '/blog/',
			'#^/author/#'             => '/ueber-mich/',
			'#^/leistungen/?$#'       => '/angebote/',
			'#^/kurse-buchen/?$#'     => '/angebote/',
			'#^/galerie/?$#'          => '/gallery/',
		);
		foreach ( $map as $pattern => $target ) {
			if ( preg_match( $pattern, $path ) ) {
				wp_safe_redirect( home_url( $target ), 301 );
				exit;
			}
		}
	},
	5
);
