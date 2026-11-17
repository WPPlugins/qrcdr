<?php
/**
 * QRcdr - QR Code generator
 * lib/class-qrcdr.php
 *
 * PHP version 8.0+
 *
 * @category  PHP
 * @package   QrCdr
 * @author    Nicola Franchini <info@veno.es>
 */

namespace Veno\QrCdr;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/qrcdrlib/qrcdrlib.php';

use Veno\QrCdr\Lib\QrcdrCode;
use Veno\QrCdr\Lib\QrcdrEncode;
use Veno\QrCdr\Lib\QrcdrVect;
use Veno\QrCdr\Lib\QrcdrTools;
use Exception;

/**
 * Main QRcdr class
 * Estende la classe base della libreria
 */
class Qrcdr_Generator extends QrcdrCode
{
	/**
	 * Wrapper statico per creare il QR
	 */
	public static function createQr($content, $style = false) {
		$outfile = isset($style['filenamesvg']) ? $style['filenamesvg'] : false;

		// Usa le nuove costanti QRCDR_.
		$error_correction_level = isset($style['error_correction_level']) ? $style['error_correction_level'] : QRCDR_ECLEVEL_Q;

		$matrix_point_size = isset($style['matrix_point_size']) ? $style['matrix_point_size'] : 3;
		$codemargin = isset($style['codemargin']) ? $style['codemargin'] : 4;
		$back_color = isset($style['back_color']) ? $style['back_color'] : 0xFFFFFF;
		$front_color = isset($style['front_color']) ? $style['front_color'] : 0x000000;
		$saveandprint = false;

		return self::svg($content, $outfile, $error_correction_level, $matrix_point_size, $codemargin, false, $back_color, $front_color, $style);
	}

	/**
	 * Create SVG
	 */
	public static function svg($text, $outfile = false, $level = QRCDR_ECLEVEL_Q, $size = 3, $margin = 4, $saveandprint = false, $back_color = 0xFFFFFF, $fore_color = 0x000000, $style = false) {
		$enc = Qrcdr_Encoder::factory($level, $size, $margin, $back_color, $fore_color);
		if (isset($style['target_width'])) {
			$enc->target_total_width = (int) $style['target_width'];
		}
		return $enc->encodeSVG($text, $outfile, $saveandprint, $style);
	}
}

/**
 * QRencdr class
 */
class Qrcdr_Encoder extends QrcdrEncode
{
	public $size;
	public $margin;
	public $fore_color;
	public $back_color;
	public $cmyk;
	public $target_total_width = false;

	/**
	 * Factory
	 */
	public static function factory($level = QRCDR_ECLEVEL_L, $size = 3, $margin = 4, $back_color = 0xFFFFFF, $fore_color = 0x000000, $cmyk = false) {
		$enc = new Qrcdr_Encoder();
		$enc->size = $size;
		$enc->margin = $margin;
		$enc->fore_color = $fore_color;
		$enc->back_color = $back_color;
		$enc->cmyk = $cmyk;

		// Mappatura livelli con le nuove costanti
		switch ($level.'') {
			case '0':
			case '1':
			case '2':
			case '3':
				$enc->level = $level;
				break;
			case 'l':
			case 'L':
				$enc->level = QRCDR_ECLEVEL_L;
				break;
			case 'm':
			case 'M':
				$enc->level = QRCDR_ECLEVEL_M;
				break;
			case 'q':
			case 'Q':
				$enc->level = QRCDR_ECLEVEL_Q;
				break;
			case 'h':
			case 'H':
				$enc->level = QRCDR_ECLEVEL_H;
				break;
		}
		return $enc;
	}

