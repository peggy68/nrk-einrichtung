<?php
/**
 * Inhalts-Update 1.2 (einmalig): Änderungswünsche vom 03.12.2026.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function nrk_v12_replacements() {
	return array(
		// Bewertungen
		array( '45 Google-Bewertungen', '55 Google-Bewertungen' ),
		// 30 Jahre Erfahrung in der Vertrauensleiste der Startseite
		array( '<div><b>5,0 <span class="nrk-stars">★★★★★</span></b>55 Google-Bewertungen</div>' . "\n" . '<div><b>Trainer A</b>Leistungssport</div>', '<div><b>5,0 <span class="nrk-stars">★★★★★</span></b>55 Google-Bewertungen</div>' . "\n" . '<div><b>30+ Jahre</b>Erfahrung im Reitunterricht</div>' . "\n" . '<div><b>Trainer A</b>Leistungssport</div>' ),
		// Sportmentaltraining / Mentaltraining entfernen, 20 Jahre ergänzen
		array( 'Ich verbinde klassische Reitlehre mit Neuroathletik und Mentaltraining. Mein Ziel:', 'Seit über 30 Jahren unterrichte ich Reiter und verbinde klassische Reitlehre mit Neuroathletik. Mein Ziel:' ),
		array( 'Meine Leidenschaft ist es, Reitern zu helfen, ihr Potenzial zu entfalten. Ich verbinde Reitlehre, Neuroathletik und Mentaltraining zu einem Konzept, das bei dir ansetzt und nicht beim Pferd.', 'Meine Leidenschaft ist es, Reitern zu helfen, ihr Potenzial zu entfalten. Seit über 30 Jahren unterrichte ich im gesamten DACH-Raum und verbinde Reitlehre und Neuroathletik zu einem Konzept, das bei dir ansetzt und nicht beim Pferd.' ),
		array( 'Kombi-Lehrgänge: Sitz, Dressur, Mentaltraining, Stangenarbeit', 'Kombi-Lehrgänge: Sitz, Dressur, Stangenarbeit' ),
		array( 'Auch als Kombi-Lehrgang mit Sitz, Dressur, Mentaltraining oder Stangenarbeit.', 'Auch als Kombi-Lehrgang mit Sitz, Dressur oder Stangenarbeit.' ),
		array( 'Sitzschulung, Neuroathletik und Mentaltraining.', 'Sitzschulung und Neuroathletik im DACH-Raum.' ),
		// Facebook
		array( 'https://www.facebook.com/peggy.schilke', 'https://www.facebook.com/share/1A6JcdUMuK/' ),
		// Impressum Umsatzsteuer
		array( '[USt-IdNr. HIER EINTRAGEN, falls vorhanden. Sonst diesen Abschnitt löschen.]', 'Gemäß § 19 UStG wird keine Umsatzsteuer berechnet (Kleinunternehmerregelung).' ),
		// Überschrift Für Trainer
		array( 'Unterrichte so, dass der Körper deiner Schüler versteht.', 'Unterrichte so, dass es der Körper deiner Schüler versteht.' ),
		// Lizenziert -> zertifiziert
		array( '/trainerausbildung/lizenzierte-trainer/', '/trainerausbildung/zertifizierte-trainer/' ),
		array( 'Lizenzierte Trainer', 'Zertifizierte Trainer' ),
	);
}

function nrk_v12_apply( $content ) {
	foreach ( nrk_v12_replacements() as $r ) {
		$content = str_replace( $r[0], $r[1], $content );
	}
	// Listenpunkte "Sportmentaltrainerin" / "Sportmentaltraining" samt Block entfernen.
	$content = preg_replace( '#<!-- wp:list-item -->\s*<li>Sportmental(?:trainerin|training)</li>\s*<!-- /wp:list-item -->\s*#u', '', $content );
	return $content;
}

function nrk_v12_run() {
	if ( ! current_user_can( 'manage_options' ) || get_option( 'nrk_v12_done' ) || ! nrk_find_page( 'start' ) ) {
		return;
	}
	global $wpdb;
	$ids = get_posts(
		array(
			'post_type'      => array( 'page', 'post', 'wp_template_part', 'wp_navigation' ),
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	$changed = 0;
	foreach ( $ids as $id ) {
		$post = get_post( $id );
		$new  = nrk_v12_apply( $post->post_content );
		if ( $new !== $post->post_content ) {
			$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => $id ) );
			clean_post_cache( $id );
			$changed++;
		}
	}
	// Trainerliste umbenennen: Titel und Adresse.
	$old = get_page_by_path( 'trainerausbildung/lizenzierte-trainer', OBJECT, 'page' );
	if ( $old ) {
		$wpdb->update( $wpdb->posts, array( 'post_title' => 'Zertifizierte Trainer', 'post_name' => 'zertifizierte-trainer' ), array( 'ID' => $old->ID ) );
		clean_post_cache( $old->ID );
	}
	update_option( 'nrk_v12_done', $changed );
}
add_action( 'admin_init', 'nrk_v12_run', 40 );

// Alte Adresse der Trainerliste dauerhaft weiterleiten.
add_action(
	'template_redirect',
	function () {
		$path = isset( $_SERVER['REQUEST_URI'] ) ? strtok( wp_unslash( $_SERVER['REQUEST_URI'] ), '?' ) : '';
		if ( false !== strpos( $path, '/lizenzierte-trainer' ) || false !== strpos( $path, '/lizensierte-trainer' ) ) {
			wp_safe_redirect( home_url( '/trainerausbildung/zertifizierte-trainer/' ), 301 );
			exit;
		}
	},
	1
);

// Seite immer hell anzeigen (gegen den Dunkelmodus mancher Handys).
add_action(
	'wp_head',
	function () {
		echo '<meta name="color-scheme" content="only light">' . "\n";
		echo '<meta name="supported-color-schemes" content="light">' . "\n";
	},
	1
);
