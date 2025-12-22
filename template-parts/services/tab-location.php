<?php
/**
 * Location tab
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

$qrcdr_activesection = '.qrcdr-location' == $getsection ? ' show active' : '';
	?>
<div data-qrcdr-section="location" class="qrcdr-location tab-pane fade<?php echo esc_attr( $qrcdr_activesection ); ?>" id="qrcdr-location-<?php echo esc_attr( $form_id ); ?>">
		<h4><?php esc_html_e( 'Location', 'qrcdr' ); ?></h4>
	<?php
	$qrcdr_lat = qrcdr_settings()->get_option( 'lat', '40.7127837' );
	$qrcdr_lng = qrcdr_settings()->get_option( 'lng', '-74.00594130000002' );
	?>
	<p class="small"><?php esc_html_e( 'Search an address or drag the marker to adjust the position and get the coordinates', 'qrcdr' ); ?></p>
	<div class="row">
		<div class="col-md-6 form-group">
			<div class="input-group">
				<input type="text" class="form-control qrcdr-set-address nopreview" placeholder="<?php esc_html_e( 'Search', 'qrcdr' ); ?>">
				<button class="btn btn-outline-primary qrcdr-get-coordinates" type="button"><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="currentColor"><path d="M23.809 21.646l-6.205-6.205c1.167-1.605 1.857-3.579 1.857-5.711 0-5.365-4.365-9.73-9.731-9.73-5.365 0-9.73 4.365-9.73 9.73 0 5.366 4.365 9.73 9.73 9.73 2.034 0 3.923-.627 5.487-1.698l6.238 6.238 2.354-2.354zm-20.955-11.916c0-3.792 3.085-6.877 6.877-6.877s6.877 3.085 6.877 6.877-3.085 6.877-6.877 6.877c-3.793 0-6.877-3.085-6.877-6.877z"/></svg></button>
			</div>
		</div>
		<div class="col-md-3 form-group">
			<input type="text" class="form-control qrcdr-get-lat setinput-latlon no-validate" autocomplete="off" value="" placeholder="<?php esc_html_e( 'Latitude', 'qrcdr' ); ?>" name="lat">
		</div>
		<div class="col-md-3 form-group">
			<input type="text" class="form-control qrcdr-get-lon setinput-latlon no-validate" autocomplete="off" value="" placeholder="<?php esc_html_e( 'Longitude', 'qrcdr' ); ?>" name="lng">
		</div>
	</div>
	<div class="form-group">
		<div class="qrcdr-map" id="qrcdr-map-<?php echo esc_attr( $form_id ); ?>" data-lat="<?php echo esc_attr( $qrcdr_lat ); ?>" data-lng="<?php echo esc_attr( $qrcdr_lng ); ?>"></div>
	</div>
</div>