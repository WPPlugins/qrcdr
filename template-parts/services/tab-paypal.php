<?php
/**
 * PayPal tab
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

$qrcdr_activesection = '.qrcdr-paypal' == $getsection ? ' show active' : '';
?>
<div data-qrcdr-section="paypal" class="qrcdr-paypal tab-pane fade<?php echo esc_attr( $qrcdr_activesection ); ?>" id="qrcdr-paypal-<?php echo esc_attr( $form_id ); ?>">
	<h4><?php esc_html_e( 'PayPal', 'qrcdr' ); ?></h4>
	<div class="row">

		<div class="col-sm-6 form-group">
			<label><?php esc_html_e( 'Type', 'qrcdr' ); ?></label>
			<select class="form-select pp_type" name="pp_type">
			  <option value="_xclick"><?php esc_html_e( 'Buy now', 'qrcdr' ); ?></option>
			  <option value="_cart"><?php esc_html_e( 'Add to cart', 'qrcdr' ); ?></option>
			  <option value="_donations"><?php esc_html_e( 'Donations', 'qrcdr' ); ?></option>
			</select>
		</div>

		<div class="col-sm-6 form-group">
			<label><?php esc_html_e( 'E-mail', 'qrcdr' ); ?></label>
			<input type="email" name="pp_email" class="form-control" required="required">
			<small><?php esc_html_e( 'Email address to receive payments', 'qrcdr' ); ?></small>
		</div>
	</div>

	<div class="row">
		<div class="col-sm-8 form-group">
			<label><?php esc_html_e( 'Item name', 'qrcdr' ); ?></label>
			<input type="text" name="pp_name" class="form-control" required="required">
		</div>

		<div class="col-sm-4 form-group">
			<label><?php esc_html_e( 'Item ID', 'qrcdr' ); ?></label>
			<input type="text" name="pp_id" class="form-control">
		</div>
	</div>

	<div class="row">
	   <div class="col-sm-6 form-group yesdonation">
			<label><?php esc_html_e( 'Price', 'qrcdr' ); ?></label>
			<div class="input-group">
				<input type="text" name="pp_price" class="form-control" placeholder="0.00">
				<span class="input-group-text getcurrency">USD</span>
			</div>
		</div>

		<div class="col-sm-6 form-group yesdonation">
			<label><?php esc_html_e( 'Currency', 'qrcdr' ); ?></label>
			<select class="form-select setvalue" name="pp_currency" id="setcurrency-<?php echo esc_attr( $form_id ); ?>" data-target=".getcurrency" autocomplete="off">
			  <option value="USD">United States dollar</option>
			  <option value="EUR">Euro</option>
			  <option value="AUD">Australian dollar</option>
			  <option value="BRL">Brazilian real</option>
			  <option value="CAD">Canadian dollar</option>
			  <option value="CNY">Chinese Renmenbi</option>
			  <option value="CZK">Czech koruna</option>
			  <option value="DKK">Danish krone</option>
			  <option value="HKD">Hong Kong dollar</option>
			  <option value="HUF">Hungarian forint</option>
			  <option value="INR">Indian rupee</option>
			  <option value="ILS">Israeli new shekel</option>
			  <option value="JPY">Japanese yen</option>
			  <option value="MYR">Malaysian ringgit</option>
			  <option value="MXN">Mexican peso</option>
			  <option value="TWD">New Taiwan dollar</option>
			  <option value="NZD">New Zealand dollar</option>
			  <option value="NOK">Norwegian krone</option>
			  <option value="PHP">Philippine peso</option>
			  <option value="PLN">Polish złoty</option>
			  <option value="GBP">Pound sterling</option>
			  <option value="RUB">Russian ruble</option>
			  <option value="SGD">Singapore dollar</option>
			  <option value="SEK">Swedish krona</option>
			  <option value="CHF">Swiss franc</option>
			  <option value="THB">Thai baht</option>
			</select>
		</div>
	</div>
	<div class="row">
		<div class="col-sm-6 form-group nodonation">
			<label><?php esc_html_e( 'Shipping', 'qrcdr' ); ?></label>
			<div class="input-group">
				<input type="text" name="pp_shipping" class="form-control" placeholder="0.00">
				<span class="input-group-text getcurrency">USD</span>
			</div>
		</div>
		<div class="col-sm-6 form-group nodonation">
			<label><?php esc_html_e( 'Tax rate', 'qrcdr' ); ?></label>
			<div class="input-group">
				<input type="text" name="pp_tax" class="form-control" placeholder="0">
				<span class="input-group-text">%</span>
			</div>
		</div>

	</div>
</div>