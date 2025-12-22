<?php
/**
 * Uninstall
 *
 * @package QRcdr
 */

// If uninstall.php is not called by WordPress, die.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	die;
}
delete_option( 'qrcdr_options' );
