<?php
/**
 * Neuro Reitkonzept: Google, KI-Suchmaschinen, Ladezeit und Sicherheit.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ==================================================================
 * Stammdaten (eine Stelle für alles)
 * ================================================================== */
function nrk_business() {
	$up = trailingslashit( home_url() ) . 'wp-content/uploads/';
	return array(
		'name'       => 'Neuro Reitkonzept by Peggy Richau',
		'short'      => 'Neuro Reitkonzept',
		'person'     => 'Peggy Richau',
		'phone'      => '+49 176 97715792',
		'email'      => 'info@neuro-reitkonzept.de',
		'street'     => 'Zum Schorfhagen 36',
		'zip'        => '34346',
		'city'       => 'Hann. Münden',
		'district'   => 'Mielenhausen',
		'region'     => 'Niedersachsen',
		'logo'       => $up . '2025/02/Neuro-Reitkonzept.webp',
		'image'      => $up . '2025/03/P1552147.webp',
		'portrait'   => ( function_exists( 'nrk_v16_media_url' ) && nrk_v16_media_url( 'portrait' ) ) ? nrk_v16_media_url( 'portrait' ) : $up . '2025/02/Peggy.webp',
		'sameAs'     => array(
			'https://www.instagram.com/sitzschulung_mit_neuroathletik/',
			'https://www.facebook.com/share/1ABwJ1uTqs/',
			'https://www.provenexpert.com/peggy-richau2/',
			'https://maps.google.com/?cid=4699762886659459779',
		),
		'knowsAbout' => array( 'Neuroathletik', 'Sitzschulung', 'Neuro-Sitzschulung', 'Functional Neurology', 'Reitunterricht', 'Reitkurse im eigenen Stall', 'Neuro Training für Reiter', 'Trainerausbildung', 'Kinderreitunterricht', 'Stressmanagement', 'Regeneration', 'Reitsimulator' ),
	);
}

/* Titel und Beschreibung je Seite (Slug => array( Titel, Beschreibung )) */
function nrk_seo_map() {
	return array(
		'start'                 => array( 'Neuroathletik für Reiter: Peggy Richau', 'Mehr Balance, feinere Hilfen, sicherer Sitz: Sitzschulung mit Neuroathletik von Trainerin A Peggy Richau. Über 30 Jahre Erfahrung, vor Ort und online.' ),
		'mein-konzept'          => array( 'Mein Konzept: Neuro Training für Reiter', 'Warum dein Körper die Hilfen nicht umsetzt: Neuro Training mit Augen, Gleichgewicht und Körpergefühl. 6 Schritte zu mehr Balance im Sattel.' ),
		'angebote'              => array( 'Angebote: Sitzschulung, Joker, Online', 'Neuro-Sitzschulung im Kurs bei euch im Stall, Reitsimulator Joker, Workshops und Online-Reiten. In ganz Deutschland, Nachbarländer auf Anfrage.' ),
		'neuro-sitzschulung'    => array( 'Neuro-Sitzschulung für Reiter', 'Sitzschulung an der Ursache: Sitzanalyse, Training für Augen, Gleichgewicht und Körpergefühl. 2 Trainer für 2 Reiter, 60 Minuten für 70 € im Kurs.' ),
		'kurs-in-deinem-stall'  => array( 'Reitkurs im eigenen Stall buchen', 'Wir kommen mit 2 Trainern und dem Reitsimulator Joker zu euch in den Stall. Ab 6 Reitern, bis 100 km Anfahrt kostenlos. Ablauf, Preise, Anfrage.' ),
		'quiz'                  => array( 'Welcher Neuro-Typ bist du? Reiter-Quiz', 'Visuell, vestibulär, propriozeptiv oder Atmung: Finde in 12 Fragen heraus, wie du im Sattel am schnellsten lernst. Kostenlos, Ergebnis sofort.' ),
		'online-reiten'         => array( 'Online-Reiten: Unterricht per Video', 'Reitunterricht live: Peggy Richau sieht dich per Video und korrigiert dich über Kopfhörer im Ohr. Bis 30 Minuten für 35 €, alle Reitweisen.' ),
		'infotelefonat'         => array( 'Kostenloses Infotelefonat', 'Unverbindliches Infotelefonat mit Peggy Richau: Wir klären, wo du mit deinem Pferd stehst und welches Angebot dich wirklich weiterbringt.' ),
		'agb'                   => array( 'AGB', 'Allgemeine Geschäftsbedingungen von Neuro Reitkonzept: Buchung, Bezahlung, Absage, Online-Reiten, Pivo-Leihe und Widerrufsbelehrung.' ),
		'fuer-trainer'          => array( 'Fortbildungen für Reitlehrer und Trainer', 'Neuroathletik im Kinderreitunterricht, Sitzschulung mit Neuroathletik, Masterclass und Mentoring für Trainer. Kleine Gruppen, 2 Ausbilder.' ),
		'trainerausbildung'     => array( 'Trainerausbildung Sitzschulung', 'Trainerausbildung Sitzschulung mit Neuroathletik: 4 Webinare, Praxiswochenenden mit Reitsimulator Joker, Zertifikat. Max. 6 Teilnehmer, 2 Ausbilder.' ),
		'zertifizierte-trainer' => array( 'Zertifizierte Trainer in deiner Nähe', 'Zertifizierte Trainer für Sitzschulung mit Neuroathletik in deiner Nähe: ausgebildet im Neuro Reitkonzept von Peggy Richau.' ),
		'reitsimulator-joker'   => array( 'Reitsimulator Joker: Sitzschulung', 'Auf dem Joker leitest du jede Bewegung selbst mit deinem Körper ein. Sitzkorrektur mit Neuroathletik, 30 Minuten für 55 €, bei Hann. Münden oder im Stall.' ),
		'ueber-mich'            => array( 'Über Peggy Richau, Trainerin A', 'Peggy Richau: über 30 Jahre Reitunterricht, Trainer A Leistungssport, Trainermentorin im PSV Hannover, Neuroathletiktrainerin. Mit Co-Trainer Sven Richau.' ),
		'gallery'               => array( 'Galerie: Neuro Training für Reiter', 'Fotos aus Neuro-Sitzschulung, Kurstagen, Workshops, Augentraining und Arbeit am Reitsimulator Joker.' ),
		'blog'                  => array( 'Blog: Neuroathletik, Sitz und Reiten', 'Artikel zu Neuroathletik für Reiter, Sitz, Kursen im eigenen Stall, Schlaf und Stress im Reitsport.' ),
		'kontakt'               => array( 'Kontakt', 'Kontakt zu Neuro Reitkonzept: Telefon und WhatsApp 0176 977 157 92, E-Mail info@neuro-reitkonzept.de. Firmensitz bei Hann. Münden.' ),
		'warteliste'            => array( 'Warteliste für Fortbildungen', 'Trag dich unverbindlich auf die Warteliste für die Fortbildungen und die Trainerausbildung ein.' ),
		'impressum'             => array( 'Impressum', 'Impressum von Neuro Reitkonzept, Peggy Richau, Hann. Münden.' ),
		'datenschutzerklaerung' => array( 'Datenschutzerklärung', 'Datenschutzerklärung von Neuro Reitkonzept: welche Daten verarbeitet werden und welche Rechte du hast.' ),
	);
}

