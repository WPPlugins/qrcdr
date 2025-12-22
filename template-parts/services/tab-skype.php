<?php
/**
 * Skype tab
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

$qrcdr_activesection = '.qrcdr-skype' == $getsection ? ' show active' : '';
	?>
<div data-qrcdr-section="skype" class="qrcdr-skype tab-pane fade<?php echo esc_attr( $qrcdr_activesection ); ?>" id="qrcdr-skype-<?php echo esc_attr( $form_id ); ?>">
	<h4>Skype</h4>

	<div class="form-group">
		<div class="form-check form-check-inline">
			<input type="radio" id="skypeType1-<?php echo esc_attr( $form_id ); ?>" name="skypeType" class="form-check-input" value="chat" checked>
			<label class="form-check-label" for="skypeType1-<?php echo esc_attr( $form_id ); ?>"><?php esc_html_e( 'Chat', 'qrcdr' ); ?></label>
		</div>
		<div class="form-check form-check-inline">
			<input type="radio" id="skypeType2-<?php echo esc_attr( $form_id ); ?>" name="skypeType" class="form-check-input" value="call">
			<label class="form-check-label" for="skypeType2-<?php echo esc_attr( $form_id ); ?>"><?php esc_html_e( 'Call', 'qrcdr' ); ?></label>
		</div>
	</div>
	<div class="form-group">
		<label for="skype-<?php echo esc_attr( $form_id ); ?>"><?php esc_html_e( 'Username', 'qrcdr' ); ?></label>
		<input type="text" name="skype" id="skype-<?php echo esc_attr( $form_id ); ?>" class="form-control" required="required" />
	</div>
</div>
