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

$allowedarea=&$allow_area['admit'];
$append=URL_REDIRECT_APPEND.'&from=pass';

if(!isset($_SESSION['sess_user_origin'])) $_SESSION['sess_user_origin'] = "";

switch($target){
	case 'upload': $fileforward='upload_person_search.php'.$append;
						$lognote='Dicom upload ok';
						$buf=$LDUploadDicom;
						$errbuf=$LDUploadDicom;
						break;
	case 'view': $fileforward='view_person_search.php'.$append;
					$lognote='Dicom view ok';
						$buf=$LDViewDicom;
						$errbuf=$LDViewDicom;
						break;
}


$thisfile=basename(__FILE__);
//$breakfile='../../main/landing.php'.URL_APPEND;
$breakfile='radiolog.php'.URL_APPEND;

$userck='ck_radio_user';

setcookie($userck.$sid,'');
require($root_path.'include/core/inc_2level_reset.php');
setcookie('ck_2level_sid'.$sid,'');

# reset the user origin
$_SESSION['sess_user_origin']='';

require($root_path.'include/core/inc_passcheck_internchk.php');
if ($pass=='check')
	include($root_path.'include/core/inc_passcheck.php');

require($root_path.'include/core/inc_passcheck_head.php');
?>

<BODY  onLoad="document.passwindow.userid.focus();" bgcolor=<?php echo $cfg['body_bgcolor']; ?>
<?php if (!$cfg['dhtml']){ echo ' link='.$cfg['idx_txtcolor'].' alink='.$cfg['body_alink'].' vlink='.$cfg['idx_txtcolor']; } ?>>

<FONT    SIZE=-1  FACE="Arial">

<P>
<?php
if($cfg['dhtml'])
 {

echo '
<script language=javascript>
<!--
 if (window.screen.width)
 { if((window.screen.width)>1000) document.currentScript.insertAdjacentHTML(\'afterend\','.json_encode('<img '.createComIcon($root_path,'skinbone.jpg','0','absmiddle').'><FONT COLOR="'.care2x_h($cfg['top_txtcolor'] ?? '').'" SIZE=6 FACE="verdana"> <b>'.care2x_h($buf).'</b></font>',JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP).');}
 //-->
 </script>';
 }
 ?>


<table width=100% border=0 cellpadding="0" cellspacing="0">


<?php require($root_path.'include/core/inc_passcheck_mask.php') ?>

<p>
<?php
require($root_path.'include/core/inc_load_copyrite.php');
?>
</FONT>
</BODY>
</HTML>
