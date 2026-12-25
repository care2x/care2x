<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
require_once($root_path.'include/core/inc_serial_json.php'); # Stage 6: JSON instead of serialize()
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


///$db->debug=true;

require_once($root_path.'include/core/inc_front_chain_lang.php');
/**
* The following require loads the access areas that can be assigned for
* user permissions.
*/
require($root_path.'include/core/inc_accessplan_areas_functions.php');

$breakfile='edv-system-admi-welcome.php'.URL_APPEND;
//$returnfile=$_SESSION['sess_file_return'].URL_APPEND;
$returnfile='edv_user_access_edit.php'.URL_APPEND;
$_SESSION['sess_file_return']=basename(__FILE__);

/* Load the date formatter */
include_once($root_path.'include/core/inc_date_format_functions.php');

//$sql='SELECT * FROM care_users ORDER BY user_role';
# LEFT JOIN: a user whose role row is missing must still be
# listed (and reachable for edit/lock/delete), not vanish (#7).
$sql='SELECT care_users.*, care_user_roles.role_name AS role_name
FROM
  care_users
  LEFT JOIN care_user_roles ON (care_users.user_role = care_user_roles.id)
ORDER BY
  care_users.user_role,
  care_users.login_id';

$ergebnis=$db->Execute($sql);
$rows=$ergebnis ? $ergebnis->RecordCount() : 0;
require_once($root_path.'include/care_api_classes/class_access.php');
$role =  new Access();

require_once($root_path.'include/care_api_classes/class_department.php');
$dept=new Department;
$depts=$dept->getAllActive();

# Start Smarty templating here
 /**
 * LOAD Smarty
 */
 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('system_admin');
 $smarty = new smarty_care('common');
 require_once($root_path.'include/core/inc_default_smarty_values.php');
 # Title in toolbar
 $smarty->assign('sToolbarTitle',$LDListActual);
 $smarty->assign('sTitleImage','<img '.createComIcon($root_path,'padlock.gif','0').'>');
 # href for return button
 $smarty->assign('pbBack',$returnfile);

# href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('edp.php','access','list')");

 # href for close button
 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('sWindowTitle',$LDListActual);

 # Buffer page output

ob_start();
?>
<script type="text/javascript" src="../../js/scriptaculous/lib/prototype.js"></script>
<script type="text/javascript" src="../../js/scriptaculous/src/effects.js"></script>
<script type="text/javascript" src="../../js/scriptaculous/src/controls.js"></script>
<script type="text/javascript" src="../../js/scriptaculous/src/builder.js"></script>
<?php

