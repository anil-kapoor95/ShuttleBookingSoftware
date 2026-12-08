<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
/**
 * Theme 11 design tokens: presets, validation and the CSS override block.
 * The admin's choices are stored as JSON in the option "o_theme11_design".
 */
class pjTheme11
{
	static public function colorKeys()
	{
		return array('accent', 'accent_dark', 'on_accent', 'back', 'page', 'card', 'input', 'heading', 'body', 'line', 'soft');
	}
	
	static public function cssVarMap()
	{
		return array(
			'page' => '--t11-page', 'card' => '--t11-card', 'input' => '--t11-input', 'line' => '--t11-line', 'soft' => '--t11-soft',
			'accent' => '--t11-accent', 'accent_dark' => '--t11-accent-dark', 'on_accent' => '--t11-on-accent',
			'heading' => '--t11-heading', 'body' => '--t11-body', 'back' => '--t11-back'
		);
	}
	
	static public function fonts()
	{
		return array(
			'poppins' => array('Poppins', "'Poppins'", 'Poppins:400,500,600,700,800'),
			'inter' => array('Inter', "'Inter'", 'Inter:400,500,600,700,800'),
			'lato' => array('Lato', "'Lato'", 'Lato:400,700,900'),
			'montserrat' => array('Montserrat', "'Montserrat'", 'Montserrat:400,500,600,700,800'),
			'roboto' => array('Roboto', "'Roboto'", 'Roboto:400,500,700,900'),
			'opensans' => array('Open Sans', "'Open Sans'", 'Open+Sans:400,600,700,800'),
			'nunito' => array('Nunito', "'Nunito'", 'Nunito:400,600,700,800'),
			'playfair' => array('Playfair Display', "'Playfair Display'", 'Playfair+Display:400,600,700,800')
		);
	}
	
	static public function shapes()
	{
		return array(
			'sharp' => array('4px', '4px', '4px'),
			'soft' => array('16px', '12px', '12px'),
			'round' => array('24px', '999px', '999px')
		);
	}
	
	/* photo corner style: key => radius */
	static public function imgShapes()
	{
		return array('square' => '0px', 'rounded' => '14px', 'pill' => '999px');
	}
	
	/* photo fit: key => object-fit, width, height of the photo frame */
	static public function imgFits()
	{
		return array('contain' => array('contain', 'auto', 'auto', 'auto', '86%', '122px'), 'cover' => array('cover', '100%', '100%', '64px', '100%', '100%'));
	}
	
	/* palette key => colours; the NAME of each palette is a (multilingual) label: lblTheme11Pal_<key> */
	static public function presets()
	{
		return array(
			'royal' => array('page' => '#F4F3FB', 'card' => '#FFFFFF', 'input' => '#FFFFFF', 'line' => '#DEDBF0', 'soft' => '#E7E4F8', 'accent' => '#3B2F9A', 'accent_dark' => '#2A2073', 'on_accent' => '#F5CF55', 'heading' => '#16113D', 'body' => '#58557C', 'back' => '#6B7280'),
			'coral' => array('page' => '#FBF1EC', 'card' => '#FFFFFF', 'input' => '#FFFFFF', 'line' => '#F0DCD4', 'soft' => '#FBE3DB', 'accent' => '#D9654B', 'accent_dark' => '#B94C35', 'on_accent' => '#FFFFFF', 'heading' => '#3A1D14', 'body' => '#6B4A40', 'back' => '#6B7280'),
			'ocean' => array('page' => '#EEF5FB', 'card' => '#FFFFFF', 'input' => '#FFFFFF', 'line' => '#D6E4F1', 'soft' => '#DCEBF8', 'accent' => '#2F6FA8', 'accent_dark' => '#245A8A', 'on_accent' => '#FFFFFF', 'heading' => '#12263D', 'body' => '#4A6178', 'back' => '#6B7280'),
			'gold' => array('page' => '#12131A', 'card' => '#1C1E29', 'input' => '#141620', 'line' => '#2E3142', 'soft' => '#2B2A22', 'accent' => '#D4AF37', 'accent_dark' => '#B8932A', 'on_accent' => '#17130A', 'heading' => '#F6F1E4', 'body' => '#B5B2A6', 'back' => '#4B5063'),
			'forest' => array('page' => '#EFF5F0', 'card' => '#FFFFFF', 'input' => '#FFFFFF', 'line' => '#D6E5D9', 'soft' => '#DDEEE1', 'accent' => '#2E7D4F', 'accent_dark' => '#236540', 'on_accent' => '#FFFFFF', 'heading' => '#14281C', 'body' => '#4D6655', 'back' => '#6B7280'),
			'plum' => array('page' => '#F6F0F8', 'card' => '#FFFFFF', 'input' => '#FFFFFF', 'line' => '#E6D8EC', 'soft' => '#EEDDF4', 'accent' => '#8E4BA8', 'accent_dark' => '#733A89', 'on_accent' => '#FFFFFF', 'heading' => '#2A1533', 'body' => '#65496F', 'back' => '#6B7280'),
			'slate' => array('page' => '#F2F4F7', 'card' => '#FFFFFF', 'input' => '#FFFFFF', 'line' => '#DDE1E8', 'soft' => '#E7EAF0', 'accent' => '#374151', 'accent_dark' => '#1F2937', 'on_accent' => '#FFFFFF', 'heading' => '#111827', 'body' => '#566070', 'back' => '#6B7280'),
			'rose' => array('page' => '#FDF0F3', 'card' => '#FFFFFF', 'input' => '#FFFFFF', 'line' => '#F4D9E0', 'soft' => '#FADDE5', 'accent' => '#D6456B', 'accent_dark' => '#B5335A', 'on_accent' => '#FFFFFF', 'heading' => '#3B1420', 'body' => '#764A57', 'back' => '#6B7280'),
			'amber' => array('page' => '#FFF7E8', 'card' => '#FFFFFF', 'input' => '#FFFFFF', 'line' => '#F3E3C3', 'soft' => '#FCEBC6', 'accent' => '#D98A0B', 'accent_dark' => '#B87208', 'on_accent' => '#FFFFFF', 'heading' => '#3A2605', 'body' => '#6F5A33', 'back' => '#6B7280')
		);
	}
	
