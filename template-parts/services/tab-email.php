<?php
/**
 * Email tab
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

$qrcdr_activesection = '.qrcdr-email' == $getsection ? ' show active' : '';
?>
<div data-qrcdr-section="email" class="qrcdr-email tab-pane fade<?php echo esc_attr( $qrcdr_activesection ); ?>" id="qrcdr-email-<?php echo esc_attr( $form_id ); ?>">
	<h4><?php esc_html_e( 'E-mail', 'qrcdr' ); ?></h4>
	<div class="row">
		<div class="col-md-6 form-group">
			<label><?php esc_html_e( 'Send to', 'qrcdr' ); ?></label>
			<input type="email" name="mailto" placeholder="E-Mail" class="form-control" required="required">
		</div>
		<div class="col-md-6 form-group">
			<label><?php esc_html_e( 'Subject', 'qrcdr' ); ?></label>
			<input type="text" name="subject" class="form-control" required="required">
		</div>
		<div class="col-12 form-group">
			<label><?php esc_html_e( 'Text', 'qrcdr' ); ?></label>
			<textarea name="body" class="form-control mb-2" required="required" maxlength="1000"></textarea>
		</div>
	</div>
</div>