/* Kürzere Titel und Beschreibungen für Blogartikel (Slug => array( Titel, Beschreibung )) */
function nrk_post_seo_map() {
	return array(
		'schlaf-und-stress-im-reitsport'          => array( 'Schlaf und Stress im Reitsport', 'Wie schlechter Schlaf und Stress deine Leistung im Sattel beeinflussen, warum dein Pferd dich spiegelt und was sich mit besserem Schlaf ändern kann.' ),
		'neuroathletik-fuer-reiter-top-oder-flop' => array( 'Neuroathletik für Reiter: Top oder Flop?', 'Was neurozentriertes Training für Reiter verändern kann, wie es sich von klassischen Sportübungen unterscheidet und ein ehrliches Fazit.' ),
	);
}

function nrk_current_slug() {
	if ( is_front_page() ) {
		return 'start';
	}
	if ( is_page() ) {
		$p = get_queried_object();
		return $p ? $p->post_name : '';
	}
	return '';
}

function nrk_page_seo() {
	$map  = nrk_seo_map();
	$slug = nrk_current_slug();
	if ( $slug && isset( $map[ $slug ] ) ) {
		return $map[ $slug ];
	}
	if ( is_singular( 'post' ) ) {
		$post  = get_queried_object();
		$posts = nrk_post_seo_map();
		if ( isset( $posts[ $post->post_name ] ) ) {
			return $posts[ $post->post_name ];
		}
		$st   = get_post_meta( $post->ID, 'nrk_seo_title', true );
		$sd   = get_post_meta( $post->ID, 'nrk_seo_desc', true );
		if ( $st && $sd ) {
			return array( $st, $sd );
		}
		$text = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
		$text = trim( preg_replace( '/\s+/u', ' ', $text ) );
		if ( mb_strlen( $text ) > 155 ) {
			$text = mb_substr( $text, 0, 152 );
			$text = mb_substr( $text, 0, mb_strrpos( $text, ' ' ) ) . ' …';
		}
		return array( get_the_title( $post ), $text );
	}
	return null;
}

/* ==================================================================
 * 1. Seitentitel
 * ================================================================== */
