<?php
/**
 * Tel tab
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
$qrcdr_activesection = '.qrcdr-tel' == $getsection ? ' show active' : '';
$qrcdr_allowed_option_tags = array(
	'option' => array(
		'value'    => array(),
		'selected' => array(), // È buona norma includerlo per i dropdown.
	),
);
?>
<div data-qrcdr-section="tel" class="qrcdr-tel tab-pane<?php echo esc_attr( $qrcdr_activesection ); ?>" id="qrcdr-tel-<?php echo esc_attr( $form_id ); ?>">
	<h4><?php esc_html_e( 'Phone', 'qrcdr' ); ?></h4>
	<div class="row">
		<div class="col-md-4">
		   <div class="form-group">
				<label><?php esc_html_e( 'Country code', 'qrcdr' ); ?></label>
				<select class="form-select" name="countrycodetel">
					<?php echo wp_kses( qrcdr_plugin()->country_code_options(), $qrcdr_allowed_option_tags ); ?>
				</select>
			</div>
		</div>
		<div class="col-md-8">
			<div class="form-group">
				<label><?php esc_html_e( 'Phone number', 'qrcdr' ); ?></label>
				<input type="number" name="tel" placeholder="" class="form-control" required="required">
			</div>
		</div>
	</div>
</div>