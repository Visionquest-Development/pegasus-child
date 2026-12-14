<?php
/**
 * Toast menu JSON export.
 *
 * SHARED FILE: this file is shared across the ULG site branches in the
 * pegasus-child repo and must be kept byte-for-byte identical on every one
 * of them. Do not put site-specific code here; each site registers its own
 * slug and menu callbacks from functions.php through the
 * "vqdev_toast_json_export_config" filter.
 *
 * Adds a "Download Menu JSON" item to the admin bar (next to the
 * vqdev-toast plugin's "Refresh Toast Menu" button) for users who can see
 * that button. Clicking it downloads the menu data the theme builds from
 * Toast (the normalized tabs/sections/items structure the menu page
 * renders, after the visibility filter), not the raw Toast API response.
 *
 * Site config (returned by the filter):
 *
 *     array(
 *         'site'  => 'saltcellar',          // used in the download filename
 *         'menus' => array(
 *             'menu' => 'callback_returning_menu_data', // slug => callable
 *         ),
 *     )
 *
 * Each callable must return the theme's menu array
 * ( restaurant_name, updated, tabs ), or null/false on failure.
 *
 * Output:
 * - One registered menu: the menu array itself, the same shape as the old
 *   static data/menu.json files. Filename <site>-<slug>-menu-YYYY-MM-DD.json.
 * - Several registered menus: one file with every menu keyed by slug,
 *   { "menus": { "<slug>": { ... }, ... } }.
 *   Filename <site>-all-menu-YYYY-MM-DD.json.
 *
 * The download is triggered by a nonce-protected query arg, the same way
 * the plugin's Refresh button works:
 *     ?vqdev_download_toast_menu=1&_wpnonce=...
 *
 * @package Pegasus_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'vqdev_toast_json_export_config' ) ) {

	/**
	 * Capability required to see and use the download.
	 *
	 * Matches the vqdev-toast plugin's "Refresh Toast Menu" button.
	 *
	 * @return string
	 */
	function vqdev_toast_json_export_capability() {
		return apply_filters( 'vqdev_toast_json_export_capability', 'edit_pages' );
	}

	/**
	 * Site config, normalized.
	 *
	 * @return array{site:string,menus:array<string,callable>}
	 */
	function vqdev_toast_json_export_config() {
		$config = apply_filters( 'vqdev_toast_json_export_config', array() );
		$config = is_array( $config ) ? $config : array();

		$site  = isset( $config['site'] ) ? sanitize_title( $config['site'] ) : '';
		$menus = array();

		if ( ! empty( $config['menus'] ) && is_array( $config['menus'] ) ) {
			foreach ( $config['menus'] as $slug => $callback ) {
				if ( is_callable( $callback ) ) {
					$menus[ sanitize_title( $slug ) ] = $callback;
				}
			}
		}

		return array(
			'site'  => $site ? $site : 'menu',
			'menus' => $menus,
		);
	}

	/**
	 * Add the "Download Menu JSON" item to the admin bar.
	 *
	 * Priority 101 puts it right after the plugin's Refresh button (100).
	 *
	 * @param WP_Admin_Bar $wp_admin_bar Admin bar instance.
	 */
	function vqdev_toast_json_export_admin_bar( $wp_admin_bar ) {
		if ( ! current_user_can( vqdev_toast_json_export_capability() ) ) {
			return;
		}

		$config = vqdev_toast_json_export_config();
		if ( empty( $config['menus'] ) ) {
			return;
		}

		$url = wp_nonce_url(
			add_query_arg( 'vqdev_download_toast_menu', '1' ),
			'vqdev_download_toast_menu'
		);

		$wp_admin_bar->add_node( array(
			'id'    => 'vqdev-download-toast-menu-json',
			'title' => esc_html__( 'Download Menu JSON', 'pegasus' ),
			'href'  => esc_url( $url ),
			'meta'  => array( 'title' => esc_attr__( 'Download the current Toast menu data as a JSON file.', 'pegasus' ) ),
		) );
	}
	add_action( 'admin_bar_menu', 'vqdev_toast_json_export_admin_bar', 101 );

	/**
	 * Build the export payload from the registered menu callbacks.
	 *
	 * @return array{payload:mixed,slug:string}|WP_Error
	 */
	function vqdev_toast_json_export_build() {
		$config = vqdev_toast_json_export_config();

		if ( empty( $config['menus'] ) ) {
			return new WP_Error( 'vqdev_toast_json_no_menus', 'No Toast menus are registered for export.', array( 'status' => 404 ) );
		}

		$menus = array();
		foreach ( $config['menus'] as $slug => $callback ) {
			$data = call_user_func( $callback );
			if ( ! is_array( $data ) || empty( $data['tabs'] ) ) {
				return new WP_Error( 'vqdev_toast_json_unavailable', 'Menu data is currently unavailable.', array( 'status' => 503 ) );
			}
			$menus[ $slug ] = $data;
		}

		if ( 1 === count( $menus ) ) {
			$slugs = array_keys( $menus );
			return array(
				'payload' => reset( $menus ),
				'slug'    => $slugs[0],
			);
		}

		return array(
			'payload' => array( 'menus' => $menus ),
			'slug'    => 'all',
		);
	}

	/**
	 * Handle the download request.
	 */
	function vqdev_toast_json_export_handle() {
		if ( empty( $_GET['vqdev_download_toast_menu'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}

		if ( ! is_user_logged_in() || ! current_user_can( vqdev_toast_json_export_capability() ) ) {
			wp_die( esc_html__( 'You do not have permission to download the menu JSON.', 'pegasus' ), 403 );
		}

		check_admin_referer( 'vqdev_download_toast_menu' );

		$built = vqdev_toast_json_export_build();

		if ( is_wp_error( $built ) ) {
			$data   = $built->get_error_data();
			$status = is_array( $data ) && isset( $data['status'] ) ? (int) $data['status'] : 500;
			wp_die( esc_html( $built->get_error_message() ), esc_html__( 'Menu JSON export', 'pegasus' ), array( 'response' => $status ) );
		}

		$config   = vqdev_toast_json_export_config();
		// A single menu registered as "menu" gives <site>-menu-YYYY-MM-DD.json
		// rather than <site>-menu-menu-YYYY-MM-DD.json.
		$slug_part = ( 'menu' === $built['slug'] ) ? '' : $built['slug'] . '-';
		$filename  = sanitize_file_name( $config['site'] . '-' . $slug_part . 'menu-' . wp_date( 'Y-m-d' ) . '.json' );

		nocache_headers();
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
		header( 'X-Content-Type-Options: nosniff' );

		echo wp_json_encode( $built['payload'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		exit;
	}
	add_action( 'init', 'vqdev_toast_json_export_handle' );
}
