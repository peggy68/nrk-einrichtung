<?php
/**
 * Update 1.3: 30 Jahre Erfahrung, Untertitel und Textversion zum Video.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------------
 * 1. "20 Jahre" (aus Update 1.2) auf "über 30 Jahre" umstellen (einmalig)
 * ------------------------------------------------------------------ */
function nrk_v13_run() {
	if ( ! current_user_can( 'manage_options' ) || get_option( 'nrk_v13_done' ) || ! get_option( 'nrk_v12_done', false ) ) {
		return;
	}
	$pairs = array(
		array( '<div><b>20 Jahre</b>Erfahrung als Trainerin</div>', '<div><b>30+ Jahre</b>Erfahrung im Reitunterricht</div>' ),
		array( 'Seit 20 Jahren unterrichte ich Reiter und verbinde', 'Seit über 30 Jahren unterrichte ich Reiter und verbinde' ),
		array( 'Seit 20 Jahren unterrichte ich im gesamten DACH-Raum', 'Seit über 30 Jahren unterrichte ich im gesamten DACH-Raum' ),
	);
	global $wpdb;
	$ids = get_posts(
		array(
			'post_type'      => array( 'page', 'post', 'wp_template_part' ),
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	foreach ( $ids as $id ) {
		$post = get_post( $id );
		$new  = $post->post_content;
		foreach ( $pairs as $p ) {
			$new = str_replace( $p[0], $p[1], $new );
		}
		if ( $new !== $post->post_content ) {
			$wpdb->update( $wpdb->posts, array( 'post_content' => $new ), array( 'ID' => $id ) );
			clean_post_cache( $id );
		}
	}
	update_option( 'nrk_v13_done', 1 );
}
add_action( 'admin_init', 'nrk_v13_run', 50 );

/* ------------------------------------------------------------------
 * 2. Untertitel-Datei ausliefern: /untertitel-de.vtt
 * ------------------------------------------------------------------ */
add_action(
	'init',
	function () {
		$path = isset( $_SERVER['REQUEST_URI'] ) ? strtok( wp_unslash( $_SERVER['REQUEST_URI'] ), '?' ) : '';
		if ( '/untertitel-de.vtt' === $path ) {
			header( 'Content-Type: text/vtt; charset=utf-8' );
			header( 'Cache-Control: public, max-age=86400' );
			readfile( dirname( __DIR__ ) . '/assets/untertitel-de.vtt' );
			exit;
		}
	},
	1
);

/* ------------------------------------------------------------------
 * 3. Video: Untertitel einbinden und Textversion zum Aufklappen
 * ------------------------------------------------------------------ */
function nrk_video_transcript_html() {
	$p = array(
		'Reiten ist nicht nur eine Frage der Technik, sondern Reiten ist vor allem eine Frage der Kommunikation zwischen deinem Körper und deinem Nervensystem. Denn dein Nervensystem steuert alles, was dein Körper tut. Mit Neuro Training zeigen wir dir genau, wie du an die Ursachen deiner Symptomatiken rankommst.',
		'Mein Name ist Peggy Richau und ich bin der Kopf hinter dem Neuro Reitkonzept. In über 30 Jahren Reitunterricht hat sich bei mir die Leidenschaft für die Sitzkorrektur entwickelt. Dabei hat sich herauskristallisiert, dass mir immer ein kleines Zahnrad gefehlt hat, um die perfekte Lösung für meine Reitschüler zu finden. Das hat sich schlagartig geändert, als ich vor ein paar Jahren das Neuroathletik-Training für die Reiter entdeckt habe. Man geht an die Ursachen der Symptomatiken ran und hat sehr, sehr schnelle Ergebnisse, da das Gehirn sofort reagiert. Durch gezielte Neuroübungen, zum Beispiel in dem Fall Augentraining, wirst du in der Lage sein, die Kommunikation in deinem Körper viel, viel besser zu steuern.',
		'Ich möchte dir dabei helfen, dass du deine Zeit mit deinem Pferd wirklich genießen kannst und nicht die Zeit dazu verschwenden musst, immer Korrekturen an dir vornehmen zu wollen, weil es nämlich plötzlich alles wie von alleine geht und du einfach nur Spaß und Freude hast, mit deinem Pferd deine Freizeit zu genießen.',
		'<em>Im Video beschreibt eine Reiterin nach einer Übung, dass sich ihr Bein länger anfühlt.</em>',
		'Neuroathletik-Training kommt natürlich aus dem Leistungssport, aber eigentlich ist das für uns alle Reiter gut, sei es Freizeitsportler, sei es Turniersportler, Dressur, Springen, Vielseitigkeit, auch für die Voltigierer. Also wirklich für jeden Reiter. Jeder bekommt sein individuelles Training, um wirklich sein volles Leistungspotenzial entfalten zu können.',
		'Ich freue mich, dir die Möglichkeiten des Neuro Trainings zu zeigen. Du wirst bereits direkt in der Einheit spüren, wie dein Körper sich verändert und wie dein Pferd plötzlich ganz einfach deine Hilfen annimmt und zufrieden und losgelassen unter dir geht. Spüre es, und du wirst dann sofort wissen, was mit Neuro Training alles an deinem Körper passiert.',
	);
	$out  = '<details class="nrk-transcript"><summary>Video als Text lesen</summary>';
	$out .= '<p class="nrk-small">Im Video spricht Peggy Richau in einer Reithalle und arbeitet mit Reiterinnen und Pferden, unter anderem mit Augentraining im Sattel. Dauer: 3 Minuten 19 Sekunden.</p>';
	foreach ( $p as $para ) {
		$out .= '<p>' . $para . '</p>';
	}
	return $out . '</details>';
}

add_filter(
	'render_block_core/video',
	function ( $html ) {
		if ( false === strpos( $html, 'Neuro-Reitkonzept.mp4' ) ) {
			return $html;
		}
		if ( false === strpos( $html, '<track' ) ) {
			$track = '<track kind="captions" srclang="de" label="Deutsch" src="' . esc_url( home_url( '/untertitel-de.vtt' ) ) . '" default>';
			$html  = preg_replace( '#</video>#', $track . '</video>', $html, 1 );
		}
		return $html . nrk_video_transcript_html();
	},
	20
);

/* ------------------------------------------------------------------
 * 4. Video für Google und KI beschreiben (nur Startseite)
 * ------------------------------------------------------------------ */
add_action(
	'wp_head',
	function () {
		if ( ! is_front_page() ) {
			return;
		}
		$up    = trailingslashit( home_url() ) . 'wp-content/uploads/';
		$thumb = $up . '2025/03/P1552147.webp';
		$id    = attachment_url_to_postid( $thumb );
		if ( $id ) {
			$img = wp_get_attachment_image_src( $id, 'large' );
			if ( $img ) {
				$thumb = $img[0];
			}
		}
		$text  = wp_strip_all_tags( str_replace( '</p>', ' ', nrk_video_transcript_html() ) );
		$text  = trim( preg_replace( '/\s+/u', ' ', str_replace( 'Video als Text lesen', '', $text ) ) );
		$video = array(
			'@context'     => 'https://schema.org',
			'@type'        => 'VideoObject',
			'name'         => 'Neuro Training für Reiter: Peggy Richau stellt das Neuro Reitkonzept vor',
			'description'  => 'Peggy Richau erklärt, wie Neuroathletik und Sitzschulung zusammenwirken: Reiten als Kommunikation zwischen Körper und Nervensystem, gezielte Neuroübungen wie Augentraining und individuelles Training für jeden Reiter.',
			'thumbnailUrl' => $thumb,
			'uploadDate'   => '2025-03-15T12:00:00+01:00',
			'duration'     => 'PT3M19S',
			'contentUrl'   => $up . '2025/03/Neuro-Reitkonzept.mp4',
			'inLanguage'   => 'de-DE',
			'transcript'   => $text,
			'publisher'    => array( '@id' => trailingslashit( home_url() ) . '#organization' ),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $video, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	},
	4
);