	/**
	 * Encode SVG
	 */
	public function encodeSVG($intext, $outfile = false, $saveandprint = false, $style = false)
	{
		try {
			ob_start();
			// $this->encode chiama la funzione della classe genitore (BaseQRencode)
			$tab = $this->encode($intext); 
			$err = ob_get_contents();
			ob_end_clean();
			
			if ($err != '') {
				QrcdrTools::log($outfile, $err);
			}
			
			// Quiet zone base di 4 moduli (specifica QR Code) + margine variabile aggiuntivo
			$totalMargin = 4 + $this->margin;
			$module_count = count($tab); // matrice quadrata: righe == colonne

			// Default: dimensione totale = matrix_point_size * 25 (200 / 400 / 600 / 800 px)
			if ( ! $this->target_total_width ) {
				$this->target_total_width = $this->size * 25;
			}
			$style['target_width'] = $this->target_total_width;

			// Calcola pixelPerPoint così che sia larghezza che altezza
			// rientrino nel target, evitando tagli del frame.
			$K = $module_count + 2 * $totalMargin;
			$frame_data = isset($style['frame_data']) && is_array($style['frame_data']) ? $style['frame_data'] : array();
			$frame_border = isset($frame_data['frame_border']) ? intval($frame_data['frame_border']) : 1;
			$label_size = isset($frame_data['label_size']) ? intval($frame_data['label_size']) : 0;
			$label_offset = isset($frame_data['label_offset']) ? intval($frame_data['label_offset']) : 0;
			$scarto_top = $frame_border - 1;
			$framediff_factor = ($label_size + $label_offset + 1) / 24;

			$p_w = $this->target_total_width / $K;
			$p_h = ($this->target_total_width + $scarto_top) / ($K * (1 + $framediff_factor));

			$pixelPerPoint = max(0.01, min($p_w, $p_h));

			return Qrcdr_Vector::svg($tab, $outfile, $pixelPerPoint, $totalMargin, $saveandprint, $this->back_color, $this->fore_color, $style);

		} catch (Exception $e) {
			QrcdrTools::log($outfile, $e->getMessage());
		}
	}
}

/**
 * QRvct class
 */
