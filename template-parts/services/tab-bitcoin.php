<?php
/**
 * Bitcoin tab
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
$qrcdr_activesection = '.qrcdr-bitcoin' == $getsection ? ' show active' : '';
?>
<div data-qrcdr-section="bitcoin" class="qrcdr-bitcoin tab-pane fade<?php echo esc_attr( $qrcdr_activesection ); ?>" id="qrcdr-bitcoin-<?php echo esc_attr( $form_id ); ?>">
	<h4><?php esc_html_e( 'Bitcoin', 'qrcdr' ); ?></h4>
	<div class="row">
		<div class="col-sm-6 form-group">
			<label><?php esc_html_e( 'Account', 'qrcdr' ); ?></label>
			<input type="text" name="btc_account" class="form-control" required="required">
		</div>
	   <div class="col-sm-6 form-group">
			<label><?php esc_html_e( 'Amount', 'qrcdr' ); ?></label>
			<div class="input-group">
				<input type="text" name="btc_amount" class="form-control">
				<div class="input-group-append">
					<span class="input-group-text">BTC</span>
				</div>
			</div>
		</div>
		<div class="col-sm-6 form-group">
			<label><?php esc_html_e( 'Item name', 'qrcdr' ); ?></label>
			<input type="text" name="btc_label" class="form-control">
		</div>
		<div class="col-sm-6 form-group">
			<label><?php esc_html_e( 'Message', 'qrcdr' ); ?></label>
			<input type="text" name="btc_message" class="form-control">
		</div>
	</div>
</div>