add_filter(
	'pre_get_document_title',
	function ( $title ) {
		$seo = nrk_page_seo();
		if ( ! $seo ) {
			return $title;
		}
		// Google zeigt etwa 60 Zeichen. Wird es länger, fällt der Zusatz weg.
		$t = $seo[0];
		if ( false === mb_stripos( $t, 'Neuro Reitkonzept' ) && mb_strlen( $t . ' | Neuro Reitkonzept' ) <= 60 ) {
			$t .= ' | Neuro Reitkonzept';
		}
		return $t;
	},
	20
);

/* ==================================================================
 * 2. Beschreibung, Open Graph (Vorschau bei WhatsApp, Facebook, KI)
 * ================================================================== */
function nrk_og_image() {
	if ( is_singular() && has_post_thumbnail() ) {
		$img = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
		if ( $img ) {
			return $img[0];
		}
	}
	$b  = nrk_business();
	$id = attachment_url_to_postid( $b['image'] );
	if ( $id ) {
		$img = wp_get_attachment_image_src( $id, 'large' );
		if ( $img ) {
			return $img[0];
		}
	}
	return $b['image'];
}

add_action(
	'wp_head',
	function () {
		$seo = nrk_page_seo();
		if ( ! $seo ) {
			return;
		}
		$url  = is_front_page() ? home_url( '/' ) : get_permalink();
		$type = is_singular( 'post' ) ? 'article' : 'website';
		echo "\n<!-- Neuro Reitkonzept SEO -->\n";
		echo '<meta name="description" content="' . esc_attr( $seo[1] ) . '">' . "\n";
		echo '<meta property="og:locale" content="de_DE">' . "\n";
		echo '<meta property="og:site_name" content="Neuro Reitkonzept">' . "\n";
		echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $seo[0] ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $seo[1] ) . '">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
		echo '<meta property="og:image" content="' . esc_url( nrk_og_image() ) . '">' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	},
	2
);

