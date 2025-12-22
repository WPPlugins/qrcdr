<?php
/**
 * Link tab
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

$qrcdr_activesection = '.qrcdr-link' == $getsection ? ' show active' : '';
?>
<div data-qrcdr-section="link" class="tab-pane fade<?php echo esc_attr( $qrcdr_activesection ); ?>" id="qrcdr-link-<?php echo esc_attr( $form_id ); ?>" role="tabpanel">
	<h4><?php esc_html_e( 'Link', 'qrcdr' ); ?></h4>
	<div class="form-group">
		<label for="qrcdr-malink-<?php echo esc_attr( $form_id ); ?>">URL</label>
		<input type="text" name="link" id="qrcdr-malink-<?php echo esc_attr( $form_id ); ?>" class="form-control" placeholder="http://" required="required" value="" />
	</div>
</div>
