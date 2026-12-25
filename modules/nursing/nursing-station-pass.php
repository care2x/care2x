<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2002,2003,2004,2005 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/

define('LANG_FILE','stdpass.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');

require_once($root_path.'global_conf/areas_allow.php');

//if(!session_is_registered('sess_nursing_station')) session_register('sess_nursing_station');
//if(isset($station)&&!empty($station)) $_SESSION['sess_nursing_station']=$station;
$allowedarea=&$allow_area['wards'];

//$fileforward="nursing-station.php".URL_REDIRECT_APPEND."&edit=$edit&retpath=$retpath&station=".$_SESSION['sess_nursing_station'];
$fwd_nr = isset($fwd_nr) ? $fwd_nr : '';
$retpath = isset($retpath) ? $retpath : '';
$pday = isset($pday) ? $pday : date('d');
$pmonth = isset($pmonth) ? $pmonth : date('m');
$pyear = isset($pyear) ? $pyear : date('Y');
$dept_nr = isset($dept_nr) ? $dept_nr : '';
$station = isset($station) ? $station : (isset($_SESSION['sess_nursing_station']) ? ($_SESSION['sess_nursing_station'] ?? '') : '');
$edit = isset($edit) ? $edit : 0;
$pass = isset($pass) ? $pass : '';
$fileforward="nursing-station.php".URL_REDIRECT_APPEND."&fwd_nr=$fwd_nr&edit=$edit&retpath=$retpath&station=$station&ward_nr=$ward_nr&dept_nr=$dept_nr&pday=$pday&pmonth=$pmonth&pyear=$pyear";
//$fileforward="nursing-station.php?sid=$sid&edit=$edit&retpath=$retpath&station=$station";
$thisfile="nursing-station-pass.php";
if($retpath=="quick") $breakfile="nursing-fastview.php".URL_APPEND;
 else $breakfile="nursing.php".URL_APPEND;

$lognote="$LDNursingStation $station ok";

$_SESSION['sess_parent_mod']='';

$userck='ck_pflege_user';

//echo $fileforward;
//reset cookie;
// reset all 2nd level lock cookies
setcookie($userck.$sid,'');
require($root_path.'include/core/inc_2level_reset.php');
setcookie('ck_2level_sid'.$sid,'',0,'/');

require($root_path.'include/core/inc_passcheck_internchk.php');
if ($pass=='check'){
	include($root_path.'include/core/inc_passcheck.php');
}
$errbuf="$LDNursingStation $station";

//$minimal=0;

require($root_path.'include/core/inc_passcheck_head.php');
?>
<BODY  onLoad="document.passwindow.userid.focus();" bgcolor="<?php echo care2x_h($cfg['body_bgcolor']); ?>"
<?php if (!$cfg['dhtml']){ echo ' link='.care2x_h($cfg['idx_txtcolor']).' alink='.care2x_h($cfg['body_alink']).' vlink='.care2x_h($cfg['idx_txtcolor']); } ?>>

<FONT    SIZE=-1  FACE="Arial">

<P>

<img <?php echo createComIcon($root_path,'wheelchair.gif','0','top') ?>>
<FONT  COLOR="<?php echo care2x_h($cfg['top_txtcolor']) ?>"  SIZE=6  FACE="verdana"> <b><?php echo "$LDNursingStation ".care2x_h(stripslashes($station)); ?></b></font>

<table width=100% border=0 cellpadding="0" cellspacing="0">

<?php require($root_path.'include/core/inc_passcheck_mask.php') ?>

<?php
require($root_path.'include/core/inc_load_copyrite.php');
?>

</FONT>


</BODY>
</HTML>
