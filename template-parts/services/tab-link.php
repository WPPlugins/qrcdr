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
?>
<div data-qrcdr-section="link" class="tab-pane fade<?php echo esc_attr( $qrcdr_activesection ); ?>" id="qrcdr-link-<?php echo esc_attr( $form_id ); ?>" role="tabpanel" aria-labelledby="qrcdr-tab-link-<?php echo esc_attr( $form_id ); ?>">
	<h2 class="qrcdr-tab-title"><?php echo isset( $current_tab['label'] ) ? esc_html( $current_tab['label'] ) : ''; ?></h2>
	<div class="form-group">
		<?php qrcdr_renderer()->the_input( $current_tab['inputs']['link'] ); ?>
	</div>
</div>
