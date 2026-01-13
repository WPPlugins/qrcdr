<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="accordion-body mb-2 custom-background">
	<div class="row">

		<div class="col-sm-6">
			<label><?php esc_html_e( 'Background', 'qrcdr' ); ?></label>
			<div class="mb-3">
				<input type="text" class="form-control rounded-0 qrcolorpicker colorpickerback" data-qrcdr-transparent="#trans-bg-<?php echo esc_attr( $form_id ); ?>" value="<?php echo esc_attr( qrcdr_settings()->get_option( 'qr_bgcolor', '#ffffff' ) ); ?>" name="backcolor">
			</div>
			<div class="form-check form-switch mb-3">
			  <input type="checkbox" class="form-check-input trans-bg" id="trans-bg-<?php echo esc_attr( $form_id ); ?>" name="transparent" autocomplete="off">
			  <label class="form-check-label" for="trans-bg-<?php echo esc_attr( $form_id ); ?>"><?php esc_html_e( 'Transparent background', 'qrcdr' ); ?></label>
			</div>
		</div>

		<div class="col-sm-6">
			<div class="mb-3">
				<label><?php esc_html_e( 'Foreground', 'qrcdr' ); ?></label>
				<input type="text" class="form-control qrcolorpicker rounded-0" value="<?php echo esc_attr( qrcdr_settings()->get_option( 'qr_color', '#000000' ) ); ?>" name="frontcolor">
			</div>

			<div class="form-group">
				<div class="form-check form-switch mb-3">
				  <input type="checkbox" autocomplete="off" class="form-check-input gradient-bg" data-qrcdr-toggle="collapse" id="gradient-bg-<?php echo esc_attr( $form_id ); ?>" data-qrcdr-target="#collapse-gradient-<?php echo esc_attr( $form_id ); ?>" name="gradient" autocomplete="off">
				  <label class="form-check-label" for="gradient-bg-<?php echo esc_attr( $form_id ); ?>"><?php esc_html_e( 'Gradient', 'qrcdr' ); ?></label>
				</div>
			</div>
			<div class="qrcdr-collapse" id="collapse-gradient-<?php echo esc_attr( $form_id ); ?>">
				<div class="qrcdr-collapse-inner">
					<label><?php esc_html_e( 'Second color', 'qrcdr' ); ?></label>
					<input type="text" class="form-control qrcolorpicker qrcolorpicker_bg rounded-0" value="#8900D5" name="gradient_color">
					<div class="form-group">
						<div class="form-check form-switch mt-2">
						  <input type="checkbox" class="form-check-input" id="radial-gradient-<?php echo esc_attr( $form_id ); ?>" name="radial" autocomplete="off">
						  <label class="form-check-label" for="radial-gradient-<?php echo esc_attr( $form_id ); ?>"><?php esc_html_e( 'Radial', 'qrcdr' ); ?></label>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="col-12">
			<div class="form-check form-switch mb-3">
				<input type="checkbox" autocomplete="off" class="form-check-input" id="transparent-qr-<?php echo esc_attr( $form_id ); ?>" name="transparent_code" data-qrcdr-toggle="collapse" data-qrcdr-target="#collapse-image-bg-<?php echo esc_attr( $form_id ); ?>">
				<label class="form-check-label" for="transparent-qr-<?php echo esc_attr( $form_id ); ?>"><?php esc_html_e( 'Background image', 'qrcdr' ); ?></label>
			</div>
		</div>
	</div>

	<div class="qrcdr-collapse" id="collapse-image-bg-<?php echo esc_attr( $form_id ); ?>">
		<div class="qrcdr-collapse-inner">

			<div class="row qrcdr-image-crop">
				<div class="col-md-6">
					<input type="file" class="qrcdr-image-input nopreview" accept="image/*">
					<input class="qrcdr-bg-image" type="hidden" name="bg_image">

					<div class="qrcdr-select-image-btn d-flex align-items-center justify-content-center position-relative border mb-3">
						<img role="button" width="150px" src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTYiIGhlaWdodD0iMTYiIHZpZXdCb3g9IjAgMCAxMDAgMTAwIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZlcnNpb249IjEuMSI+CjxyZWN0IHg9IjAiIHk9IjAiIHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIiBmaWxsPSIjREJEQkRCIiAvPgo8L3N2Zz4='/>

						<button type="button" class="btn btn-primary btn-sm rounded-0 qrcdr-remove-bg-image d-none position-absolute top-0 start-0">
							<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="currentColor"><path d="M24 20.188l-8.315-8.209 8.2-8.282-3.697-3.697-8.212 8.318-8.31-8.203-3.666 3.666 8.321 8.24-8.206 8.313 3.666 3.666 8.237-8.318 8.285 8.203z"/></svg>
						</button>
					</div>
					<div class="form-check form-switch negative-code">
						<input type="checkbox" class="form-check-input" id="negative-qr-<?php echo esc_attr( $form_id ); ?>" name="negative_qr" autocomplete="off">
						<label class="form-check-label" for="negative-qr-<?php echo esc_attr( $form_id ); ?>"><?php esc_html_e( 'Masked', 'qrcdr' ); ?></label>
					</div>
				</div>
				<div class="col-md-6">
					<div>
						<div class="qrcdr-image-editor d-none"></div>
					</div>

					<div class="d-grid col-8 mx-auto">
						<button type="button" class="btn btn-primary qrcdr-export-bg-image d-none">
							<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="currentColor"><path d="M20.285 2l-11.285 11.567-5.286-5.011-3.714 3.716 9 8.728 15-15.285z"/></svg>
							 <?php esc_html_e( 'Set background', 'qrcdr' ); ?>
						</button>

					</div>
				</div>
			</div>
		</div>
	</div>
</div>