<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require dirname( dirname( __DIR__ ) ) . '/lib/markers.php';
$qrcdr_patterns = $qrcdr_markersIn;
?>
<div class="accordion-body row">
	<div class="col-12">
		<label><?php esc_html_e( 'Pattern', 'qrcdr' ); ?></label>
	</div>
	<div class="col-12 mb-2 qrcdr-wrapselecta">
		<div class="qrcdr-styleselecta d-inline-block-NO" data-bs-toggle="buttons">
			<div class="qrcdr-scrolling-nav-component">
				<div class="qrcdr-scrolling-nav-wrapper">
					<button class="btn btn-primary qrcdr-scroll-btn shadow-sm qrcdr-scroll-btn-left">
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-left" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0"/></svg>
					</button>
					<div class="qrcdr-scrolling-nav">
						<div class="d-flex flex-nowrap">
						<?php
						$qrcdr_count = 0;
						foreach ( $qrcdr_patterns as $qrcdr_marker => $qrcdr_values ) {
							$qrcdr_count++;
							if ( isset( $qrcdr_values['preview'] ) ) {
								?>
								<input type="radio" name="pattern" value="<?php echo esc_attr( $qrcdr_marker ); ?>"<?php checked( 'default' == $qrcdr_marker ); ?> class="btn-check" id="qrcdr-pattern-<?php echo esc_attr( $qrcdr_count ); ?>-id-<?php echo esc_attr( $form_id ); ?>">
								<label class="btn rounded-0 p-2" for="qrcdr-pattern-<?php echo esc_attr( $qrcdr_count ); ?>-id-<?php echo esc_attr( $form_id ); ?>">
									<svg width="38" height="38" viewBox="0 0 6 6" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
										<?php echo wp_kses( $qrcdr_values['preview'], $qrcdr_allowed_pattern_tags ); ?>
									</svg>
								</label>
								<?php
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
	<div class="col-12">
		<label><?php esc_html_e( 'Marker border', 'qrcdr' ); ?></label>
	</div>
	<div class="col-12 mb-2 qrcdr-wrapselecta">
		<div class="qrcdr-styleselecta d-inline-block-NO" data-bs-toggle="buttons">
			<div class="qrcdr-scrolling-nav-component">
				<div class="qrcdr-scrolling-nav-wrapper">
					<button class="btn btn-primary qrcdr-scroll-btn shadow-sm qrcdr-scroll-btn-left">
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-left" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0"/></svg>
					</button>
					<div class="qrcdr-scrolling-nav">
						<div class="d-flex flex-nowrap">
						<?php
						$qrcdr_count = 0;

						foreach ( $qrcdr_markers as $qrcdr_marker => $qrcdr_values ) {
							$qrcdr_count++;
							?>
								<input type="radio" name="marker_out" value="<?php echo esc_attr( $qrcdr_marker ); ?>"<?php checked( 'default' == $qrcdr_marker ); ?> class="btn-check" id="qrcdr-marker-<?php echo esc_attr( $qrcdr_count ); ?>-id-<?php echo esc_attr( $form_id ); ?>">
								<label class="btn rounded-0 p-2" for="qrcdr-marker-<?php echo esc_attr( $qrcdr_count ); ?>-id-<?php echo esc_attr( $form_id ); ?>">
									<svg width="32" height="32" viewBox="0 0 14 14" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
										<?php echo wp_kses( $qrcdr_values['path'], $qrcdr_allowed_pattern_tags ); ?>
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
	<div class="col-12">
		<label><?php esc_html_e( 'Marker center', 'qrcdr' ); ?></label>
	</div>
	<div class="col-12 qrcdr-wrapselecta">
		<div class="qrcdr-styleselecta d-inline-block-NO" data-bs-toggle="buttons">
			<div class="qrcdr-scrolling-nav-component">
				<div class="qrcdr-scrolling-nav-wrapper">
					<button class="btn btn-primary qrcdr-scroll-btn shadow-sm qrcdr-scroll-btn-left">
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-left" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0"/></svg>
					</button>
					<div class="qrcdr-scrolling-nav">
						<div class="d-flex flex-nowrap">
						<?php
						$qrcdr_count = 0;
						foreach ( $qrcdr_markersIn as $qrcdr_marker => $qrcdr_values ) {
							$qrcdr_count++;
							if ( isset( $qrcdr_values['marker'] ) && true === $qrcdr_values['marker'] ) {
								?>
								<input type="radio" name="marker_in" value="<?php echo esc_attr( $qrcdr_marker ); ?>"<?php checked( 'default' == $qrcdr_marker ); ?> class="btn-check" id="qrcdr-markerin-<?php echo esc_attr( $qrcdr_count ); ?>-id-<?php echo esc_attr( $form_id ); ?>">
								<label class="btn rounded-0 p-2" for="qrcdr-markerin-<?php echo esc_attr( $qrcdr_count ); ?>-id-<?php echo esc_attr( $form_id ); ?>">
									<svg width="14" height="14" viewBox="0 0 6 6" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
										<?php
											echo wp_kses( $qrcdr_values['path'], $qrcdr_allowed_pattern_tags );
										?>
									</svg>
								</label>
								<?php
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

<div class="accordion-body mb-2">

	<div class="row">
		<div class="col-12 mt-2">
			<div class="form-check form-switch">
			  <input type="checkbox" class="form-check-input" id="markers-bg-<?php echo esc_attr( $form_id ); ?>" data-qrcdr-target=".collapse-markers-bg-<?php echo esc_attr( $form_id ); ?>" data-qrcdr-toggle="collapse" name="markers_color" autocomplete="off">
			  <label class="form-check-label" for="markers-bg-<?php echo esc_attr( $form_id ); ?>"><?php esc_html_e( 'Custom marker color', 'qrcdr' ); ?></label>
			</div>
		</div>
	</div>

	<div class="qrcdr-collapse collapse-markers-bg-<?php echo esc_attr( $form_id ); ?>">
		<div class="qrcdr-collapse-inner">
			<div class="row">
				<div class="col-sm-6 mt-2">
					<div class="mb-3">
						<label><?php esc_html_e( 'Marker border', 'qrcdr' ); ?></label>
						<div class="d-flex">
						  <span class="input-group-text rounded-0 border-0"><svg width="1em" height="1em" viewBox="0 0 14 14" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M0,0v14h14V0H0z M12,12H2V2h10V12z"></path></svg></span>
						  <input type="text" class="qrcolorpicker form-control rounded-0" value="<?php echo esc_attr( qrcdr_settings()->get_option( 'qr_color', '#000000' ) ); ?>" name="marker_out_color">
						</div>
					</div>
					<div class="mb-3">
						<label><?php esc_html_e( 'Marker center', 'qrcdr' ); ?></label>
						<div class="d-flex">
						  <span class="input-group-text rounded-0 border-0"><svg width="1em" height="1em" viewBox="0 0 6 6" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><rect width="6" height="6"></rect></svg></span>
						  <input type="text" class="qrcolorpicker form-control rounded-0" value="<?php echo esc_attr( qrcdr_settings()->get_option( 'qr_color', '#000000' ) ); ?>" name="marker_in_color">
						</div>
					</div>
				</div>

				<div class="col-sm-6 mt-2">
					<div class="qrcdr-collapse collapse-different-markers-bg-<?php echo esc_attr( $form_id ); ?>">
						<div class="qrcdr-collapse-inner">
							<div class="mb-3">
								<label><?php esc_html_e( 'Top Right', 'qrcdr' ); ?></label>
								<div class="d-flex">
								  <span class="input-group-text rounded-0 border-0"><svg width="1em" height="1em" viewBox="0 0 14 14" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M0,0v14h14V0H0z M12,12H2V2h10V12z"></path></svg></span>
								  <input type="text" class="qrcolorpicker form-control rounded-0" value="<?php echo esc_attr( qrcdr_settings()->get_option( 'qr_color', '#000000' ) ); ?>" name="marker_top_right_outline">
								</div>
							</div>
							<div class="mb-3">
								<label><?php esc_html_e( 'Top Right', 'qrcdr' ); ?></label>
								<div class="d-flex">
								  <span class="input-group-text rounded-0 border-0"><svg width="1em" height="1em" viewBox="0 0 6 6" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><rect width="6" height="6"></rect></svg></span>
								  <input type="text" class="qrcolorpicker form-control rounded-0" value="<?php echo esc_attr( qrcdr_settings()->get_option( 'qr_color', '#000000' ) ); ?>" name="marker_top_right_center">
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-12 mt-2">
					<div class="form-check form-switch">
					  <input type="checkbox" class="form-check-input" id="different-markers-bg-<?php echo esc_attr( $form_id ); ?>" data-qrcdr-toggle="collapse" data-qrcdr-target=".collapse-different-markers-bg-<?php echo esc_attr( $form_id ); ?>" name="different_markers_color">
					  <label class="form-check-label" for="different-markers-bg-<?php echo esc_attr( $form_id ); ?>"><?php esc_html_e( 'Different markers colors', 'qrcdr' ); ?></label>
					</div>
				</div>

			</div>

			<div class="qrcdr-collapse collapse-different-markers-bg-<?php echo esc_attr( $form_id ); ?>">
				<div class="qrcdr-collapse-inner">
					<div class="row">
						<div class="col-sm-6 mt-2 mb-2">

							<div class="mb-3">
								<label><?php esc_html_e( 'Bottom Left', 'qrcdr' ); ?></label>
								<div class="d-flex">
								  <span class="input-group-text rounded-0 border-0"><svg width="1em" height="1em" viewBox="0 0 14 14" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M0,0v14h14V0H0z M12,12H2V2h10V12z"></path></svg></span>
								  <input type="text" class="qrcolorpicker form-control rounded-0" value="<?php echo esc_attr( qrcdr_settings()->get_option( 'qr_color', '#000000' ) ); ?>" name="marker_bottom_left_outline">
								</div>
							</div>

							<div class="mb-3">
								<label><?php esc_html_e( 'Bottom Left', 'qrcdr' ); ?></label>
								<div class="d-flex">
								  <span class="input-group-text rounded-0 border-0"><svg width="1em" height="1em" viewBox="0 0 6 6" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><rect width="6" height="6"></rect></svg></span>
								  <input type="text" class="qrcolorpicker form-control rounded-0" value="<?php echo esc_attr( qrcdr_settings()->get_option( 'qr_color', '#000000' ) ); ?>" name="marker_bottom_left_center">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>
</div>

