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
require_once($root_path.'include/care_api_classes/class_core.php');
$core = new Core;

$breakfile='edv-system-admi-welcome.php'.URL_APPEND;
if(isset($from) && $from=='add') $returnfile='edv_system_format_menu_item_add.php'.URL_APPEND.'&from=set';
  else $returnfile=$breakfile;
$thisfile=basename(__FILE__);
$editfile='edv_system_format_menu_item_add.php'.URL_REDIRECT_APPEND.'&mode=edit&from=set&item_no=';
/**
* Load the db routine
*/

care2x_require_post_for_modes($mode ?? '',array('save')); // Stage 5: POST-only save (form is method=post; CSRF enforced centrally)
if(isset($mode)&&($mode=='save')){
	# Form fields are named by menu nr, which is not necessarily 1..count.
	# Read them from $_POST explicitly; hide_by is preserved (the old
	# save wiped it to '' on every submit).
	$menu_nrs=array();
	if($res=$db->Execute("SELECT nr FROM care_menu_main")){
		while($r=$res->FetchRow()) $menu_nrs[]=(int)$r['nr'];
	}
	foreach($menu_nrs as $i){
		$sort_val=isset($_POST['sort_nr_'.$i]) ? (int)$_POST['sort_nr_'.$i] : 0;
		$vis_val=!empty($_POST['hide_it_'.$i]) ? 1 : 0;
		$core->sql="UPDATE care_menu_main SET sort_nr=?,is_visible=? WHERE nr=?";
		$core->Transact($core->sql,array($sort_val,$vis_val,$i));
	}

	header('location:'.$thisfile.URL_REDIRECT_APPEND.'&mode=0');
	exit;
}
/*
if($result=$db->Execute("SELECT nr,sort_nr,name,LD_var AS \"LD_var\",status,url,hide_by,is_visible FROM care_menu_main  ORDER BY sort_nr")){
	$row=$result->RecordCount();
}
*/
$result=$db->Execute("SELECT *, LD_var AS \"LD_var\"  FROM care_menu_main   ORDER BY sort_nr");
$row=$result ? $result->RecordCount() : 0;

# Start Smarty templating here
 /**
 * LOAD Smarty
 */
 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('system_admin');

# Title in toolbar
 $smarty->assign('sToolbarTitle',$LDMainMenu);

# href for return button
 $smarty->assign('pbBack',$returnfile);

 # href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('system_menumain.php')");

 # href for close button
 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('sWindowTitle',$LDMainMenu);

 if(!empty($row)) {
 	$smarty->append('JavaScript','<script language="javascript" src="'.$root_path.'js/check_menu_item_same_item.js"></script>');
}

# Buffer page output

ob_start();

?>

<form method="post">
<table border=0 cellspacing=1 cellpadding=2>

  <tr class="wardlisttitlerow">
    <td><FONT  color="#000099"></td>
    <td><FONT  color="#000099"><b><?php echo $LDMenuItem; ?></b></td>
    <td><FONT  color="#000099"><b><?php echo $LDOrderNr; ?></b></td>
    <td><FONT  color="#000099"><b><?php echo $LDVisible; ?></b></td>
    <td><FONT  color="#000099"><b><?php echo $LDPath; ?></b></td>
    <td><FONT  color="#000099"><b><?php echo $LDStatus; ?></b></td>
    <td><FONT  color="#000099"><b><?php echo $LDHideBy; ?></b></td>
  </tr>

<?php
$i=1;
while($result && ($menu_item=$result->FetchRow()))
{

  echo '<tr class="submenu">
	<td><img '.createComIcon($root_path,'arrow_blueW.gif','0').'></td>
	<td><FONT  color="#0000cc"><b>';
	$ldvar=(string)($menu_item['LD_var'] ?? '');
	if(preg_match('/^LD[A-Za-z0-9_]*$/',$ldvar) && !empty(${$ldvar})) echo ${$ldvar};
		else echo care2x_h($menu_item['name'] ?? '');
	echo '</b> </FONT></td>
	<td><FONT  color="#0000cc"><input type="text" name="sort_nr_'.(int)$menu_item['nr'].'" size=2 maxlength=3 value="'.care2x_h($menu_item['sort_nr'] ?? '').'"></FONT></td>
	<td align="center"><FONT  color="#0000cc">	<input type="checkbox" name="hide_it_'.(int)$menu_item['nr'].'" value="1" ';
	if($menu_item['is_visible']) echo 'checked';
	echo '><br></FONT></td>
	<td>'.care2x_h($menu_item['url'] ?? '').'<br></td>
	<td class="wardlistrow1">'.care2x_h($menu_item['status'] ?? '').'<br></td>
	<td><FONT  color="#0000cc"><b>'.care2x_h($menu_item['hide_by'] ?? '').'</b> </FONT></td>
	</tr>';
	$i++;
}
?>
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
