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
?>
<div data-qrcdr-section="skype" class="qrcdr-skype tab-pane fade<?php echo esc_attr( $qrcdr_activesection ); ?>" id="qrcdr-skype-<?php echo esc_attr( $form_id ); ?>">
	<h4><?php echo isset( $current_tab['label'] ) ? esc_html( $current_tab['label'] ) : ''; ?></h4>
	<div class="form-group">
		<?php qrcdr_renderer()->the_input( $current_tab['inputs']['skype_type'] ); ?>
	</div>
	<div class="form-group">
		<?php qrcdr_renderer()->the_input( $current_tab['inputs']['skype'] ); ?>
	</div>
</div>
