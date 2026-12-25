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
define('LANG_FILE','edp.php');
$local_user='ck_edv_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');

require_once($root_path.'include/care_api_classes/class_core.php');
$core= new Core();

include_once($root_path.'include/care_api_classes/class_globalconfig.php');
$GLOBAL_CONFIG=array();
$glob_obj=new GlobalConfig($GLOBAL_CONFIG);
$glob_obj->getConfig('kwamoja%');

$breakfile='edv-system-admi-welcome.php'.URL_APPEND.'&target=currency_admin';
$thisfile='edv_system_format_currency_add.php';
if(isset($from) and $from=='set') $returnfile='edv_system_format_currency_set.php'.URL_APPEND.'&from=add';
 else $returnfile=$breakfile;

$dbtable='care_currency';
//$db->debug=1;

if (!isset($mode)) {
	$mode = '';
}

if (!isset($item_no)) {
	$item_no = '';
}
$short_name=$short_name ?? '';
$long_name=$long_name ?? '';
$info=$info ?? '';
$from=$from ?? '';
$new_currency_ok=0;
$saved_msg='';
# The KwaMoja database name is used as a SQL identifier, which
# cannot be a bound parameter: accept only a plain identifier.
$kwamoja_db=(string)($GLOBAL_CONFIG['kwamoja_database'] ?? '');
if(!preg_match('/^[A-Za-z0-9_]+$/',$kwamoja_db)) $kwamoja_db='';
care2x_require_post_for_modes($mode ?? '',array('save')); // Stage 5: POST-only save (form is method=post)

if(($mode=='save') && $short_name&&$long_name&&$info){

    if(!empty($item_no)){
		if($kwamoja_db=='') {
			$sql="UPDATE $dbtable SET short_name=?,
								long_name=?,
								info=?,
								modify_id=?,
								modify_time=NOW()
								WHERE item_no=?";
			$params=array($short_name,$long_name,$info,($_SESSION['sess_user_name'] ?? ''),(int)$item_no);
		} else {
			# KwaMoja/webERP currencies: symbol + currabrev are the
			# editable columns behind short/long name (info is a
			# derived CONCAT in the edit SELECT, not a column).
			# The old statement glued the SELECT column list onto
			# UPDATE ... FROM, so every edit failed (audit #8).
			$sql="UPDATE `".$kwamoja_db."`.currencies SET symbol=?, currabrev=? WHERE currabrev=?";
			$params=array($short_name,$long_name,$item_no);
		}
	   if($core->Transact($sql,$params))
       {
		   $new_currency_ok=1;
		   $saved_msg=$LDCurrencyUpdated;
		}
		else echo "<p>$LDDbNoSave";
	}
	else
	{
		$info_exist=0;

	   // Check first if the info already exists (bound; LIKE
	   // wildcards in the long name are escaped to match literally)
	   $sql="SELECT item_no FROM $dbtable WHERE short_name=? AND long_name LIKE ?";
	   $like=str_replace(array('\\','%','_'),array('\\\\','\\%','\\_'),(string)$long_name);

	   if($ergebnis=$db->Execute($sql,array($short_name,$like)))
       {
		  if(!$ergebnis->RecordCount())
		  {

		 	$sql="INSERT INTO $dbtable
			                          (short_name,
							long_name,
							info,
							create_id,
							create_time)
			              VALUES (?,?,?,?,NOW())";
			if($core->Transact($sql,array($short_name,$long_name,$info,($_SESSION['sess_user_name'] ?? ''))))
       		{
				if($db->Affected_Rows())
				{
					$new_currency_ok=1;
					$saved_msg=$LDAddedNewCurrency;
					$item_no=$db->Insert_ID();
				}
				else $new_currency_ok=0;
			}
			  else echo "<p>$LDDbNoSave";
		  }
		  else
		  {
		      $info_exist=1;
		  }
		}
		 else echo "<p>$LDDbNoRead";
	  }

}

if(($mode=='edit') && $item_no)
{

	if($kwamoja_db=='') {
		$sql="SELECT short_name,long_name,info FROM care_currency WHERE item_no=?";
		$params=array((int)$item_no);
	} else {
		$sql = "SELECT currabrev AS item_no,
					symbol AS short_name,
					currabrev AS long_name,
					CONCAT(currency,' (ISO=',currabrev,')') AS info
					FROM `".$kwamoja_db."`.currencies
					WHERE currabrev=?";
		$params=array($item_no);
	}
	if($ergebnis=$db->Execute($sql,$params))
	{
	  if($ergebnis->RecordCount())
	  {
	     $c_result=$ergebnis->FetchRow();
		 $short_name=$c_result['short_name'] ?? '';
		 $long_name=$c_result['long_name'] ?? '';
		 $info=$c_result['info'] ?? '';
      }else{
	  	$item_no='';
	  }
	}else{
	   $item_no='';
	   echo "<p>$LDDbNoRead";
	}
}