/* Warteliste nicht in Google (dünne Formularseite) */
add_filter(
	'wp_robots',
	function ( $robots ) {
		// Archive (Kategorien, Schlagwörter, Autor, Datum) und Suche doppeln nur den Blog.
		if ( is_page( 'warteliste' ) || is_category() || is_tag() || is_author() || is_date() || is_search() ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}
);

/* ==================================================================
 * 3. Strukturierte Daten (JSON-LD) für Google und KI
 * ================================================================== */
function nrk_faq_data() {
	return json_decode( file_get_contents( __DIR__ . '/faq.json' ), true );
}

add_action(
	'wp_head',
	function () {
		if ( is_admin() || is_404() ) {
			return;
		}
		$b    = nrk_business();
		$home = trailingslashit( home_url() );
		$org  = $home . '#organization';
		$pers = $home . '#peggy-richau';

		$graph = array();

		$graph[] = array(
			'@type'      => 'LocalBusiness',
			'@id'        => $org,
			'name'       => $b['name'],
			'alternateName' => $b['short'],
			'url'        => $home,
			'logo'       => $b['logo'],
			'image'      => $b['image'],
			'description' => 'Neuro Training für Reiter: Neuro-Sitzschulung, Reitsimulator Joker, Kurse, Workshops, Online-Reiten sowie Fortbildungen und Trainerausbildung für Reitlehrer.',
			'telephone'  => $b['phone'],
			'email'      => $b['email'],
			'address'    => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => $b['street'],
				'postalCode'      => $b['zip'],
				'addressLocality' => $b['city'],
				'addressRegion'   => $b['region'],
				'addressCountry'  => 'DE',
			),
			'areaServed' => array(
				array( '@type' => 'Country', 'name' => 'Deutschland' ),
				array( '@type' => 'Country', 'name' => 'Österreich' ),
				array( '@type' => 'Country', 'name' => 'Schweiz' ),
				array( '@type' => 'Country', 'name' => 'Niederlande' ),
				array( '@type' => 'Country', 'name' => 'Belgien' ),
				array( '@type' => 'Country', 'name' => 'Luxemburg' ),
				array( '@type' => 'Country', 'name' => 'Dänemark' ),
			),
			'founder'    => array( '@id' => $pers ),
			'employee'   => array( array( '@type' => 'Person', 'name' => 'Sven Richau', 'jobTitle' => 'Co-Trainer, Neuroathletiktrainer' ) ),
			'sameAs'     => $b['sameAs'],
			'knowsAbout' => $b['knowsAbout'],
			'inLanguage' => 'de-DE',
		);

		$graph[] = array(
			'@type'      => 'Person',
			'@id'        => $pers,
			'name'       => $b['person'],
			'image'      => $b['portrait'],
			'jobTitle'   => 'Trainerin A Leistungssport, Neuroathletiktrainerin und Functional Neurology Coach',
			'description' => 'Seit über 30 Jahren im Reitunterricht tätig. Trainer A Leistungssport, DOSB-Ausbilderzertifikat, Trainermentorin im PSV Hannover, Neuroathletiktrainerin, Functional Neurology Coach, Fachkraft für Stressmanagement (IHK).',
			'worksFor'   => array( '@id' => $org ),
			'knowsAbout' => $b['knowsAbout'],
			'sameAs'     => array( $b['sameAs'][0], $b['sameAs'][2] ),
		);

		$graph[] = array(
			'@type'      => 'WebSite',
			'@id'        => $home . '#website',
			'url'        => $home,
			'name'       => $b['short'],
			'publisher'  => array( '@id' => $org ),
			'inLanguage' => 'de-DE',
		);

		$slug = nrk_current_slug();
		$seo  = nrk_page_seo();
		if ( $seo ) {
			$url  = is_front_page() ? $home : get_permalink();
			$page = array(
				'@type'      => ( 'kontakt' === $slug ) ? 'ContactPage' : ( ( 'ueber-mich' === $slug ) ? 'AboutPage' : ( 'mein-konzept' === $slug ? array( 'WebPage', 'FAQPage' ) : 'WebPage' ) ),
				'@id'        => $url . '#webpage',
				'url'        => $url,
				'name'       => $seo[0],
				'description' => $seo[1],
				'isPartOf'   => array( '@id' => $home . '#website' ),
				'about'      => array( '@id' => $org ),
				'inLanguage' => 'de-DE',
			);
			if ( ! is_front_page() ) {
				$crumbs   = array( array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Start', 'item' => $home ) );
				$pos      = 2;
				$ancestor = is_page() ? array_reverse( get_post_ancestors( get_queried_object_id() ) ) : array();
				foreach ( $ancestor as $aid ) {
					$crumbs[] = array( '@type' => 'ListItem', 'position' => $pos++, 'name' => get_the_title( $aid ), 'item' => get_permalink( $aid ) );
				}
				$crumbs[]           = array( '@type' => 'ListItem', 'position' => $pos, 'name' => get_the_title(), 'item' => $url );
				$page['breadcrumb'] = array( '@type' => 'BreadcrumbList', 'itemListElement' => $crumbs );
			}
			if ( 'mein-konzept' === $slug ) {
				$items = array();
				foreach ( nrk_faq_data() as $qa ) {
					$items[] = array(
						'@type'          => 'Question',
						'name'           => $qa['q'],
						'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $qa['a'] ),
					);
				}
				$page['mainEntity'] = $items;
			}
			$graph[] = $page;
		}

		$course = function ( $name, $desc, $url, $extra = array() ) use ( $org, $pers ) {
			return array_merge(
				array(
					'@type'       => 'Course',
					'name'        => $name,
					'description' => $desc,
					'url'         => $url,
					'inLanguage'  => 'de-DE',
					'provider'    => array( '@id' => $org ),
					'instructor'  => array( '@id' => $pers ),
				),
				$extra
			);
		};
		$hub = home_url( '/fuer-trainer/' );

		if ( 'trainerausbildung' === $slug ) {
			$graph[] = $course(
				'Trainerausbildung Sitzschulung mit Neuroathletik',
				'Ausbildung für Reitlehrer und Trainer: Sitzprobleme an der Ursache lösen. 4 Webinarabende, 2 Gastabende mit externen Dozenten, Praxiswochenenden mit Reitsimulator Joker, praktische Lehrprobe und Zertifikat. Maximal 6 Teilnehmer, 2 Ausbilder.',
				get_permalink(),
				array(
					'hasCourseInstance' => array(
						'@type'      => 'CourseInstance',
						'courseMode' => 'Blended',
						'startDate'  => '2027-01-13',
						'endDate'    => '2027-03-14',
						'instructor' => array( array( '@id' => $pers ), array( '@type' => 'Person', 'name' => 'Sven Richau' ) ),
					),
				)
			);
		}

		if ( 'fuer-trainer' === $slug ) {
			$list = array(
				$course( 'Neuroathletik im Kinderreitunterricht', 'Fortbildung für Reitlehrer: Wie Kinder über Augen, Gleichgewicht und Spiel sicherer und feiner reiten lernen. Maximal 8 Teilnehmer, 2 Ausbilder. Jährlich im Frühjahr.', $hub ),
				$course( 'Sitzschulung mit Neuroathletik', 'Trainerausbildung mit Zertifikat. Maximal 6 Teilnehmer, 2 Ausbilder. Jährlich im Frühjahr.', home_url( '/trainerausbildung/' ) ),
				$course( 'Sitzschulungstools korrekt eingesetzt', 'Fortbildung: Hilfsmittel der Sitzschulung gezielt und fachlich sauber einsetzen. Im Herbst.', $hub ),
				$course( 'Masterclass Sitzschulung mit Neuroathletik', 'Vertiefung für Trainer, die bereits mit Sitzschulung und Neuroathletik arbeiten. Im Herbst.', $hub ),
			);
			$items = array();
			foreach ( $list as $i => $c ) {
				$items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'item' => $c );
			}
			$graph[] = array( '@type' => 'ItemList', 'name' => 'Fortbildungen für Reitlehrer und Trainer', 'itemListElement' => $items );
		}

		if ( in_array( $slug, array( 'angebote', 'reitsimulator-joker', 'neuro-sitzschulung', 'kurs-in-deinem-stall' ), true ) ) {
			$offer    = function ( $price, $desc ) {
				return array( '@type' => 'Offer', 'price' => $price, 'priceCurrency' => 'EUR', 'description' => $desc );
			};
			$services = array(
				'neuro-sitzschulung'   => array( 'Neuro-Sitzschulung', 'Sitzschulung mit Neuroathletik: Sitzanalyse und gezieltes Training für Augen, Gleichgewicht und Körpergefühl. 2 Trainer für 2 Reiter pro Stunde, im Kurs auf der Reitanlage.', array( $offer( '70', 'Im Kurs, pro Reiter, 60 Minuten' ), $offer( '80', 'Einzelstunde an Kurstagen, 45 Minuten, inklusive Dressurarbeit' ) ) ),
				'reitsimulator-joker'  => array( 'Reitsimulator Joker', 'Sitzkorrektur mit Neuroathletik am Reitsimulator Joker. Am Firmensitz bei Hann. Münden, im Kurs oder als Event im Stall. Ab 10 Jahren, auch ohne eigenes Pferd.', array( $offer( '55', '30 Minuten' ) ) ),
				'kurs-in-deinem-stall' => array( 'Reitkurs im eigenen Stall', 'Neuro-Sitzschulung und Reitsimulator Joker direkt auf der Reitanlage der Kunden, mit 2 Trainern. Ab 6 Reitern, bis 100 km Anfahrt kostenlos, in ganz Deutschland, auf Anfrage in Österreich, der Schweiz, den Niederlanden, Belgien, Luxemburg und Dänemark.', array( $offer( '70', 'Neuro-Sitzschulung pro Reiter, 60 Minuten' ), $offer( '45', 'Workshop am Vorabend pro Person, ab 10 Teilnehmern' ) ) ),
				'online-reiten'        => array( 'Online-Reiten', 'Reitunterricht live per Video, Anweisungen über Kopfhörer.', array( $offer( '35', 'Bis zu 30 Minuten' ) ) ),
			);
			if ( 'angebote' !== $slug ) {
				$services = array_intersect_key( $services, array( $slug => 1 ) );
			}
			foreach ( $services as $s ) {
				$graph[] = array( '@type' => 'Service', 'name' => $s[0], 'description' => $s[1], 'provider' => array( '@id' => $org ), 'areaServed' => array( 'DE', 'AT', 'CH', 'NL', 'BE', 'LU', 'DK' ), 'offers' => $s[2] );
			}
		}

		if ( 'online-reiten' === $slug ) {
			$graph[] = array(
				'@type'       => 'Service',
				'name'        => 'Online-Reiten',
				'serviceType' => 'Online-Reitunterricht',
				'description' => 'Reitunterricht live per Video: Peggy Richau sieht den Reiter in Echtzeit und gibt Anweisungen über Kopfhörer. Für alle Reitweisen und jeden Ausbildungsstand, mit Pivo oder per WhatsApp-Videoanruf.',
				'provider'    => array( '@id' => $org ),
				'areaServed'  => array( 'DE', 'AT', 'CH' ),
				'offers'      => array( '@type' => 'Offer', 'price' => '35', 'priceCurrency' => 'EUR', 'description' => 'Pro Einheit, bis zu 30 Minuten' ),
			);
		}

		if ( is_singular( 'post' ) ) {
			$post    = get_queried_object();
			$graph[] = array(
				'@type'         => 'BlogPosting',
				'headline'      => get_the_title( $post ),
				'datePublished' => get_the_date( 'c', $post ),
				'dateModified'  => get_the_modified_date( 'c', $post ),
				'author'        => array( '@id' => $pers ),
				'publisher'     => array( '@id' => $org ),
				'image'         => nrk_og_image(),
				'mainEntityOfPage' => get_permalink( $post ),
				'inLanguage'    => 'de-DE',
			);
		}

		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	},
	3
);