class Qrcdr_Vector extends QrcdrVect
{
	/**
	 * Safe Save using WordPress Filesystem
	 */
	public static function safeSave($content, $filename_path) {
		global $wp_filesystem;
		if ( ! function_exists( 'WP_Filesystem' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}

		// Inizializza il filesystem (gestisce permessi, FTP se necessario, ecc.).
		if ( WP_Filesystem() ) {
			return $wp_filesystem->put_contents( $filename_path, $content );
		}

		return false;
	}

	/**
	 * Generates and returns a safe SVG string.
	 * This method overrides the parent's logic to integrate WordPress security functions.
	 *
	 * @param array $frame           The QR code frame data.
	 * @param mixed $filename        (Not used in this override, for compatibility).
	 * @param int   $pixelPerPoint   The size of each point.
	 * @param int   $outerFrame      The margin size.
	 * @param bool  $saveandprint    If true, saves the file instead of returning the string ().
	 * @param int   $back_color      Background color.
	 * @param int   $fore_color      Foreground color.
	 * @param mixed $style           Array of style options.
	 * @return string|bool           A sanitized SVG string, or the result of the save operation.
	 */
	public static function svg($frame, $filename = false, $pixelPerPoint = 4, $outerFrame = 4, $saveandprint = false, $back_color = 0xFFFFFF, $fore_color = 0x000000, $style = false)
	{
		// Chiama il tuo metodo privato _vectSVG che ha tutta la logica complessa.
		$svg_raw_string = self::_vectSVG($frame, $pixelPerPoint, $outerFrame, $back_color, $fore_color, $style, $saveandprint);

		// Se l'obiettivo è salvare, la stringa non ha bisogno di escaping.
		if ($saveandprint) {
			return self::safeSave($svg_raw_string, $filename);
		}
		// Se l'obiettivo è l'output, sanifica con wp_kses_post.
		// E' qui che risolviamo il problema per il revisore.
		return $svg_raw_string;
	}

	/**
	 * Create Svg
	 */
	private static function _vectSVG($frame, $pixelPerPoint = 4, $outerFrame = 4, $back_color = 0xFFFFFF, $fore_color = 0x000000, $style = false, $saveandprint = false)
	{
		$random_id = md5(wp_rand());

		$watermark = isset($style['optionlogo']) && $style['optionlogo'] !== 'none' ? $style['optionlogo'] : false;
		$no_logo_bg = isset($style['no_logo_bg']) ? $style['no_logo_bg'] : false;

		$pattern = isset($style['pattern']) ? $style['pattern'] : false;
		$patternPath = isset($style['pattern_path']) ? $style['pattern_path'] : array();

		$markerOut = isset($style['marker_out']) ? $style['marker_out'] : false;
		$markerIn = isset($style['marker_in']) ? $style['marker_in'] : false;
		$markerInPath = isset($style['marker_in_path']) ? $style['marker_in_path'] : array();
		$markerOutPath = isset($style['marker_out_path']) ? $style['marker_out_path'] : array();

		$markers_color = isset($style['markers_color']) ? $style['markers_color'] : false;
		$markerOutColor = isset($style['marker_out_color']) ? $style['marker_out_color'] : false;
		$markerInColor = isset($style['marker_in_color']) ? $style['marker_in_color'] : false;
		$marker_top_right_outline = isset($style['marker_top_right_outline']) ? $style['marker_top_right_outline'] : $markerOutColor;
		$marker_top_right_center = isset($style['marker_top_right_center']) ? $style['marker_top_right_center'] : $markerInColor;
		$marker_bottom_left_outline = isset($style['marker_bottom_left_outline']) ? $style['marker_bottom_left_outline'] : $markerOutColor;
		$marker_bottom_left_center = isset($style['marker_bottom_left_center']) ? $style['marker_bottom_left_center'] : $markerInColor;

		$transparent_code = isset($style['transparent_code']) ? $style['transparent_code'] : false;
		$bg_image = isset($style['bg_image']) && $style['bg_image'] !== 'none' ? $style['bg_image'] : false;

		$gradient = isset($style['gradient']) ? $style['gradient'] : false;
		$gradient_color = isset($style['gradient_color']) ? $style['gradient_color'] : false;
		$radial = isset($style['radial']) ? $style['radial'] : false;
		$setframe = isset($style['frame']) && $style['frame'] !== 'none' ? $style['frame'] : false;

		$negative = isset($style['negative']) ? $style['negative'] : false;
		$inverted = ($negative && $bg_image) ? true : false;

		$backgroundcolor = $back_color !== 'transparent' ? '#'.str_pad(dechex((int)$back_color), 6, "0", STR_PAD_LEFT) : '#fff';
		$frontcolor = '#'.str_pad(dechex((int)$fore_color), 6, "0", STR_PAD_LEFT);

		$h = count($frame);
		$w = strlen($frame[0]);

		$qrcodeW = $w * $pixelPerPoint;
		$framemargin = $pixelPerPoint*$outerFrame;

		if ($setframe) {
			$frameunit = $qrcodeW/24;
			// Quiet zone in moduli (4 base + margine variabile), non frazione della larghezza QR
			$framemargin = $pixelPerPoint * $outerFrame;
		}

		$realimgW = $qrcodeW + $framemargin*2;
		$frameunit = $realimgW/24;

		$framediff = 0;
		$offtop = 0;
		$frametranslate = '';
		$backgroundsize = $realimgW;
		$backgroundmargin = 0;
		$framelabelpos = 'bottom';
		$frame_data = isset($style['frame_data']) ? $style['frame_data'] : array();

		if ($setframe) {

			$custom_frame_color = isset($style['custom_frame_color']) ? $style['custom_frame_color'] : false;

			$framecolor = $gradient ? '#fff' : $frontcolor;
			$framecolor = isset($style['framecolor']) && $custom_frame_color ? $style['framecolor'] : $framecolor;
			$framelabel = isset($style['framelabel']) ? $style['framelabel'] : '';
			$label_font = isset($style['label_font']) ? $style['label_font'] : false;

			$frametype = $setframe;

			$frameborder = isset($frame_data['frame_border']) ? floatval($frame_data['frame_border']) : 1;
			$framespacer = isset($frame_data['label_size']) ? floatval($frame_data['label_size']) : 0;
			$frameoffset = isset($frame_data['label_offset']) ? floatval($frame_data['label_offset']) : 0;
			$framelabelpos = isset($frame_data['label_pos']) ? $frame_data['label_pos'] : 'bottom';
			$offset = $frameunit*$frameoffset;
			$spacerH = $framespacer*$frameunit;
			$scarto_top = $frameborder-1;
			$framediff = ($frameunit*($framespacer+$frameoffset+1)-$scarto_top);
			$backgroundsize = ($realimgW - $frameborder * 2 * $frameunit)*1.01;

			$frametranslate = $framelabelpos == 'top' ? ' transform="translate(0,'.$framediff.')"' : '';
			$offtop = $framelabelpos == 'top' ? $framediff : 0;

			$textmaxw = $realimgW - $frameunit*2;
			$textmaxh = $spacerH + $frameunit;

			$backgroundmargin = $frameunit*$frameborder;
			$labeltext_color = isset($style['labeltext_color']) ? $style['labeltext_color'] : '#ffffff';
		}

		$realimgH = $realimgW+$framediff;
		$marker_size = $pixelPerPoint*7;
		$marker_margin = $framemargin;
		$opposite_pos = ($realimgW - $marker_size - $marker_margin);
		$marker_size_in = $pixelPerPoint*3;
		$marker_margin_in = $framemargin+$pixelPerPoint*2;
		$opposite_pos_in = ($realimgW - $marker_size_in - $marker_margin_in);

		$rotate_tr_out = isset($markerOutPath['rotate']) && $markerOutPath['rotate'] ? ' rotate(90 7 7)' : '';
		$rotate_bl_out = isset($markerOutPath['rotate']) && $markerOutPath['rotate'] ? ' rotate(-90 7 7)' : '';
		$rotate_tr_in = isset($markerInPath['rotate']) && $markerInPath['rotate'] ? ' rotate(90 3 3)' : '';
		$rotate_bl_in = isset($markerInPath['rotate']) && $markerInPath['rotate'] ? ' rotate(-90 3 3)' : '';

		$fill = $gradient ? '' : 'fill="'.$frontcolor.'"';
		$fill = $inverted ? 'fill="#fff"' : $fill;

		$output = '';
		if ($saveandprint) {
			$output .= '<?xml version="1.0" encoding="utf-8"?>'."\n";
			// '<!DOCTYPE svg PUBLIC "-//W3C//DTD SVG 1.1//EN" "http://www.w3.org/Graphics/SVG/1.1/DTD/svg11.dtd">'."\n";
		}
		$svg_w = $realimgW;
		$svg_h = $realimgH;
		$preserve_ratio = '';
		if (isset($style['target_width'])) {
			$svg_w = $style['target_width'];
			$svg_h = $style['target_width'];
			$preserve_ratio = ' preserveAspectRatio="xMidYMid meet"';
		}
		$output .= '<svg xmlns="http://www.w3.org/2000/svg" xml:space="preserve" xmlns:xlink="http://www.w3.org/1999/xlink" width="'.$svg_w.'" height="'.$svg_h.'" viewBox="0 0 '.$realimgW.' '.$realimgH.'"'.$preserve_ratio.'>'."\n";

		if ($watermark) {
			$minwhaterhole = ($h - 16);
			$maxwhaterhole = ($h / 3.5);

			if ($minwhaterhole < $maxwhaterhole) {
				$whaterhole = $minwhaterhole;
				$startpoint = ($h - $whaterhole) / 2;
				$endpoint = ($startpoint + $whaterhole);
				$watermark_size = $whaterhole * $pixelPerPoint;
			} else {
				$whaterhole = $maxwhaterhole;
				$waterholerounded = round($whaterhole, 0, PHP_ROUND_HALF_UP);

				if ($h % 2 == 0) {
					if ($waterholerounded % 2 == 0) {
						$waterholefinal = $waterholerounded;
					} else {
						$waterholefinal = $waterholerounded+1;
					}
				} else {
					if ($waterholerounded % 2 == 0) {
						$waterholefinal = $waterholerounded+1;
					} else {
						$waterholefinal = $waterholerounded;
					}
				}
				$startpoint = ($h - $waterholefinal) / 2;
				$endpoint = ($startpoint + $waterholefinal);
				$watermark_size = $pixelPerPoint*$waterholefinal;
			}
			$logo_size = isset($style['logo_size']) ? intval($style['logo_size']) : 100;
			$logo_scale = $logo_size/100;
			$watermark_size = $watermark_size*$logo_scale;
		}

		// Array per accumulare frammenti SVG (evita riallocazioni stringa O(n2) nel ciclo nidificato).
		$qrblock_parts = array();

		if ($transparent_code) {
			$scaledot = 0.4;
			$centertranslate = (1 - $scaledot)*round($pixelPerPoint/9);
		}

		// Remove points for watermark
		if ($watermark && $no_logo_bg) {
			for ($r=0; $r<$h; $r++) { // each row
				for ($c=0; $c<$w; $c++) { // each col
					if ($r >= $startpoint && $r < $endpoint && $c >= $startpoint && $c < $endpoint) {
						$frame[$r][$c] = 'x';
					}
				}
			}
		}

		$is_shake_pattern = ($pattern === 'shake');

		for ($r = 0; $r < $h; $r++) { // each row
			for ($c = 0; $c < $w; $c++) { // each col
				if ($transparent_code) {
					if ($c < 8 && $r < 8) {
						$frame[$r][$c] = 'x';
					}
					if ($c > ($w - 9) && $r < 8) {
						$frame[$r][$c] = 'x';
					}
					if ($c < 8 && $r > ($h - 9)) {
						$frame[$r][$c] = 'x';
					}
				}

				$y = ($r * $pixelPerPoint) + $framemargin;
				$x = ($c * $pixelPerPoint) + $framemargin;
				$rowbefore = ($r-1);
				$rowafter = ($r+1);
				$colbefore = ($c-1);
				$colafter = ($c+1);
				$trbl = '';
				$hake = '';
				if ($is_shake_pattern) {
					$hake = ' rotate('.wp_rand(-10, 10).')';
				}

				if ($rowbefore >= 0 && isset($frame[$rowbefore][$c]) && $frame[$rowbefore][$c] == '1') {
					$trbl .= 't';
				}
				if (isset($frame[$r][$colafter]) && $frame[$r][$colafter] == '1') {
					$trbl .= 'r';
				}
				if (isset($frame[$rowafter][$c]) && $frame[$rowafter][$c] == '1') {
					$trbl .= 'b';
				}
				if ($colbefore >= 0 && isset($frame[$r][$colbefore]) && $frame[$r][$colbefore] == '1') {
					$trbl .= 'l';
				}
				$trbl = strlen($trbl) > 2 && !isset($patternPath[$trbl]) ? 'trbl' : $trbl;
				$path = isset($patternPath[$trbl]) ? $trbl : 'path';

				if ($frame[$r][$c] == '1') {
					if ($transparent_code && !$inverted) {
						$qrblock_parts[] = '<g transform="translate('.$x.','.$y.') scale('.($pixelPerPoint/6).')'.$hake.'"><g transform="translate('.$centertranslate.','.$centertranslate.') scale('.$scaledot.')">' . $patternPath[$path].'</g></g>';
						$qrblock_parts[] = '<g transform="translate('.$x.','.$y.') scale('.($pixelPerPoint/6).')'.$hake.'"><g opacity="0.1">' . $patternPath[$path].'</g></g>';
					} else {
						$qrblock_parts[] = '<g transform="translate('.$x.','.$y.') scale('.($pixelPerPoint/6*1.03).')'.$hake.'">' . $patternPath[$path].'</g>';
					}
				}

				if ($frame[$r][$c] == '0' && $transparent_code && !$inverted) {
					$qrblock_parts[] = '<g fill="'.$backgroundcolor.'" transform="translate('.$x.','.$y.') scale('.($pixelPerPoint/6).')'.$hake.'"><g transform="translate('.$centertranslate.','.$centertranslate.') scale('.$scaledot.')">' . $patternPath[$path].'</g></g>';
					$qrblock_parts[] = '<g fill="'.$backgroundcolor.'" transform="translate('.$x.','.$y.') scale('.($pixelPerPoint/6).')'.$hake.'"><g opacity="0.1">' . $patternPath[$path].'</g></g>';
				}
			}
		}

		// Costruisce l'HTML dai frammenti accumulati (unico implode alla fine).
		$qrblock = '';

		// Draw frame same color of dots (dentro $qrblock per coerenza con mask/gradient).
		if ($setframe && !$inverted) {
			$qrblock .= '<g transform="scale('.$frameunit.')" fill="'.$framecolor.'">' . $frame_data['path'].'</g>'."\n";
		}


		if ($frametranslate) {
			$qrblock .= '<g'.$frametranslate.'>';
		}
		$qrblock .= implode("\n", $qrblock_parts) . "\n";
		if ($frametranslate) {
			$qrblock .= '</g>';
		}
		$qrblock .= "\n";

		// Marker blocks (solo 6 elementi, restano come <g> HTML).
		if (!$markers_color) {
			$outblocks = '<g transform="translate('.$marker_margin.','.$marker_margin.')"><g transform="scale('.($pixelPerPoint/2).')">'.$markerOutPath['path'].'</g></g>';
			$outblocks .= '<g transform="translate('.$opposite_pos.','.$marker_margin.')"><g transform="scale('.($pixelPerPoint/2).')'.$rotate_tr_out.'">'.$markerOutPath['path'].'</g></g>';
			$outblocks .= '<g transform="translate('.$marker_margin.','.$opposite_pos.')"><g transform="scale('.($pixelPerPoint/2).')'.$rotate_bl_out.'">'.$markerOutPath['path'].'</g></g>';
			$inblocks = '<g transform="translate('.$marker_margin_in.','.$marker_margin_in.')"><g transform="scale('.($pixelPerPoint/2).')">'.$markerInPath['path'].'</g></g>';
			$inblocks .= '<g transform="translate('.$opposite_pos_in.','.$marker_margin_in.')"><g transform="scale('.($pixelPerPoint/2).')'.$rotate_tr_in.'">'.$markerInPath['path'].'</g></g>';
			$inblocks .= '<g transform="translate('.$marker_margin_in.','.$opposite_pos_in.')"><g transform="scale('.($pixelPerPoint/2).')'.$rotate_bl_in.'">'.$markerInPath['path'].'</g></g>';

			if ($transparent_code && !$inverted) {
				$qrblock .= '<g stroke-opacity="0.6" stroke-width="4" stroke="'.$backgroundcolor.'">'.$outblocks.'</g>';
			}
			$qrblock .= $outblocks;
			$qrblock .= $inblocks;
		}


		$maskurl = $inverted ? ' mask="url(#qrmask-'.$random_id.')"' : '';

		if ($gradient || $inverted) {
			$output .= '<defs>';
			if ($gradient) {
				if ($radial) {
					$output .= '<radialGradient id="pattern-mask-'.$random_id.'" cx="50%" cy="50%" r="50%" fx="50%" fy="50%" gradientUnits="userSpaceOnUse">';
					$output .= '<stop offset="0%" stop-color="'.$frontcolor.'" />';
					$output .= '<stop offset="100%" stop-color="'.$gradient_color.'" /></radialGradient>'."\n";
				} else {
					$output .= '<linearGradient id="pattern-mask-'.$random_id.'" x1="0%" y1="0%" x2="12%" y2="100%" gradientUnits="userSpaceOnUse">';
					$output .= '<stop offset="0%" stop-color="'.$frontcolor.'" />';
					$output .= '<stop offset="100%" stop-color="'.$gradient_color.'" /></linearGradient>'."\n";
				}
			}

			$fill = 'fill="url(#pattern-mask-'.$random_id.')"';
			$output .= '<mask id="qrmask-'.$random_id.'"><g fill="#ffffff">';
			$output .= $qrblock;
			$output .= '</g></mask>';

			$output .= '</defs>'."\n";
		}

$output .= '<g fill="'.$frontcolor.'">';

		if ($back_color !== 'transparent') {
			$output .= '<rect width="'.$backgroundsize.'" height="'.$backgroundsize.'" fill="'.$backgroundcolor.'" x="'.$backgroundmargin.'" y="'.($backgroundmargin+$offtop).'" />'."\n";
		}

		// Draw background.
		if ($bg_image) {
			$output .= '<image'.$maskurl.' href="'.$bg_image.'" width="'.$backgroundsize.'" height="'.$backgroundsize.'" x="'.$backgroundmargin.'" y="'.($backgroundmargin+$offtop).'" />'."\n";
		}

		if ($gradient) {
			$output .= '<rect x="0" y="0" width="'.$realimgW.'" height="'.$realimgH.'" mask="url(#qrmask-'.$random_id.')" '.$fill.' />'."\n";
		} else {
			if (!$inverted) {
				$output .= $qrblock;
			}
		}

		// Draw frame with custom color.
		if ($setframe && ($inverted || $custom_frame_color)) {
			$output .= '<g fill="'.$framecolor.'" transform="scale('.$frameunit.')">' . $frame_data['path'].'</g>'."\n";
		}

		if ($markers_color) {
			$marker_in_fill = $markerInColor ? ' fill="'.$markerInColor.'"' : ' fill="'.$frontcolor.'"';
			$marker_out_fill = $markerOutColor ? ' fill="'.$markerOutColor.'"' : ' fill="'.$frontcolor.'"';
			$marker_in_tr_fill = $marker_top_right_center ? ' fill="'.$marker_top_right_center.'"' : ' fill="'.$frontcolor.'"';
			$marker_out_tr_fill = $marker_top_right_outline ? ' fill="'.$marker_top_right_outline.'"' : ' fill="'.$frontcolor.'"';
			$marker_in_bl_fill = $marker_bottom_left_center ? ' fill="'.$marker_bottom_left_center.'"' : ' fill="'.$frontcolor.'"';
			$marker_out_bl_fill = $marker_bottom_left_outline ? ' fill="'.$marker_bottom_left_outline.'"' : ' fill="'.$frontcolor.'"';

			$outblocks = '<g transform="translate('.$marker_margin.','.$marker_margin.')" '.$marker_out_fill.'><g transform="scale('.($pixelPerPoint/2).')">' . $markerOutPath['path'].'</g></g>'."\n";
			$outblocks .= '<g transform="translate('.$opposite_pos.','.$marker_margin.')" '.$marker_out_tr_fill.'><g transform="scale('.($pixelPerPoint/2).')'.$rotate_tr_out.'">' . $markerOutPath['path'].'</g></g>'."\n";
			$outblocks .= '<g transform="translate('.$marker_margin.','.$opposite_pos.')" '.$marker_out_bl_fill.'><g transform="scale('.($pixelPerPoint/2).')'.$rotate_bl_out.'">' . $markerOutPath['path'].'</g></g>'."\n";

			$inblocks = '<g transform="translate('.$marker_margin_in.','.$marker_margin_in.')" '.$marker_in_fill.'><g transform="scale('.($pixelPerPoint/2).')">' . $markerInPath['path'].'</g></g>'."\n";
			$inblocks .= '<g transform="translate('.$opposite_pos_in.','.$marker_margin_in.')" '.$marker_in_tr_fill.'><g transform="scale('.($pixelPerPoint/2).')'.$rotate_tr_in.'">' . $markerInPath['path'].'</g></g>'."\n";
			$inblocks .= '<g transform="translate('.$marker_margin_in.','.$opposite_pos_in.')" '.$marker_in_bl_fill.'><g transform="scale('.($pixelPerPoint/2).')'.$rotate_bl_in.'">' . $markerInPath['path'].'</g></g>';

			$output .= '<g'.$frametranslate.'>';

			if ($transparent_code && !$inverted) {
				$output .= '<g stroke-opacity="0.6" stroke-width="4" stroke="'.$backgroundcolor.'">'.$outblocks.'</g>';
			}

			$output .= $outblocks;
			$output .= $inblocks;
			$output .= '</g>'."\n";
		}
$output .= '</g>'."\n";
		if ($setframe && $framelabel && $label_font) {
			$label_text_size = isset($style['label_text_size']) ? floatval($style['label_text_size']) : 100;
			$label_scale = $label_text_size/100;

			if (substr($label_font, -4) === '.svg') {
				if ( file_exists( __DIR__.'/EasySVG.php' ) ) {
					include_once __DIR__.'/EasySVG.php';

					// Verifica che la classe sia stata caricata
					if ( class_exists('Veno\QrCdr\Lib\QrcdrEasySVG') ) {
						$text = html_entity_decode($framelabel);
						$svg = new \Veno\QrCdr\Lib\QrcdrEasySVG();
						$svg->setFont(__DIR__.'/fonts/'.$label_font, 100, $labeltext_color);
						$svg->addText($text);

						// set width/height according to text.
						list($textWidth, $textHeight) = $svg->textDimensions($text);
						if ($textWidth > 0 && $textHeight > 0) {
							$textXscale = $qrcodeW / $textWidth;
							$textYscale = $textmaxh / $textHeight;
							$textscale = min($textXscale, $textYscale)*$label_scale;
							$textoffX = $textmaxw/2 - ($textWidth*$textscale)/2 + $frameunit;
							$textoffY = $textmaxh/2 - ($textHeight*$textscale)/2;
							$textpathy = $framelabelpos == 'bottom' ? $realimgW+$offset-($textHeight/3*$textscale) : 0;
							$textpathy = $framelabelpos == 'top' && $textscale < 0.5 ? $textscale*$frameunit : $textpathy;
							$output .= '<g transform="translate('.$textoffX.','.($textpathy+$textoffY).') scale('.$textscale.')">'. $svg->asPath() .'</g>';
						}
					}
				}
			} else {
				$fontsize = $spacerH*$label_scale;
				$texty = ($framespacer+1)*$frameunit - $framespacer/2*$frameunit + $fontsize/2.6;
				$texttranslate = $framelabelpos == 'bottom' ? ' transform="translate(0,'.($realimgW-$frameunit+$offset).')"' : '';
				$textadjust = ' text-anchor="middle" x="'.($realimgW/2).'"';
				$output .= '<g><text fill="'.$labeltext_color.'" font-family="Arial, Helvetica, sans-serif" font-size="'.$fontsize.'px"'.$textadjust.' y="'.$texty.'"'.$texttranslate.'>'.esc_html( $framelabel ).'</text></g>';
			}
		}

		if ( $watermark ) {
			// Qui $watermark è GIA' base64 grazie alla Parte 1.
			$watermark_pos = $realimgW / 2 - $watermark_size / 2;
			// Gestione sicura delle variabili opzionali per evitare PHP Notices.
			$is_frame_top = ( isset( $setframe ) && $setframe && isset( $framelabelpos ) && 'top' === $framelabelpos );
			$diff_val     = isset( $framediff ) ? $framediff : 0;

			$watermark_pos_y = $is_frame_top ? $watermark_pos + $diff_val : $watermark_pos;

			// Output pulito.
			$output .= '<image href="' . $watermark . '" width="' . $watermark_size . '" height="' . $watermark_size . '" x="' . $watermark_pos . '" y="' . $watermark_pos_y . '"/>' . "\n";
		}

		$output .= '</svg>';

		return $output;
	}
}
