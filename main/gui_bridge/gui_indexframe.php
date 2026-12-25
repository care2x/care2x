<?php
/**
* Change log: 2004-07-29
* Alternate menu tree selection system was integrated.
*
* Set the default menu tree directory name here.
* Version >= 2.0.2 only "default" or "dtree". If empty or non-existing path, defaults to "default".
*/
$DefaultMenuTreeDir = 'dtree';

// User selection in $cfg['mainmenu_tree'] must not be overwritten here;
// selection logic below falls back to global config, then $DefaultMenuTreeDir.

if (!isset($mask)) $mask='';

if (!isset($egal)) $egal=1;
#
# Load the menu tree. Make intelligent checks. Defaults to "default" directory if nothing works.
#
if(isset($cfg['mainmenu_tree']) && !empty($cfg['mainmenu_tree']) && (file_exists('menu/'.$cfg['mainmenu_tree'] .'/mainmenu.inc.php') || file_exists($root_path.'main/menu/'.$cfg['mainmenu_tree'] .'/mainmenu.inc.php'))){
	$LocMenuTreeDir = $cfg['mainmenu_tree'];
}else{
	$GlobMenuTreeDir = $gc->getConfig('theme_mainmenu_tree');
	if(!empty($GlobMenuTreeDir) && file_exists('menu/'.$GlobMenuTreeDir .'/mainmenu.inc.php')){
		$LocMenuTreeDir = $GlobMenuTreeDir;
	}elseif(!empty($DefaultMenuTreeDir) && file_exists('menu/'.$DefaultMenuTreeDir .'/mainmenu.inc.php')){
		$LocMenuTreeDir = $DefaultMenuTreeDir;
	}else{
		$LocMenuTreeDir = 'default';
	}
}
# Mac/Capsule styles share Monterey background, no top logo, globe language picker.
$care2xOverlayMenu = in_array($LocMenuTreeDir, array('mac_style','capsule_style'), true);
?>

<?php html_rtl($lang);  ?>
<HEAD>
<?php echo $charset; ?>
<TITLE><?php echo $wintitle; ?></TITLE>
<?php
//set the css style for a links
require($root_path.'include/core/inc_css_a_sublinker_d.php');
if($care2xOverlayMenu){
	# Mac/Capsule Style: Monterey landing image behind the menu too, seamless
	# with main/landing.php. JS sizes/positions it against the whole
	# top window (cover, centred) offset by this frame's position;
	# the CSS below is the no-JS fallback. Other styles unchanged.
	require_once($root_path.'include/core/inc_desktop_image.php');
	$care2xDesktopUrl = str_replace(array('\\','"',"'",'(',')'), '',
		function_exists('care2x_desktop_image_url') ? care2x_desktop_image_url($root_path, $cfg)
		: $root_path.'gui/img/desktop/landing_monterey.webp');
	list($care2xDesktopW, $care2xDesktopH) = function_exists('care2x_desktop_image_size')
		? care2x_desktop_image_size($root_path, $cfg) : array(1920, 1080);
	?>
<link rel="stylesheet" href="<?php echo $root_path; ?>gui/css/care2x.css?v=<?php echo @filemtime($root_path.'gui/css/care2x.css'); ?>" type="text/css">
<style>body.care2x-overlay-menu{background-image:url(<?php echo $care2xDesktopUrl; ?>)!important}</style>
<script>
function care2xLandingBg(){
	try{
		var W=window.top.innerWidth,H=window.top.innerHeight;
		var iw=<?php echo $care2xDesktopW; ?>,ih=<?php echo $care2xDesktopH; ?>;
		var scale=Math.max(W/iw,H/ih),bw=iw*scale,bh=ih*scale;
		var r=window.frameElement?window.frameElement.getBoundingClientRect():{left:0,top:0};
		document.body.style.backgroundSize=bw+'px '+bh+'px';
		document.body.style.backgroundPosition=((W-bw)/2-r.left)+'px '+((H-bh)/2-r.top)+'px';
	}catch(e){}
}
window.addEventListener('load',care2xLandingBg);
window.addEventListener('resize',care2xLandingBg);
try{window.top.addEventListener('resize',care2xLandingBg);}catch(e){}
</script>
	<?php
}
?>

<script language="javascript">
function changeLanguage(lang)
{
    <?php if(($cfg['mask']==1)||($cfg['mask']=="")||$mask==1||$mask=='')  echo "window.top.location.replace(\"../index.php?lang=\"+lang+\"&mask=$cfg[mask]&sid=$sid&egal=1&_chg_lang_=1\");";
	 else echo "window.opener.top.location.replace(\"../index.php?lang=\"+lang+\"&mask=$cfg[mask]&sid=$sid&egal=1\");";
	 ?>

	return false;
}
function checkIfChanged(lang)
{
	if(lang=="<?php echo $lang; ?>") return false;
		else changeLanguage(lang);
}
</script>
</HEAD>

 <?php
 # Prepare values for body template