if (isset($remark) and $remark=='itemdelete') echo '<img '.createMascot($root_path,'mascot1_r.gif','0','absmiddle').'><font class="warnprompt"> '.$LDAccessDeleted.'<br>'.$LDFfActualAccess.' </font><p>';

        echo '
				<table border=0 class="frame" cellpadding=0 cellspacing=0>
				<tr>
				<td>
				<table border="0" cellpadding="5" cellspacing="1">';
        echo '
					<tr class="submenu">';
		echo "
					<td colspan=8><font color=\"#800000\"><b>$LDActualAccess</b></font></td>";
        echo "
					</tr>";
        $sRow = '<tr class="wardlisttitlerow">';
		for($i=0;$i<sizeof($LDAccessIndex);$i++)
			$sRow .= "<td><b>".$LDAccessIndex[$i]."</b></td>";
		/* Load common icons */
		$img_padlock=createComIcon($root_path,'padlock.gif','0');
		$img_arrow=createComIcon($root_path,'arrow-gr.gif','0');
			$old_role = '';
			while ($ergebnis && ($zeile=$ergebnis->FetchRow())) {
				if(($zeile['user_role'] ?? '') != $old_role) {
				echo '</table> </div></td></tr>';
				echo '<tr class="wardlistrow2"><td colspan=8><span style="cursor:pointer;font-weight:bold;float: left;" onClick="new Effect.toggle(\'role_'.(int)($zeile['user_role'] ?? 0).'\', \'blind\' );" /><font face=verdana,arial size=2 color=maroon>-> '.care2x_h($zeile['role_name'] ?? '').'</font></span><br>';
				echo '<div id="role_'.(int)($zeile['user_role'] ?? 0).'" style="display:none;"><table>';
				}
				echo $sRow;
				if(!empty($zeile['exc'])) continue;
				 echo "
							<tr class=\"wardlistrow1\">\n";
				echo "
							<td>".care2x_h($zeile['name'] ?? '')."</td>\n
							<td>".care2x_h($zeile['login_id'] ?? '')."</td>\n
							<td>";

				//gjergji .. new dept management
				$userDept = care2x_serial_decode((string)($zeile['dept_nr'] ?? ''),array());
				if(!is_array($userDept)) $userDept = array();
				$userDept = array_map('intval',$userDept);
				$sTemp = '';
        		if($depts&&is_array($depts)) {
        			foreach($depts as $x=>$v) {
            			 if(in_array((int)$v['nr'],$userDept,true)) {
                			 $ldvar=(string)($v['LD_var'] ?? '');
                			 if(preg_match('/^LD[A-Za-z0-9_]*$/',$ldvar) && !empty(${$ldvar}))  { $sTemp = $sTemp . '<b>' . ${$ldvar} . '</b><br>'; }
                				 else  { $sTemp = $sTemp . '<b>' . care2x_h($v['name_formal'] ?? '') . '</b><br>'; }
            			 }
            	 	 }
        		}
        		//gjergji : end new dept management
				echo $sTemp . "</td>\n<td>\n";
				if (!empty($zeile['lockflag']))
					   echo '
					   		<img '.$img_padlock.'>'; else echo '<img '.$img_arrow.'>';
				echo "
							</td>\n <td>";

				/* Display the permitted areas */
				$area=explode(' ',(string)($zeile['permission'] ?? ''));
				for($n=0;$n<sizeof($area);$n++) if(isset($area_opt[$area[$n]])) echo $area_opt[$area[$n]].'<br>';

				echo '</td>
						<td> '.care2x_h(formatDate2Local($zeile['s_date'] ?? '',$date_format ?? 'Y-m-d')).' / '.care2x_h(convertTimeToLocal($zeile['s_time'] ?? '')).' </td>';

				echo '
						<td>'.care2x_h($zeile['create_id'] ?? '').'</td>';

	            echo "
							<td>
							<a href=\"edv_user_access_edit.php?sid=".care2x_h($sid)."&lang=".care2x_h(rawurlencode((string)$lang))."&mode=edit&userid=".care2x_h(rawurlencode((string)($zeile['login_id'] ?? '')))."\" title=\"$LDChange\"> $LDInitChange</a> \n
					<a href=\"edv_user_access_lock.php?sid=".care2x_h($sid)."&lang=".care2x_h(rawurlencode((string)$lang))."&itemname=".care2x_h(rawurlencode((string)($zeile['login_id'] ?? '')))."\" ";
					if (!empty($zeile['lockflag'])) echo "title=\"$LDUnlock\" > $LDInitUnlock"; else echo "title=\"$LDLock\"> $LDInitLock";
					echo "</a> \n
					<a href=\"edv_user_access_delete.php?sid=".care2x_h($sid)."&lang=".care2x_h(rawurlencode((string)$lang))."&itemname=".care2x_h(rawurlencode((string)($zeile['login_id'] ?? '')))."\" title=\"$LDDelete\">	$LDInitDelete</a> </td>";
echo "</tr>";
				if(($zeile['user_role'] ?? '') != $old_role) {
				$old_role = $zeile['user_role'] ?? '';
					//echo '</table> </div></td></tr>';
				}
			}
        echo "
					</table>
				</td>
			</tr>
		</table>";
?>

<p>

<FORM method="post" action="<?php if(isset($ck_edvzugang_src) and $ck_edvzugang_src=="listpass") echo "edv_user_access_list.php"; else echo "edv_user_access_edit.php"; ?>" >
	<input type=hidden name="sid" value="<?php echo care2x_h($sid); ?>">
	<input type=hidden name="lang" value="<?php echo care2x_h($lang); ?>">
	<input type=hidden name="remark" value="fromlist">
	<INPUT type="submit"  value=" <?php echo $LDOK ?> ">
</FORM>

<p>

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