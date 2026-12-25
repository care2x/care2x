<?php

require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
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

$allowedarea=$allow_area['pharma'];

if(($user_origin ?? '')=='pharmabot') $userck='ck_pharmabot_user';
    else $userck='ck_apo_user';
	
$breakfile='apotheke.php?sid='.rawurlencode((string)($sid ?? '')).'&lang='.rawurlencode((string)($lang ?? ''));
$fileforward="apotheke.php".URL_REDIRECT_APPEND."&stb=1&userck=$userck";
$title=$LDPharmaOrderBot; 
$thisfile='apotheke-bestellbot-pass.php';
$lognote="$title ok";
//reset cookie;
// reset all 2nd level lock cookies
setcookie($userck.$sid,'');
require($root_path.'include/core/inc_2level_reset.php'); 
setcookie('ck_2level_sid'.$sid,'',0,'/');

require($root_path.'include/core/inc_passcheck_internchk.php');
if (($pass ?? '')=='check') 	
	include($root_path.'include/core/inc_passcheck.php');

$errbuf=($title ?? '');

$minimal=1;
require($root_path.'include/core/inc_passcheck_head.php');
?>

<BODY  <?php if (empty($nofocus)) echo 'onLoad="document.passwindow.userid.focus()"'; echo  ' bgcolor="'.care2x_h($cfg['body_bgcolor'] ?? '').'"'; 
 if (empty($cfg['dhtml'])){ echo ' link='.care2x_h($cfg['body_txtcolor'] ?? '').' alink='.care2x_h($cfg['body_alink'] ?? '').' vlink='.care2x_h($cfg['body_txtcolor'] ?? ''); } 
?>>

<P>
<img src="../../gui/img/common/default/lampboard.gif" border=0 align="middle">
<FONT  COLOR="<?php echo care2x_h($cfg['top_txtcolor'] ?? '') ?>"  SIZE=5  FACE="verdana"> <b> <?php echo $title; ?></b></font>
<p>
<table width=100% border=0 cellpadding="0" cellspacing="0"> 

<?php require($root_path.'include/core/inc_passcheck_mask.php') ?>  

<p>
<img <?php echo createComIcon($root_path,'small_help.gif','0') ?>> <a href="<?php echo $root_path; ?>main/ucons.php<?php echo URL_APPEND; ?>"><?php echo "$LDIntro2 $title"; ?></a><br>
<img <?php echo createComIcon($root_path,'small_help.gif','0') ?>> <a href="<?php echo $root_path; ?>main/ucons.php<?php echo URL_APPEND; ?>"><?php echo "$LDWhat2Do $title"; ?>?</a><br>

<p>

<?php
require($root_path.'include/core/inc_load_copyrite.php');
?>

</BODY>
</HTML>
