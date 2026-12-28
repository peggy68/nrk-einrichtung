<?php
/**
 * Selbst-Aktualisierung: neue Versionen kommen von GitHub (peggy68/nrk-einrichtung),
 * wie bei Plugins aus dem WordPress-Verzeichnis. Automatische Updates sind eingeschaltet.
 */
defined( 'ABSPATH' ) || exit;

define( 'NRK_UPDATE_BASE', 'https://raw.githubusercontent.com/peggy68/nrk-einrichtung/main/' );

function nrk_update_info( $force = false ) {
	$info = $force ? false : get_site_transient( 'nrk_update_info' );
	if ( false === $info ) {
		$res  = wp_remote_get( NRK_UPDATE_BASE . 'update.json', array( 'timeout' => 8 ) );
		$info = array();
		if ( ! is_wp_error( $res ) && 200 === wp_remote_retrieve_response_code( $res ) ) {
			$data = json_decode( wp_remote_retrieve_body( $res ), true );
			// Nur Pakete aus genau diesem Repository annehmen.
			if ( is_array( $data ) && ! empty( $data['version'] ) && ! empty( $data['package'] ) && 0 === strpos( $data['package'], NRK_UPDATE_BASE ) ) {
				$info = $data;
			}
		}
		set_site_transient( 'nrk_update_info', $info, 6 * HOUR_IN_SECONDS );
	}
	return $info;
}

function nrk_plugin_basename() {
	return plugin_basename( dirname( __DIR__ ) . '/nrk-einrichtung.php' );
}

add_filter(
	'pre_set_site_transient_update_plugins',
	function ( $transient ) {
		if ( ! is_object( $transient ) ) {
			return $transient;
		}
		$info = nrk_update_info();
		$file = nrk_plugin_basename();
		$item = (object) array(
			'id'          => 'github.com/peggy68/nrk-einrichtung',
			'slug'        => 'nrk-einrichtung',
			'plugin'      => $file,
			'new_version' => ! empty( $info['version'] ) ? $info['version'] : NRK_VERSION,
			'url'         => 'https://neuro-reitkonzept.de/',
			'package'     => ! empty( $info['package'] ) ? $info['package'] : '',
			'requires'    => '6.5',
			'requires_php'=> '7.4',
		);
		if ( ! empty( $info['version'] ) && version_compare( $info['version'], NRK_VERSION, '>' ) ) {
			$transient->response[ $file ] = $item;
		} else {
			$transient->no_update[ $file ] = $item;
		}
		return $transient;
	}
);

// Infofenster "Details ansehen".
add_filter(
	'plugins_api',
	function ( $res, $action, $args ) {
		if ( 'plugin_information' !== $action || empty( $args->slug ) || 'nrk-einrichtung' !== $args->slug ) {
			return $res;
		}
		$info = nrk_update_info();
		return (object) array(
			'name'          => 'Neuro Reitkonzept Einrichtung',
			'slug'          => 'nrk-einrichtung',
			'version'       => ! empty( $info['version'] ) ? $info['version'] : NRK_VERSION,
			'author'        => 'Peggy Richau',
			'requires'      => '6.5',
			'download_link' => ! empty( $info['package'] ) ? $info['package'] : '',
			'sections'      => array( 'changelog' => ! empty( $info['changelog'] ) ? wp_kses_post( $info['changelog'] ) : 'Verbesserungen für neuro-reitkonzept.de.' ),
		);
	},
	10,
	3
);

// Automatische Updates für dieses Plugin immer an.
add_filter(
	'auto_update_plugin',
	function ( $update, $item ) {
		return ( isset( $item->slug ) && 'nrk-einrichtung' === $item->slug ) ? true : $update;
	},
	10,
	2
);

// Nach einem Update sofort frisch nachsehen lassen.
add_action(
	'upgrader_process_complete',
	function () {
		delete_site_transient( 'nrk_update_info' );
	}
);

add_filter(
	'nrk_checklist_items',
	function ( $items ) {
		$info    = nrk_update_info();
		$items[] = array( ! empty( $info['version'] ), 'Selbst-Aktualisierung verbunden (GitHub)' );
		return $items;
	}
);
