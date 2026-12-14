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
$lang_tables=array('person.php','actions.php','specials.php');
define('LANG_FILE','stdpass.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');

require_once($root_path.'global_conf/areas_allow.php');

$allowedarea=&$allow_area['admit'];
$append=URL_REDIRECT_APPEND;
switch($target)
{
	case 'person_reg':$fileforward='personell_register.php'.$append.'&origin=pass&target=personell_reg';
						$lognote='Person register ok';
						break;
	case 'personell_reg':$fileforward='personell_register.php'.$append.'&origin=pass&target=person_reg';
						$lognote='personell data entry ok';
						break;
	case 'personell_search':$fileforward='personell_search.php'.$append.'&fwd_nr='.$fwd_nr.'&origin=pass&target=personell_search';
						$lognote='Personell search  ok';
						 break;
	case 'personell_listall':$fileforward='personell_listall.php'.$append.'&origin=pass&target=personell_listall';
						$lognote='Personell list all  ok';
						 break;
	default: $target='person_reg';
				$lognote='Person register ok';
				$fwd_nr = $fwd_nr ?? '';
				$fileforward='personell_register.php'.$append.'&fwd_nr='.$fwd_nr.'&origin=pass&target=personell_reg';
}


$thisfile=basename(__FILE__);
$breakfile=$root_path.'main/spediens.php'.URL_APPEND;

$userck='aufnahme_user';
//reset cookie;
// reset all 2nd level lock cookies
setcookie($userck.$sid,'',0,'/');
require($root_path.'include/core/inc_2level_reset.php');
setcookie('ck_2level_sid'.$sid,'',0,'/');

require($root_path.'include/core/inc_passcheck_internchk.php');
if ($pass=='check')
	include($root_path.'include/core/inc_passcheck.php');

$errbuf=$LDAdmission;

/* erase the user_origin */
if(isset($_SESSION['sess_user_origin'])) $_SESSION['sess_user_origin']='';

require($root_path.'include/core/inc_passcheck_head.php');
?>

<BODY  onLoad="document.passwindow.userid.focus();" bgcolor=<?php echo $cfg['body_bgcolor']; ?>
<?php if (!$cfg['dhtml']){ echo ' link='.$cfg['idx_txtcolor'].' alink='.$cfg['body_alink'].' vlink='.$cfg['idx_txtcolor']; } ?>>

<FONT    SIZE=-1  FACE="Arial">

<P>
<?php

$buf=$LDPersonellMngmnt;
echo '
<img '.createComIcon($root_path,'persons.gif','0','top').'><FONT  COLOR="'.$cfg['top_txtcolor'].'"  SIZE=6  FACE="verdana"> <b>'.$buf.'</b></font>';

 ?>


<table width=100% border=0 cellpadding="0" cellspacing="0">
<tr>
<td colspan=3><?php if($target=="personell_reg") echo ''.createCssButton(care2xLangLabel($root_path,$lang,'aufnahme','LDRegisterNewPerson','Register a new person'),'').'';
								else{ echo createCssButton(care2xLangLabel($root_path,$lang,'personell','LDEnterNewEmployment','Enter new employee'),$thisfile.URL_APPEND.'&target=personell_reg'); }
							if($target=="personell_search") echo createCssButton(care2xLangLabel($root_path,$lang,'personell','LDSearchPersonell','Search an employee'),'',array('class'=>'care2x-btn-active','title'=>$LDSearch));
								else{ echo createCssButton(care2xLangLabel($root_path,$lang,'personell','LDSearchPersonell','Search an employee'),$thisfile.URL_APPEND.'&target=personell_search',array('title'=>$LDSearch)); }
							if($target=="personell_listall") echo createCssButton(care2xLangLabel($root_path,$lang,'stdpass','LDListAll','List all'),'',array('class'=>'care2x-btn-active','title'=>$LDSearch));
								else{ echo createCssButton(care2xLangLabel($root_path,$lang,'stdpass','LDListAll','List all'),$thisfile.URL_APPEND.'&target=personell_listall',array('title'=>$LDSearch)); }
							echo '<img src="'.$root_path.'gui/img/common/default/pixel.gif" width=20>';
							if($target=="person_reg") echo ''.createCssButton(care2xLangLabel($root_path,$lang,'aufnahme','LDRegisterNewPerson','Register a new person'),'').'';
								else{ echo createCssButton(care2xLangLabel($root_path,$lang,'aufnahme','LDRegisterNewPerson','Register a new person'),$thisfile.URL_APPEND.'&target=person_reg'); }
						?></td>
</tr>

<?php require($root_path.'include/core/inc_passcheck_mask.php') ?>

<p>
<p>
<?php
require($root_path.'include/core/inc_load_copyrite.php');
?>
</FONT>
</BODY>
</HTML>
