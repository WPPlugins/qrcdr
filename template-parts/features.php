<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$qrcdr_allowed_pattern_tags = $this->get_allowed_svg_tags();
$qrcdr_feature_data = array(
	'colors'  => array(
		'label'    => __( 'Colors', 'qrcdr' ),
		'template' => 'feature-colors.php',
		'svg'      => '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="currentColor"><path d="M18.717 8.831c-.734.824-.665 2.087.158 2.825l-1.333 1.491-7.455-6.667 1.334-1.49c.822.736 2.087.666 2.822-.159l3.503-3.831c.593-.663 1.414-1 2.238-1 1.666 0 3.016 1.358 3.016 2.996 0 .723-.271 1.435-.779 2.005l-3.504 3.83zm-8.217 6.169h-2.691l3.928-4.362-1.491-1.333-7.9 8.794c-1.277 1.423-.171 2.261-1.149 4.052-.135.244-.197.48-.197.698 0 .661.54 1.151 1.141 1.151.241 0 .492-.079.724-.256 1.733-1.332 2.644-.184 3.954-1.647l7.901-8.792-1.491-1.333-2.729 3.028z"/></svg>',
	),
	'design'  => array(
		'label'    => __( 'Design', 'qrcdr' ),
		'template' => 'feature-design.php',
		'svg'      => '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" viewBox="0 0 24 24"><path d="M21 21v3h3v-3h-1v-1h-1v1h-1zm2 1v1h-1v-1h1zm-23 2h8v-8h-8v8zm1-7h6v6h-6v-6zm20 3v-1h1v1h-1zm-19-2h4v4h-4v-4zm8-3v2h-1v-2h1zm2-8h1v1h-1v-1zm1-1h1v1h-1v-1zm1 2v-1h1v1h-1zm0-2h1v-6h-3v1h-3v1h3v1h2v3zm-1-4v-1h1v1h-1zm-7 4h-4v-4h4v4zm6 0h-1v-2h-2v-1h3v1h1v1h-1v1zm-4-6h-8v8h8v-8zm-1 7h-6v-6h6v6zm3 0h-1v-1h2v2h-1v-1zm-3 3v1h-1v-1h1zm15 6h2v3h-1v-1h-2v1h-1v-1h-1v-1h1v-1h1v1h1v-1zm-4 2h-1v1h-1v-1h-1v-1h1v-1h-2v-1h-1v1h-1v1h-2v1h-1v6h5v-1h-1v-2h-1v2h-2v-1h1v-1h-1v-1h3v-1h2v2h-1v1h1v2h1v-2h1v1h1v-1h1v-2h1v-1h-2v-1zm-1 3h-1v-1h1v1zm6-6v-2h1v2h-1zm-9 5v1h-1v-1h1zm5 3v-1h1v2h-2v-1h1zm-3-23v8h8v-8h-8zm7 7h-6v-6h6v6zm-1-1h-4v-4h4v4zm1 4h1v2h-1v1h-2v-4h1v2h1v-1zm-4 6v-3h1v3h-1zm-13-7v1h-2v1h1v1h-3v-1h1v-1h-2v1h-1v-2h6zm-1 4v-1h1v3h-1v-1h-1v1h-1v-1h-1v1h-2v-1h1v-1h4zm-4-1v1h-1v-1h1zm19-2h-1v-1h1v1zm-13 4h1v1h-1v-1zm15 2h-1v-1h1v1zm-5 1v-1h1v1h-1zm-1-1h1v-3h2v-1h1v-1h-1v-1h-2v-1h-1v1h-1v-1h-1v1h-1v-1h-1v1h-1v1h-1v-1h1v-1h-4v1h2v1h-2v1h1v2h1v-1h2v2h1v-4h1v2h3v1h-2v1h2v1zm1-5h1v1h-1v-1zm-2 1h-1v-1h1v1z"/></svg>',
	),
	'logo'    => array(
		'label'    => __( 'Logo', 'qrcdr' ),
		'template' => 'feature-logo.php',
		'svg'      => '<svg width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10.273 2.513l-.921-.944.715-.698.622.637.89-.011a2.89 2.89 0 0 1 2.924 2.924l-.01.89.636.622a2.89 2.89 0 0 1 0 4.134l-.637.622.011.89a2.89 2.89 0 0 1-2.924 2.924l-.89-.01-.622.636a2.89 2.89 0 0 1-4.134 0l-.622-.637-.89.011a2.89 2.89 0 0 1-2.924-2.924l.01-.89-.636-.622a2.89 2.89 0 0 1 0-4.134l.637-.622-.011-.89a2.89 2.89 0 0 1 2.924-2.924l.89.01.622-.636a2.89 2.89 0 0 1 4.134 0l-.715.698a1.89 1.89 0 0 0-2.704 0l-.92.944-1.32-.016a1.89 1.89 0 0 0-1.911 1.912l.016 1.318-.944.921a1.89 1.89 0 0 0 0 2.704l.944.92-.016 1.32a1.89 1.89 0 0 0 1.912 1.911l1.318-.016.921.944a1.89 1.89 0 0 0 2.704 0l.92-.944 1.32.016a1.89 1.89 0 0 0 1.911-1.912l-.016-1.318.944-.921a1.89 1.89 0 0 0 0-2.704l-.944-.92.016-1.32a1.89 1.89 0 0 0-1.912-1.911l-1.318.016z"/><path fill-rule="evenodd" d="M10.354 6.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708 0z"/></svg>',
	),
	'frame'   => array(
		'label'    => __( 'Frame', 'qrcdr' ),
		'template' => 'feature-frame.php',
		'svg'      => '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" viewBox="0 0 24 24"><path d="M16 0v2h-8v-2h8zm0 24v-2h-8v2h8zm2-22h4v4h2v-6h-6v2zm-18 14h2v-8h-2v8zm2-10v-4h4v-2h-6v6h2zm22 2h-2v8h2v-8zm-2 10v4h-4v2h6v-6h-2zm-16 4h-4v-4h-2v6h6v-2z"/></svg>',
	),
	'options' => array(
		'label'    => __( 'Options', 'qrcdr' ),
		'template' => 'feature-options.php',
		'svg'      => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-toggles" viewBox="0 0 16 16"><path d="M4.5 9a3.5 3.5 0 1 0 0 7h7a3.5 3.5 0 1 0 0-7zm7 6a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5m-7-14a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5m2.45 0A3.5 3.5 0 0 1 8 3.5 3.5 3.5 0 0 1 6.95 6h4.55a2.5 2.5 0 0 0 0-5zM4.5 0h7a3.5 3.5 0 1 1 0 7h-7a3.5 3.5 0 1 1 0-7"/></svg>',
	),
);

