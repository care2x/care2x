<?php
/* Desktop (landing/menu background) image selection.
* Images live in gui/img/desktop/; the per-user choice is stored in
* user config as desktop_image (basename only). Anything not found
* in a fresh scan of that directory falls back to the default. */
if (stristr($_SERVER['SCRIPT_NAME'] ?? '', 'inc_desktop_image.php'))
	die('<meta http-equiv="refresh" content="0; url=../">');

if (!function_exists('care2x_desktop_images')) {
	function care2x_desktop_images($root_path) {
		$dir = $root_path.'gui/img/desktop';
		$images = array();
		if (is_dir($dir)) {
			foreach (scandir($dir) as $file) {
				if ($file === '.' || $file === '..') continue;
				if (!is_file($dir.'/'.$file)) continue;
				if (!preg_match('/\.(webp|jpg|jpeg|png|gif|avif)$/i', $file)) continue;
				$images[] = $file;
			}
		}
		sort($images, SORT_NATURAL | SORT_FLAG_CASE);
		return $images;
	}

	function care2x_desktop_selected($root_path, $cfg) {
		$images = care2x_desktop_images($root_path);
		$selected = isset($cfg['desktop_image']) ? basename((string)$cfg['desktop_image']) : '';
		if ($selected !== '' && in_array($selected, $images, true)) return $selected;
		if (in_array('landing_monterey.webp', $images, true)) return 'landing_monterey.webp';
		return $images ? $images[0] : 'landing_monterey.webp';
	}

	/* Pixel size of the selected image, so the seamless menu/landing
	* background can cover with the image's real aspect ratio instead
	* of assuming 1920x1080 (a non-16:9 desktop would stretch). */
	function care2x_desktop_image_size($root_path, $cfg) {
		$file = $root_path.'gui/img/desktop/'
			.care2x_desktop_selected($root_path, $cfg);
		$size = is_file($file) ? @getimagesize($file) : false;
		if ($size && $size[0] > 0 && $size[1] > 0)
			return array((int)$size[0], (int)$size[1]);
		return array(1920, 1080);
	}

	/* URL of the selected image, relative to the app root. */
	function care2x_desktop_image_url($root_path, $cfg) {
		return $root_path.'gui/img/desktop/'
			.rawurlencode(care2x_desktop_selected($root_path, $cfg));
	}
}
?>
