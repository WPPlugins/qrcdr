<?php
/**
 * Text tab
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

$qrcdr_activesection = '.qrcdr-text' == $getsection ? ' show active' : '';
?>
<div data-qrcdr-section="text" class="qrcdr-text tab-pane fade<?php echo esc_attr( $qrcdr_activesection ); ?>" id="qrcdr-text-<?php echo esc_attr( $form_id ); ?>">
	<h4><?php esc_html_e( 'Text', 'qrcdr' ); ?></h4>
	<div class="row">
		<div class="col-12 form-group">
			<label><?php esc_html_e( 'Message', 'qrcdr' ); ?></label>
			<textarea rows="3" name="data" class="form-control mb-2" required="required" maxlength="1000"></textarea>
		</div>
	</div>
</div>