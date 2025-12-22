<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="sticky-lg-top">
	<div class="placeresult d-grid">
		<div class="mb-3 text-center wrapresult">
			<div class="resultholder">
				<img class="img-fluid" src="<?php echo esc_url( qrcdr_settings()->get_option( 'placeholder', dirname( plugin_dir_url( __FILE__ ) ) . '/images/placeholder.svg' ) ); ?>" />
				<div class="infopanel"></div>
			</div>

			<div class="qrcdr-preloader"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 24 24" class="icon-spin"><path d="M0 11c.511-6.158 5.685-11 12-11s11.489 4.842 12 11h-2.009c-.506-5.046-4.793-9-9.991-9s-9.485 3.954-9.991 9h-2.009zm21.991 2c-.506 5.046-4.793 9-9.991 9s-9.485-3.954-9.991-9h-2.009c.511 6.158 5.685 11 12 11s11.489-4.842 12-11h-2.009z"/></svg></div>

			<div class="qrcdr_alert_placeholder toast rounded-0" role="alert" aria-live="assertive" aria-atomic="true" data-autohide="false">
				<div class="toast-header">
					<div class="mr-auto">
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclamation-circle" viewBox="0 0 16 16">
							<path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
							<path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
						</svg>
					</div>
					<button type="button" class="ml-2 ms-auto mb-1 btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
				</div>
				<div class="toast-body"></div>
			</div>

		</div>

		<input type="hidden" class="holdresult">

		<button type="button" class="qrcdr-shake btn btn-primary mb-3 update-qrcode" disabled>
			<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M20.285 2l-11.285 11.567-5.286-5.011-3.714 3.716 9 8.728 15-15.285z"/></svg> <?php esc_html_e( 'Preview', 'qrcdr' ); ?></button>
		<button class="btn btn-lg btn-primary ellipsis generate_qrcode save-qrcode" disabled>
			<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-arrow-down" viewBox="0 0 16 16"><path d="M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293z"/><path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2M9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5z"/></svg> <?php esc_html_e( 'Download', 'qrcdr' ); ?></button>
		<div class="text-center mt-2 linksholder"></div>
	</div>
</div>
