<?php
/**
 * Plugin Name:       Neuro Reitkonzept Einrichtung
 * Description:       Design, lokale Schriften und Grundeinstellungen für neuro-reitkonzept.de. Zeigt im Dashboard eine Checkliste, was noch fehlt.
 * Version:           1.7.0
 * Update URI:        https://github.com/peggy68/nrk-einrichtung
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Peggy Richau
 * License:           GPL-2.0-or-later
 * Text Domain:       nrk-einrichtung
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NRK_VERSION', '1.7.0' );

require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/update-1-2.php';
require_once __DIR__ . '/includes/update-1-3.php';
require_once __DIR__ . '/includes/update-1-4.php';
require_once __DIR__ . '/includes/update-1-5.php';
require_once __DIR__ . '/includes/update-1-6.php';
require_once __DIR__ . '/includes/update-1-6-2.php';
require_once __DIR__ . '/includes/update-1-6-3.php';
require_once __DIR__ . '/includes/update-1-6-5.php';
require_once __DIR__ . '/includes/selbst-update.php';

/* ------------------------------------------------------------------
 * 1. Design und Schriften laden (Webseite und Block-Editor)
 * ------------------------------------------------------------------ */
function nrk_enqueue_design() {
	// Immer NACH den Theme-Stilen laden, damit das Design gewinnt.
	$deps = array();
	foreach ( array( 'global-styles', 'wp-block-library' ) as $handle ) {
		if ( wp_style_is( $handle, 'registered' ) || wp_style_is( $handle, 'enqueued' ) ) {
			$deps[] = $handle;
		}
	}
	wp_enqueue_style(
		'nrk-design',
		plugins_url( 'assets/nrk.css', __FILE__ ),
		$deps,
		NRK_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'nrk_enqueue_design', 1000 );

// Im Block-Editor ebenfalls anzeigen.
function nrk_enqueue_editor_design() {
	if ( is_admin() ) {
		wp_enqueue_style( 'nrk-design-editor', plugins_url( 'assets/nrk.css', __FILE__ ), array(), NRK_VERSION );
	}
}
add_action( 'enqueue_block_assets', 'nrk_enqueue_editor_design', 100 );

/* ------------------------------------------------------------------
 * 2. Einmalige Grundeinstellungen beim Aktivieren
 * ------------------------------------------------------------------ */
function nrk_activate() {
	if ( get_option( 'nrk_basics_done' ) ) {
		return;
	}
	update_option( 'blogname', 'Neuro Reitkonzept' );
	update_option( 'blogdescription', 'Neuro Training für Reiter' );
	update_option( 'default_comment_status', 'closed' );
	update_option( 'default_ping_status', 'closed' );
	update_option( 'permalink_structure', '/%year%/%monthnum%/%day%/%postname%/' );
	update_option( 'nrk_basics_done', 1 );
	update_option( 'nrk_flush_rewrite', 1 );
}
register_activation_hook( __FILE__, 'nrk_activate' );

function nrk_maybe_flush() {
	if ( get_option( 'nrk_flush_rewrite' ) ) {
		flush_rewrite_rules( false );
		delete_option( 'nrk_flush_rewrite' );
	}
}
add_action( 'init', 'nrk_maybe_flush', 99 );

/* ------------------------------------------------------------------
 * 3. Nach dem Import automatisch nachziehen (läuft im Admin-Bereich)
 *    Startseite, Website-Icon, Kopf- und Fußbereich
 * ------------------------------------------------------------------ */
function nrk_find_page( $slug ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	return ( $page && 'publish' === $page->post_status ) ? $page : null;
}

function nrk_sync_after_import() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	// Startseite "Start" festlegen.
	$start = nrk_find_page( 'start' );
	if ( $start && ( 'page' !== get_option( 'show_on_front' ) || (int) get_option( 'page_on_front' ) !== (int) $start->ID ) && ! get_option( 'nrk_front_set' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $start->ID );
		update_option( 'page_for_posts', 0 );
		update_option( 'nrk_front_set', 1 );
	}

	// Website-Icon aus dem importierten Bild "favicon".
	if ( ! get_option( 'site_icon' ) ) {
		$icons = get_posts(
			array(
				'post_type'      => 'attachment',
				'name'           => 'favicon',
				'post_status'    => 'inherit',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( ! empty( $icons ) ) {
			update_option( 'site_icon', (int) $icons[0] );
		}
	}

	// Kopf- und Fußbereich dem aktiven Theme zuordnen (falls der Import das nicht geschafft hat).
	$parts = get_posts(
		array(
			'post_type'      => 'wp_template_part',
			'post_name__in'  => array( 'header', 'footer' ),
			'post_status'    => array( 'publish', 'draft' ),
			'posts_per_page' => 10,
		)
	);
	$theme = get_stylesheet();
	foreach ( $parts as $part ) {
		if ( ! has_term( $theme, 'wp_theme', $part ) ) {
			wp_set_object_terms( $part->ID, $theme, 'wp_theme', false );
		}
		if ( ! has_term( $part->post_name, 'wp_template_part_area', $part ) ) {
			wp_set_object_terms( $part->ID, $part->post_name, 'wp_template_part_area', false );
		}
		if ( 'publish' !== $part->post_status ) {
			wp_update_post( array( 'ID' => $part->ID, 'post_status' => 'publish' ) );
		}
	}
}
add_action( 'admin_init', 'nrk_sync_after_import' );

/* ------------------------------------------------------------------
 * 3b. Reparatur nach dem Import (einmalig)
 *     Der Importer hat bei Bild-Adressen den alten Domain-Anfang durch
 *     eine falsche Bild-Adresse ersetzt, z. B.
 *     .../uploads/2026/06/Sylvia-Parduhn-Bild.jpgwp-content/uploads/2025/02/Logo.webp
 *     Das wird hier zu  https://<diese-seite>/wp-content/uploads/2025/02/Logo.webp
 * ------------------------------------------------------------------ */
function nrk_fix_content( $content ) {
	$home = trailingslashit( home_url() );
	// Kaputte Verkettung: <irgendeine Bild-URL>wp-content/uploads/
	$content = preg_replace(
		'#https?://[^\s"\'<>()]+?\.(?:jpe?g|png|webp|gif|mp4)(?=wp-content/uploads/)#i',
		$home,
		$content
	);
	// Falls noch Adressen der alten Seite übrig sind: auf diese Seite umbiegen.
	$content = str_replace( 'https://neuro-reitkonzept.de/wp-content/uploads/', $home . 'wp-content/uploads/', $content );
	return $content;
}

function nrk_repair_after_import() {
	if ( ! current_user_can( 'manage_options' ) || get_option( 'nrk_repair_v1' ) ) {
		return;
	}
	if ( ! nrk_find_page( 'start' ) ) {
		return; // Noch nicht importiert.
	}

	$ids = get_posts(
		array(
			'post_type'      => array( 'page', 'post', 'wp_template_part', 'wp_block' ),
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	$fixed = 0;
	foreach ( $ids as $id ) {
		$post = get_post( $id );
		if ( ! $post ) {
			continue;
		}
		$new = nrk_fix_content( $post->post_content );
		if ( $new !== $post->post_content ) {
			// Direkt in die Datenbank, damit WordPress die Block-Inhalte nicht umformatiert.
			global $wpdb;
			$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => $id ) );
			clean_post_cache( $id );
			$fixed++;
		}
	}

	// Beispiel-Inhalte von WordPress entfernen (nur wenn unverändert).
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && 'Hello world!' === $hello->post_title ) {
		wp_trash_post( $hello->ID );
	}
	foreach ( array( 'sample-page', 'beispiel-seite' ) as $slug ) {
		$sample = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $sample ) {
			wp_trash_post( $sample->ID );
		}
	}

	// Eigene Datenschutzerklärung als offizielle Datenschutzseite festlegen.
	$privacy = nrk_find_page( 'datenschutzerklaerung' );
	if ( $privacy ) {
		update_option( 'wp_page_for_privacy_policy', (int) $privacy->ID );
	}

	update_option( 'nrk_repair_v1', $fixed );
}
add_action( 'admin_init', 'nrk_repair_after_import', 20 );

