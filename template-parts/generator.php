<?php
/**
 * Dynamic qr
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
$qrcdr_sidebarorder = 'left' == $qrcdr_sidebar ? ' order-last order-lg-first' : ' order-last';
?>
<div class="container-fluid qrcdr qrcdr-app" id="qrcdr-block-<?php echo esc_attr( $form_id ); ?>" data-id="<?php echo esc_attr( $form_id ); ?>">
	<div class="row mt-3">
		<div class="col-md-4<?php echo esc_attr( $qrcdr_sidebarorder ); ?>">
			<?php require __DIR__ . '/placeholder.php'; ?>
		</div><!-- col lg-4-->

		<div class="col-md-8 mb-3">

			<ul class="nav nav-tabs qrcdr-step-nav mb-3" role="tablist">
				
				<?php do_action( 'qrcdr_wp_before_generator_menu', $form_id ); ?>
				
				<li class="nav-item" role="presentation">
					<button class="nav-link qrcdr-content-tab active" data-bs-toggle="tab" data-bs-target="#pills-content-<?php echo esc_attr( $form_id ); ?>" type="button" role="tab" aria-controls="pills-content" aria-selected="false"><?php esc_html_e( 'Content', 'qrcdr' ); ?></button>
				</li>
<?php
if ( count( $qrcdr_features ) > 0 ) {
	?>
				<li class="nav-item" role="presentation">
					<button class="nav-link qrcdr-edit-tab" data-bs-toggle="tab" data-bs-target="#pills-style-<?php echo esc_attr( $form_id ); ?>" type="button" role="tab" aria-controls="pills-style" aria-selected="false"><?php esc_html_e( 'Style', 'qrcdr' ); ?></button>
				</li>
	<?php
}
?>
				<?php do_action( 'qrcdr_wp_after_generator_menu', $hook_data ); ?>
			</ul>

			<div class="tab-content">

				<?php do_action( 'qrcdr_wp_before_main_tabs', $hook_data ); ?>

				<div class="tab-pane fade show active shadow p-3" id="pills-content-<?php echo esc_attr( $form_id ); ?>" role="tabpanel" tabindex="0">
					<div class="row">
						<?php
						require __DIR__ . '/services-nav.php';
						$qrcdr_verticol = 'col-12';

						if ( 'vertical' == $qrcdr_layout ) {
							$qrcdr_verticol .= ' col-sm-8 col-md-9';
						}
						?>
						<div class="<?php echo esc_attr( $qrcdr_verticol ); ?>">
							<div class="tab-content mt-3 qrcdr-features-section">
								<?php
								do_action( 'qrcdr_wp_before_generator_services', $hook_data );

								foreach ( $qrcdr_tabs as $qrcdr_tab ) {

									$qrcdr_tab_template = __DIR__ . '/services/tab-' . $qrcdr_tab . '.php';
									// Controlla se esiste una configurazione per la tab corrente per evitare errori.
									if ( ! file_exists( $qrcdr_tab_template ) ) {
										continue;
									}
									require $qrcdr_tab_template;
								}
								do_action( 'qrcdr_wp_after_generator_services', $hook_data );
								?>
							</div> <!-- /.tab-content -->
						</div> <!-- /.$qrcdr_verticol -->
					</div> <!-- /.row -->
				</div> <!-- /#pills-content -->

				<div class="tab-pane fade" id="pills-style-<?php echo esc_attr( $form_id ); ?>" role="tabpanel" tabindex="0">
					<div class="row">
						<div class="col-12 pb-2">
							<div class="qrcdr-options qrcdr-options-section">
								<?php require __DIR__ . '/features.php'; ?>
							</div>
						</div><!-- /.col-12-->
					</div><!-- /.row -->
				</div><!-- /#pills-style -->

				<?php do_action( 'qrcdr_wp_after_main_tabs', $hook_data ); ?>

			</div><!-- /.tab-content -->

			<input type="hidden" name="qrcdr_id" class="form-control qrcdr-dynamic-id" disabled>
			<input type="hidden" class="send-qrcdr-style" value="">
			<input type="hidden" class="send-qrcdr-content" value="">

		</div><!-- /.col-lg-8 -->
	</div><!-- /.row -->
</div><!-- /.container-fluid -->
