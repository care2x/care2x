<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System Deployment 2.2 - 2006-07-10
* GNU General Public License
* Copyright 2002,2003,2004,2005,2006 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/
define('LANG_FILE','stdpass.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'global_conf/areas_allow.php');

/*if ($pdaten=="ja") setcookie(pdatencookie,"ja");*/

$allowedarea=&$allow_area['lab_r'];

$fileforward='labor_data_patient_such.php?sid='.$sid.'&lang='.$lang;
$thisfile='labor_datasearch_pass.php';

 $pdatencookie = $pdatencookie ?? '';
 if ($pdatencookie=='ja')
 	$breakfile='javascript:window.history.go(-(window.history.length))';
	else
	  $breakfile='labor.php?sid='.$sid.'&lang='.$lang;

$title="$LDMedLab - $LDSeeData";

$lognote="$title ok";

$userck='ck_lab_user';

//reset cookie;
// reset all 2nd level lock cookies
setcookie($userck.$sid,'');
require($root_path.'include/core/inc_2level_reset.php'); setcookie('ck_2level_sid'.$sid,'');

require($root_path.'include/core/inc_passcheck_internchk.php');
if (isset($pass) && $pass=='check')
	include($root_path.'include/core/inc_passcheck.php');

$errbuf=($title ?? '');
$minimal=1;
require($root_path.'include/core/inc_passcheck_head.php');
?>

<BODY  onLoad="document.passwindow.userid.focus()">

<FONT    SIZE=-1  FACE="Arial">

<P>

<img <?php echo createComIcon($root_path,'micros.gif','0','absmiddle') ?>><FONT  COLOR="<?php echo care2x_h($cfg['top_txtcolor']) ?>"  SIZE=5  FACE="verdana"> <b><?php echo care2x_h($title); ?></b></font>

<table width=100% border=0 cellpadding="0" cellspacing="0">
<tr>
<td colspan=3><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDSearch','Search'),'',array('class'=>'care2x-btn-active')); ?><a href="labor_datainput_pass.php?sid=<?php echo care2x_h(rawurlencode((string)($sid)))."&lang=".care2x_h(rawurlencode((string)($lang))) ?>&route=validroute"><img <?php echo createLDImgSrc($root_path,'newdata-gray.gif','0') ?>></a></td>
</tr>

<?php require($root_path.'include/core/inc_passcheck_mask.php') ?>

<p>
<?php
require($root_path.'include/core/inc_load_copyrite.php');
?>
</FONT>


</BODY>
</HTML>