/* ------------------------------------------------------------------
 * 3c. Menü im Kopfbereich fest auf "Hauptmenü" stellen (einmalig)
 * ------------------------------------------------------------------ */
function nrk_fix_header_nav() {
	if ( ! current_user_can( 'manage_options' ) || get_option( 'nrk_nav_v1' ) ) {
		return;
	}
	$navs = get_posts(
		array(
			'post_type'      => 'wp_navigation',
			'name'           => 'hauptmenue',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
		)
	);
	$headers = get_posts(
		array(
			'post_type'      => 'wp_template_part',
			'name'           => 'header',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
		)
	);
	if ( empty( $navs ) || empty( $headers ) ) {
		return;
	}
	$header  = $headers[0];
	$content = $header->post_content;
	if ( false === strpos( $content, '"ref":' ) ) {
		$content = str_replace( '<!-- wp:navigation {"overlayMenu"', '<!-- wp:navigation {"ref":' . (int) $navs[0]->ID . ',"overlayMenu"', $content );
		if ( $content !== $header->post_content ) {
			global $wpdb;
			$wpdb->update( $wpdb->posts, array( 'post_content' => $content ), array( 'ID' => $header->ID ) );
			clean_post_cache( $header->ID );
		}
	}
	update_option( 'nrk_nav_v1', 1 );
}
add_action( 'admin_init', 'nrk_fix_header_nav', 30 );