?>
<div class="accordion qrcdr-options-collapse" id="QRCDRcollapseSettings-<?php echo esc_attr( $form_id ); ?>">
	<?php
	$feature_count = 0;
	foreach ( $qrcdr_features as $feature_key => $qrcdr_feature ) :

		if ( ! isset( $qrcdr_feature_data[ $qrcdr_feature ] ) ) {
			continue;
		}
		$qrcdr_current_feature = $qrcdr_feature_data[ $qrcdr_feature ];
		$qrcdr_collapse_id = 'collapse' . ucfirst( $qrcdr_feature ) . '-' . esc_attr( $form_id );

		$feature_count++;
		$collapsed = $single && 1 !== $feature_count ? '' : $collapsed;
		?>
		<div class="accordion-item mb-2" data-qrcdr-feature="<?php echo esc_attr( $qrcdr_feature ); ?>">
			<div class="d-grid">
				<button class="btn btn-outline-primary btn-lg btn-block text-start text-left" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo esc_attr( $qrcdr_collapse_id ); ?>">
					<?php echo wp_kses( $qrcdr_current_feature['svg'], $qrcdr_allowed_pattern_tags ); ?>
					<span class="vertical-middle"><?php echo esc_html( $qrcdr_current_feature['label'] ); ?></span>
				</button>
			</div>
			<div class="collapse<?php echo esc_attr( $collapsed ); ?>" id="<?php echo esc_attr( $qrcdr_collapse_id ); ?>" 
				<?php
				if ( ! empty( $accordion_parent ) ) {
					// Stampa il data-bs-parent solo se necessario.
					printf( 'data-bs-parent="%s"', esc_attr( $accordion_parent ) );
				}
				?>
				>
				<?php
				// 4. Carica il file template specifico per questa feature.
				$qrcdr_template_file = __DIR__ . '/features/' . $qrcdr_current_feature['template'];

				if ( file_exists( $qrcdr_template_file ) ) {
					include $qrcdr_template_file;
				} else {
					// Messaggio di fallback nel caso il file template non sia trovato.
					echo '<div class="accordion-body"><p>Error: Template file not found for this feature.</p></div>';
				}
				?>
			</div>
		</div>
	<?php endforeach; ?>
</div><!-- /#QRCDRcollapseSettings -->
