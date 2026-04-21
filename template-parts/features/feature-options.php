<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="accordion-body mb-2">
	<div class="row">
		<div class="col-sm-6">
			<?php qrcdr_renderer()->the_input( $feature['inputs']['size'] ); ?>
		</div>
		<div class="col-sm-6">
			<?php qrcdr_renderer()->the_input( $feature['inputs']['level'] ); ?>
		</div>
	</div>
</div>