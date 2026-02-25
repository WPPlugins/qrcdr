<?php
// Evita l'accesso diretto al file.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<div class="accordion-body mb-2 py-2">
<?php
require dirname( dirname( __DIR__ ) ) . '/lib/frames.php';
	$qrcdr_count = 0;
?>
	<div class="qrcdr-styleselecta d-inline-block-NO" data-bs-toggle="buttons">

		<div class="qrcdr-scrolling-nav-component">
			<div class="qrcdr-scrolling-nav-wrapper">
				<button class="btn btn-primary qrcdr-scroll-btn shadow-sm qrcdr-scroll-btn-left">
					<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-left" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0"/></svg>
				</button>
				<div class="qrcdr-scrolling-nav">
					<div class="d-flex flex-nowrap">
						<input type="radio" name="outer_frame" value="none" checked class="btn-check" id="qrcdr-frame-<?php echo esc_attr( $qrcdr_count ); ?>-id-<?php echo esc_attr( $form_id ); ?>">
						<label class="btn btn-link p-2 rounded-0" for="qrcdr-frame-<?php echo esc_attr( $qrcdr_count ); ?>-id-<?php echo esc_attr( $form_id ); ?>">
							<svg width="48" height="56" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><polygon points="18.7,6.6 12,13.3 5.3,6.6 4.6,7.3 11.3,14 4.6,20.7 5.3,21.4 12,14.7 18.7,21.4 19.4,20.7 12.7,14 19.4,7.3 "/></svg>
						</label>
						<?php
						foreach ( $qrcdr_frames as $qrcdr_frame => $qrcdr_values ) {
							$qrcdr_count++;
							$qrcdr_view_h = isset( $qrcdr_values['label_size'] ) && isset( $qrcdr_values['label_offset'] ) ? ( 24 + $qrcdr_values['label_size'] + 2 + $qrcdr_values['label_offset'] ) : 24;
							?>
						<input type="radio" name="outer_frame" value="<?php echo esc_attr( $qrcdr_frame ); ?>" class="btn-check" id="qrcdr-frame-<?php echo esc_attr( $qrcdr_count ); ?>-id-<?php echo esc_attr( $form_id ); ?>">
						<label class="btn p-2 rounded-0" for="qrcdr-frame-<?php echo esc_attr( $qrcdr_count ); ?>-id-<?php echo esc_attr( $form_id ); ?>">
							<svg width="48" height="56" viewBox="0 0 24 <?php echo esc_attr( $qrcdr_view_h ); ?>" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
								<?php
									echo wp_kses( $qrcdr_values['path'], $qrcdr_allowed_pattern_tags );
								?>
							</svg>
						</label>
							<?php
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
<div class="accordion-body py-0">

	<div class="row">
		<div class="col-sm-6 my-2">
			<div class="form-check form-switch">
				<input type="checkbox" class="form-check-input" id="frame-color-<?php echo esc_attr( $form_id ); ?>" data-bs-target="#collapse-frame-color-<?php echo esc_attr( $form_id ); ?>" data-bs-toggle="collapse" name="custom_frame_color" autocomplete="off">
				<label class="form-check-label" for="frame-color-<?php echo esc_attr( $form_id ); ?>"><?php esc_html_e( 'Custom frame color', 'qrcdr' ); ?></label>
			</div>
			<div class="collapse collapse-checkbox" id="collapse-frame-color-<?php echo esc_attr( $form_id ); ?>">
				<input type="text" class="form-control qrcolorpicker" value="<?php echo esc_attr( qrcdr_settings()->get_option( 'qr_color', '#000000' ) ); ?>" name="framecolor">
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-sm-6">
			<label><?php esc_html_e( 'Frame label', 'qrcdr' ); ?></label>
			<input class="form-control" type="text" name="framelabel" value="<?php esc_html_e( 'Scan Me', 'qrcdr' ); ?>">
		</div>
		<div class="col-sm-6">
			<label><?php esc_html_e( 'Font', 'qrcdr' ); ?></label>
			<select name="label_font" class="form-select">
				<?php
				$qrcdr_fontdir = dirname( dirname( __DIR__ ) ) . '/lib/fonts';
				$qrcdr_getfonts = glob( $qrcdr_fontdir . '/*.svg' );
				foreach ( $qrcdr_getfonts as $qrcdr_font ) {
					?>
				<option value="<?php echo esc_attr( basename( $qrcdr_font ) ); ?>">
					<?php
						// SICUREZZA: Usare esc_html per il contenuto testuale.
						echo esc_html( basename( $qrcdr_font, '.svg' ) );
					?>
				</option>
					<?php
				}
				?>
			</select>
		</div>

		<div class="col-sm-6 mt-2">
			<label><?php esc_html_e( 'Label text color', 'qrcdr' ); ?></label>
			<input type="text" class="form-control qrcolorpicker" value="#fff" name="labelcolor">
		</div>


		<div class="col-12 qrcdr-slider mt-3 mb-4">
			<input type="range" min="50" max="100" value="100" class="qrcdr-slider-input" name="label_text_size">
			<label class="small"><?php esc_html_e( 'Text size', 'qrcdr' ); ?>: <span class="qrcdr-slider-value"></span></label>
		</div>
	</div>
</div>