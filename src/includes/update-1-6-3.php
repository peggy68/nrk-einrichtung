<?php
/**
 * Update 1.6.3: Hauptmenü mit Untermenüs und Blog.
 */
defined( 'ABSPATH' ) || exit;

function nrk_v163_menu() {
	return array(
		array( 'Mein Konzept', '/mein-konzept/' ),
		array( 'Für Reiter', '/angebote/', array( array( 'Alle Angebote für Reiter', '/angebote/' ), array( 'Neuro-Sitzschulung', '/neuro-sitzschulung/' ), array( 'Kurs in deinem Stall', '/kurs-in-deinem-stall/' ), array( 'Online-Reiten', '/online-reiten/' ), array( 'Neuro-Typ-Quiz', '/quiz/' ) ) ),
		array( 'Für Trainer', '/fuer-trainer/', array( array( 'Alle Angebote für Trainer', '/fuer-trainer/' ), array( 'Trainerausbildung', '/trainerausbildung/' ) ) ),
		array( 'Joker', '/reitsimulator-joker/' ),
		array( 'Über mich', '/ueber-mich/', array( array( 'Über mich', '/ueber-mich/' ), array( 'Galerie', '/gallery/' ) ) ),
		array( 'Blog', '/blog/' ),
		array( 'Kontakt', '/kontakt/' ),
	);
}

function nrk_v163_link( $label, $url ) {
	return '<!-- wp:navigation-link ' . wp_json_encode( array( 'label' => $label, 'url' => $url, 'kind' => 'custom' ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . ' /-->';
}

function nrk_v163_markup() {
	$out = array();
	foreach ( nrk_v163_menu() as $m ) {
		if ( empty( $m[2] ) ) {
			$out[] = nrk_v163_link( $m[0], $m[1] );
			continue;
		}
		$sub = array();
		foreach ( $m[2] as $s ) {
			$sub[] = '<!-- wp:navigation-link ' . wp_json_encode( array( 'label' => $s[0], 'url' => $s[1], 'kind' => 'custom' ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . ' /-->';
		}
		$out[] = '<!-- wp:navigation-submenu ' . wp_json_encode( array( 'label' => $m[0], 'url' => $m[1], 'kind' => 'custom' ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . " -->\n" . implode( "\n", $sub ) . "\n<!-- /wp:navigation-submenu -->";
	}
	return implode( "\n", $out );
}

/* Ist das der Hauptmenü-Inhalt (nicht Footer)? */
function nrk_v163_is_main( $c ) {
	return false !== strpos( $c, 'mein-konzept' ) && false !== strpos( $c, 'reitsimulator-joker' ) && false !== strpos( $c, 'kontakt' ) && false === strpos( $c, 'impressum' ) && false === strpos( $c, 'datenschutz' );
}

function nrk_v163_find_nav( $blocks ) {
	foreach ( $blocks as $b ) {
		if ( 'core/navigation' === $b['blockName'] ) {
			return $b;
		}
		if ( ! empty( $b['innerBlocks'] ) ) {
			$r = nrk_v163_find_nav( $b['innerBlocks'] );
			if ( $r ) {
				return $r;
			}
		}
	}
	return null;
}

function nrk_v163_run() {
	if ( ! current_user_can( 'manage_options' ) || get_option( 'nrk_v163_done' ) || ! get_option( 'nrk_v16_done' ) || wp_doing_ajax() ) {
		return;
	}
	if ( get_transient( 'nrk_v163_lock' ) ) {
		return;
	}
	set_transient( 'nrk_v163_lock', 1, 120 );
	global $wpdb;
	$new    = nrk_v163_markup();
	$backup = array();
	$log    = array();
	$done   = array();

	// 1. Kopfbereich prüfen: welches Menü hängt dort?
	$headers = get_posts( array( 'post_type' => 'wp_template_part', 'post_status' => 'publish', 'posts_per_page' => -1 ) );
	foreach ( $headers as $h ) {
		if ( 'header' !== $h->post_name && false === strpos( $h->post_content, 'nrk-header' ) ) {
			continue;
		}
		$nav = nrk_v163_find_nav( parse_blocks( $h->post_content ) );
		if ( ! $nav ) {
			continue;
		}
		if ( ! empty( $nav['attrs']['ref'] ) ) {
			$log[] = 'header ' . $h->ID . ' ref ' . (int) $nav['attrs']['ref'];
			$p     = get_post( (int) $nav['attrs']['ref'] );
			if ( $p && 'wp_navigation' === $p->post_type ) {
				$backup[ $p->ID ] = $p->post_content;
				$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => $p->ID ) );
				clean_post_cache( $p->ID );
				$done[] = $p->ID;
			}
		} elseif ( nrk_v163_is_main( $h->post_content ) ) {
			// Menüpunkte stehen direkt im Kopfbereich.
			$c = $h->post_content;
			$s = strpos( $c, '<!-- wp:navigation ' );
			$o = false !== $s ? strpos( $c, '-->', $s ) : false;
			$e = false !== $o ? strpos( $c, '<!-- /wp:navigation -->', $o ) : false;
			if ( false !== $e && '/' !== substr( $c, $o - 1, 1 ) ) {
				$backup[ 'tp' . $h->ID ] = $c;
				$c = substr( $c, 0, $o + 3 ) . "\n" . $new . "\n" . substr( $c, $e );
				$wpdb->update( $wpdb->posts, array( 'post_content' => $c ), array( 'ID' => $h->ID ) );
				clean_post_cache( $h->ID );
				$done[] = 'tp' . $h->ID;
				$log[]  = 'header ' . $h->ID . ' inline';
			}
		}
	}

	// 2. Alle weiteren Hauptmenüs (z. B. ältere Kopien) gleich mitziehen.
	$navs = get_posts( array( 'post_type' => 'wp_navigation', 'post_status' => array( 'publish', 'draft' ), 'posts_per_page' => -1 ) );
	foreach ( $navs as $n ) {
		if ( in_array( $n->ID, $done, true ) || ! nrk_v163_is_main( $n->post_content ) ) {
			continue;
		}
		$backup[ $n->ID ] = $n->post_content;
		$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => $n->ID ) );
		clean_post_cache( $n->ID );
		$done[] = $n->ID;
		$log[]  = 'nav ' . $n->ID;
	}

	update_option( 'nrk_v163_nav_backup', $backup, false );
	update_option( 'nrk_v163_log', $log, false );
	update_option( 'nrk_v163_ok', empty( $done ) ? 0 : 1, false );
	update_option( 'nrk_v163_done', time() );
	delete_transient( 'nrk_v163_lock' );
}
add_action( 'admin_init', 'nrk_v163_run', 95 );

add_filter(
	'nrk_checklist_items',
	function ( $items ) {
		$items[] = array( (bool) get_option( 'nrk_v163_ok' ), 'Hauptmenü mit Untermenüs und Blog' );
		return $items;
	}
);
