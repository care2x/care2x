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

$target=$target ?? '';
switch($target)
{
	case 'entry':$fileforward='medocs_start.php'.$append;
						$lognote='Medocs ok';
						break;
	case 'search':$fileforward='medocs_data_search.php'.$append;
						$lognote='Medocs search ok';
						break;
	case 'archiv':$fileforward='medocs_archive.php'.$append;
						$lognote='Medocs archive ok';
						 break;
	default: $target='entry';
				$lognote='Medocs ok';
				$fileforward='medocs_start.php'.$append;
}


$thisfile=basename(__FILE__);
//$breakfile='../../main/landing.php'.URL_APPEND;
$breakfile=$root_path.'main/landing.php'.URL_APPEND;

$userck='medocs_user';

setcookie($userck.$sid,'');
require($root_path.'include/core/inc_2level_reset.php');
setcookie('ck_2level_sid'.$sid,'');

# reset the user origin
$_SESSION['sess_user_origin']='';

require($root_path.'include/core/inc_passcheck_internchk.php');
if (($pass ?? '')=='check')
	include($root_path.'include/core/inc_passcheck.php');

$errbuf=$LDMedocs;

require($root_path.'include/core/inc_passcheck_head.php');
?>

<BODY  onLoad="document.passwindow.userid.focus();" bgcolor="<?php echo care2x_h($cfg['body_bgcolor'] ?? ''); ?>"
<?php if (empty($cfg['dhtml'])){ echo ' link='.care2x_h($cfg['idx_txtcolor'] ?? '').' alink='.care2x_h($cfg['body_alink'] ?? '').' vlink='.care2x_h($cfg['idx_txtcolor'] ?? ''); } ?>>

<FONT    SIZE=-1  FACE="Arial">

<P>
<?php
if(!empty($cfg['dhtml']))
 {
 switch($target)
{
	case 'entry':$buf=$LDMedocs; break;
	case 'search':$buf=$LDMedocs; break;
	case 'archiv':$buf=$LDMedocs; break;
	default: $target="entry";$buf=$LDMedocs;
}

echo '
<script language=javascript>
<!--
 if (window.screen.width)
 { if((window.screen.width)>1000) document.currentScript.insertAdjacentHTML(\'afterend\','.json_encode('<img '.createComIcon($root_path,'penpaper.gif','0','top').'><FONT COLOR="'.care2x_h($cfg['top_txtcolor'] ?? '').'" SIZE=6 FACE="verdana"> <b>'.care2x_h($buf).'</b></font>',JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP).');}
 //-->
 </script>';
 }
 ?>


<table width=100% border=0 cellpadding="0" cellspacing="0">
<tr>
<td colspan=3><?php if($target=="entry") echo createCssButton($LDAdmit,'',array('class'=>'care2x-btn-active','title'=>$LDAdmit));
								else{ echo createCssButton($LDAdmit,'medocs_pass.php?sid='.rawurlencode((string)($sid ?? '')).'&target=entry&lang='.rawurlencode((string)($lang ?? '')),array('title'=>$LDAdmit));}
							if($target=="search") echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDSearch','Search'),'',array('title'=>($LDSearch ?? ''),'class'=>'care2x-btn-active'));
								else{ echo '<a href="'.care2x_h('medocs_pass.php?sid='.rawurlencode((string)($sid ?? '')).'&target=search&lang='.rawurlencode((string)($lang ?? ''))).'">'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDSearch','Search'),'',array('title'=>($LDSearch ?? ''))).'</a>';}
						?></td>
</tr>

<?php require($root_path.'include/core/inc_passcheck_mask.php') ?>

<p>
<?php
require($root_path.'include/core/inc_load_copyrite.php');
?>
</FONT>
</BODY>
</HTML>
