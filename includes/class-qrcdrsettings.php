<?php
/**
 * Plugin settings class
 *
 * @since  1.0.0
 *
 * @category  WordPress_Plugin
 * @package   QrCdr
 * @author    Nicola Franchini
 * @link      https://veno.es
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'QRcdrSettings', false ) ) {

	/**
	 * QRcdrSettings class
	 */
	class QRcdrSettings {

		/**
		 * Settings name
		 *
		 * @var string
		 */
		public $settings = 'qrcdr-settings';

		/**
		 * Plugin options name for the license key.
		 *
		 * @var string
		 */
		private $options_name = 'qrcdr_options';

		/**
		 * Settings group name.
		 *
		 * @var string
		 */
		private $settings_group = 'qrcdr_settings_group';

		/**
		 * Settings slug
		 *
		 * @var string
		 */
		private $slug = 'qrcdr';

		/**
		 * Plugin's public display name.
		 *
		 * @var string
		 */
		private $plugin_name = 'QRcdr';

		/**
		 * The hook suffix for the settings page.
		 *
		 * @var string
		 */
		private $settings_page_hook = 'toplevel_page_qrcdr-settings';

		/**
		 * Holds an instance of the object
		 *
		 * @var instance
		 */
		protected static $instance = null;

		/**
		 * Returns the running object
		 *
		 * @return QRcdrSettings
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}
			return self::$instance;
		}
		/**
		 * Start up
		 */
		public function __construct() {

			register_activation_hook( dirname( __DIR__ ) . '/' . qrcdr_plugin()->slug . '.php', array( $this, 'activate_plugin' ) );

			if ( is_admin() ) {
				add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_settings_assets' ) );
				add_action( 'admin_menu', array( $this, 'add_plugin_page' ) );
				add_action( 'admin_init', array( $this, 'page_init' ) );
				$prefix = is_network_admin() ? 'network_admin_' : '';
				add_filter( $prefix . 'plugin_action_links_' . dirname( plugin_basename( __FILE__ ) ) . '/' . qrcdr_plugin()->slug . '.php', array( $this, 'action_links' ) );

				// Review notice.
				add_action( 'admin_init', array( $this, 'check_installation_date' ) );
				add_action( 'admin_notices', array( $this, 'display_review_notice' ) );
				add_action( 'wp_ajax_' . $this->slug . '_dismiss_review_notice', array( $this, 'dismiss_review_notice' ) );
			}
		}

		/**
		 * Load admin script
		 *
		 * @param string $hook page hook.
		 */
		public function enqueue_settings_assets( $hook ) {

			$subpage_prefix = 'qrcdr_page_';

			// Skip non QRcdr pages.
			if ( $this->settings_page_hook !== $hook && strpos( $hook, $subpage_prefix ) !== 0 ) {
				return;
			}

			if ( ! did_action( 'wp_enqueue_media' ) ) {
				wp_enqueue_media();
			}

			$is_dev_mode = defined( 'WP_DEBUG' ) && WP_DEBUG;

			$script_dependencies = array( 'wp-element', 'wp-components', 'wp-i18n' );
			$style_dependencies  = array( 'wp-components' );

			// --- BUNDLE ADMIN ---
			$admin_script_path    = $is_dev_mode ? 'assets/js/admin.dev.js' : 'assets/js/admin.min.js';
			$admin_style_path     = $is_dev_mode ? 'assets/css/admin.css' : 'assets/css/admin.min.css';
			$script_version = $is_dev_mode ? filemtime( plugin_dir_path( __DIR__ ) . $admin_script_path ) : QRCDR_VERSION;
			$style_version  = $is_dev_mode ? filemtime( plugin_dir_path( __DIR__ ) . $admin_style_path ) : QRCDR_VERSION;

			// Registra gli asset per il pannello di amministrazione.
			wp_enqueue_script(
				'qrcdr-admin',
				plugin_dir_url( __DIR__ ) . $admin_script_path,
				$script_dependencies,
				$script_version,
				true
			);

			wp_enqueue_style(
				'qrcdr-admin',
				plugin_dir_url( __DIR__ ) . $admin_style_path,
				$style_dependencies,
				$style_version
			);

			wp_localize_script(
				'qrcdr-admin',
				'qrcdrAdminVars',
				array(
					'i18n' => array(
						'fgColor'    => esc_html__( 'Foreground color', 'qrcdr-pro' ),
						'bgColor'    => esc_html__( 'Background color', 'qrcdr-pro' ),
						'choosePlaceholder' => esc_html__( 'Choose Placeholder', 'qrcdr-pro' ),
						'chooseImage'       => esc_html__( 'Choose Image', 'qrcdr-pro' ),
						'chooseWatermarks'  => esc_html__( 'Choose Watermarks', 'qrcdr-pro' ),
					),
				)
			);
		}

		/**
		 * The links to show on the plugins overview page in an array.
		 *
		 * @param arr $links Links.
		 */
		public function action_links( $links ) {
			$settings_link = '<a href="admin.php?page=' . $this->settings . '">' . __( 'Settings', 'qrcdr' ) . '</a>';
			array_unshift( $links, $settings_link );
			return $links;
		}

		/**
		 * Add options page
		 */
		public function add_plugin_page() {
			add_menu_page(
				__( 'QRcdr Settings', 'qrcdr' ), // $page_title.
				__( 'QRcdr', 'qrcdr' ), // $menu_title.
				'manage_options', // $capability.
				$this->settings, // $menu_slug.
				array( $this, 'create_admin_page' ),
				'data:image/svg+xml;base64,' . base64_encode( '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><polygon class="st0" points="15.3,15.3 15.3,13.1 13.1,13.1 13.1,19.6 15.3,19.6 15.3,21.8 13.1,21.8 13.1,24 15.3,24 15.3,21.8 17.5,21.8 17.5,15.3"/><rect x="21.8" y="21.8" class="st0" width="2.2" height="2.2"/><polygon class="st0" points="21.8,15.3 19.6,15.3 19.6,21.8 17.5,21.8 17.5,24 19.6,24 19.6,21.8 21.8,21.8 21.8,19.6 24,19.6 24,13.1 21.8,13.1"/><rect x="4.4" y="4.4" class="st0" width="2.2" height="2.2"/><path class="st0" d="M0,10.9h10.9V0H0V10.9z M2.2,2.2h6.5v6.5h0H2.2V2.2z"/><rect x="17.5" y="4.4" class="st0" width="2.2" height="2.2"/><path class="st0" d="M13.1,0v10.9H24V0H13.1z M21.8,8.7L21.8,8.7h-6.5V2.2h6.5V8.7z"/><rect x="4.4" y="17.4" class="st0" width="2.2" height="2.2"/><path class="st0" d="M0,24h10.9V13.1H0V24z M2.2,15.3h6.5v6.5h0H2.2V15.3z"/></svg>' )
			);
		}

		/**
		 * Controlla se un plugin specifico è installato e attivo.
		 * Presuppone che il codice venga eseguito nell'area di amministrazione.
		 *
		 * @param string $plugin_path Il percorso del plugin (es. 'qrcdr-pro/qrcdr-pro.php').
		 * @return bool True se il plugin è installato E attivo, false altrimenti.
		 */
		function is_plugin_installed( $plugin_path ) {
			// Essendo nell'area di amministrazione, le funzioni get_plugins() e is_plugin_active()
			// sono già disponibili e non necessitano di require_once.

			$all_installed_plugins = get_plugins(); // Recupera la lista di TUTTI i plugin installati.

			// Primo check: Il plugin è installato?
			if ( array_key_exists( $plugin_path, $all_installed_plugins ) ) {
				// Se è installato, facciamo il secondo check: È attivo?
				// is_plugin_active() è molto efficiente e controlla un'opzione nel database.
				return is_plugin_active( $plugin_path );
			}

			// Se non è nemmeno installato, non può essere attivo.
			return false;
		}

		/**
		 * Options page callback
		 */
		public function create_admin_page() {
			// Check user capabilities.
			if ( ! current_user_can( 'manage_options' ) ) {
				return;
			}
			settings_errors();
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$active_tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'options';

			?>
			<div class="wrap qrcdr-tab-nav">
				<h1><?php echo esc_attr( get_admin_page_title() ); ?></h1>
				<div class="qrcdr-admin-ui">
					<div class="qrcdr-pro-main-block">
						<form method="post" action="options.php">
							<nav class="nav-tab-wrapper">
								<a href="#" data-tab-id="options" class="nav-tab <?php echo 'options' === $active_tab ? 'nav-tab-active' : ''; ?>">
									<?php esc_attr_e( 'QR Code Options', 'qrcdr' ); ?>
								</a>
								<a href="#" data-tab-id="style" class="nav-tab <?php echo 'style' === $active_tab ? 'nav-tab-active' : ''; ?>">
									<?php esc_attr_e( 'Generator Style', 'qrcdr' ); ?>
								</a>
								<a href="#" data-tab-id="logos" class="nav-tab <?php echo 'logos' === $active_tab ? 'nav-tab-active' : ''; ?>">
									<?php esc_attr_e( 'Logos', 'qrcdr' ); ?>
								</a>
							</nav>
						<?php
							// This prints out all hidden setting fields.
							settings_fields( $this->settings_group );
							do_settings_sections( $this->settings );
							submit_button();
						?>
						</form>
					</div>

					<?php
					// Assicuriamoci che la funzione is_plugin_active sia disponibile.
					if ( ! function_exists( 'is_plugin_active' ) ) {
						include_once ABSPATH . 'wp-admin/includes/plugin.php';
					}

					$pro_plugin_path = 'qrcdr-pro/qrcdr-pro.php';
					$templates_plugin_path = 'qrcdr-templates/qrcdr-templates.php';

					$is_pro_installed = $this->is_plugin_installed( $pro_plugin_path );
					$is_templates_installed = $this->is_plugin_installed( $templates_plugin_path );

					$is_pro_active = is_plugin_active( $pro_plugin_path );
					$is_templates_active = is_plugin_active( $templates_plugin_path );
					?>

					<aside class="qrcdr-sidebar" style="display: block;">
						<div class="qrcdr-pro-teaser-sidebar <?php echo ! $is_pro_active ? 'is-locked' : ''; ?>">


							<?php if ( ! $is_pro_active ) :
								/*
								?>
								<div class="qrcdr-upsell-cta">
									<p><?php esc_html_e( 'Unlock dynamic codes, analytics and SaaS mode.', 'qrcdr' ); ?></p>
									<a href="https://qrcdr.pro/landing" target="_blank" class="button button-primary button-hero">
										<?php esc_html_e( 'Upgrade to PRO', 'qrcdr' ); ?>
									</a>
								</div>
							<?php
							*/
							?>
								<div class="qrcdr-upsell-promo">
									<h3>🚀 Launch Month Special</h3> 
									<p>Unlock dynamic codes, advanced analytics, and full SaaS mode today.</p>
									<p>Use coupon code <strong>LAUNCH20QRCDR</strong> at checkout to save <strong>20%</strong> on your license! (Offer valid this month only).</p>
									<div class="qrcdr-upsell-cta">
									<a href="https://veno.es/shop" target="_blank" class="button button-primary button-hero">
										Upgrade to PRO & Save 20%
									</a>
								</div>
								</div>
							<?php
							endif; ?>

							<span class="qrcdr-badge"><?php esc_html_e( 'PRO Features', 'qrcdr' ); ?></span>        

							<ul class="qrcdr-sidebar-links">
								<!-- Link condizionali per QRcdr PRO -->
								<li class="<?php echo ! $is_pro_active ? 'link-disabled' : ''; ?>">
									<span class="dashicons dashicons-cart"></span>
									<?php if ( $is_pro_active ) : ?>
										<a href="admin.php?page=qrcdr-payment-gateways"><?php esc_html_e( 'Payments', 'qrcdr' ); ?></a>
									<?php else : ?>
										<span><?php esc_html_e( 'Payments', 'qrcdr' ); ?> <small>(QRcdr Pro)</small></span>
									<?php endif; ?>
								</li>

								<li class="<?php echo ! $is_pro_active ? 'link-disabled' : ''; ?>">
									<span class="dashicons dashicons-calendar-alt"></span>
									<?php if ( $is_pro_active ) : ?>
										<a href="admin.php?page=qrcdr-subscription-plans"><?php esc_html_e( 'Subscription Plans', 'qrcdr' ); ?></a>
									<?php else : ?>
										<span><?php esc_html_e( 'Subscription Plans', 'qrcdr' ); ?> <small>(QRcdr Pro)</small></span>
									<?php endif; ?>
								</li>

								<li class="<?php echo ! $is_pro_active ? 'link-disabled' : ''; ?>">
									<span class="dashicons dashicons-admin-users"></span>
									<?php if ( $is_pro_active ) : ?>
										<a href="admin.php?page=qrcdr-subscribed-users"><?php esc_html_e( 'Customers', 'qrcdr' ); ?></a>
									<?php else : ?>
										<span><?php esc_html_e( 'Customers', 'qrcdr' ); ?> <small>(QRcdr Pro)</small></span>
									<?php endif; ?>
								</li>

								<li class="<?php echo ! $is_pro_active ? 'link-disabled' : ''; ?>">
									<span class="dashicons dashicons-admin-settings"></span>
									<?php if ( $is_pro_active ) : ?>
										<a href="admin.php?page=qrcdr-settings-pages"><?php esc_html_e( 'Pages', 'qrcdr' ); ?></a>
									<?php else : ?>
										<span><?php esc_html_e( 'Pages', 'qrcdr' ); ?> <small>(QRcdr Pro)</small></span>
									<?php endif; ?>
								</li>

								<li class="<?php echo ! $is_pro_active ? 'link-disabled' : ''; ?>">
									<span class="dashicons dashicons-email"></span>
									<?php if ( $is_pro_active ) : ?>
										<a href="admin.php?page=qrcdr-email-settings"><?php esc_html_e( 'E-Mails', 'qrcdr' ); ?></a>
									<?php else : ?>
										<span><?php esc_html_e( 'E-Mails', 'qrcdr' ); ?> <small>(QRcdr Pro)</small></span>
									<?php endif; ?>
								</li>

								<li class="<?php echo ! $is_templates_active ? 'link-disabled' : ''; ?>">
									<span class="dashicons dashicons-layout"></span>
									<?php if ( $is_templates_active ) : ?>
										<a href="admin.php?page=qrcdr-settings-templates"><?php esc_html_e( 'Templates', 'qrcdr' ); ?></a>
									<?php else : ?>
										<span><?php esc_html_e( 'Templates', 'qrcdr' ); ?> <small>(QRcdr Templates)</small></span>
									<?php endif; ?>
								</li>
							</ul>

							<?php if ( ! $is_pro_active ) :
								/*
								?>
								<div class="qrcdr-upsell-cta">
									<p><?php esc_html_e( 'Unlock dynamic codes, analytics and SaaS mode.', 'qrcdr' ); ?></p>
									<a href="https://qrcdr.pro/landing" target="_blank" class="button button-primary button-hero">
										<?php esc_html_e( 'Upgrade to PRO', 'qrcdr' ); ?>
									</a>
								</div>
							<?php
							*/
							?>
							<?php
							endif; ?>
						</div>
					</aside>
				</div>
			</div>
			<?php
		}

		/**
		 * Helper function to render Color Picker component.
		 *
		 * @param string $name          Option name.
		 * @param string $default_color Default.
		 * @param string $description   Description.
		 */
		private function render_color_picker_field( $name, $default_color, $description ) {
			$option_value = $this->get_option( $name, $default_color );
			$input_name   = esc_attr( $this->options_name . '[' . $name . ']' );

			// Il contenitore che il nostro JS troverà. Nota la classe comune.
			echo '<div class="qrcdr-color-picker-component" 
				data-initial-color="' . esc_attr( $option_value ) . '"
				data-input-name="' . esc_attr( $input_name ) . '"></div>
				<p class="description">' . esc_html( $description ) . '</p>';
		}

		/**
		 * Register and add settings
		 */
		public function page_init() {

			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$active_tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'options';

			register_setting(
				$this->settings_group, // Option group.
				$this->options_name, // Option name.
				array(
					'sanitize_callback' => array( $this, 'sanitize' ),
				)
			);

			add_settings_section(
				'options_panel',
				esc_html__( 'Default Options', 'qrcdr' ),
				array( $this, 'print_section_info' ),
				$this->settings,
				array(
					'before_section' => '<div class="tabs-content ' . ( 'options' === $active_tab ? 'active' : '' ) . '" id="qrcdr-tab-options">',
					'after_section' => '</div>',
				)
			);

			add_settings_field(
				'delete_old',
				esc_html__( 'Delete static QR codes', 'qrcdr' ),
				array( $this, 'delete_old_callback' ),
				$this->settings,
				'options_panel'
			);

			add_settings_field(
				'qr_colors',
				esc_html__( 'Default QR code colors', 'qrcdr' ),
				array( $this, 'qr_colors_callback' ), // Nuova funzione di callback.
				$this->settings,
				'options_panel'
			);

			add_settings_field(
				'precision',
				esc_html__( 'Precision', 'qrcdr' ),
				array( $this, 'precision_callback' ),
				$this->settings,
				'options_panel'
			);
			add_settings_field(
				'size',
				esc_html__( 'Size', 'qrcdr' ),
				array( $this, 'size_callback' ),
				$this->settings,
				'options_panel'
			);

			add_settings_field(
				'lat',
				esc_html__( 'Initial map latitude', 'qrcdr' ),
				array( $this, 'lat_callback' ),
				$this->settings,
				'options_panel'
			);
			add_settings_field(
				'lng',
				esc_html__( 'Initial map longitude', 'qrcdr' ),
				array( $this, 'lng_callback' ),
				$this->settings,
				'options_panel'
			);

			add_settings_section(
				'style_panel',
				esc_html__( 'Default Generator UI Style', 'qrcdr' ),
				array( $this, 'print_section_info' ),
				$this->settings,
				array(
					'before_section' => '<div class="tabs-content ' . ( 'style' === $active_tab ? 'active' : '' ) . '" id="qrcdr-tab-style">',
					'after_section' => '</div>',
				)
			);
			add_settings_field(
				'placeholder',
				esc_html__( 'Placeholder', 'qrcdr' ),
				array( $this, 'placeholder_callback' ),
				$this->settings,
				'style_panel'
			);

			add_settings_field(
				'border_radius', // ID del campo.
				esc_html__( 'Border radius', 'qrcdr' ), // Etichetta.
				array( $this, 'border_radius_callback' ), // Callback che renderà il campo.
				$this->settings, // Pagina delle impostazioni.
				'style_panel' // Sezione a cui appartiene il campo.
			);

			add_settings_field(
				'primary_color',
				esc_html__( 'Primary color', 'qrcdr' ),
				array( $this, 'primary_color_callback' ),
				$this->settings,
				'style_panel'
			);

			add_settings_section(
				'logos_panel',
				esc_html__( 'Available Logos', 'qrcdr' ),
				array( $this, 'print_section_info' ),
				$this->settings,
				array(
					'before_section' => '<div class="tabs-content ' . ( 'logos' === $active_tab ? 'active' : '' ) . '" id="qrcdr-tab-logos">',
					'after_section' => '</div>',
				)
			);

			add_settings_field(
				'watermarks',
				esc_html__( 'Watermarks', 'qrcdr' ),
				array( $this, 'watermarks_callback' ),
				$this->settings,
				'logos_panel'
			);
		}

		/**
		 * Output border radius component
		 */
		public function border_radius_callback() {
			$options = get_option( $this->options_name );

			// Gestisce la retrocompatibilità: il valore potrebbe essere un array (vecchio formato) o un numero.
			$border_radius_value = 0; // Valore di default.
			if ( isset( $options['border_radius'] ) ) {
				if ( is_array( $options['border_radius'] ) && isset( $options['border_radius']['value'] ) ) {
					$border_radius_value = $options['border_radius']['value'];
				} elseif ( is_numeric( $options['border_radius'] ) ) {
					$border_radius_value = $options['border_radius'];
				}
			}

			echo '<div class="qrcdr-range-slider-wrapper" style="border-radius: ' . esc_attr( $border_radius_value ) . 'px;">';
			// Input di tipo range.
			echo '<input 
					type="range" 
					class="qrcdr-range-slider-input" 
					name="' . esc_attr( $this->options_name ) . '[border_radius]" 
					value="' . esc_attr( $border_radius_value ) . '" 
					min="0" 
					max="30" 
					step="1" 
				  />';

			// Contenitore per mostrare il valore corrente in tempo reale.
			echo '<span class="qrcdr-range-value"><span class="qrcdr-range-slider-display">' . esc_html( $border_radius_value ) . '</span> px</span>';
			echo '</div>';

			echo '<p class="description">' . esc_html__( 'Set the border radius for buttons and inputs.', 'qrcdr' ) . '</p>';
		}

		/**
		 * Sanitize each setting field as needed
		 *
		 * @param array $input Contains all settings fields as array keys.
		 */
		public function sanitize( $input ) {

			$new_input = array();

			// 1. Sanitizzazione per border_radius (nuovo formato).
			if ( isset( $input['border_radius'] ) ) {
				$value = absint( $input['border_radius'] );
				// Assicura che il valore rientri nel range consentito (0-30).
				$new_input['border_radius'] = max( 0, min( 30, $value ) );
			} else {
				$new_input['border_radius'] = 0; // Imposta un valore predefinito sicuro.
			}

			// 3. Sanitizzazione per altri campi (metodo più specifico se non sai esattamente cosa contengono)
			if ( $input ) {
				foreach ( $input as $key => $value ) {
					if ( 'border_radius' === $key ) {
						continue; // Già gestiti sopra.
					}

					if ( is_array( $value ) ) {
						$sub_array = array();
						foreach ( $value as $sub_key => $sub_value ) {
							$sub_array[ $sub_key ] = sanitize_text_field( $sub_value );
						}
						$new_input[ $key ] = $sub_array;
					} else {
						// Per stringhe semplici che non sono HTML.
						$new_input[ $key ] = sanitize_text_field( $value );
					}
				}
			}

			return $new_input;
		}

		/**
		 * Print the Section text.
		 */
		public function print_section_info() {
		}

		/**
		 * Delete old qr callback
		 */
		public function delete_old_callback() {
			$option = $this->get_option( 'delete_old', '1 day ago' );

			$optionarray = array(
				'1 day ago' => __( '1 Day', 'qrcdr' ),
				'2 days ago' => __( '2 Days', 'qrcdr' ),
				'3 days ago' => __( '3 Days', 'qrcdr' ),
				'7 days ago' => __( '1 Week', 'qrcdr' ),
				'1 month ago' => __( '1 Month', 'qrcdr' ),
				'no' => __( 'Never', 'qrcdr' ),
			);

			echo '<select name="' . esc_attr( $this->options_name ) . '[delete_old]">';
			foreach ( $optionarray as $key => $value ) {
				printf( '<option value="' . esc_attr( $key ) . '" ' . selected( $option, $key, false ) . '>%s</option>', esc_html( $value ) ); // XSS ok.
			}
			echo '</select>';
			echo '<p>' . esc_html__( 'Set the expiration time for static QR codes created by guests', 'qrcdr' ) . '</p>';
		}

		/**
		 * Upload placeholder
		 */
		public function placeholder_callback() {
			$default = plugin_dir_url( __DIR__ ) . 'images/placeholder.svg';
			$optionplaceholder = $this->get_option( 'placeholder', $default );
			?>
			<div class="qrcdr-get-placeholder">
				<img src="<?php echo esc_url( $optionplaceholder ); ?>" alt="<?php esc_attr_e( 'Placeholder Image', 'qrcdr' ); ?>">
			</div>
			<input type="hidden" name="<?php echo esc_attr( $this->options_name ); ?>[placeholder]" class="qrcdr-placeholder" value="<?php echo esc_url( $optionplaceholder ); ?>" />
			<button class="button qrcdr-placeholder-upload"><?php esc_html_e( 'Select placeholder', 'qrcdr' ); ?></button>
			<button data-default="<?php echo esc_url( $default ); ?>" class="button qrcdr-placeholder-reset"><?php esc_html_e( 'Reset', 'qrcdr' ); ?></button>
			<?php
		}

		/**
		 * Upload watermarks
		 */
		public function watermarks_callback() {
			$get_watermarks = $this->get_option( 'watermarks', '' );
			?>
			<div class="qrcdr-get-watermarks">
			<?php
			if ( strlen( $get_watermarks ) ) {
				$watermarks_array = explode( ',', $get_watermarks );
				foreach ( $watermarks_array as $key => $value ) {
					$thumb = wp_get_attachment_image_url( $value );
					?>
					<div data-id="<?php echo esc_attr( $value ); ?>" class="qrcdr-wrap-watermark">
						<img src="<?php echo esc_url( $thumb ); ?>">
						<a href="#" class="qrcdr-remove-template">
							<svg width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16 8A8 8 0 110 8a8 8 0 0116 0zm-4.146-3.146a.5.5 0 00-.708-.708L8 7.293 4.854 4.146a.5.5 0 10-.708.708L7.293 8l-3.147 3.146a.5.5 0 00.708.708L8 8.707l3.146 3.147a.5.5 0 00.708-.708L8.707 8l3.147-3.146z" clip-rule="evenodd"/></svg>
						</a>
					</div>
					<?php
				}
			}
			?>
			</div>
			<input type="hidden" name="<?php echo esc_attr( $this->options_name ); ?>[watermarks]" class="qrcdr-watermarks" value="<?php echo esc_attr( $this->get_option( 'watermarks', '' ) ); ?>" />
			<button class="button qrcdr-watermarks-upload"><?php esc_html_e( 'Select watermarks', 'qrcdr' ); ?></button>
			<?php
		}

		/**
		 * Primary color
		 */
		public function primary_color_callback() {
			$this->render_color_picker_field(
				'primary_color',
				'#671AFF',
				__( 'Default primary color UI', 'qrcdr' )
			);
		}

		/**
		 * QR code colors
		 */
		public function qr_colors_callback() {
			$qr_color   = $this->get_option( 'qr_color', '#000000' );
			$qr_bgcolor = $this->get_option( 'qr_bgcolor', '#FFFFFF' );
			?>
			<div id="qrcdr-color-settings-root" 
				 data-qr-color="<?php echo esc_attr( $qr_color ); ?>"
				 data-qr-bgcolor="<?php echo esc_attr( $qr_bgcolor ); ?>"
				 data-name-qr-color="<?php echo esc_attr( $this->options_name . '[qr_color]' ); ?>"
				 data-name-qr-bgcolor="<?php echo esc_attr( $this->options_name . '[qr_bgcolor]' ); ?>"
			>
			<!-- React monterà qui il componente -->
			</div>
			<?php
		}

		/**
		 * Precision L, M, Q, H
		 */
		public function precision_callback() {
			$optionprecision = $this->get_option( 'precision', 'Q' );

			$optionarray = array(
				'L' => 'L - ' . __( 'Smallest', 'qrcdr' ),
				'M' => 'M - ' . __( 'Medium', 'qrcdr' ),
				'Q' => 'Q - ' . __( 'High', 'qrcdr' ),
				'H' => 'H - ' . __( 'Best', 'qrcdr' ),
			);

			echo '<select name="' . esc_attr( $this->options_name ) . '[precision]">';
			foreach ( $optionarray as $key => $value ) {
				printf( '<option value="' . esc_attr( $key ) . '" ' . selected( $optionprecision, $key, false ) . '>%s</option>', esc_html( $value ) );
			}
			echo '</select>';
		}

		/**
		 * Size
		 */
		public function size_callback() {
			?>
			<select name="<?php echo esc_attr( $this->options_name ); ?>[size]">
			<?php
			$optionsize = $this->get_option( 'size', 24 );
			for ( $i = 8; $i <= 32; $i += 4 ) {
				$value = $i * 25;
				printf( '<option value="' . esc_attr( $i ) . '" ' . selected( $optionsize, $i, false ) . '>%s</option>', esc_attr( $value ) );
			};
			?>
			</select>
			<?php
		}

		/**
		 * Map lat
		 */
		public function lat_callback() {
			$option = $this->get_option( 'lat', '40.7127837' );
			printf( '<input type="text" name="' . esc_attr( $this->options_name ) . '[lat]" value="%s" />', esc_attr( $option ) );
		}
		/**
		 * Map lng
		 */
		public function lng_callback() {
			$option = $this->get_option( 'lng', '-74.00594130000002' );
			printf( '<input type="text" name="' . esc_attr( $this->options_name ) . '[lng]" value="%s" />', esc_attr( $option ) );
		}

		/**
		 * Wrapper function around get_option
		 *
		 * @param str   $key     Options array key.
		 * @param mixed $default Optional default value.
		 * @return mixed         Option value
		 */
		public function get_option( $key = '', $default = false ) {
			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- This is a standard WPML hook for string registration.
			do_action( 'wpml_multilingual_options', $this->options_name );

			$opts = get_option( $this->options_name );

			if ( ! is_array( $opts ) ) {
				return $default;
			}
			if ( 'all' === $key ) {
				return $opts;
			}

			// Se la chiave specifica esiste nell'array delle opzioni, restituisci il suo valore.
			// Questo gestisce correttamente stringhe vuote, 0, e altri valori "falsy".
			if ( array_key_exists( $key, $opts ) ) {
				return $opts[ $key ];
			}

			// Altrimenti, restituisci il valore di default.
			return $default;
		}

		/**
		 * Rewrite permalinks on activation, after cpt registration
		 */
		public function activate_plugin() {
			// Set activation date for new installations.
			$option_name = $this->slug . '_activation_date';
			if ( false === get_option( $option_name ) ) {
				add_option( $option_name, time() );
			}
		}

		/**
		 * Check and set the installation date if it doesn't exist.
		 * This ensures that the notice timer starts for existing users who update the plugin.
		 *
		 * @return void
		 */
		public function check_installation_date() {
			$option_name = $this->slug . '_activation_date';
			if ( false === get_option( $option_name ) ) {
				add_option( $option_name, time() );
			}
		}

		/**
		 * Display the review notice in the admin dashboard.
		 *
		 * @return void
		 */
		public function display_review_notice() {
			// Verifica se siamo in una pagina di admin e se il parametro 'page' inizia con 'qrcdr-'.
			if ( ! isset( $_GET['page'] ) || strpos( sanitize_text_field( wp_unslash( $_GET['page'] ) ), 'qrcdr-' ) !== 0 ) {
				return;
			}

			// Only show notice to users who can manage options.
			if ( ! current_user_can( 'manage_options' ) ) {
				return;
			}

			$dismissed_option = $this->slug . '_review_notice_dismissed';

			// Check if the notice has been dismissed.
			if ( get_option( $dismissed_option ) ) {
				return;
			}

			$activation_option = $this->slug . '_activation_date';
			$activation_date = get_option( $activation_option );

			// Show notice only after 14 days of usage.
			if ( ! $activation_date || ( time() - $activation_date < 14 * DAY_IN_SECONDS ) ) {
				return;
			}

			// Enqueue the script for the notice.
			$this->enqueue_review_notice_script();

			// Dynamic CSS IDs and classes.
			$notice_id     = $this->slug . '-review-notice';
			$dismiss_class = $this->slug . '-dismiss-notice';
			$review_url    = 'https://wordpress.org/support/plugin/' . $this->slug . '/reviews/';
			?>
			<div id="<?php echo esc_attr( $notice_id ); ?>" class="notice notice-info is-dismissible">
				<p>
					<?php
					printf(
						/* translators: %s is the plugin name */
						esc_html__( 'Enjoying %s? Please consider leaving a 5-star review ⭐⭐⭐⭐⭐. It helps us grow and support the plugin!', 'qrcdr' ),
						'<strong>' . esc_html( $this->plugin_name ) . '</strong>'
					);
					?>
				</p>
				<p>
					<a href="<?php echo esc_url( $review_url ); ?>" class="button button-primary" target="_blank">
						<?php esc_html_e( 'Sure, I’d love to!', 'qrcdr' ); ?>
					</a>
					<a href="#" class="button button-secondary <?php echo esc_attr( $dismiss_class ); ?>">
						<?php esc_html_e( 'Maybe Later', 'qrcdr' ); ?>
					</a>
					<a href="#" class="button button-secondary <?php echo esc_attr( $dismiss_class ); ?>">
						<?php esc_html_e( 'I Already Rated It', 'qrcdr' ); ?>
					</a>
				</p>
			</div>
			<?php
		}

		/**
		 * Enqueue the JavaScript for the review notice dismissal.
		 *
		 * @return void
		 */
		private function enqueue_review_notice_script() {
			// Dynamic script handle.
			$handle     = $this->slug . '-review-notice';
			$plugin_url = plugin_dir_url( __DIR__ );

			wp_enqueue_script(
				$handle,
				$plugin_url . 'js/admin-review-notice.js', // Adjust path if necessary.
				array(),
				QRCDR_VERSION,
				true
			);

			$object_name = 'qrcdrReviewNoticeData';

			wp_localize_script(
				$handle,
				$object_name, // Use the unique object name here.
				array(
					'ajax_url'    => admin_url( 'admin-ajax.php' ),
					'nonce'       => wp_create_nonce( $this->slug . '_dismiss_review_notice_nonce' ),
					'action'      => $this->slug . '_dismiss_review_notice',
					'notice_id'   => $this->slug . '-review-notice',
					'dismiss_class' => $this->slug . '-dismiss-notice',
				)
			);
		}

		/**
		 * Handles the AJAX request to dismiss the review notice.
		 *
		 * @return void
		 */
		public function dismiss_review_notice() {
			// Dynamic nonce check and option update.
			check_ajax_referer( $this->slug . '_dismiss_review_notice_nonce', 'nonce' );
			update_option( $this->slug . '_review_notice_dismissed', true );
			wp_send_json_success();
		}
	}
}