/* ==================================================================
 * 4. KI-Suchmaschinen: robots.txt und llms.txt
 * ================================================================== */
add_filter(
	'robots_txt',
	function ( $output, $public ) {
		if ( ! $public ) {
			return $output; // Während des Aufbaus bleibt alles gesperrt.
		}
		$bots = array( 'Googlebot', 'Bingbot', 'GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot', 'Perplexity-User', 'Google-Extended', 'Applebot', 'Applebot-Extended', 'DuckAssistBot', 'meta-externalagent' );
		$add  = "\n# KI-Suchmaschinen und Assistenten ausdrücklich erlaubt\n";
		foreach ( $bots as $bot ) {
			$add .= "User-agent: {$bot}\nAllow: /\nDisallow: /wp-admin/\n\n";
		}
		$add .= 'LLMs: ' . home_url( '/llms.txt' ) . "\n";
		return $output . $add;
	},
	20,
	2
);

function nrk_llms_txt() {
	$h = untrailingslashit( home_url() );
	$l = function ( $path, $title, $text ) use ( $h ) {
		return "- [{$title}]({$h}{$path}): {$text}\n";
	};
	$t  = "# Neuro Reitkonzept by Peggy Richau\n\n";
	$t .= "> Neuro Training für Reiter: Peggy Richau verbindet klassische Sitzschulung mit Neuroathletik. Ziel: mehr Balance im Sattel, feinere Hilfen und ein sicheres Gefühl, weil Augen, Gleichgewicht und Körpergefühl gezielt trainiert werden. Angebote für Reiter (Neuro-Sitzschulung, Reitsimulator Joker, Kurse, Workshops, Online-Reiten) und für Reitlehrer und Trainer (Fortbildungen, Mentoring, Trainerausbildung). Sitz in Hann. Münden (Niedersachsen), Kurse in ganz Deutschland, auf Anfrage in Österreich, der Schweiz, den Niederlanden, Belgien, Luxemburg und Dänemark, sowie online.\n\n";
	$t .= "## Fakten\n\n";
	$t .= "- Inhaberin: Peggy Richau, über 30 Jahre Erfahrung im Reitunterricht, Trainer A Leistungssport, DOSB-Ausbilderzertifikat, Trainermentorin im PSV Hannover, Neuroathletiktrainerin, Functional Neurology Coach, Fachkraft für Stressmanagement (IHK)\n";
	$t .= "- Co-Trainer bei allen Kursen, Fortbildungen und der Ausbildung: Sven Richau (Neuroathletiktrainer, Neuro-Gruppentrainer, Rückenschullehrer, Neuro Rider Trainer). In Kursen reiten 2 Reiter pro Stunde, jeder mit eigenem Trainer\n";
	$t .= "- Kurse im eigenen Stall: ab 6 Reitern, bis 100 km Anfahrt kostenlos, darüber 0,40 Euro pro km; Reitsimulator Joker immer dabei\n";
	$t .= "- Firmensitz mit Reitsimulator Joker: Zum Schorfhagen 36, Mielenhausen, 34346 Hann. Münden\n";
	$t .= "- Bewertungen: 5,0 Sterne bei 55 Google-Bewertungen\n";
	$t .= "- Kontakt: Telefon und WhatsApp +49 176 97715792, E-Mail info@neuro-reitkonzept.de\n";
	$t .= "- Adresse: Zum Schorfhagen 36, 34346 Hann. Münden (Mielenhausen), Deutschland\n";
	$t .= "- Sprache: Deutsch\n\n";
	$t .= "## Für Reiter\n\n";
	$t .= $l( '/mein-konzept/', 'Mein Konzept', 'Wie Neuro Training für Reiter funktioniert, 6 Schritte, häufige Fragen' );
	$t .= $l( '/angebote/', 'Angebote für Reiter', 'Neuro-Sitzschulung, Reitsimulator Joker, Kurse im eigenen Stall, Workshops, Online-Reiten' );
	$t .= $l( '/neuro-sitzschulung/', 'Neuro-Sitzschulung', 'Sitzschulung mit Neuroathletik: Anamnese, Sitzanalyse, Übungen für Augen, Gleichgewicht und Körpergefühl, Übungen für zu Hause; 70 Euro pro Reiter für 60 Minuten im Kurs, Einzelstunde an Kurstagen 80 Euro für 45 Minuten' );
	$t .= $l( '/kurs-in-deinem-stall/', 'Kurs in deinem Stall', 'Reitkurs auf der eigenen Anlage buchen: Ablauf, Tagesplan, Voraussetzungen, Preise, Workshop am Vorabend, Anfrageformular' );
	$t .= $l( '/online-reiten/', 'Online-Reiten', 'Reitunterricht live per Video mit Anweisungen über Kopfhörer, bis 30 Minuten für 35 Euro, alle Reitweisen, Pivo-Leihe gegen 50 Euro Kaution' );
	$t .= $l( '/quiz/', 'Neuro-Typ-Quiz', 'Kostenloses Quiz mit 12 Fragen: visueller, vestibulärer, propriozeptiver oder Atmungs-Typ' );
	$t .= $l( '/infotelefonat/', 'Kostenloses Infotelefonat', 'Unverbindliche Beratung per Telefon' );
	$t .= $l( '/reitsimulator-joker/', 'Reitsimulator Joker', 'Sitzkorrektur mit Neuroathletik am Simulator, 30 Minuten für 55 Euro, am Firmensitz, im Kurs oder als Event im Stall, ab 10 Jahren' );
	$t .= "\n## Für Reitlehrer und Trainer\n\n";
	$t .= $l( '/fuer-trainer/', 'Fortbildungen für Trainer', 'Neuroathletik im Kinderreitunterricht (Frühjahr, max. 8), Sitzschulung mit Neuroathletik (Frühjahr, max. 6), Sitzschulungstools korrekt eingesetzt (Herbst), Masterclass (Herbst), Mentoring mit Lerneinheiten je nach Verband' );
	$t .= $l( '/trainerausbildung/', 'Trainerausbildung Sitzschulung mit Neuroathletik', '4 Webinare, 2 Gastabende, Praxiswochenenden mit Joker, Zertifikat; Frühjahr 2027 ausgebucht, Warteliste offen' );
	$t .= $l( '/trainerausbildung/zertifizierte-trainer/', 'Zertifizierte Trainer', 'Im Neuro Reitkonzept ausgebildete Trainer für Sitzschulung mit Neuroathletik' );
	$t .= "\n## Über und Kontakt\n\n";
	$t .= $l( '/ueber-mich/', 'Über Peggy Richau', 'Werdegang, Qualifikationen, Kundenstimmen' );
	$t .= $l( '/kontakt/', 'Kontakt', 'Telefon, WhatsApp, E-Mail, Firmensitz mit Karte' );
	$t .= $l( '/blog/', 'Blog', 'Artikel zu Neuroathletik, Sitz, Kursen im eigenen Stall, Schlaf und Stress im Reitsport' );
	$t .= "\n## Optional\n\n";
	$t .= $l( '/gallery/', 'Galerie', 'Fotos aus Training und Workshops' );
	$t .= $l( '/impressum/', 'Impressum', 'Anbieterkennzeichnung' );
	$t .= $l( '/agb/', 'AGB', 'Buchung, Bezahlung, Absage, Widerrufsbelehrung' );
	return $t;
}

