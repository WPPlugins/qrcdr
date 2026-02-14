<?php
/**
 * Plugin Name: QRcdr
 * Plugin URI: https://qrcdr.pro
 * Description: Professional frontend QR code generator for your visitors. Custom logos, colors, patterns, and SVG/PDF downloads. Dynamic QR codes in the PRO version.
 * Author: Nicola Franchini
 * Text Domain: qrcdr
 * Domain Path: /languages
 * Version: 1.0.6
 * Author URI: https://veno.es
 * License:       GPLv2 or later
 * License URI:   https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @package QrCdr
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QRCDR_VERSION', '1.0.6' );
define( 'QRCDR_PLUGIN_FILE', __FILE__ );

/**
 * Load plugin
 */
function qrcdr_load_plugin() {
	require_once __DIR__ . '/includes/class-qrcdrsettings.php';
	require_once __DIR__ . '/includes/class-qrcdr-plugin.php';

	QRcdrSettings::get_instance();
	QrCdr_Plugin::get_instance();
}

add_action( 'plugins_loaded', 'qrcdr_load_plugin' );
/**
 * Helper function
 *
 * @return QRcdrSettings object
 */
function qrcdr_settings() {
	return QRcdrSettings::get_instance();
}

/**
 * Helper function
 *
 * @return QrCdr_Plugin object
 */
function qrcdr_plugin() {
	return QrCdr_Plugin::get_instance();
}