	static public function defaults()
	{
		$presets = self::presets();
		return array('palette' => 'royal', 'colors' => $presets['royal'], 'font' => 'poppins', 'shape' => 'soft', 'img' => 'square', 'fit' => 'contain', 'bw' => '1px');
	}
	
	/* Merge a stored/posted design over the defaults, dropping anything that is not valid. */
	static public function normalize($raw)
	{
		$design = self::defaults();
		if (is_string($raw) && $raw !== '')
		{
			$raw = json_decode($raw, true);
		}
		if (!is_array($raw))
		{
			return $design;
		}
		$presets = self::presets();
		if (isset($raw['palette']) && (isset($presets[$raw['palette']]) || $raw['palette'] == 'custom'))
		{
			$design['palette'] = $raw['palette'];
		}
		if (isset($raw['colors']) && is_array($raw['colors']))
		{
			foreach (self::colorKeys() as $key)
			{
				if (isset($raw['colors'][$key]) && preg_match('/^#[0-9a-fA-F]{6}$/', $raw['colors'][$key]))
				{
					$design['colors'][$key] = strtoupper($raw['colors'][$key]);
				}
			}
		}
		$fonts = self::fonts();
		if (isset($raw['font']) && isset($fonts[$raw['font']]))
		{
			$design['font'] = $raw['font'];
		}
		$shapes = self::shapes();
		if (isset($raw['shape']) && isset($shapes[$raw['shape']]))
		{
			$design['shape'] = $raw['shape'];
		}
		$imgs = self::imgShapes();
		if (isset($raw['img']) && isset($imgs[$raw['img']]))
		{
			$design['img'] = $raw['img'];
		}
		$fits = self::imgFits();
		if (isset($raw['fit']) && isset($fits[$raw['fit']]))
		{
			$design['fit'] = $raw['fit'];
		}
		if (isset($raw['bw']) && in_array($raw['bw'], array('0px', '1px', '2px')))
		{
			$design['bw'] = $raw['bw'];
		}
		return $design;
	}
	
	static public function getDesign($option_arr)
	{
		return self::normalize(isset($option_arr['o_theme11_design']) ? $option_arr['o_theme11_design'] : '');
	}
	
	static public function fontImport($option_arr)
	{
		$design = self::getDesign($option_arr);
		$fonts = self::fonts();
		return '@import url(//fonts.googleapis.com/css?family=' . $fonts[$design['font']][2] . '&display=swap);' . "\n";
	}
	
	/* CSS that overrides the defaults in themes/theme11.css with the admin's choices */
	static public function buildCss($option_arr)
	{
		$design = self::getDesign($option_arr);
		$fonts = self::fonts();
		$shapes = self::shapes();
		$map = self::cssVarMap();
		$vars = array();
		foreach ($design['colors'] as $key => $value)
		{
			$vars[] = $map[$key] . ':' . $value;
		}
		$vars[] = '--t11-font:' . $fonts[$design['font']][1] . ",system-ui,-apple-system,'Segoe UI',sans-serif";
		$vars[] = '--t11-r:' . $shapes[$design['shape']][0];
		$vars[] = '--t11-ri:' . $shapes[$design['shape']][1];
		$vars[] = '--t11-rb:' . $shapes[$design['shape']][2];
		$imgs = self::imgShapes();
		$vars[] = '--t11-rimg:' . $imgs[$design['img']];
		$fits = self::imgFits();
		$vars[] = '--t11-fit:' . $fits[$design['fit']][0];
		$vars[] = '--t11-fitw:' . $fits[$design['fit']][1];
		$vars[] = '--t11-fith:' . $fits[$design['fit']][2];
		$vars[] = '--t11-sumh:' . $fits[$design['fit']][3];
		$vars[] = '--t11-fitmw:' . $fits[$design['fit']][4];
		$vars[] = '--t11-fitmh:' . $fits[$design['fit']][5];
		$vars[] = '--t11-bw:' . $design['bw'];
		return "#pjWrapper{" . join(';', $vars) . "}\n";
	}
}
?>
