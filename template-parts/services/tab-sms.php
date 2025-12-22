<?php
/**
 * SMS tab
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

$qrcdr_activesection = '.qrcdr-sms' == $getsection ? ' show active' : '';
$qrcdr_allowed_option_tags = array(
	'option' => array(
		'value'    => array(),
		'selected' => array(),
	),
);
?>
<div data-qrcdr-section="sms" class="qrcdr-sms tab-pane fade<?php echo esc_attr( $qrcdr_activesection ); ?>" id="qrcdr-sms-<?php echo esc_attr( $form_id ); ?>">
	<h4><?php esc_html_e( 'SMS', 'qrcdr' ); ?></h4>
	<div class="row">
		<div class="col-md-4 form-group">
			<label><?php esc_html_e( 'Country code', 'qrcdr' ); ?></label>
			<select class="form-select" name="countrycodesms">
				<?php echo wp_kses( qrcdr_plugin()->country_code_options(), $qrcdr_allowed_option_tags ); ?>
			</select>
		</div>
		<div class="col-md-8 form-group">
			<label><?php esc_html_e( 'Phone number', 'qrcdr' ); ?></label>
			<input type="number" name="sms" placeholder="" class="form-control" required="required">
		</div>
		<div class="col-12 form-group">
			<label><?php esc_html_e( 'Message', 'qrcdr' ); ?></label>
			<textarea rows="3" name="bodysms" class="form-control mb-2" maxlength="160"></textarea>
		</div>
	</div>
</div>