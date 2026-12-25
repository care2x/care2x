<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System
* GNU General Public License
* Copyright 2002,2003,2004,2005 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*
* Desktop image selection: thumbnails of gui/img/desktop/, radio
* select, Accept saves desktop_image to the user config. The
* landing page (main/landing.php) and the Mac/Capsule menu
* background read it via include/core/inc_desktop_image.php.
*/
$lang_tables=array('stdpass.php');
define('LANG_FILE','specials.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'include/core/inc_desktop_image.php');

$breakfile='config_options.php'.URL_APPEND;
$thisfile=basename(__FILE__);
$LDDesktop = $LDDesktop ?? 'Desktop';
$desktop_error = '';

if (isset($_POST['mode']) && $_POST['mode']=='save') {
	# CSRF token is enforced centrally for POST (inc_environment_global);
	# the filename is taken explicitly and whitelist-checked against a
	# fresh scan of gui/img/desktop/, never trusted as a path.
	$choice = isset($_POST['desktop_image']) ? basename((string)$_POST['desktop_image']) : '';
	if (!in_array($choice, care2x_desktop_images($root_path), true)) {
		$desktop_error = 'Please select one of the desktop images shown.';
	} else {
		include_once($root_path.'include/care_api_classes/class_userconfig.php');
		$user=new UserConfig;
		if ($user->getConfig(($_COOKIE['ck_config'] ?? ''))) {
			$config=$user->getConfigData();
			if (!is_array($config)) $config=array();
			$config['desktop_image']=$choice;
			if ($user->saveConfig(($_COOKIE['ck_config'] ?? ''),$config)) {
				header('location:'.basename(__FILE__).URL_REDIRECT_APPEND.'&saved=1');
				exit;
			}
		}
		$desktop_error = 'The desktop image could not be saved.';
	}
}

$current = care2x_desktop_selected($root_path, $cfg);
$images = care2x_desktop_images($root_path);

require_once($root_path.'gui/smarty_template/smarty_care.class.php');
$smarty = new smarty_care('common');
$smarty->assign('sToolbarTitle',$LDUserConfigOpt);
$smarty->assign('pbHelp',"javascript:gethelp('config_user.php')");
$smarty->assign('breakfile',$breakfile);
$smarty->assign('title',$LDUserConfigOpt);

ob_start();
?>

<FONT color="#000066" size=4><?php echo htmlspecialchars($LDDesktop, ENT_QUOTES, 'UTF-8'); ?></font>
<br>
<?php
if (isset($saved) && $saved) {
	echo '<img '.createMascot($root_path,'mascot1_r.gif','0','absmiddle').'>';
	echo '<div class="prompt">'.$LDChangeSaved.'</div><br>';
	# Replace the desktop shown now: reload the menu frame (background)
	# and the landing frame if it is currently showing.
	echo '<script>try{var f=window.top.frames;'
		.'if(f.STARTPAGE)f.STARTPAGE.location.reload();'
		.'if(f.CONTENTS&&/landing\.(php|htm)/.test(f.CONTENTS.location.pathname))f.CONTENTS.location.reload();'
		.'}catch(e){}</script>';
}
if ($desktop_error !== '') {
	echo '<div class="prompt">'.htmlspecialchars($desktop_error, ENT_QUOTES, 'UTF-8').'</div><br>';
}
?>

<form method="post">
<div style="display:flex;flex-wrap:wrap;gap:14px;margin:10px 0">
<?php foreach ($images as $image) {
	$imageHtml = htmlspecialchars($image, ENT_QUOTES, 'UTF-8');
	$url = $root_path.'gui/img/desktop/'.rawurlencode($image);
?>
	<label style="display:block;width:220px;cursor:pointer;text-align:center">
		<img src="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo $imageHtml; ?>"
			style="width:220px;height:124px;object-fit:cover;border-radius:10px;border:2px solid <?php echo ($image === $current) ? '#008080' : '#cccccc'; ?>">
		<br>
		<input type="radio" name="desktop_image" value="<?php echo $imageHtml; ?>"<?php if ($image === $current) echo ' checked'; ?>>
		<?php echo $imageHtml; ?>
	</label>
<?php } ?>
<?php if (!$images) { ?>
	<div>No images found in gui/img/desktop/.</div>
<?php } ?>
</div>

<?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDAccept','Accept')); ?>
<input type="hidden" name="lang" value="<?php echo htmlspecialchars($lang, ENT_QUOTES, 'UTF-8'); ?>">
<input type="hidden" name="mode" value="save">
</form>

<?php
$sTemp = ob_get_contents();
ob_end_clean();
$smarty->assign('sMainFrameBlockData',$sTemp);
$smarty->display('common/mainframe.tpl');
?>
