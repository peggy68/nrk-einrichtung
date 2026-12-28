<?php
/**
 * Update 1.6 (einmalig): Neue Seiten Neuro-Sitzschulung und Kurs in deinem Stall, überarbeitete Seiten,
 * Blogartikel, Formular "Kurs anfragen", Fotos und Joker-Video, Infotelefonat statt Erstgespräch,
 * neue Social-Media-Links. Dazu dauerhaft: WhatsApp-Button, Karte mit 2 Klicks, Video erst beim Hinscrollen.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function nrk_v16_data() {
	static $data = null;
	if ( null === $data ) {
		$raw  = file_get_contents( __DIR__ . '/v16.json' ); // phpcs:ignore
		$data = $raw ? json_decode( $raw, true ) : array();
	}
	return is_array( $data ) ? $data : array();
}

/* ------------------------------------------------------------------
 * 1. Fotos und Video in die Mediathek holen (einmal je Datei)
 * ------------------------------------------------------------------ */
function nrk_v16_media_ids() {
	$ids = get_option( 'nrk_v16_media', array() );
	return is_array( $ids ) ? $ids : array();
}

function nrk_v16_media_url( $key ) {
	$ids = nrk_v16_media_ids();
	if ( empty( $ids[ $key ] ) ) {
		return '';
	}
	$url = wp_get_attachment_url( (int) $ids[ $key ] );
	return $url ? $url : '';
}

function nrk_v16_import_media() {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';

	$data = nrk_v16_data();
	$ids  = nrk_v16_media_ids();
	$dir  = dirname( __DIR__ ) . '/assets/media/';
	foreach ( $data['media'] as $key => $file ) {
		if ( ! empty( $ids[ $key ] ) && get_post( (int) $ids[ $key ] ) ) {
			continue;
		}
		$bits = file_get_contents( $dir . $file ); // phpcs:ignore
		if ( false === $bits ) {
			return false;
		}
		$up = wp_upload_bits( $file, null, $bits );
		if ( ! empty( $up['error'] ) ) {
			return false;
		}
		$type = wp_check_filetype( $up['file'] );
		$id   = wp_insert_attachment(
			array(
				'post_mime_type' => $type['type'],
				'post_title'     => $data['media_alt'][ $key ],
				'post_content'   => '',
				'post_status'    => 'inherit',
			),
			$up['file']
		);
		if ( ! $id || is_wp_error( $id ) ) {
			return false;
		}
		$meta = wp_generate_attachment_metadata( $id, $up['file'] );
		if ( $meta ) {
			wp_update_attachment_metadata( $id, $meta );
		}
		if ( 0 === strpos( (string) $type['type'], 'image/' ) ) {
			update_post_meta( $id, '_wp_attachment_image_alt', $data['media_alt'][ $key ] );
		}
		$ids[ $key ] = (int) $id;
		update_option( 'nrk_v16_media', $ids, false );
	}
	return true;
}

/* Platzhalter {{M:key}} und {{A:datei}} durch echte Adressen ersetzen. */
function nrk_v16_fill( $content ) {
	$content = preg_replace_callback(
		'/\{\{M:([a-z0-9_-]+)\}\}/',
		function ( $m ) {
			return esc_url( nrk_v16_media_url( $m[1] ) );
		},
		$content
	);
	return preg_replace_callback(
		'/\{\{A:([a-z0-9_.-]+)\}\}/',
		function ( $m ) {
			return esc_url( plugins_url( 'assets/' . $m[1], dirname( __FILE__ ) ) );
		},
		$content
	);
}

/* ------------------------------------------------------------------
 * 2. Formular "Kurs anfragen"
 * ------------------------------------------------------------------ */
function nrk_v16_forms() {
	if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
		return false;
	}
	foreach ( nrk_v16_data()['forms'] as $f ) {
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
	foreach ( nrk_v16_data()['forms'] as $f ) {
		if ( ! nrk_v15_form_exists( $f['title'] ) ) {
			return false;
		}
	}
	return true;
}

/* ------------------------------------------------------------------
 * 3. Seiten und Blogartikel
 * ------------------------------------------------------------------ */
