<?php
/**
 * Main QRcdr Functions class
 *
 * @category  PHP
 * @package   QrCdr
 * @author    Nicola Franchini <info@veno.it>
 * @link      http://veno.es/qrcdr/
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class QRcdrFn {
	/**
	 * Holds an instance of the object
	 *
	 * @var QRcdrFn|null
	 */
	protected static $instance = null;

	/**
	 * Returns the running object
	 *
	 * @return QRcdrFn
	 */
	public static function getInstance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Validates and sanitizes a URL for QR code generation.
	 *
	 * Ensures HTTP/HTTPS protocol and uses WordPress native URL sanitization.
	 *
	 * @since 1.0.0
	 *
	 * @param string $url Raw URL string to validate.
	 * @return string|false Sanitized URL string, or false if invalid.
	 */
	public function validateUrl( $url ) {
		if ( ! is_string( $url ) ) {
			return false;
		}

		$url = trim( $url );
		if ( '' === $url ) {
			return false;
		}

		// Se manca il protocollo (es. "sito.it"), aggiunge https://.
		if ( ! preg_match( '#^https?://#i', $url ) ) {
			if ( preg_match( '#^[a-z0-9+.-]+://#i', $url ) || 0 === strpos( $url, 'javascript:' ) ) {
				return false;
			}
			$url = 'https://' . ltrim( $url, '/' );
		}

		// esc_url_raw è nativa di WP: pulisce, codifica gli spazi e accetta solo http/https.
		$clean_url = esc_url_raw( $url, array( 'http', 'https' ) );

		return '' !== $clean_url ? $clean_url : false;
	}

	/**
	 * Safely retrieves a scalar string from an input array with wp_unslash protection.
	 *
	 * Prevents Array Injection vulnerabilities and eliminates unwanted magic quotes.
	 *
	 * @since 1.0.0
	 *
	 * @param array  $source Source array (e.g. $get_content or $_POST).
	 * @param string $key    Key to extract.
	 * @param bool   $trim   Whether to trim surrounding whitespace. Default true.
	 * @return string Extracted string or empty string on missing/invalid input.
	 */
	public function getString( array $source, string $key, bool $trim = true ): string {
		$val = wp_unslash( $source[ $key ] ?? '' );

		if ( ! is_scalar( $val ) ) {
			return '';
		}

		return $trim ? trim( (string) $val ) : (string) $val;
	}

	/**
	 * Normalizes and validates a telephone number according to RFC 3966 / ITU-T E.164.
	 *
	 * Removes formatting characters, strips duplicate prefixes, and normalizes "00" to "+".
	 *
	 * @since 1.0.0
	 *
	 * @param string $raw_number  Raw phone number string.
	 * @param string $raw_country Optional country dialing prefix.
	 * @return string|null Normalized phone number string, or null if invalid.
	 */
	public function normalizePhone( string $raw_number, string $raw_country = '' ): ?string {
		// Rimuove spazi, parentesi, trattini, punti e barre.
		$number  = preg_replace( '/[\s\-\.\(\)\/]/', '', trim( $raw_number ) );
		$country = preg_replace( '/[\s\-\.\(\)\/]/', '', trim( $raw_country ) );

		if ( '' === $number ) {
			return null;
		}

		// Normalizza 00 in +.
		if ( 0 === strpos( $number, '00' ) ) {
			$number = '+' . substr( $number, 2 );
		}

		// Evita duplicazioni del prefisso (+39+39 o ++).
		if ( 0 === strpos( $number, '+' ) ) {
			$final_phone = $number;
		} else {
			$country_digits = ltrim( $country, '+' );
			if ( 0 === strpos( $country_digits, '00' ) ) {
				$country_digits = substr( $country_digits, 2 );
			}
			$final_phone = ( '' !== $country_digits ) ? ( '+' . $country_digits . $number ) : $number;
		}

		return preg_match( '/^\+?[0-9*#]{3,20}$/', $final_phone ) ? $final_phone : null;
	}

	/**
	 * Validates a decimal value, converting European decimal commas to dots.
	 *
	 * Useful for GPS coordinates, prices, tax percentages, and financial values.
	 *
	 * @since 1.0.0
	 *
	 * @param string     $value Raw numerical input string.
	 * @param float|null $min   Optional minimum bound.
	 * @param float|null $max   Optional maximum bound.
	 * @return string|null Normalized decimal string with dot separator, or null if invalid.
	 */
	public function validateDecimal( string $value, ?float $min = null, ?float $max = null ): ?string {
		$cleaned   = str_replace( ',', '.', trim( $value ) );
		$float_val = filter_var( $cleaned, FILTER_VALIDATE_FLOAT );

		if ( false === $float_val ) {
			return null;
		}
		if ( null !== $min && $float_val < $min ) {
			return null;
		}
		if ( null !== $max && $float_val > $max ) {
			return null;
		}

		return $cleaned;
	}

	/**
	 * Escapes reserved characters for vCard (RFC 2426) and iCalendar (RFC 5545).
	 *
	 * Escapes backslashes, semicolons, commas, and converts newlines to literal \n.
	 *
	 * @since 1.0.0
	 *
	 * @param string $value Text to escape.
	 * @return string Escaped text.
	 */
	public function escapeText( string $value ): string {
		return str_replace(
			array( '\\', ';', ',', "\r\n", "\n", "\r" ),
			array( '\\\\', '\;', '\,', '\n', '\n', '\n' ),
			$value
		);
	}

	/**
	 * Escapes special characters for Wi-Fi MECARD / ZXing syntax.
	 *
	 * Escapes backslashes, semicolons, colons, commas, and double quotes.
	 *
	 * @since 1.0.0
	 *
	 * @param string $value String to escape (SSID or password).
	 * @return string Escaped string.
	 */
	public function escapeWifi( string $value ): string {
		return addcslashes( $value, '\\;,:\"' );
	}

	/**
	 * Safely parses ISO datetime strings or UNIX timestamps into an integer timestamp.
	 *
	 * Prevents PHP 8+ TypeErrors when passing inputs to gmdate() or date().
	 *
	 * @since 1.0.0
	 *
	 * @param string $value Date/time string or timestamp.
	 * @return int|null Integer UNIX timestamp, or null if parsing fails.
	 */
	public function parseTimestamp( string $value ): ?int {
		$val = trim( $value );
		if ( '' === $val ) {
			return null;
		}

		$ts = is_numeric( $val ) ? (int) $val : strtotime( $val );

		return false !== $ts ? $ts : null;
	}
	/**
	 * Get config value
	 *
	 * @param string $key     key to search.
	 * @param mixed  $default default value.
	 *
	 * @return mixed config value
	 */
	public function getConfig( $key, $default = false ) {
		return qrcdr_settings()->get_option( $key, $default );
	}

	/**
	 * Delete old files
	 *
	 * @param string $dir the dir to scan.
	 * @param int    $age files lifetime.
	 * @param string $ext file extension: svg, png.
	 */
	public function deleteOldFiles( $dir = 'qrcodes/', $age = 3600, $ext = 'png' ) {
		if ( file_exists( $dir ) ) {
			$ext          = strlen( $ext ) ? '.' . $ext : '';
			$now          = time();
			$search_files = glob( $dir . '*' . $ext );

			foreach ( $search_files as $file ) {
				$file_last_modified = filemtime( $file );
				$life               = $now - $file_last_modified;
				if ( $life > $age ) {
					wp_delete_file( $file );
				}
			}
		}
	}

	/**
	 * Convert hex color
	 *
	 * @param string $color_code    color to convert.
	 * @param string $default_color default color.
	 *
	 * @return int converted color
	 */
	public function hexdecColor( $color_code, $default_color = '#000000' ) {
		// If user accidentally passed along the # sign, strip it off.
		$color_code = ltrim( $color_code, '#' );

		$color_code = strlen( $color_code ) > 6 ? substr( $color_code, 0, 6 ) : $color_code;
		$color_code = strlen( $color_code ) > 3 && strlen( $color_code ) < 6 ? substr( $color_code, 0, 3 ) : $color_code;

		if ( ctype_xdigit( $color_code ) ) {
			$converted = hexdec( str_replace( '#', '0x', $color_code ) );
		} else {
			$converted = hexdec( str_replace( '#', '0x', $default_color ) );
		}
		return $converted;
	}

	/**
	 * Increases or decreases the brightness of a color by a percentage of the current brightness.
	 *
	 * @param string $get_hex_code   Supported formats: `#FFF`, `#FFFFFF`, `FFF`, `FFFFFF`.
	 * @param float  $adjust_percent A number between -1 and 1. E.g. 0.3 = 30% lighter; -0.4 = 40% darker.
	 *
	 * @return string
	 */
	public function adjustBrightness( $get_hex_code, $adjust_percent ) {
		$hex_code = ltrim( $get_hex_code, '#' );

		if ( 3 === strlen( $hex_code ) ) {
			$hex_code = $hex_code[0] . $hex_code[0] . $hex_code[1] . $hex_code[1] . $hex_code[2] . $hex_code[2];
		}

		$hex_code = array_map( 'hexdec', str_split( $hex_code, 2 ) );

		foreach ( $hex_code as &$color ) {
			$adjustable_limit = $adjust_percent < 0 ? $color : 255 - $color;
			$adjust_amount    = ceil( $adjustable_limit * $adjust_percent );

			$color = str_pad( dechex( $color + $adjust_amount ), 2, '0', STR_PAD_LEFT );
		}
		return '#' . implode( $hex_code );
	}

	/**
	 * Convert color hex to an RGB array.
	 *
	 * @param string $html_code The hex color to convert.
	 * @return array An associative array with 'r', 'g', 'b' keys.
	 */
	public function HTMLToRGB( $html_code ) {
		if ( '#' === $html_code[0] ) {
			$html_code = substr( $html_code, 1 );
		}

		if ( 3 === strlen( $html_code ) ) {
			$html_code = str_repeat( $html_code[0], 2 ) . str_repeat( $html_code[1], 2 ) . str_repeat( $html_code[2], 2 );
		}

		$r = hexdec( substr( $html_code, 0, 2 ) );
		$g = hexdec( substr( $html_code, 2, 2 ) );
		$b = hexdec( substr( $html_code, 4, 2 ) );

		return array(
			'r' => $r,
			'g' => $g,
			'b' => $b,
		);
	}

	/**
	 * Converts an RGB color array to an HSL object.
	 *
	 * @param array $rgb Associative array with 'r', 'g', 'b' keys (0-255).
	 * @return object Object with 'h' (0-360), 's' (0-100), 'l' (0-100) properties.
	 */
	public function RGBToHSL( array $rgb ) {
		$r = $rgb['r'] / 255;
		$g = $rgb['g'] / 255;
		$b = $rgb['b'] / 255;

		$max = max( $r, $g, $b );
		$min = min( $r, $g, $b );

		$h = 0;
		$s = 0;
		$l = ( $max + $min ) / 2;

		if ( $max !== $min ) {
			$d = $max - $min;
			$s = $l > 0.5 ? $d / ( 2 - $max - $min ) : $d / ( $max + $min );

			switch ( $max ) {
				case $r:
					$h = ( $g - $b ) / $d + ( $g < $b ? 6 : 0 );
					break;
				case $g:
					$h = ( $b - $r ) / $d + 2;
					break;
				case $b:
					$h = ( $r - $g ) / $d + 4;
					break;
			}
			$h /= 6;
		}

		return (object) array(
			'h' => round( $h * 360 ),
			's' => round( $s * 100 ),
			'l' => round( $l * 100 ),
		);
	}

	/**
	 * Sanitizes the QR style payload before it reaches the SVG renderer.
	 *
	 * The generator is exposed through public AJAX and REST endpoints, so every
	 * style field must be validated here instead of trusting the browser form.
	 *
	 * @param array $style Raw style data.
	 * @return array Sanitized style data.
	 */
	public function sanitizeStyle( $style ) {
		$style = is_array( $style ) ? $style : array();
		$clean = array();

		// Frames: only keys from get_frames(), plus the external "none" sentinel.
		$frames = qrcdr_patterns()->get_frames();
		$frame  = isset( $style['outer_frame'] ) && is_string( $style['outer_frame'] ) ? $style['outer_frame'] : 'none';

		$clean['outer_frame'] = isset( $frames[ $frame ] ) ? $frame : 'none';

		// Patterns and markers: direct lookup against the dynamic maps.
		$patterns_lib = qrcdr_patterns()->get_patterns();
		$patterns     = isset( $patterns_lib['patterns'] ) && is_array( $patterns_lib['patterns'] ) ? $patterns_lib['patterns'] : array();
		$markers      = isset( $patterns_lib['markers'] ) && is_array( $patterns_lib['markers'] ) ? $patterns_lib['markers'] : array();

		if ( isset( $style['pattern'] ) && is_string( $style['pattern'] ) && isset( $patterns[ $style['pattern'] ] ) ) {
			$clean['pattern'] = $style['pattern'];
		}

		if ( isset( $style['marker_out'] ) && is_string( $style['marker_out'] ) && isset( $markers[ $style['marker_out'] ] ) ) {
			$clean['marker_out'] = $style['marker_out'];
		}

		// The base renderer resolves marker_in against the patterns map.
		if ( isset( $style['marker_in'] ) && is_string( $style['marker_in'] ) && isset( $patterns[ $style['marker_in'] ] ) ) {
			$clean['marker_in'] = $style['marker_in'];
		}

		// Colors: hex only, they are printed directly into SVG attributes.
		$color_keys = array(
			'backcolor',
			'frontcolor',
			'labelcolor',
			'framecolor',
			'marker_out_color',
			'marker_in_color',
			'gradient_color',
			'marker_top_right_outline',
			'marker_top_right_center',
			'marker_bottom_left_outline',
			'marker_bottom_left_center',
		);

		foreach ( $color_keys as $key ) {
			if ( isset( $style[ $key ] ) && is_string( $style[ $key ] ) ) {
				$color = sanitize_hex_color( $style[ $key ] );

				if ( $color ) {
					$clean[ $key ] = $color;
				}
			}
		}

		// Booleans: only store enabled flags, so isset() checks stay truthful.
		$boolean_keys = array(
			'transparent',
			'transparent_code',
			'negative_qr',
			'gradient',
			'markers_color',
			'radial',
			'no_logo_bg',
			'different_markers_color',
			'custom_frame_color',
		);

		foreach ( $boolean_keys as $key ) {
			if ( isset( $style[ $key ] ) && rest_sanitize_boolean( $style[ $key ] ) ) {
				$clean[ $key ] = true;
			}
		}

		// Label font: keep only keys from the fonts list. SVG fonts must exist
		// inside the plugin fonts directory; other entries fall back to text.
		if ( isset( $style['label_font'] ) && is_string( $style['label_font'] ) ) {
			$font  = sanitize_file_name( wp_basename( $style['label_font'] ) );
			$fonts = qrcdr_fonts()->get_fonts();

			if ( is_array( $fonts ) && '' !== $font && isset( $fonts[ $font ] ) ) {
				$is_svg = '.svg' === substr( $font, -4 );

				if ( ! $is_svg || file_exists( dirname( QRCDR_PLUGIN_FILE ) . '/lib/fonts/' . $font ) ) {
					$clean['label_font'] = $font;
				}
			}
		}

		// Frame label: plain text, capped length.
		if ( isset( $style['framelabel'] ) && is_scalar( $style['framelabel'] ) ) {
			$label = trim( sanitize_text_field( (string) $style['framelabel'] ) );

			if ( '' !== $label ) {
				$clean['framelabel'] = wp_html_excerpt( $label, 120, '' );
			}
		}

		// Numeric ranges.
		if ( isset( $style['size'] ) && is_numeric( $style['size'] ) ) {
			$clean['size'] = max( 4, min( 32, (int) $style['size'] ) );
		}

		if ( isset( $style['logo_size'] ) && is_numeric( $style['logo_size'] ) ) {
			$clean['logo_size'] = max( 50, min( 100, (int) $style['logo_size'] ) );
		}

		if ( isset( $style['label_text_size'] ) && is_numeric( $style['label_text_size'] ) ) {
			$clean['label_text_size'] = max( 50, min( 100, (float) $style['label_text_size'] ) );
		}

		// Error correction level.
		if ( isset( $style['level'] ) && is_string( $style['level'] ) ) {
			$level = strtoupper( sanitize_text_field( $style['level'] ) );

			if ( in_array( $level, array( 'L', 'M', 'Q', 'H' ), true ) ) {
				$clean['level'] = $level;
			}
		}

		// Logo: data URI, attachment, uploads URL or remote URL.
		if ( isset( $style['optionlogo'] ) ) {
			$logo = $this->resolveLogo( $style['optionlogo'] );

			if ( false !== $logo ) {
				$clean['optionlogo'] = $logo;
			}
		}

		// Background image: only validated data URIs and internal placeholders.
		if ( isset( $style['bg_image'] ) && is_string( $style['bg_image'] ) ) {
			$bg_image = trim( $style['bg_image'] );

			if ( false !== strpos( $bg_image, '__BG_PLACEHOLDER__' ) || false !== strpos( $bg_image, '__FILE_BG_UPLOAD__' ) ) {
				$clean['bg_image'] = $bg_image;
			} elseif ( 0 === stripos( $bg_image, 'data:image/' ) ) {
				$bg_image = $this->resolveLogo(
					$bg_image,
					array(
						'allow_remote' => false,
						'allow_svg'    => false,
					)
				);

				if ( false !== $bg_image ) {
					$clean['bg_image'] = $bg_image;
				}
			}
		}

		/**
		 * Filters the sanitized QR style payload.
		 *
		 * @param array $clean Sanitized style.
		 * @param array $style Original style.
		 */
		return apply_filters( 'qrcdr_sanitized_style', $clean, $style );
	}

	/**
	 * Resolves a logo reference into a safe base64 data URI.
	 *
	 * Accepted inputs: data URIs, attachment IDs (local or offloaded files),
	 * URLs inside the uploads directory, public remote URLs and the internal
	 * upload placeholders. Direct filesystem paths are rejected.
	 *
	 * @param mixed $input Logo reference (attachment ID, URL or data URI).
	 * @param array $args  Optional limits: max_bytes, max_dimension, allow_remote, allow_svg.
	 * @return string|false Data URI for the SVG renderer, or false.
	 */
	public function resolveLogo( $input, $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'max_bytes'     => 2 * 1024 * 1024,
				'max_dimension' => 4096,
				'allow_remote'  => true,
				'allow_svg'     => true,
			)
		);

		if ( is_int( $input ) ) {
			$input = (string) $input;
		}

		if ( ! is_string( $input ) ) {
			return false;
		}

		$input = trim( $input );

		if ( '' === $input || 0 === strcasecmp( $input, 'none' ) ) {
			return false;
		}

		// Internal upload placeholders are resolved later by the caller.
		if ( false !== strpos( $input, '__LOGO_PLACEHOLDER__' ) || false !== strpos( $input, '__FILE_LOGO_UPLOAD__' ) ) {
			return $input;
		}

		static $cache = array();

		$cache_key = md5( $input );

		if ( isset( $cache[ $cache_key ] ) ) {
			return $cache[ $cache_key ];
		}

		$resolved = false;

		if ( 0 === stripos( $input, 'data:image/' ) ) {
			$resolved = $this->resolveLogoDataUri( $input, $args );
		} elseif ( ctype_digit( $input ) ) {
			$resolved = $this->resolveLogoAttachment( absint( $input ), $args );
		} elseif ( filter_var( $input, FILTER_VALIDATE_URL ) ) {
			$resolved = $this->resolveLogoUrl( $input, $args );
		}

		if ( is_string( $resolved ) && '' !== $resolved ) {
			$cache[ $cache_key ] = $resolved;
		}

		return $resolved;
	}

	/**
	 * Validates and normalizes a logo data URI.
	 *
	 * @param string $input Data URI.
	 * @param array  $args  Resolver limits.
	 * @return string|false Data URI, or false.
	 */
	private function resolveLogoDataUri( $input, $args ) {
		if ( ! preg_match( '#^data:image/(png|jpe?g|gif|webp|svg\+xml);base64,#i', $input, $matches ) ) {
			return false;
		}

		$is_svg = 'svg+xml' === strtolower( $matches[1] );

		if ( $is_svg && empty( $args['allow_svg'] ) ) {
			return false;
		}

		$separator = strpos( $input, ',' );

		if ( false === $separator ) {
			return false;
		}

		$binary = base64_decode( preg_replace( '/\s+/', '', substr( $input, $separator + 1 ) ), true );

		if ( false === $binary || '' === $binary || strlen( $binary ) > $args['max_bytes'] ) {
			return false;
		}

		return $this->buildLogoDataUri( $binary, $args, $is_svg );
	}

	/**
	 * Resolves an attachment ID, falling back to its URL for offloaded media.
	 *
	 * @param int   $id   Attachment ID.
	 * @param array $args Resolver limits.
	 * @return string|false Data URI, or false.
	 */
	private function resolveLogoAttachment( $id, $args ) {
		if ( $id < 1 ) {
			return false;
		}

		$path = get_attached_file( $id );

		if ( is_string( $path ) && '' !== $path && file_exists( $path ) ) {
			return $this->readLogoFile( $path, $args );
		}

		return $this->resolveLogoUrl( (string) wp_get_attachment_url( $id ), $args );
	}

	/**
	 * Resolves a logo URL: local uploads first, then remote (S3/CDN).
	 *
	 * @param string $url  Logo URL.
	 * @param array  $args Resolver limits.
	 * @return string|false Data URI, or false.
	 */
	private function resolveLogoUrl( $url, $args ) {
		$url = esc_url_raw( (string) $url, array( 'http', 'https' ) );

		if ( ! $url ) {
			return false;
		}

		$uploads = wp_upload_dir();

		if (
			empty( $uploads['error'] ) &&
			! empty( $uploads['basedir'] ) &&
			! empty( $uploads['baseurl'] ) &&
			0 === strpos( $url, $uploads['baseurl'] )
		) {
			$path = str_replace( $uploads['baseurl'], $uploads['basedir'], $url );
			$real = realpath( $path );
			$base = realpath( $uploads['basedir'] );

			if ( false !== $real && false !== $base && 0 === strpos( $real, trailingslashit( $base ) ) ) {
				return $this->readLogoFile( $real, $args );
			}
		}

		return $this->readLogoUrl( $url, $args );
	}

	/**
	 * Reads a local logo file and validates it.
	 *
	 * @param string $path Local file path.
	 * @param array  $args Resolver limits.
	 * @return string|false Data URI, or false.
	 */
	private function readLogoFile( $path, $args ) {
		if ( ! is_string( $path ) || '' === $path || ! is_file( $path ) || ! is_readable( $path ) ) {
			return false;
		}

		$size = filesize( $path );

		if ( false === $size || $size < 1 || $size > $args['max_bytes'] ) {
			return false;
		}

		$binary = file_get_contents( $path );

		if ( false === $binary || '' === $binary ) {
			return false;
		}

		return $this->buildLogoDataUri( $binary, $args );
	}

	/**
	 * Downloads a remote logo (S3/CDN) with SSRF protection and size limits.
	 *
	 * @param string $url  Remote URL.
	 * @param array  $args Resolver limits.
	 * @return string|false Data URI, or false.
	 */
	private function readLogoUrl( $url, $args ) {
		if ( empty( $args['allow_remote'] ) || ! function_exists( 'wp_safe_remote_get' ) ) {
			return false;
		}

		$url = esc_url_raw( (string) $url, array( 'http', 'https' ) );

		if ( ! $url ) {
			return false;
		}

		$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );

		if ( '' === $host ) {
			return false;
		}

		/**
		 * Filters the host allowlist for remote logos.
		 *
		 * Leave empty to accept any public host (private IPs and localhost are
		 * always blocked by wp_safe_remote_get). Return an array of hosts to
		 * restrict downloads to specific CDN domains.
		 *
		 * @param array  $hosts Allowed hosts. Empty means no restriction.
		 * @param string $url   Logo URL being resolved.
		 */
		$allowed_hosts = apply_filters( 'qrcdr_logo_allowed_hosts', array(), $url );

		if ( is_array( $allowed_hosts ) && ! empty( $allowed_hosts ) ) {
			$allowed_hosts = array_map( 'strtolower', array_map( 'strval', $allowed_hosts ) );

			if ( ! in_array( $host, $allowed_hosts, true ) ) {
				return false;
			}
		}

		if ( function_exists( 'wp_http_validate_url' ) && ! wp_http_validate_url( $url ) ) {
			return false;
		}

		$response = wp_safe_remote_get(
			$url,
			array(
				'timeout'             => 5,
				'redirection'         => 2,
				'limit_response_size' => (int) $args['max_bytes'] + 1,
			)
		);

		if ( is_wp_error( $response ) ) {
			return false;
		}

		$code = (int) wp_remote_retrieve_response_code( $response );

		if ( $code < 200 || $code > 299 ) {
			return false;
		}

		$binary = wp_remote_retrieve_body( $response );

		if ( ! is_string( $binary ) || '' === $binary || strlen( $binary ) > $args['max_bytes'] ) {
			return false;
		}

		// Remote SVG is rejected: active content should only come from the site.
		$args['allow_svg'] = false;

		return $this->buildLogoDataUri( $binary, $args );
	}

	/**
	 * Builds and validates a data URI from binary image data.
	 *
	 * @param string $binary     Image bytes.
	 * @param array  $args       Resolver limits.
	 * @param bool   $force_svg  Whether the input was declared as SVG.
	 * @return string|false Data URI, or false.
	 */
	private function buildLogoDataUri( $binary, $args, $force_svg = false ) {
		$mime = '';

		if ( ! $force_svg && function_exists( 'getimagesizefromstring' ) ) {
			$info = @getimagesizefromstring( $binary );

			if ( is_array( $info ) && isset( $info[0], $info[1], $info[2] ) ) {
				$mime = image_type_to_mime_type( $info[2] );

				if ( ! in_array( $mime, array( 'image/png', 'image/jpeg', 'image/gif', 'image/webp' ), true ) ) {
					return false;
				}

				if ( $info[0] < 1 || $info[1] < 1 || $info[0] > $args['max_dimension'] || $info[1] > $args['max_dimension'] ) {
					return false;
				}
			}
		}

		if ( '' === $mime ) {
			if ( empty( $args['allow_svg'] ) || ! $this->isSafeSvg( $binary ) ) {
				return false;
			}

			$mime = 'image/svg+xml';
		}

		return 'data:' . $mime . ';base64,' . base64_encode( $binary );
	}

	/**
	 * Checks that a binary looks like a passive SVG document.
	 *
	 * @param string $binary Image bytes.
	 * @return bool
	 */
	private function isSafeSvg( $binary ) {
		$head = ltrim( preg_replace( '/^\xEF\xBB\xBF/', '', $binary ) );

		if ( '' === $head ) {
			return false;
		}

		if ( 0 !== stripos( $head, '<svg' ) && ( 0 !== stripos( $head, '<?xml' ) || false === stripos( $head, '<svg' ) ) ) {
			return false;
		}

		if ( preg_match( '/<script|javascript:|<foreignObject|\son(?:load|error|click|mouseover)\s*=/i', $binary ) ) {
			return false;
		}

		return true;
	}
}