/* ------------------------------------------------------------------
 * 4. Checkliste im Dashboard
 * ------------------------------------------------------------------ */
function nrk_plugin_active( $file ) {
	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	return is_plugin_active( $file );
}

function nrk_honeypot_ready() {
	if ( class_exists( 'WPCF7_FormTagsManager' ) ) {
		$manager = WPCF7_FormTagsManager::get_instance();
		if ( method_exists( $manager, 'tag_type_exists' ) && $manager->tag_type_exists( 'honeypot' ) ) {
			return true;
		}
	}
	return nrk_plugin_active( 'contact-form-7-honeypot/honeypot.php' );
}

function nrk_cf7_form_exists( $title ) {
	$forms = get_posts(
		array(
			'post_type'      => 'wpcf7_contact_form',
			'title'          => $title,
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	return ! empty( $forms );
}

function nrk_template_part_ok( $slug ) {
	$parts = get_posts(
		array(
			'post_type'      => 'wp_template_part',
			'name'           => $slug,
			'post_status'    => 'publish',
			'posts_per_page' => 1,
		)
	);
	return ! empty( $parts ) && has_term( get_stylesheet(), 'wp_theme', $parts[0] );
}

function nrk_checklist() {
	$images = (int) ( new WP_Query(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	) )->found_posts;

	$start = nrk_find_page( 'start' );

	return apply_filters( 'nrk_checklist_items', array(
		array( class_exists( 'WPCF7' ), 'Plugin „Contact Form 7“ ist aktiv' ),
		array( nrk_honeypot_ready(), 'Spamschutz (Honeypot, z. B. über „CF7 Apps“) ist aktiv' ),
		array( (bool) $start, 'Seiten sind importiert' ),
		array( $images >= 20, 'Bilder und Video sind importiert (' . $images . ' Dateien)' ),
		array( nrk_cf7_form_exists( 'Kontaktformular' ), 'Kontaktformular ist vorhanden' ),
		array( nrk_cf7_form_exists( 'Warteliste' ), 'Formular „Warteliste“ ist vorhanden' ),
		array( $start && 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === (int) $start->ID, 'Startseite ist auf „Start“ gestellt' ),
		array( nrk_template_part_ok( 'header' ) && nrk_template_part_ok( 'footer' ), 'Kopf- und Fußbereich sind aktiv' ),
		array( false !== strpos( (string) get_option( 'permalink_structure' ), '%postname%' ), 'Link-Struktur „Tag und Name“ ist eingestellt' ),
		array( 'closed' === get_option( 'default_comment_status' ), 'Kommentare sind ausgeschaltet' ),
		array( false !== get_option( 'nrk_repair_v1', false ), 'Bild-Adressen nach dem Import repariert' ),
		array( (bool) get_option( 'nrk_nav_v1' ), 'Hauptmenü im Kopfbereich eingestellt' ),
		array( false !== get_option( 'nrk_v12_done', false ), 'Änderungen vom 03.12. eingetragen (Update 1.2)' ),
		array( (bool) get_option( 'nrk_v13_done' ), '30 Jahre Erfahrung, Video-Untertitel und Video-Text (Update 1.3)' ),
	) );
}

function nrk_admin_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'plugins' ), true ) ) {
		return;
	}

	$items = nrk_checklist();
	$open  = 0;
	foreach ( $items as $item ) {
		if ( ! $item[0] ) {
			$open++;
		}
	}

	$class = $open ? 'notice-warning' : 'notice-success';
	echo '<div class="notice ' . esc_attr( $class ) . '"><p><strong>Neuro Reitkonzept Einrichtung</strong>: ';
	echo $open ? esc_html( $open . ' Punkt(e) noch offen.' ) : 'Alles eingerichtet.';
	echo '</p><ul style="margin:0 0 10px 4px">';
	foreach ( $items as $item ) {
		echo '<li>' . ( $item[0] ? '✅ ' : '⬜ ' ) . esc_html( $item[1] ) . '</li>';
	}
	echo '</ul>';
	if ( '0' === (string) get_option( 'blog_public' ) ) {
		echo '<p>🔒 Suchmaschinen sind noch ausgesperrt. Das ist richtig, solange die Seite im Aufbau ist.</p>';
	}
	echo '</div>';
}
add_action( 'admin_notices', 'nrk_admin_notice' );