# Default landing is a plain empty right frame (see index.php):
# do not force CONTENTS to startframe.php/news on load.
$TP_js_onload='onLoad="if (window.focus) window.focus();"';

$TP_bgcolor='bgcolor="'.$cfg['idx_bgcolor'].'"';

if(!$cfg['dhtml']){
	 $TP_link='link="'.$cfg['idx_txtcolor'].'"';
	 $TP_vlink='vlink="'.$cfg['idx_txtcolor'].'"';
	 $TP_alink='alink="'.$cfg['idx_alink'].'"';
}else{
	 $TP_link='';
	 $TP_vlink='';
	 $TP_alink='';
}


$TP_logo=createLogo($root_path,'care_logo.png','0');

$tp_body=$TP_obj->load('tp_main_index_menu_body.htm');
if($care2xOverlayMenu){
	# Mac/Capsule Style: no Care2X logo at top
	$tp_body=preg_replace('/<center>\s*<img[^>]*>\s*<\/center>/i','',$tp_body);
	# Central CSS scopes overlay rules to this class (gui/css/care2x.css).
	$tp_body=preg_replace('/<body\b/i','<body class="care2x-overlay-menu"',$tp_body,1);
}
care2x_echo_template($tp_body,get_defined_vars());

if($care2xOverlayMenu){
	# Mac Style: icons in faint-border card. Capsule Style: no card,
	# capsules float directly on transparent Monterey background.
	# Mac: globe language button. Capsule: text capsule language button.
	# Both share the same picker dropdown below.
	# Card/language-picker styles: gui/css/care2x.css (Stage A central CSS).
	if($LocMenuTreeDir === 'mac_style') echo '<div class="care2x-mac-card">';
}

#
# Generate the menu tree
#
require("menu/$LocMenuTreeDir/mainmenu.inc.php");

if($care2xOverlayMenu){
	if(!$GLOBALCONFIG['language_single']){
		require($root_path.'include/care_api_classes/class_language.php');
		$lang_obj=new Language;
		$langselect= $lang_obj->createSelectForm($lang);
		?>
		<div class="care2x-mac-lang">
		<?php if($LocMenuTreeDir === 'capsule_style'){ ?>
		<button type="button" class="care2x-capsule-lang-btn" aria-label="<?php echo htmlspecialchars($LDLanguage,ENT_QUOTES,'UTF-8') ?>" aria-haspopup="true" aria-expanded="false" onclick="return care2xToggleLang(this);"><?php echo htmlspecialchars($LDLanguage,ENT_QUOTES,'UTF-8') ?></button>
		<?php }else{ ?>
		<button type="button" class="care2x-mac-lang-btn" data-tooltip="<?php echo htmlspecialchars($LDLanguage,ENT_QUOTES,'UTF-8') ?>" aria-label="<?php echo htmlspecialchars($LDLanguage,ENT_QUOTES,'UTF-8') ?>" aria-haspopup="true" aria-expanded="false" onclick="return care2xToggleLang(this);">
		<!-- Globe icon: inline SVG, CC0/public-domain style; source inspiration Openclipart globe (CC0) https://openclipart.org/detail/25436/globe via Wikimedia Geographylogo.svg -->
		<svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="#0071a1" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18M4.5 6h15M4.5 18h15"/></svg>
		</button>
		<?php } ?>
		<div class="care2x-mac-lang-panel" id="care2x-lang-panel">
		<form action="#" onSubmit="return checkIfChanged(this.lang.value)">
		<?php echo $LDLanguage ?><br>
		<select name="lang"><?php echo $langselect; ?></select><br>
		<input type="submit" value="<?php echo $LDChange ?>">
		<input type="hidden" name="sid" value="<?php echo $sid ?>">
		<input type="hidden" name="mask" value="<?php echo $mask ?>">
		<input type="hidden" name="egal" value="1">
		<input type="hidden" name="_chg_lang_" value="1">
		</form>
		</div>
		<script>
		// Language picker floats fixed in the menu frame, directly under
		// the language button (clamped inside the frame, never clipped).
		function care2xToggleLang(btn){
			var p=document.getElementById('care2x-lang-panel');
			window._care2xLangPanel=p; window._care2xLangBtn=btn;
			if(p.classList.contains('open')){p.classList.remove('open');btn.setAttribute('aria-expanded','false');return false;}
			p.classList.add('open');btn.setAttribute('aria-expanded','true');
			care2xPositionLang();
			return false;
		}
		function care2xPositionLang(){
			var p=window._care2xLangPanel,btn=window._care2xLangBtn;
			if(!p||!btn)return;
			var W=window.innerWidth,H=window.innerHeight;
			var br=btn.getBoundingClientRect();
			var pw=p.offsetWidth||136,ph=p.offsetHeight||110;
			var left=Math.max(4,Math.min(br.left+br.width/2-pw/2,W-pw-4));
			var top=br.bottom+4;
			if(top+ph>H-4)top=Math.max(4,br.top-ph-4);
			p.style.left=left+'px';p.style.top=top+'px';
		}
		document.addEventListener('click',function(e){
			var p=window._care2xLangPanel,btn=window._care2xLangBtn;
			if(p&&btn&&p.classList.contains('open')&&!p.contains(e.target)&&!btn.contains(e.target)){
				p.classList.remove('open');btn.setAttribute('aria-expanded','false');
			}
		});
		document.addEventListener('keydown',function(e){
			var p=window._care2xLangPanel,btn=window._care2xLangBtn;
			if(e.key==='Escape'&&p&&p.classList.contains('open')){p.classList.remove('open');if(btn)btn.setAttribute('aria-expanded','false');}
		});
		window.addEventListener('resize',function(){
			var p=window._care2xLangPanel;
			if(p&&p.classList.contains('open'))care2xPositionLang();
		});
		</script>
		</div>
		<?php
	}
	if($LocMenuTreeDir === 'mac_style') echo '</div>';
}

