<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
$LDRoleOptions = $LDRoleOptions ?? '';
$itemname = $itemname ?? '';
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2002,2003,2004,2005 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/
$lang_tables[] = 'access.php';
define('LANG_FILE','edp.php');
$local_user='ck_edv_user';

require_once($root_path.'include/core/inc_front_chain_lang.php');
require($root_path.'include/core/inc_accessplan_areas_functions.php');

$breakfile='edv-system-admi-welcome.php'.URL_APPEND;
$returnfile='edv_user_role_list.php'.URL_APPEND;
//$_SESSION['sess_file_return']='edv.php';

$finalcommand=$finalcommand ?? '';
$itemname=(int)$itemname;
if($finalcommand!=='') care2x_require_post_for_modes('save',array('save')); // Stage 5: POST-only write (confirm form is method=post)
require_once($root_path.'include/care_api_classes/class_access.php');
$role =  new Access();
$role->loadRole($itemname);

if($role->roleExists($itemname)){
	if ($finalcommand=='delete') {
		# Do not orphan users still assigned to this role.
		$inuse=$db->Execute("SELECT COUNT(*) AS c FROM care_users WHERE user_role=?",array($itemname));
		$inuse_row=$inuse ? $inuse->FetchRow() : null;
		if($inuse_row && (int)$inuse_row['c']>0) {
			echo '<p>'.$LDDbNoDelete.'<p>';
		} elseif($role->roleDelete($itemname)) {
            header("Location: edv_user_role_list.php?sid=$sid&lang=$lang&remark=itemdelete");
			exit;
		} else {
			echo '<p>'.$LDDbNoDelete.'<p>';
		}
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

# Title in toolbar
 $smarty->assign('sToolbarTitle',"$LDEDP::$LDAccessRight::$LDDelete");

 # hide return button
 $smarty->assign('pbBack',$returnfile);

# href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('edp.php','access','delete')");

 # href for close button
 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('sWindowTitle',"$LDEDP::$LDAccessRight::$LDDelete");

 # Buffer page output

 ob_start();
?>

<p>

<center>
<table width=50% border=1 cellpadding="20">
<tr>
<td bgcolor="#ffffdd"><font face=verdana,arial size=2>
<p>
<?php echo $LDSureDelete ?><p>

<table border="0" cellpadding="5" cellspacing="1">
<tr>
<td align=right><font face=verdana,arial size=2 color=#000080><?php echo $LDRole ?>:
</td><td><font face=verdana,arial size=2 color=#800000>
<?php
echo care2x_h($role->role['role_name'] ?? '');
?>
</td>
</tr>
<tr>
<td align=right><font face=verdana,arial size=2 color=#000080><?php echo $LDRoleOptions ?>:</td>
<td><font face=verdana,arial size=2 color=#800000>
<?php
$area=explode(' ',(string)($role->role['permission'] ?? ''));
for($n=0;$n<sizeof($area);$n++) {
	if(isset($area_opt[$area[$n]])) echo $area_opt[$area[$n]].'<br>';
}
?>
</td>
</tr>
</table>
<br>
<FORM action="edv_user_role_delete.php" method="post">
<INPUT type="hidden" name="itemname" value="<?php echo (int)$itemname ?>">
<input type="hidden" name="finalcommand" value="delete">
<input type="hidden" name="sid" value="<?php echo care2x_h($sid);?>">
<input type="hidden" name="lang" value="<?php echo care2x_h($lang);?>">
<INPUT type="submit" name="versand" value="<?php echo $LDYesDelete ?>"></font></FORM>
<p>
<a href="<?php echo $returnfile ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel'),'',array('title'=>($LDCancel ?? ''))); ?></a>

</center>

</td>
</tr>
</table>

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