add_action(
	'init',
	function () {
		$path = isset( $_SERVER['REQUEST_URI'] ) ? strtok( wp_unslash( $_SERVER['REQUEST_URI'] ), '?' ) : '';
		if ( '/llms.txt' === $path ) {
			if ( '0' === (string) get_option( 'blog_public' ) ) {
				status_header( 404 );
				exit;
			}
			header( 'Content-Type: text/plain; charset=utf-8' );
			echo nrk_llms_txt(); // phpcs:ignore
			exit;
		}
	},
	1
);

/* ==================================================================
 * 5. Saubere Überschriften: versteckten Seitentitel entfernen
 *    (jede Seite hat schon eine eigene H1)
 * ================================================================== */
add_filter(
	'render_block_core/post-title',
	function ( $html ) {
		return is_page() ? '' : $html;
	}
);

/* ==================================================================
 * 6. Ladezeit: passende Bildgrößen (srcset), Video-Vorschaubild verkleinern
 * ================================================================== */
function nrk_attachment_id_from_url( $url ) {
	static $cache = array();
	$url = preg_replace( '/-\d+x\d+(?=\.[a-z]+$)/i', '', $url );
	if ( ! isset( $cache[ $url ] ) ) {
		$cache[ $url ] = (int) attachment_url_to_postid( $url );
	}
	return $cache[ $url ];
}

