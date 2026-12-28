<?php
/**
 * Update 1.6.2: Karte Einsatzgebiet (ganz Deutschland, Nachbarländer auf Anfrage).
 */
defined( 'ABSPATH' ) || exit;

function nrk_v162_pairs() {
	return array(
		array( 'karte-deutschland.svg" width="520" height="700"', 'karte-einsatzgebiet.svg" width="600" height="800"' ),
		array(
			'alt="Karte von Deutschland. Markiert sind Niedersachsen, Hessen, Thüringen, Sachsen-Anhalt, Bayern und Nordrhein-Westfalen, dazu Punkte bei Hannover, Gütersloh, Warendorf und der Firmensitz bei Hann. Münden."',
			'alt="Karte: Ganz Deutschland ist markiert, dort kommen wir zu euch in den Stall. Österreich, Schweiz, Niederlande, Belgien, Luxemburg und Dänemark sind heller markiert und auf Anfrage buchbar. Firmensitz bei Hann. Münden."',
		),
		array( '<figcaption>Karte: MapSVG (CC BY 4.0), verändert</figcaption>', '<figcaption>Kartendaten: Natural Earth, verändert</figcaption>' ),
		array( '<b>DE · AT · CH</b>', '<b>DE + Nachbarländer</b>' ),
		array( 'auf Anfrage auch in Österreich und der Schweiz.', 'auf Anfrage auch in Österreich, der Schweiz, den Niederlanden, Belgien, Luxemburg und Dänemark.' ),
		array( '<strong>Österreich und Schweiz:</strong> auf Anfrage buchbar.', '<strong>Österreich, Schweiz, Niederlande, Belgien, Luxemburg und Dänemark:</strong> auf Anfrage buchbar.' ),
		array( 'Kommt ihr auch nach Österreich und in die Schweiz?', 'Kommt ihr auch ins Ausland?' ),
		array( 'Ja, auf Anfrage sind Kurse auch dort möglich.', 'Ja. Auf Anfrage kommen wir auch nach Österreich, in die Schweiz, in die Niederlande, nach Belgien, nach Luxemburg und nach Dänemark.' ),
	);
}

function nrk_v162_rows( $needles ) {
	global $wpdb;
	$like = array();
	foreach ( $needles as $n ) {
		$like[] = $wpdb->prepare( 'post_content LIKE %s', '%' . $wpdb->esc_like( $n ) . '%' );
	}
	return $wpdb->get_results(
		"SELECT ID, post_content FROM {$wpdb->posts} WHERE post_type IN ('page','post') AND post_status IN ('publish','draft','private','future','pending') AND (" . implode( ' OR ', $like ) . ')'
	);
}

function nrk_v162_run() {
	if ( ! current_user_can( 'manage_options' ) || get_option( 'nrk_v162_done' ) || ! get_option( 'nrk_v16_done' ) || wp_doing_ajax() ) {
		return;
	}
	if ( get_transient( 'nrk_v162_lock' ) ) {
		return;
	}
	set_transient( 'nrk_v162_lock', 1, 120 );
	global $wpdb;
	$pairs = nrk_v162_pairs();
	$rows  = nrk_v162_rows( array_column( $pairs, 0 ) );
	$hits  = array_fill( 0, count( $pairs ), 0 );
	foreach ( $rows as $row ) {
		$new = $row->post_content;
		foreach ( $pairs as $i => $p ) {
			$c = 0;
			$new = str_replace( $p[0], $p[1], $new, $c );
			$hits[ $i ] += $c;
		}
		if ( $new !== $row->post_content ) {
			wp_save_post_revision( (int) $row->ID );
			$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => (int) $row->ID ) );
			clean_post_cache( (int) $row->ID );
		}
	}
	// Ergebnis: keine alte Karte mehr und die neue Karte ist eingebaut.
	$left = nrk_v162_rows( array( 'karte-deutschland.svg', 'Österreich und der Schweiz.', '<b>DE · AT · CH</b>' ) );
	$news = nrk_v162_rows( array( 'karte-einsatzgebiet.svg' ) );
	update_option( 'nrk_v162_hits', $hits, false );
	update_option( 'nrk_v162_ok', ( empty( $left ) && ! empty( $news ) ) ? 1 : 0, false );
	update_option( 'nrk_v162_done', time() );
	delete_transient( 'nrk_v162_lock' );
}
add_action( 'admin_init', 'nrk_v162_run', 90 );

add_filter(
	'nrk_checklist_items',
	function ( $items ) {
		$items[] = array( (bool) get_option( 'nrk_v162_ok' ), 'Neue Karte: ganz Deutschland, Nachbarländer auf Anfrage' );
		return $items;
	}
);
