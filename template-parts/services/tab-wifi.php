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

$qrcdr_activesection = '.qrcdr-wifi' == $getsection ? ' show active' : '';
?>
<div data-qrcdr-section="wifi" class="qrcdr-wifi tab-pane fade<?php echo esc_attr( $qrcdr_activesection ); ?>" id="qrcdr-wifi-<?php echo esc_attr( $form_id ); ?>">
	<h4><?php esc_html_e( 'WI-FI', 'qrcdr' ); ?></h4>
	<div class="row">
		<div class="col-md-4 form-group">
			<label><?php esc_html_e( 'Network name', 'qrcdr' ); ?></label>
			<input type="text" name="ssid" placeholder="SSID" class="form-control" required="required">
		</div>
		<div class="col-md-4 form-group">
			<label><?php esc_html_e( 'Network type', 'qrcdr' ); ?></label>
			<select class="form-select" name="networktype">
			  <option value="WEP">WEP</option>
			  <option value="WPA">WPA/WPA2</option>
			  <option value=""><?php esc_html_e( 'No encryption', 'qrcdr' ); ?></option>
			</select>
		</div>
		<div class="col-md-4 form-group">
			<label><?php esc_html_e( 'Password', 'qrcdr' ); ?></label>
			<input type="text" name="wifipass" class="form-control">
		</div>
	</div>

	<div class="row">
		<div class="col-12 form-group">
			<div class="form-check">
				<input type="checkbox" class="form-check-input" id="wifihidden-<?php echo esc_attr( $form_id ); ?>" name="wifihidden">
				<label class="form-check-label" for="wifihidden-<?php echo esc_attr( $form_id ); ?>"><?php esc_html_e( 'Hidden', 'qrcdr' ); ?></label>
			</div>
		</div>
	</div>
</div>