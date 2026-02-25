<?php
/**
 * Plugin Name: QRcdr
 * Plugin URI: https://qrcdr.pro
 * Description: Frontend QR code generator for visitors. Create custom static & dynamic codes with logos and SVG/PDF downloads. Gutenberg block & Shortcode included.
 * Author: Nicola Franchini
 * Text Domain: qrcdr
 * Domain Path: /languages
 * Version: 1.0.7
 * Author URI: https://veno.es
 * License:       GPLv2 or later
 * License URI:   https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @package QrCdr
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QRCDR_VERSION', '1.0.7' );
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
