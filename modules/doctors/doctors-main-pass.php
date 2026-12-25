<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
define('LANG_FILE','stdpass.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');

require_once($root_path.'global_conf/areas_allow.php');

$allowedarea=&$allow_area['doctors'];
//$append="?sid=$sid&lang=$lang&from=pass";

$target=$target ?? '';
$dept_nr=(int)($dept_nr ?? 0);
$retpath=(string)($retpath ?? '');
$pmonth=(int)($pmonth ?? 0);
$pyear=(int)($pyear ?? 0);
switch($target)
{
	case 'dutyplan': $fileforward="doctors-dienstplan-planen.php".URL_REDIRECT_APPEND."&dept_nr=$dept_nr&retpath=".rawurlencode($retpath)."&pmonth=$pmonth&pyear=$pyear";
							$title=$LDDOCScheduler;
							break;
	case 'setpersonal': $fileforward="doctors-dienst-personalliste.php".URL_REDIRECT_APPEND."&ipath=".rawurlencode($retpath)."&retpath=".rawurlencode($retpath);
							$title=$LDDocsList;
							break;
	default:{ header("Location:".$root_path."language/".$lang."/lang_".$lang."_invalid-access-warning.php"); exit;}
}


$thisfile=basename(__FILE__);

switch($retpath){
	case 'op': $breakfile=$root_path.'main/op-doku.php'.URL_APPEND; break;
	default: $breakfile='doctors.php'.URL_APPEND; break;
}

$lognote="Doctors $title ok";

$userck='ck_doctors_dienstplan_user';

//reset cookie;
// reset all 2nd level lock cookies
setcookie($userck.$sid,'');
require($root_path.'include/core/inc_2level_reset.php'); setcookie('ck_2level_sid'.$sid,'',0,'/');

require($root_path.'include/core/inc_passcheck_internchk.php');
$pass = isset($pass) ? $pass : '';
if ($pass=='check')
	include($root_path.'include/core/inc_passcheck.php');

$errbuf="Doctors $title";

require($root_path.'include/core/inc_passcheck_head.php');
?>

<BODY  onLoad="document.passwindow.userid.focus();" bgcolor="<?php echo care2x_h($cfg['body_bgcolor'] ?? ''); ?>"
<?php if (empty($cfg['dhtml'])){ echo ' link='.care2x_h($cfg['idx_txtcolor'] ?? '').' alink='.care2x_h($cfg['body_alink'] ?? '').' vlink='.care2x_h($cfg['idx_txtcolor'] ?? ''); } ?>>
<FONT    SIZE=-1  FACE="Arial">

<P>

<img <?php echo createComIcon($root_path,'employee.gif','0','top') ?>>
<FONT  COLOR="<?php echo care2x_h($cfg['top_txtcolor'] ?? '') ?>"  SIZE=6  FACE="verdana"> <b><?php echo care2x_h($title ?? '') ?></b></font>

<table width=100% border=0 cellpadding="0" cellspacing="0">

<?php require($root_path.'include/core/inc_passcheck_mask.php') ?>

<p>
<!-- <img <?php echo createComIcon($root_path,'varrow.gif','0') ?>> <a href="<?php echo $root_path; ?>main/ucons.php<?php echo URL_APPEND; ?>"><?php echo "$LDIntro2 $title" ?></a><br>
<img <?php echo createComIcon($root_path,'varrow.gif','0') ?>> <a href="<?php echo $root_path; ?>main/ucons.php<?php echo URL_APPEND; ?>"><?php echo "$LDWhat2Do $title" ?></a><br>
 -->
<?php
require($root_path.'include/core/inc_load_copyrite.php');
?>

</FONT>


</BODY>
</HTML>