?>

<TABLE CELLPADDING=0 CELLSPACING=0 border=0>

<?php
//echo $_COOKIE['ck_config']; // used only in debugging related to user config data

if(!$GLOBALCONFIG['language_single'] && !$care2xOverlayMenu){
    require($root_path.'include/care_api_classes/class_language.php');
    $lang_obj=new Language;
    $langselect= $lang_obj->createSelectForm($lang);
    ?>
    <tr>
    <td colspan=3>
    <FONT SIZE="1" face="arial,verdana">
    <form action="#" onSubmit="return checkIfChanged(this.lang.value)">
    <hr>
    <?php echo $LDLanguage ?><br>
     <select name="lang">
    <?php echo $langselect; ?>
    </select>
    <br>
    <input type="submit" value="<?php echo $LDChange ?>">
    <input type="hidden" name="sid" value="<?php echo $sid ?>">
    <input type="hidden" name="mask" value="<?php echo $mask ?>">
    <input type="hidden" name="egal" value="1">
    <input type="hidden" name="_chg_lang_" value="1">
    <hr>
    </FONT>
    </td>
    </tr>
    <?php
}
?>

<tr >
<td colspan=3>
<font SIZE=2 color="#6f6f6f" face="arial,verdana">
<?php // echo $dbtype; ?>
<br>
<?php
if(!$care2xOverlayMenu && isset($_SESSION['sess_login_username']) and ($_SESSION['sess_login_username'] ?? '') != '') {
	echo '<img '.createComIcon($root_path,'team_tree.gif').'><br>' ;
	echo ($_SESSION['sess_login_username'] ?? '');
} ?>
<br>
<?php
require_once($root_path.'include/care_api_classes/class_department.php');
$dept=new Department;
$depts=$dept->getAllActive();
$sTemp = '';
if($depts&&is_array($depts)) {
     foreach($depts as $x=>$v)
    	 if(isset($_SESSION['department_nr']) and is_array(($_SESSION['department_nr'] ?? '')) and in_array($v['nr'],($_SESSION['department_nr'] ?? '')))
    		 if(isset(${$v['LD_var']}) && ${$v['LD_var']}) $sTemp = $sTemp .  ${$v['LD_var']} . '<br>';
    			 else $sTemp = $sTemp . $v['name_formal'] . '<br>';

if($sTemp != '') echo '<img '.createComIcon($root_path,'home.gif').'><br>';
echo  $sTemp;
}
?>
<br>
<?php
require_once($root_path.'include/care_api_classes/class_ward.php');
$ward_obj=new Ward;
$items='nr,ward_id,name, dept_nr'; // set the items to be fetched
$ward_info=$ward_obj->getAllWardsItemsArray($items);
$sTemp = '';
if($ward_info&&is_array($ward_info)){
     foreach($ward_info as $x=>$v){
    	 if(is_array(($_SESSION['department_nr'] ?? '')) && in_array($v['dept_nr'],($_SESSION['department_nr'] ?? '')))
    		$sTemp = $sTemp . $v['name'] . '<br>';
    }
if($sTemp != '') echo '<img '.createComIcon($root_path,'statbel2.gif').'><br>';
echo $sTemp;
}
?><br>
</FONT>
</td>
</tr>
</form>
</TABLE>
<script src="<?php echo $root_path; ?>js/care2x-menu-grip.js?v=<?php echo @filemtime($root_path.'js/care2x-menu-grip.js'); ?>"></script>
</BODY>
</HTML>
