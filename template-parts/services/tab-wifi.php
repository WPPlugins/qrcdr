<?php
/**
 * Wifi tab
 *
 * @since  1.0.0
 *
 * @category  WordPress_Plugin
 * @package   QrCdr
 * @author    Nicola Franchini
 * @link      http://veno.es
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div data-qrcdr-section="wifi" class="qrcdr-wifi tab-pane fade<?php echo esc_attr( $qrcdr_activesection ); ?>" id="qrcdr-wifi-<?php echo esc_attr( $form_id ); ?>" aria-labelledby="qrcdr-tab-wifi-<?php echo esc_attr( $form_id ); ?>">
	<h2 class="qrcdr-tab-title"><?php echo isset( $current_tab['label'] ) ? esc_html( $current_tab['label'] ) : ''; ?></h2>
	<div class="row">
		<div class="col-md-4 form-group">
			<?php qrcdr_renderer()->the_input( $current_tab['inputs']['ssid'] ); ?>
		</div>
		<div class="col-md-4 form-group">
			<?php qrcdr_renderer()->the_input( $current_tab['inputs']['networktype'] ); ?>
		</div>
		<div class="col-md-4 form-group">
			<?php qrcdr_renderer()->the_input( $current_tab['inputs']['wifipass'] ); ?>
		</div>
	</div>

	<div class="row">
		<div class="col-12 form-group">
			<?php qrcdr_renderer()->the_input( $current_tab['inputs']['wifihidden'] ); ?>
		</div>
	</div>
</div>
