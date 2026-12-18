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
$lang_tables=array('indexframe.php');
define('LANG_FILE','edp.php');
$local_user='ck_edv_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');

$breakfile='edv-system-admi-welcome.php'.URL_APPEND;
if(isset($from) && $from=='add') $returnfile='edv_system_format_menu_item_add.php'.URL_APPEND.'&from=set';
  else $returnfile=$breakfile;
$thisfile=basename(__FILE__);
$editfile='edv_system_format_menu_item_add.php'.URL_REDIRECT_APPEND.'&mode=edit&from=set&item_no=';
/**
* Load the db routine
*/

if(!isset($GCONFIG)) $GCONFIG=array();
include_once($root_path.'include/care_api_classes/class_globalconfig.php');
$gc=new GlobalConfig($GCONFIG);

# Load the known keys first: on save, only these config items may
# be written (a posted indexN cannot create arbitrary config rows).
$gc->getConfig('person_%_hide');
$gc->getConfig('patient_%_hide');
$gc->getConfig('patient_%_show');
$gc->getConfig('show_billable_items');
$gc->getConfig('show_doctors_list');

care2x_require_post_for_modes($mode ?? '',array('save')); // Stage 5: POST-only save (form is method=post; CSRF enforced centrally)
if(isset($mode)&&($mode=='save')&&!empty($_POST['max_items'])){

	for($i=1;$i<=(int)$_POST['max_items'];$i++){
		$idx=(string)($_POST["index$i"] ?? '');
		if(!array_key_exists($idx,$GCONFIG)) continue;
		$gc->saveConfigItem($idx,empty($_POST["value$i"]) ? '0' : '1');
	}
	header('location:'.$thisfile.URL_REDIRECT_APPEND.'&mode=0');
	exit;
}

# Start Smarty templating here
 /**
 * LOAD Smarty
 */
 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('system_admin');

# Title in toolbar
 $smarty->assign('sToolbarTitle',$LDDataEntryForms);

# href for return button
 $smarty->assign('pbBack',$returnfile);

 # href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('system_forms_set.php')");

 # href for close button
 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('sWindowTitle',$LDDataEntryForms);

 if(!empty($rows)) {
 	$smarty->append('JavaScript','<script language="javascript" src="'.$root_path.'js/check_menu_item_same_item.js"></script>');
}

# Buffer page output

ob_start();

?>
<ul>
<form method="post">
<table border=0 cellspacing=1 cellpadding=2>
<tbody class="submenu">
  <tr class="wardlisttitlerow">
    <td><FONT  color="#000099"><b></b></td>
    <td><FONT  color="#000099"><b><?php echo $LDItem; ?></b></td>
   <td><FONT  color="#000099"><b><?php echo $LDStatus; ?></b></td>
  </tr>

<?php
$i=1;
foreach($GCONFIG as $x => $v)
{
  echo '<tr>
	<td><img '.createComIcon($root_path,'post_discussion.gif','0').'></td>
	<td><FONT  color="#0000cc"><b>'.care2x_h(strtr($x,'_',' ')).'</b> </FONT></td>
	<td align="center"><input type="checkbox" name="value'.$i.'" value="1" ';
	if($v) echo 'checked';
	echo '><input type="hidden" name="index'.$i.'" value="'.care2x_h($x).'">
       </td>
	</tr>';

	$i++;
}
?>
</tbody>
</table>
<?php
if(!empty($not_trans_id)){
?>
<input type="hidden" name="sid" value="<?php echo care2x_h($sid); ?>">
<?php
}
?>
<input type="hidden" name="max_items" value="<?php echo ($i-1); ?>">
<input type="hidden" name="lang" value="<?php echo care2x_h($lang); ?>">
<input type="hidden" name="mode" value="save">
<?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save')); ?>

</form>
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
