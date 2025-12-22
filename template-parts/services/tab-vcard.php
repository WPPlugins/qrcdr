<?php
/**
 * Vcard tab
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

$qrcdr_activesection = '.qrcdr-vcard' == $getsection ? ' show active' : '';

// Definiamo i tag HTML consentiti per le opzioni del selettore.
$qrcdr_allowed_option_tags = array(
	'option' => array(
		'value'    => array(),
		'selected' => array(),
	),
);
?>
<div data-qrcdr-section="vcard"  class="qrcdr-vcard tab-pane fade<?php echo esc_attr( $qrcdr_activesection ); ?>" id="qrcdr-vcard-<?php echo esc_attr( $form_id ); ?>">
	<h4><?php esc_html_e( 'V-card', 'qrcdr' ); ?></h4>
	<div class="row">
		<div class="col-12 form-group">
			<label><?php esc_html_e( 'Version', 'qrcdr' ); ?></label>
			<select class="form-select" name="vversion">
			  <option value="2.1">2.1</option>
			  <option value="3.0">3.0</option>
			  <!--
			  <option value="4.0">4.0</option>
				-->
			</select>
		</div>

		<div class="col-md-2 form-group">
			<label><?php esc_html_e( 'Title', 'qrcdr' ); ?></label>
			<input type="text" name="vnametitle" class="form-control">
		</div>
		<div class="col-md-5 form-group">
			<label><?php esc_html_e( 'First name', 'qrcdr' ); ?></label>
			<input type="text" name="vname" class="form-control" required="required">
		</div>
		<div class="col-md-5 form-group">
			 <label><?php esc_html_e( 'Last name', 'qrcdr' ); ?></label>
			<input type="text" name="vlast" class="form-control">
		</div>

		<div class="col-md-6 form-group">
			<label><?php esc_html_e( 'Phone (home)', 'qrcdr' ); ?></label>
			<div class="row g-0">
				<div class="col-4">
					<select class="form-select" name="countrycodevphone">
						<?php echo wp_kses( qrcdr_plugin()->country_code_options(), $qrcdr_allowed_option_tags ); ?>
					</select>
				</div>
				<div class="col-8">
					<input type="number" name="vphone" placeholder="" class="form-control">
				</div>
			</div>
		</div>

		<div class="col-md-6 form-group">
			<label><?php esc_html_e( 'Mobile', 'qrcdr' ); ?></label>
			<div class="row g-0">
				<div class="col-4">
					<select class="form-select" name="countrycodevmobile">
						<?php echo wp_kses( qrcdr_plugin()->country_code_options(), $qrcdr_allowed_option_tags ); ?>
					</select>
				</div>
				<div class="col-8">
					<input type="number" name="vmobile" placeholder="" class="form-control">
				</div>
			</div>
		</div>

		<div class="col-md-6 form-group">
			<label><?php esc_html_e( 'E-mail', 'qrcdr' ); ?></label>
			<input type="email" name="vemail" class="form-control">
		</div>

		<div class="col-md-6 form-group">
			<label><?php esc_html_e( 'Website (URL)', 'qrcdr' ); ?></label>
			<input type="text" name="vurl" class="form-control" placeholder="http://">
		</div>

		<div class="col-md-6 form-group">
			<label><?php esc_html_e( 'Company', 'qrcdr' ); ?></label>
			<input type="text" name="vcompany" class="form-control">
		</div>

		<div class="col-md-6 form-group">
			<label><?php esc_html_e( 'job title', 'qrcdr' ); ?></label>
			<input type="text" name="vtitle" class="form-control">
		</div>

		<div class="col-md-6 orm-group">
			<label><?php esc_html_e( 'Phone (office)', 'qrcdr' ); ?></label>
			<div class="row g-0">
				<div class="col-4">
					<select class="form-select" name="countrycodevoffice">
						<?php echo wp_kses( qrcdr_plugin()->country_code_options(), $qrcdr_allowed_option_tags ); ?>
					</select>
				</div>
				
				<div class="col-8">
					<input type="number" name="vofficephone" placeholder="" class="form-control">
				</div>
			</div>
		</div>

		<div class="col-md-6 form-group">
			<label><?php esc_html_e( 'fax', 'qrcdr' ); ?></label>
			<div class="row g-0">
				<div class="col-4">
					<select class="form-select" name="countrycodevfax">
						<?php echo wp_kses( qrcdr_plugin()->country_code_options(), $qrcdr_allowed_option_tags ); ?>
					</select>
				</div>
				
				<div class="col-8">
					<input type="number" name="vfax" placeholder="" class="form-control">
				</div>
			</div>
		</div>

		<div class="col-12 form-group">
			<label><?php esc_html_e( 'Address', 'qrcdr' ); ?></label>
			<textarea name="vaddress" class="form-control mb-2" maxlength="255"></textarea>
		</div>
		<div class="col-md-6 form-group">
			<label><?php esc_html_e( 'Post code', 'qrcdr' ); ?></label>
			<input type="text" name="vcap" class="form-control">
		</div>
		<div class="col-md-6 form-group">
			<label><?php esc_html_e( 'City', 'qrcdr' ); ?></label>
			<input type="text" name="vcity" class="form-control">
		</div>
		<div class="col-md-6 form-group">
			<label><?php esc_html_e( 'State', 'qrcdr' ); ?></label>
			<input type="text" name="vstate" class="form-control">
		</div>
		<div class="col-md-6 form-group">
			<label><?php esc_html_e( 'Country', 'qrcdr' ); ?></label>
			<input type="text" name="vcountry" class="form-control">
		</div>
	<?php
	/*
		<div class="col-12">
			 <label><?php esc_html_e( 'note', 'qrcdr' ); ?></label>
			<textarea name="vnote" class="form-control mb-2" maxlength="255"></textarea>
		</div>
	*/
	?>
	</div>
</div>