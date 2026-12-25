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
define('LANG_FILE','stdpass.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');

require_once($root_path.'global_conf/areas_allow.php');

$allowedarea=&$allow_area['admit'];
$fwd_nr = $fwd_nr ?? '';
$append=URL_REDIRECT_APPEND.'&from=pass&fwd_nr='.$fwd_nr;

#
# Starting at version 2.0.2, the "new patient" button is hidden. It can be shown by defining the ADMISSION_EXT_TABS constant to TRUE
# at the /include/inc_enviroment_global.php script
#
if(!defined('ADMISSION_EXT_TABS') || !ADMISSION_EXT_TABS){
	if(isset($target) && $target == 'entry') $target = 'search';
}

switch($target){

	case 'entry':$fileforward='aufnahme_start.php'.$append;
						$lognote='Admission ok';
						break;
	case 'search':$fileforward='aufnahme_daten_such.php'.$append;
						$lognote='Admision search ok';
						break;
	case 'archiv':$fileforward='aufnahme_list.php'.$append;
						$lognote='Admission archive ok';
						 break;
	default: $target='search';
						$lognote='Admission ok';
						$fileforward='aufnahme_daten_such.php'.$append;
}


$thisfile=basename(__FILE__);
//$breakfile='../../main/landing.php'.URL_APPEND;
//$breakfile=$root_path.$_SESSION['sess_path_referer'].URL_APPEND.'&pid='.$pid;
$breakfile='patient.php'.URL_APPEND.'&pid='.$pid;

$userck='aufnahme_user';

setcookie($userck.$sid,'');
require($root_path.'include/core/inc_2level_reset.php');
setcookie('ck_2level_sid'.$sid,'');

require($root_path.'include/core/inc_passcheck_internchk.php');
if ($pass=='check')
	include($root_path.'include/core/inc_passcheck.php');

$errbuf=$LDAdmission;

require($root_path.'include/core/inc_passcheck_head.php');
?>

<BODY  onLoad="document.passwindow.userid.focus();" bgcolor=<?php echo care2x_h($cfg['body_bgcolor']); ?>
<?php if (!$cfg['dhtml']){ echo ' link='.care2x_h($cfg['idx_txtcolor']).' alink='.care2x_h($cfg['body_alink']).' vlink='.care2x_h($cfg['idx_txtcolor']); } ?>>

<FONT    SIZE=-1  FACE="Arial">

<P>
<?php
switch($target){
	case 'entry':$buf=$LDAdmission; break;
	case 'search':$buf=$LDAdmTargetSearch; break;
	case 'archiv':$buf=$LDAdmTargetArchive; break;
	default: $target="entry";$buf=$LDAdmission;
}

echo '
<img '.createComIcon($root_path,'persons.gif','0','top').'><FONT  COLOR="'.care2x_h($cfg['top_txtcolor']).'"  SIZE=6  FACE="verdana"> <b>'.$buf.'</b></font>';
 ?>


<table width=100% border=0 cellpadding="0" cellspacing="0">
<tr>
<td colspan=3>
<?php
#
# Starting at version 2.0.2, the "new patient" button is hidden. It can be shown by defining the ADMISSION_EXT_TABS constant to TRUE
# at the /include/inc_enviroment_global.php script
#
if(defined('ADMISSION_EXT_TABS') && ADMISSION_EXT_TABS){

	if($target=="entry") echo createCssButton($LDAdmit,'',array('class'=>'care2x-btn-active','title'=>$LDAdmit));
		else{ echo createCssButton($LDAdmit,'aufnahme_pass.php?sid='.$sid.'&target=entry&lang='.$lang,array('title'=>$LDAdmit));}
}

	if($target=="search") echo createCssButton($LDSearch,'',array('class'=>'care2x-btn-active','title'=>$LDSearch));
		else{ echo createCssButton($LDSearch,'aufnahme_pass.php?sid='.$sid.'&target=search&lang='.$lang,array('title'=>$LDSearch));}
	if($target=="archiv") echo createCssButton($LDArchive,'',array('class'=>'care2x-btn-active','title'=>$LDArchive));
		else{ echo createCssButton($LDArchive,'aufnahme_pass.php?sid='.$sid.'&target=archiv&lang='.$lang,array('title'=>$LDArchive));}
?>
	</td>
</tr>

<?php require($root_path.'include/core/inc_passcheck_mask.php') ?>

<p>
<?php
#
# Starting at version 2.0.2, the "entry" target is ignored
#
	/*
 if($target!="entry") : ?>
<img <?php echo createComIcon($root_path,'update.gif','0','absmiddle') ?>> <a href="aufnahme_pass.php?sid=<?php echo "$sid&lang=$lang" ?>&target=entry"><?php echo $LDAdmWantEntry ?></a><br>
<?php
endif
*/
?>

<?php if($target!="search") : ?>
<img <?php echo createComIcon($root_path,'update.gif','0','absmiddle') ?>> <a href="aufnahme_pass.php?sid=<?php echo "$sid&lang=$lang" ?>&target=search"><?php echo $LDAdmWantSearch ?></a><br>
<?php endif ?>
<?php if($target!="archiv") : ?>
<img <?php echo createComIcon($root_path,'update.gif','0','absmiddle') ?>> <a href="aufnahme_pass.php?sid=<?php echo "$sid&lang=$lang" ?>&target=archiv"><?php echo $LDAdmWantArchive ?></a><br>
<?php endif ?>
<img <?php echo createComIcon($root_path,'frage.gif','0','absmiddle') ?>> <a href="javascript:gethelp('admission_how2start.php',<?php echo care2x_h(json_encode((string)($target ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)) ?>,'entry')"><?php echo $LDAdmHow2Enter ?></a><br>
<img <?php echo createComIcon($root_path,'frage.gif','0','absmiddle') ?>> <a href="javascript:gethelp('admission_how2start.php',<?php echo care2x_h(json_encode((string)($target ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)) ?>,'search')"><?php echo $LDAdmHow2Search ?></a><br>
<img <?php echo createComIcon($root_path,'frage.gif','0','absmiddle') ?>> <a href="javascript:gethelp('admission_how2start.php',<?php echo care2x_h(json_encode((string)($target ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)) ?>,'archiv')"><?php echo $LDAdmHow2Archive ?></a><br>
<p>
<?php
require($root_path.'include/core/inc_load_copyrite.php');
?>

</FONT>
</BODY>
</HTML>