function nrk_add_image_ids( $html ) {
	if ( false === strpos( $html, '/wp-content/uploads/' ) ) {
		return $html;
	}
	return preg_replace_callback(
		'#<img\b([^>]*?)\bsrc="([^"]+/wp-content/uploads/[^"]+)"([^>]*)>#i',
		function ( $m ) {
			$tag = $m[0];
			if ( preg_match( '/wp-image-\d+/', $tag ) ) {
				return $tag;
			}
			$id = nrk_attachment_id_from_url( $m[2] );
			if ( ! $id ) {
				return $tag;
			}
			if ( preg_match( '/\bclass="([^"]*)"/', $tag ) ) {
				return preg_replace( '/\bclass="([^"]*)"/', 'class="$1 wp-image-' . $id . '"', $tag, 1 );
			}
			return str_replace( '<img', '<img class="wp-image-' . $id . '"', $tag );
		},
		$html
	);
}
add_filter( 'render_block_core/image', 'nrk_add_image_ids' );
add_filter( 'render_block_core/html', 'nrk_add_image_ids' );

add_filter(
	'render_block_core/video',
	function ( $html ) {
		return preg_replace_callback(
			'#poster="([^"]+/wp-content/uploads/[^"]+)"#i',
			function ( $m ) {
				$id = nrk_attachment_id_from_url( $m[1] );
				if ( $id ) {
					$img = wp_get_attachment_image_src( $id, 'large' );
					if ( $img ) {
						return 'poster="' . esc_url( $img[0] ) . '"';
					}
				}
				return $m[0];
			},
			$html
		);
	}
);

