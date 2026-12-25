<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System beta 2.0.1 - 2004-07-04
* GNU General Public License
* Copyright 2002,2003,2004,2005,2006 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/
$lang_tables=array('person.php','actions.php');
define('LANG_FILE','stdpass.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');

require_once($root_path.'global_conf/areas_allow.php');
if(empty($target)) $target='entry';
$allowedarea=&$allow_area['admit'];
$append=URL_REDIRECT_APPEND;
switch($target)
{
	case 'entry':$fileforward='patient_register.php'.$append.'&origin=pass&target=entry';
						$lognote='Patient register ok';
						break;
	case 'search':$fileforward='patient_register_search.php'.$append.'&origin=pass&target=search';
						$lognote='Patient register search ok';
						break;
	case 'archiv':$fileforward='patient_register_archive.php'.$append.'&origin=pass';
						$lognote='Patient register archive ok';
						 break;
	default:
				$target='entry';
				$lognote='Patient register ok';
				$fileforward='patient_register.php'.$append;
}


$thisfile=basename(__FILE__);
$breakfile='patient.php'.URL_APPEND;

$userck='aufnahme_user';
//reset cookie;
// reset all 2nd level lock cookies
setcookie($userck.$sid,'',0,'/');
require($root_path.'include/core/inc_2level_reset.php'); setcookie('ck_2level_sid'.$sid,'',0,'/');

require($root_path.'include/core/inc_passcheck_internchk.php');
if (isset($pass)&&$pass=='check')
	include($root_path.'include/core/inc_passcheck.php');
$minimal=1;
$errbuf=$LDAdmission;

require($root_path.'include/core/inc_passcheck_head.php');
?>

<BODY  onLoad="document.passwindow.userid.focus();" bgcolor=<?php echo care2x_h($cfg['body_bgcolor']); ?>
<?php if (!$cfg['dhtml']){ echo ' link='.care2x_h($cfg['idx_txtcolor']).' alink='.care2x_h($cfg['body_alink']).' vlink='.care2x_h($cfg['idx_txtcolor']); } ?>>

<FONT    SIZE=-1  FACE="Arial">

<P>
<?php
if($cfg['dhtml'])
 {
 switch($target)
{
	case 'entry':$buf=$LDPatient.' :: '.$LDRegistration; break;
	case 'search':$buf=$LDPatient.' :: '.$LDSearch; break;
	case 'archiv':$buf=$LDPatient.' :: '.$LDAdvancedSearch; break;
	default: $target='entry';$buf=$LDPatient.' :: '.$LDRegistration;
}

echo '
<script language=javascript>
<!--
 if (window.screen.width)
 { if((window.screen.width)>1000) document.currentScript.insertAdjacentHTML(\'afterend\','.json_encode('<img '.createComIcon($root_path,'smiley.gif','0','top').'><FONT COLOR="'.care2x_h($cfg['top_txtcolor'] ?? '').'" SIZE=6 FACE="verdana"> <b>'.care2x_h($buf).'</b></font>',JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP).');}
 //-->
 </script>';
 }
 ?>


<table width=100% border=0 cellpadding="0" cellspacing="0">
<tr>
	<td colspan=3>
<?php

#
# Starting at version 2.0.2, the "new person" button is "new patient".
# It can be reverted to "new person"  by defining the ADMISSION_EXT_TABS constant to TRUE
# at the /include/inc_enviroment_global.php script
#
	if(defined('ADMISSION_EXT_TABS') && ADMISSION_EXT_TABS){

		#
		# User "register new person" button
		#
		$sNewPatientButton ='register_green.gif';
		$sNewPatientButtonGray ='register_gray.gif';
	}else{
		$sNewPatientButton ='new_patient_green.gif';
		$sNewPatientButtonGray ='admit-gray.gif';
	}
	if($target=="entry") echo createCssButton($LDNewPerson,'',array('class'=>'care2x-btn-active','title'=>$LDNewPerson));
		else{ echo createCssButton($LDNewPerson,'patient_register_pass.php?sid='.$sid.'&target=entry&lang='.$lang,array('title'=>$LDNewPerson));}
	if($target=="search") echo createCssButton($LDSearch,'',array('class'=>'care2x-btn-active','title'=>$LDSearch));
		else{ echo createCssButton($LDSearch,'patient_register_pass.php?sid='.$sid.'&target=search&lang='.$lang,array('title'=>$LDSearch));}
	if($target=="archiv") echo createCssButton($LDAdvancedSearch,'',array('class'=>'care2x-btn-active','title'=>$LDAdvancedSearch));
		else{ echo createCssButton($LDAdvancedSearch,'patient_register_pass.php?sid='.$sid.'&target=archiv&lang='.$lang,array('title'=>$LDAdvancedSearch));}
?>
	</td>
</tr>

<?php
$maskBorderColor='#66ee66';
require($root_path.'include/core/inc_passcheck_mask.php')
?>

<!-- <p>
<?php if($target!="entry") : ?>
<img <?php echo createComIcon($root_path,'update.gif','0','absmiddle') ?>> <a href="aufnahme_pass.php?sid=<?php echo "$sid&lang=$lang" ?>&target=entry"><?php echo $LDAdmWantEntry ?></a><br>
<?php endif ?>
<?php if($target!="search") : ?>
<img <?php echo createComIcon($root_path,'update.gif','0','absmiddle') ?>> <a href="aufnahme_pass.php?sid=<?php echo "$sid&lang=$lang" ?>&target=search"><?php echo $LDAdmWantSearch ?></a><br>
<?php endif ?>
<?php if($target!="archiv") : ?>
<img <?php echo createComIcon($root_path,'update.gif','0','absmiddle') ?>> <a href="aufnahme_pass.php?sid=<?php echo "$sid&lang=$lang" ?>&target=archiv"><?php echo $LDAdmWantArchive ?></a><br>
<?php endif ?>
<img <?php echo createComIcon($root_path,'frage.gif','0','absmiddle') ?>> <a href="javascript:gethelp('admission_how2start.php',<?php echo care2x_h(json_encode((string)($target ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)) ?>,'entry')"><?php echo $LDAdmHow2Enter ?></a><br>
<img <?php echo createComIcon($root_path,'frage.gif','0','absmiddle') ?>> <a href="javascript:gethelp('admission_how2start.php',<?php echo care2x_h(json_encode((string)($target ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)) ?>,'search')"><?php echo $LDAdmHow2Search ?></a><br>
<img <?php echo createComIcon($root_path,'frage.gif','0','absmiddle') ?>> <a href="javascript:gethelp('admission_how2start.php',<?php echo care2x_h(json_encode((string)($target ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)) ?>,'archiv')"><?php echo $LDAdmHow2Archive ?></a><br>
 -->
<p>
<?php
require($root_path.'include/core/inc_load_copyrite.php');
?>
</FONT>
</BODY>
</HTML>
