<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/**
* Desktop landing page: full-frame background image selected in
* Config Options > Desktop (user config desktop_image, images in
* gui/img/desktop/). Seamless with the Mac/Capsule menu frame,
* which shows the same image offset by its own position.
* NO_CHAIN: public frame like the menu frame (main/indexframe.php).
*/
define('LANG_FILE','');
define('NO_CHAIN',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'include/core/inc_desktop_image.php');

$desktop_url = function_exists('care2x_desktop_image_url')
	? care2x_desktop_image_url($root_path, $cfg)
	: $root_path.'gui/img/desktop/landing_monterey.webp';
list($desktop_w, $desktop_h) = function_exists('care2x_desktop_image_size')
	? care2x_desktop_image_size($root_path, $cfg) : array(1920, 1080);
$desktop_css_url = str_replace(array('\\','"',"'",'(',')'), '', $desktop_url);
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
?>
<!DOCTYPE html>
<html lang="en" class="care2x-landing">
<head>
<meta charset="utf-8">
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Expires" content="0">
<title>Care2X</title>
<link rel="stylesheet" href="<?php echo $root_path; ?>gui/css/care2x.css?v=<?php echo @filemtime($root_path.'gui/css/care2x.css'); ?>" type="text/css">
<style>body.care2x-landing{background-image:url(<?php echo $desktop_css_url; ?>)}</style>
<script>
// Seamless with the left menu frame: size/position the image against the
// whole top window (cover, centred), offset by this frame's own position,
// so menu + landing show one continuous picture. CSS above is the fallback.
// Retried after layout settles: on first load the frameset geometry may not
// be final yet, which could offset the image off-screen (white frame).
function care2xLandingBg(){
	try{
		var W=window.top.innerWidth,H=window.top.innerHeight;
		if(!W||!H)return;
		var iw=<?php echo $desktop_w; ?>,ih=<?php echo $desktop_h; ?>;
		var scale=Math.max(W/iw,H/ih),bw=iw*scale,bh=ih*scale;
		var r=window.frameElement?window.frameElement.getBoundingClientRect():{left:150,top:0,width:W-150};
		if(!r.width||r.left>=W)return;
		document.body.style.backgroundSize=bw+'px '+bh+'px';
		document.body.style.backgroundPosition=((W-bw)/2-r.left)+'px '+((H-bh)/2-r.top)+'px';
	}catch(e){}
}
document.addEventListener('DOMContentLoaded',care2xLandingBg);
window.addEventListener('load',care2xLandingBg);
window.addEventListener('resize',care2xLandingBg);
try{window.top.addEventListener('resize',care2xLandingBg);}catch(e){}
if(window.requestAnimationFrame)requestAnimationFrame(care2xLandingBg);
setTimeout(care2xLandingBg,50);
setTimeout(care2xLandingBg,250);
setTimeout(care2xLandingBg,1000);
</script>
</head>
<body class="care2x-landing"></body>
</html>