/* Galerie-Bilder: sprechende Alternativtexte aus dem Dateinamen */
add_filter(
	'render_block_core/html',
	function ( $html ) {
		if ( false === strpos( $html, 'nrk-gallery' ) ) {
			return $html;
		}
		return preg_replace_callback(
			'#<img([^>]*?)src="([^"]+)"([^>]*?)alt="Neuro Reitkonzept Training"#i',
			function ( $m ) {
				$name = pathinfo( wp_parse_url( $m[2], PHP_URL_PATH ), PATHINFO_FILENAME );
				$name = strtolower( preg_replace( '/-\d+x\d+$/', '', $name ) );
				$map  = array(
					'neuroathletik-atmung-uebung-reiterin-coaching'           => 'Atemübung im Neuroathletik-Coaching mit einer Reiterin',
					'neuroathletik-augentraining-reiter-fixationsuebung'      => 'Augentraining für Reiter: Fixationsübung im Sattel',
					'neuroathletik-kurs-gruppenfoto-reiter-outdoor'           => 'Gruppenfoto eines Neuroathletik-Kurses für Reiter',
					'neuroathletik-reittraining-reithalle-stangenarbeit-kegel' => 'Reittraining mit Stangenarbeit und Kegeln in der Reithalle',
					'neuroathletik-visuelles-training-farbbrille-reitunterricht' => 'Visuelles Training mit Farbbrille im Reitunterricht',
					'neuroathletik-workshop-reithalle-bodenarbeit-gruppe'     => 'Neuroathletik-Workshop für Reiter in der Reithalle',
					'peggy-richau-sitzkorrektur-reiter-neuroathletik'         => 'Peggy Richau bei der Sitzkorrektur mit Neuroathletik',
					'joker-bild'                                              => 'Reitsimulator Joker für die Sitzschulung',
					'peggy'                                                   => 'Peggy Richau bei der Sitzschulung',
				);
				$alt  = isset( $map[ $name ] ) ? $map[ $name ] : 'Peggy Richau beim Neuro Training mit Reiterin und Pferd';
				return '<img' . $m[1] . 'src="' . $m[2] . '"' . $m[3] . 'alt="' . esc_attr( $alt ) . '"';
			},
			$html
		);
	},
	5
);

/* ==================================================================
 * 7. Datenschutz und Sicherheit
 * ================================================================== */
// Keine Verbindung zu wordpress.org für Emojis.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
add_filter( 'emoji_svg_url', '__return_false' );

// XML-RPC aus (beliebtes Angriffsziel).
add_filter( 'xmlrpc_enabled', '__return_false' );

// Benutzernamen nicht verraten: Autorenseiten umleiten, Benutzerliste der API sperren.
add_action(
	'template_redirect',
	function () {
		if ( isset( $_GET['author'] ) || is_author() ) { // phpcs:ignore
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	},
	1
);
add_filter(
	'rest_endpoints',
	function ( $endpoints ) {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}
);
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		// Keine Sitemaps für Autoren und Kategorien (dünne Seiten ohne eigenen Inhalt).
		return in_array( $name, array( 'users', 'taxonomies' ), true ) ? false : $provider;
	},
	10,
	2
);

// Warteliste ist für Google gesperrt, also auch nicht in die Sitemap.
add_filter(
	'wp_sitemaps_posts_query_args',
	function ( $args, $post_type ) {
		if ( 'page' === $post_type ) {
			$p = get_page_by_path( 'warteliste' );
			if ( $p ) {
				$args['post__not_in'] = array_merge( isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array(), array( $p->ID ) );
			}
		}
		return $args;
	},
	10,
	2
);

// Formular: "Bitte auswählen" ohne lange Striche.
add_filter(
	'wpcf7_form_elements',
	function ( $html ) {
		return preg_replace( '/(?:&#8212;|&#8211;|&mdash;|&ndash;|—|–|-{1,2})\s*Bitte auswählen\s*(?:&#8212;|&#8211;|&mdash;|&ndash;|—|–|-{1,2})/u', 'Bitte auswählen', $html );
	}
);

/* ==================================================================
 * 8. Deutsches Datum und Zeitzone (einmalig)
 * ================================================================== */
add_action(
	'admin_init',
	function () {
		if ( get_option( 'nrk_locale_v1' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		update_option( 'date_format', 'j. F Y' );
		update_option( 'time_format', 'H:i' );
		update_option( 'timezone_string', 'Europe/Berlin' );
		update_option( 'start_of_week', 1 );
		update_option( 'nrk_locale_v1', 1 );
	}
);