function nrk_v16_write( $id, $content ) {
	global $wpdb;
	$wpdb->update( $wpdb->posts, array( 'post_content' => nrk_v16_fill( $content ) ), array( 'ID' => $id ) );
	clean_post_cache( $id );
}

function nrk_v16_pages() {
	$data = nrk_v16_data();
	$done = array();

	// Neue Seiten anlegen.
	foreach ( $data['pages_new'] as $pg ) {
		$page = get_page_by_path( $pg['slug'], OBJECT, 'page' );
		if ( $page ) {
			$done[] = $pg['slug'];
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
			nrk_v16_write( $id, $pg['content'] );
			$done[] = $pg['slug'];
		}
	}

	// Bestehende Seiten neu schreiben. Der alte Stand bleibt als Revision und als Sicherung erhalten.
	$backup = get_option( 'nrk_v16_backup', array() );
	$skip   = array();
	foreach ( $data['pages_over'] as $pg ) {
		$page = nrk_find_page( $pg['slug'] );
		if ( ! $page || false === strpos( $page->post_content, $pg['marker'] ) ) {
			$skip[] = $pg['slug'];
			continue;
		}
		if ( ! isset( $backup[ $pg['slug'] ] ) ) {
			$backup[ $pg['slug'] ] = $page->post_content;
			update_option( 'nrk_v16_backup', $backup, false );
		}
		if ( function_exists( 'wp_save_post_revision' ) ) {
			wp_save_post_revision( $page->ID );
		}
		nrk_v16_write( $page->ID, $pg['content'] );
		$done[] = $pg['slug'];
	}
	update_option( 'nrk_v16_skipped', $skip, false );

	// Blogartikel.
	foreach ( $data['posts'] as $po ) {
		if ( get_page_by_path( $po['slug'], OBJECT, 'post' ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'post_title'     => $po['title'],
				'post_name'      => $po['slug'],
				'post_excerpt'   => $po['excerpt'],
				'post_content'   => '',
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			nrk_v16_write( $id, $po['content'] );
			$ids = nrk_v16_media_ids();
			if ( ! empty( $ids[ $po['thumb'] ] ) ) {
				set_post_thumbnail( $id, (int) $ids[ $po['thumb'] ] );
			}
			update_post_meta( $id, 'nrk_seo_title', $po['seo_title'] );
			update_post_meta( $id, 'nrk_seo_desc', $po['seo_desc'] );
		}
	}
	return $done;
}

/* ------------------------------------------------------------------
 * 4. Texte im Bestand ersetzen (nicht in den eben geschriebenen Seiten)
 * ------------------------------------------------------------------ */
function nrk_v16_apply( $content, &$hits ) {
	foreach ( nrk_v16_data()['replace'] as $i => $r ) {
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

function nrk_v16_replace( $written ) {
	global $wpdb;
	$ids  = get_posts(
		array(
			'post_type'      => array( 'page', 'post', 'wp_template_part', 'wp_navigation' ),
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	$skip = $written;
	foreach ( nrk_v16_data()['posts'] as $po ) {
		$skip[] = $po['slug'];
	}
	$hits = array();
	foreach ( $ids as $id ) {
		$post = get_post( $id );
		if ( in_array( $post->post_type, array( 'page', 'post' ), true ) && in_array( $post->post_name, $skip, true ) ) {
			continue;
		}
		$new = nrk_v16_apply( $post->post_content, $hits );
		if ( $new !== $post->post_content ) {
			$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => $id ) );
			clean_post_cache( $id );
		}
	}
	$miss = array();
	foreach ( nrk_v16_data()['replace'] as $i => $r ) {
		if ( empty( $hits[ $i ] ) && empty( $r[2] ) ) {
			$miss[] = $i;
		}
	}
	update_option( 'nrk_v16_miss', $miss, false );
}

function nrk_v16_run() {
	if ( ! current_user_can( 'manage_options' ) || get_option( 'nrk_v16_done' ) || ! get_option( 'nrk_v15_done' ) || wp_doing_ajax() ) {
		return;
	}
	// Sperre, damit zwei gleichzeitige Aufrufe nichts doppelt anlegen.
	if ( get_transient( 'nrk_v16_lock' ) ) {
		return;
	}
	set_transient( 'nrk_v16_lock', 1, 5 * MINUTE_IN_SECONDS );
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 ); // phpcs:ignore
	}
	if ( ! nrk_v16_import_media() || ! nrk_v16_forms() ) {
		delete_transient( 'nrk_v16_lock' );
		return; // Beim nächsten Aufruf im Adminbereich erneut versuchen.
	}
	$written = nrk_v16_pages();
	nrk_v16_replace( $written );
	update_option( 'nrk_v16_done', time() );
	delete_transient( 'nrk_v16_lock' );
}
add_action( 'admin_init', 'nrk_v16_run', 80 );

/* ------------------------------------------------------------------
 * 5. WhatsApp-Button unten rechts und kleines Skript
 *    (Google-Karte erst nach Klick, Joker-Video erst beim Hinscrollen)
 * ------------------------------------------------------------------ */
add_action(
	'wp_footer',
	function () {
		if ( is_admin() ) {
			return;
		}
		echo '<a class="nrk-wa-float" href="https://wa.me/4917697715792" target="_blank" rel="noopener" aria-label="Per WhatsApp schreiben">'
			. '<svg viewBox="0 0 32 32" width="30" height="30" aria-hidden="true" focusable="false"><path fill="#fff" d="M16.04 3C8.86 3 3.03 8.82 3.03 16c0 2.3.6 4.53 1.74 6.5L3 29l6.68-1.75A13 13 0 0 0 16.04 29C23.2 29 29 23.18 29 16S23.2 3 16.04 3Zm0 23.7c-2 0-3.94-.53-5.64-1.55l-.4-.24-3.96 1.04 1.06-3.86-.26-.4A10.66 10.66 0 0 1 5.37 16c0-5.89 4.79-10.67 10.67-10.67 5.87 0 10.63 4.78 10.63 10.67 0 5.88-4.76 10.7-10.63 10.7Zm5.84-7.98c-.32-.16-1.89-.93-2.18-1.04-.3-.1-.5-.16-.72.16-.21.32-.82 1.04-1 1.25-.19.22-.37.24-.69.08-.32-.16-1.35-.5-2.57-1.59-.95-.85-1.59-1.9-1.78-2.22-.18-.32-.02-.49.14-.65.15-.14.32-.37.48-.56.16-.18.21-.32.32-.53.1-.21.05-.4-.03-.56-.08-.16-.72-1.73-.98-2.37-.26-.62-.52-.54-.72-.55h-.61c-.21 0-.56.08-.85.4-.3.32-1.12 1.09-1.12 2.66 0 1.57 1.14 3.08 1.3 3.3.16.2 2.25 3.43 5.45 4.81.76.33 1.35.52 1.81.67.76.24 1.46.2 2 .12.61-.09 1.89-.77 2.15-1.52.27-.74.27-1.38.19-1.51-.08-.14-.29-.22-.61-.38Z"/></svg>'
			. '</a>' . "\n";
		?>
<script>
(function(){
	document.addEventListener('click', function (e) {
		var b = e.target.closest ? e.target.closest('.nrk-map-btn') : null;
		if (!b) { return; }
		var box = b.closest('.nrk-map');
		if (!box || !box.getAttribute('data-src')) { return; }
		var f = document.createElement('iframe');
		f.src = box.getAttribute('data-src');
		f.title = 'Google Maps: Neuro Reitkonzept, Zum Schorfhagen 36, Hann. Münden';
		f.loading = 'lazy';
		f.referrerPolicy = 'no-referrer-when-downgrade';
		f.setAttribute('allowfullscreen', '');
		box.innerHTML = '';
		box.appendChild(f);
		box.classList.add('is-loaded');
	});
	var vids = document.querySelectorAll('.nrk-lazyvideo video[data-src]');
	if (!vids.length) { return; }
	var calm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	function load(v) {
		if (!v.getAttribute('data-src')) { return; }
		v.src = v.getAttribute('data-src');
		v.removeAttribute('data-src');
		if (calm) { v.controls = true; return; }
		var p = v.play();
		if (p && p.catch) { p.catch(function () { v.controls = true; }); }
	}
	if (!('IntersectionObserver' in window)) { vids.forEach(load); return; }
	var io = new IntersectionObserver(function (list) {
		list.forEach(function (en) {
			if (en.isIntersecting) { load(en.target); io.unobserve(en.target); }
		});
	}, { rootMargin: '200px' });
	vids.forEach(function (v) { io.observe(v); });
})();
</script>
		<?php
	},
	20
);

/* ------------------------------------------------------------------
 * 6. Checkliste im Dashboard
 * ------------------------------------------------------------------ */
add_filter(
	'nrk_checklist_items',
	function ( $items ) {
		$items[] = array( (bool) nrk_find_page( 'neuro-sitzschulung' ) && (bool) nrk_find_page( 'kurs-in-deinem-stall' ), 'Neue Seiten: Neuro-Sitzschulung und Kurs in deinem Stall' );
		$items[] = array( count( nrk_v16_media_ids() ) >= 7, 'Neue Fotos und Joker-Video in der Mediathek' );
		$items[] = array( class_exists( 'WPCF7_ContactForm' ) && nrk_v15_form_exists( 'Kurs anfragen' ), 'Formular „Kurs anfragen“ angelegt' );
		$items[] = array( (bool) get_page_by_path( 'kurs-im-eigenen-stall-organisieren', OBJECT, 'post' ), 'Blogartikel „Kurs im eigenen Stall organisieren“ veröffentlicht' );
		$miss    = get_option( 'nrk_v16_miss', array() );
		$skip    = get_option( 'nrk_v16_skipped', array() );
		$note    = '';
		if ( $miss ) {
			$note .= ' (Ersetzung offen: ' . implode( ', ', $miss ) . ')';
		}
		if ( $skip ) {
			$note .= ' (nicht neu geschrieben: ' . implode( ', ', $skip ) . ')';
		}
		$items[] = array( get_option( 'nrk_v16_done' ) && empty( $miss ) && empty( $skip ), 'Seiten überarbeitet, Infotelefonat, Instagram und Facebook aktualisiert' . $note );
		return $items;
	}
);

/* ------------------------------------------------------------------
 * 7. Update 1.6.1: "Galerie" ins Hauptmenü, egal wie WordPress die Menüpunkte gespeichert hat
 * ------------------------------------------------------------------ */
function nrk_v161_nav_add( $content ) {
	if ( false !== strpos( $content, '/gallery/' ) ) {
		return $content;
	}
	$link = '<!-- wp:navigation-link {"label":"Galerie","url":"/gallery/","kind":"custom"} /-->' . "\n";
	return preg_replace( '#(<!-- wp:navigation-link \{[^}]*"url":"(?:https?://[^"]*)?/kontakt/?"[^}]*\} /-->)#u', $link . '$1', $content, 1 );
}

function nrk_v161_run() {
	if ( ! current_user_can( 'manage_options' ) || get_option( 'nrk_v161_done' ) || ! get_option( 'nrk_v16_done' ) || wp_doing_ajax() ) {
		return;
	}
	global $wpdb;
	$ids = get_posts(
		array(
			'post_type'      => 'wp_navigation',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	$ok = false;
	foreach ( $ids as $id ) {
		$post = get_post( $id );
		$new  = nrk_v161_nav_add( $post->post_content );
		if ( $new !== $post->post_content ) {
			$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => $id ) );
			clean_post_cache( $id );
		}
		if ( false !== strpos( $new, '/gallery/' ) ) {
			$ok = true;
		}
	}
	if ( $ok ) {
		$miss = array_values( array_diff( (array) get_option( 'nrk_v16_miss', array() ), array( 9 ) ) );
		update_option( 'nrk_v16_miss', $miss, false );
	}
	update_option( 'nrk_v161_done', time() );
	update_option( 'nrk_v161_nav_ok', $ok ? 1 : 0, false );
}
add_action( 'admin_init', 'nrk_v161_run', 85 );

add_filter(
	'nrk_checklist_items',
	function ( $items ) {
		$items[] = array( (bool) get_option( 'nrk_v161_nav_ok' ), 'Galerie im Hauptmenü' );
		return $items;
	}
);
