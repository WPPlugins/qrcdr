<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$qrcdr_get_watermarks = qrcdr_settings()->get_option( 'watermarks', '' );
$qrcdr_allow_upload = in_array( 'logo', $qrcdr_features );
if ( $qrcdr_allow_upload ) {
	?>
<div class="accordion-body">
	<div class="row">
		<div class="col-4 d-flex align-items-center justify-content-center">
			<div class="btn-group">
				<input type="radio" name="optionlogo" id="optionlogo-custom-<?php echo esc_attr( $form_id ); ?>" value="" class="btn-check custom-watermark-input">
				<label for="optionlogo-custom-<?php echo esc_attr( $form_id ); ?>" class="btn custom-watermark"><div class="hold-custom-watermark"></div></label>
			</div>
		</div>
		<div class="col-8 d-flex flex-column align-items-center justify-content-center">
			<small><?php esc_html_e( 'Upload your logo', 'qrcdr' ); ?></small>
			<div class="custom-file">
				<button class="btn btn-primary">
					<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cloud-arrow-up-fill" viewBox="0 0 16 16">
					<path d="M8 2a5.53 5.53 0 0 0-3.594 1.342c-.766.66-1.321 1.52-1.464 2.383C1.266 6.095 0 7.555 0 9.318 0 11.366 1.708 13 3.781 13h8.906C14.502 13 16 11.57 16 9.773c0-1.636-1.242-2.969-2.834-3.194C12.923 3.999 10.69 2 8 2zm2.354 5.146a.5.5 0 0 1-.708.708L8.5 6.707V10.5a.5.5 0 0 1-1 0V6.707L6.354 7.854a.5.5 0 1 1-.708-.708l2-2a.5.5 0 0 1 .708 0l2 2z"/></svg>
				</button>
				<input type="file" class="custom-file-input form-control qrcdr-upmarker" accept="image/png, image/jpeg, image/svg+xml" multiple="false">
			</div>
			<small><?php esc_html_e( 'JPG, PNG or SVG', 'qrcdr' ); ?></small>
		</div>
	</div>
</div>
	<?php
} // end allow upload
?>
<div class="accordion-body pt-2 pb-0">
	<div class="logoselecta form-group">
		<div class="d-inline-block-NO" data-bs-toggle="buttons">
			<div class="qrcdr-scrolling-nav-component">
				<div class="qrcdr-scrolling-nav-wrapper">
					<button class="btn btn-primary qrcdr-scroll-btn shadow-sm qrcdr-scroll-btn-left">
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-left" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0"/></svg>
					</button>
					<div class="qrcdr-scrolling-nav">
						<div class="d-flex flex-nowrap">
							<input type="radio" name="optionlogo" value="none" class="btn-check" id="qrcdr-watermark-delete-<?php echo esc_attr( $form_id ); ?>">
							<label class="btn btn-link rounded-0" for="qrcdr-watermark-delete-<?php echo esc_attr( $form_id ); ?>">
								<svg width="2em" height="2em" viewBox="0 0 16 16" class="bi bi-x" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
									<path fill-rule="evenodd" d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
								</svg>
							</label>
							<?php
							if ( strlen( $qrcdr_get_watermarks ) ) {
								$qrcdr_watermarks_array = explode( ',', $qrcdr_get_watermarks );
								$qrcdr_count = 0;
								foreach ( $qrcdr_watermarks_array as $qrcdr_watermark ) {
									$qrcdr_count++;
									$qrcdr_water_thumb = wp_get_attachment_image_url( $qrcdr_watermark );
									if ( $qrcdr_water_thumb ) {
										?>
							<input type="radio" name="optionlogo" value="<?php echo esc_attr( $qrcdr_watermark ); ?>" id="qrcdr-watermark-<?php echo esc_attr( $qrcdr_count ); ?>-id-<?php echo esc_attr( $form_id ); ?>" class="btn-check">
							<label class="btn btn-link rounded-0" for="qrcdr-watermark-<?php echo esc_attr( $qrcdr_count ); ?>-id-<?php echo esc_attr( $form_id ); ?>"><img src="<?php echo esc_url( $qrcdr_water_thumb ); ?>"></label>
										<?php
									}
								}
							}
							?>
						</div>
					</div>
					<button class="btn btn-primary qrcdr-scroll-btn shadow-sm qrcdr-scroll-btn-right">
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708"/></svg>
					</button>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="accordion-body mb-2 pt-0">
	<div class="qrcdr-slider mb-2">
		<input type="range" min="20" max="100" value="100" class="qrcdr-slider-input" name="logo_size">
		<label class="small"><?php esc_html_e( 'Logo size', 'qrcdr' ); ?>: <span class="qrcdr-slider-value"></span></label>
	</div>
	<div class="form-check form-switch mb-2">
	  <input type="checkbox" class="form-check-input" id="no-logo-bg-<?php echo esc_attr( $form_id ); ?>" name="no_logo_bg" autocomplete="off">
	  <label class="form-check-label" for="no-logo-bg-<?php echo esc_attr( $form_id ); ?>"><?php esc_html_e( 'Remove pattern behind logo', 'qrcdr' ); ?></label>
	</div>
</div>