# Start Smarty templating here
 /**
 * LOAD Smarty
 */
 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('system_admin');
 require_once($root_path.'include/core/inc_default_smarty_values.php');

# Title in toolbar
 $smarty->assign('sToolbarTitle',$LDCurrencyAdmin);
 require_once($root_path.'include/core/inc_default_smarty_values.php');

# href for return button
 $smarty->assign('pbBack',$returnfile);

 # href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('currency_add.php')");
 $smarty->assign('sTitleImage','<img '.createComIcon($root_path,'currency.png','0').'>');
 # href for close button
 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('sWindowTitle',$LDCurrencyAdmin);

 # Body OnLoad Javascript
 if(!$item_no) $smarty->assign('sOnLoadJs','onLoad="document.c_form.short_name.focus()"');

 # Buffer page output
 ob_start();

if(isset($info_exist))
{
?>
<font color="#990000" size=4 face="verdana,arial">
<?php
	echo '<img '.createMascot($root_path,'mascot1_r.gif','0','middle').'>'.$LDCurrencyExisting;
?>
</font>
<?php
}
?>

<br>
<ul>

<FONT  COLOR="<?php echo care2x_h($cfg['top_txtcolor'] ?? ''); ?>"  SIZE=+2>
<?php if(!empty($item_no)) echo $LDUpdateCurrencyInfo; else echo $LDAddCurrency ?> </FONT><FONT class="prompt"><p>
<?php
if(($mode=='save') && $new_currency_ok) echo '<img '.createMascot($root_path,'mascot1_r.gif','0','absmiddle').'> '.$saved_msg.'<p>';
if(!empty($item_no)) echo $LDPlsEnterUpdate; else echo $LDPlsAddCurrency;
if (!isset($short_name)) {
	$short_name = '';
}
if (!isset($long_name)) {
	$long_name = '';
}
if (!isset($info)) {
	$info = '';
}
?>
</font>
<p>

<form action="<?php echo $thisfile ?>" method="post" name="c_form">
<table border=0 cellspacing=1 cellpadding=5>
<tr>
	<td bgcolor="#e9e9e9" align="right"><FONT  color="#0000cc"><b><?php echo $LDCurrencyShortName ?></b> </FONT></td>
	<td bgcolor="#f9f9f9"><input type="text" name="short_name" size=10 maxlength=40 value="<?php echo care2x_h(mb_convert_encoding((string)$short_name, 'UTF-8', 'ISO-8859-1')) ?>">
      </td>
	</tr>
<tr>
	<td bgcolor="#e9e9e9" align="right"><FONT  color="#0000cc"><b><?php echo $LDCurrencyLongName ?></b> </FONT></td>
	<td bgcolor="#f9f9f9"><input type="text" name="long_name" size=40 maxlength=20 value="<?php echo care2x_h($long_name) ?>">
      </td>
	</tr>
<tr>
	<td bgcolor="#e9e9e9" align="right"><FONT  color="#0000cc"><b><?php echo $LDCurrencyInfo ?></b> </FONT></td>
	<td bgcolor="#f9f9f9"><input type="text" name="info" size=40 maxlength=60 value="<?php echo care2x_h($info) ?>">
      </td>
	</tr>
</table>
<p>
<a href="<?php echo $returnfile ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDBack','Back'),''); ?></a>
<?php echo createCssSubmitButton(!empty($item_no)?care2xLangLabel($root_path,$lang,'actions','LDUpdate','Update'):care2xLangLabel($root_path,$lang,'actions','LDSave','Save')); ?>&nbsp;&nbsp;&nbsp;&nbsp;
<a href="<?php echo $breakfile ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>
<?php if(!empty($item_no)) : ?>
<a href="<?php echo $thisfile.''.URL_APPEND.'&from='.care2x_h(rawurlencode((string)$from)) ?>"><img <?php echo createLDImgSrc($root_path,'newcurrency.gif','0') ?>></a>
<?php endif ?>
<input type="hidden" name="sid" value="<?php echo care2x_h($sid);?>">
<input type="hidden" name="lang" value="<?php echo care2x_h($lang); ?>">
<input type="hidden" name="item_no" value="<?php echo care2x_h($item_no); ?>">
<input type="hidden" name="from" value="<?php echo care2x_h($from); ?>">
<input type="hidden" name="mode" value="save">
</form>
<p><br><p>
<hr>
<a href="edv_system_format_currency_set.php?<?php echo 'sid='.care2x_h($sid).'&lang='.care2x_h(rawurlencode((string)$lang)); ?>">
<img <?php echo createComIcon($root_path,'bul_arrowgrnsm.gif','0') ?>> <?php echo $LDClk2SetCurrency; ?></a>

</ul>

<?php

$sTemp = ob_get_contents();
ob_end_clean();

# Assign page output to the mainframe template

$smarty->assign('sMainFrameBlockData',$sTemp);
 /**
 * show Template
 */
 $smarty->display('common/mainframe.tpl');

?>
