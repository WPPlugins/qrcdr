<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="accordion-body mb-2">
	<div class="row">
		<div class="col-sm-6">
			<label><?php esc_html_e( 'Size', 'qrcdr' ); ?></label>
			<select name="size" class="form-select qrcode-size-selector">
		<?php
		$qrcdr_matrix_point_size = qrcdr_settings()->get_option( 'size', 24 );
		for ( $qrcdr_index = 8; $qrcdr_index <= 32; $qrcdr_index += 4 ) {
			$qrcdr_size_value = $qrcdr_index * 25;
			echo '<option value="' . esc_attr( $qrcdr_index ) . '" ' . selected( $qrcdr_matrix_point_size, $qrcdr_index, false ) . '>' . esc_html( $qrcdr_size_value ) . '</option>';
		}
		?>
			</select>
		</div>
		<div class="col-sm-6">
			<label><?php esc_html_e( 'Precision', 'qrcdr' ); ?></label>
			<?php
			$qrcdr_optionprecision = qrcdr_settings()->get_option( 'precision', 'Q' );

			$qrcdr_optionarray = array(
				'L' => 'L - ' . __( 'Smallest', 'qrcdr' ),
				'M' => 'M - ' . __( 'Medium', 'qrcdr' ),
				'Q' => 'Q - ' . __( 'High', 'qrcdr' ),
				'H' => 'H - ' . __( 'Best', 'qrcdr' ),
			);

			echo '<select class="form-select" name="level">';
			foreach ( $qrcdr_optionarray as $qrcdr_precision_key => $qrcdr_precision_value ) {
				printf(
					'<option value="%s" %s>%s</option>',
					esc_attr( $qrcdr_precision_key ),
					selected( $qrcdr_optionprecision, $qrcdr_precision_key, false ),
					esc_html( $qrcdr_precision_value )
				);
			}
			echo '</select>';

			?>
		</div> <!-- col-sm-6 -->
	</div> <!-- row -->
</div> <!-- accordion-body -->