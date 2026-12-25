<?php
require ('../../roots.php') ;
$root_path='../../';
require_once ($root_path . 'include/core/inc_auth_hardening.php') ;
require ($root_path . 'include/core/inc_environment_global.php') ;
require_once ($root_path . 'include/core/inc_serial_json.php') ; # Stage 6: JSON instead of serialize()
$itemname = $itemname ?? '';
error_reporting($ErrorLevel);
/**
 * CARE2X Integrated Hospital Information System Deployment 2.2 - 2006-07-10
 * GNU General Public License
 * Copyright 2002,2003,2004,2005,2006 Elpidio Latorilla
 * elpidio@care2x.org,
 *
 * See the file "copy_notice.txt" for the licence notice
 */
$lang_tables [] = 'access.php' ;
define ( 'LANG_FILE', 'edp.php' ) ;
$local_user = 'ck_edv_user' ;
require_once ($root_path . 'include/core/inc_front_chain_lang.php') ;
///$db->debug=true;
/**
 * The following require loads the access areas that can be assigned for
 * user permissions.
 */
require_once ($root_path . 'include/core/inc_accessplan_areas_functions.php') ;

$remark = $remark ?? '';
$breakfile = 'edv-system-admi-welcome.php' . URL_APPEND ;
$returnfile = basename((string)($_SESSION [ 'sess_file_return' ] ?? 'edv-system-admi-welcome.php')) . URL_APPEND ;
$_SESSION [ 'sess_file_return' ] = basename ( __FILE__ ) ;

//gjergji : load the department list
require_once ($root_path . 'include/care_api_classes/class_department.php') ;
$dept_obj = new Department ( ) ;
$deptarray = $dept_obj->getAllActiveSort ( 'name_formal' ) ;

//gjergji : load the access roles
require_once($root_path.'include/care_api_classes/class_access.php');
$role_obj =  new Access();
$roles = $role_obj->loadAllRoles();

$edit = 0 ;
$error = 0 ;

if (! isset ( $mode ))
$mode = '' ;
if (! isset ( $errorname ))
$errorname = '' ;
if (! isset ( $erroruser ))
$erroruser = '' ;
if (! isset ( $username ))
$username = '' ;
if (! isset ( $userid ))
$userid = '' ;
if (! isset ( $errorpass ))
$errorpass = '' ;
if (! isset ( $pass ))
$pass = '' ;
if (! isset ( $errorbereich ))
$errorbereich = '' ;
if (! isset ( $dept_nr ))
$dept_nr = array() ;
$personell_nr = (int)($personell_nr ?? 0);
foreach(array('username','userid','pass') as $f) if(!is_scalar($$f)) $$f='';
$selected_role = (int)($_POST['selected_role'] ?? $selected_role ?? 0);
care2x_require_post_for_modes($mode ?? '',array('save','update')); // Stage 5: POST-only writes (form is method=post)

if ($mode != '') {
	if ($mode != 'edit' && $mode != 'update' && $mode != 'data_saved') {
		/* Trim white spaces off */
		$username = trim ( $username ) ;
		$userid = trim ( $userid ) ;
		$pass = trim ( $pass ) ;

		if ($username == '') {
			$errorname = 1 ;
			$error = 1 ;
		}
		if ($userid == '') {
			$erroruser = 1 ;
			$error = 1 ;
		}
		if ($pass == '') {
			$errorpass = 1 ;
			$error = 1 ;
		}
	}

	if (($mode == 'save' && ! $error) || ($mode == 'update' && ! $erroruser)) {

		/* Role must exist; permission is derived server-side from
		   the role row, never taken from the posted form (the old
		   select posted permission + a JS-synced hidden role id
		   defaulting to 1, so a user could be saved with a
		   nonexistent role and vanish from the list: audit #7).
		   With no roles defined, saving is blocked. */
		$permission = '';
		if (is_array($roles)) {
			foreach ($roles as $r) {
				if ((int)$r['id'] === $selected_role) { $permission = (string)$r['permission']; break; }
			}
		}
		/* Departments: always store an array, JSON-encoded (audit #2, Stage 6) */
		$dept_list = array();
		if (isset($_POST['dept_nr']) && is_array($_POST['dept_nr'])) {
			foreach ($_POST['dept_nr'] as $d) $dept_list[] = (int)$d;
		}
		$modify_id = (string)($_SESSION['sess_user_name'] ?? $_SESSION['sess_login_userid'] ?? '');

		if ($selected_role > 0 && $permission !== '') {
			if ($mode == 'save') {
				if ($role_obj->UserExists($userid)) {
					$mode = 'error_double';
					$sql = null;
				} else {
					$sql = "INSERT INTO care_users
						(name,login_id,password,permission,staff_nr,s_date,s_time,dept_nr,user_role,status,modify_id,create_id,create_time)
						VALUES (?,?,?,?,?,?,?, ?,?,'normal','',?,NOW())";
					$params = array($username,$userid,care2x_password_hash($pass),$permission,
						$personell_nr,date('Y-m-d'),date('H:i:s'),care2x_serial_encode($dept_list),$selected_role,$modify_id);
				}
			} else {
				if (!$role_obj->UserExists($userid)) {
					$edit = 1;
					$mode = 'error_double';
					$sql = null;
				} else {
					$sql = "UPDATE care_users SET permission=?, dept_nr=?, user_role=?, modify_id=? WHERE login_id=?";
					$params = array($permission,care2x_serial_encode($dept_list),$selected_role,$modify_id,$userid);
				}
			}

			if ($sql !== null) {
				$db->BeginTrans();
				$ok = $db->Execute($sql,$params);
				if ($ok && $db->CommitTrans()) {
					header('Location:edv_user_access_edit.php' . URL_REDIRECT_APPEND . '&userid=' . rawurlencode($userid) . '&mode=data_saved');
					exit();
				} else {
					$db->RollbackTrans();
					if ($mode != 'save') $edit = 1;
					$mode = 'error_double';
				}
			}
		} else {
			if ($mode != 'save') $edit = 1;
			$mode = 'error_noareas';
		}
	}

	if ($mode == 'edit' || $mode == 'data_saved' || $edit) {
		$sql = "SELECT name, login_id, permission, dept_nr,user_role FROM care_users WHERE login_id=?" ;
		if ($ergebnis = $db->Execute ( $sql, array($userid) )) {
			if ($ergebnis->RecordCount ()) {
				$user = $ergebnis->FetchRow () ;
				$edit = 1 ;
			}
		}
	}
}

# Start Smarty templating here
/**
 * LOAD Smarty
 */
# Note: it is advisable to load this after the inc_front_chain_lang.php so
# that the smarty script can use the user configured template theme


require_once ($root_path . 'gui/smarty_template/smarty_care.class.php') ;
$smarty = new smarty_care ( 'system_admin' ) ;
require_once($root_path.'include/core/inc_default_smarty_values.php');

# Title in toolbar
$smarty->assign ( 'sToolbarTitle', $LDManageAccess ) ;
$smarty->assign('sTitleImage','<img '.createComIcon($root_path,'padlock.gif','0').'>');
# href for return button
$smarty->assign ( 'pbBack', $returnfile ) ;

# href for help button
$smarty->assign ( 'pbHelp', "javascript:gethelp('edp.php','access','$mode')" ) ;

# href for close button
$smarty->assign ( 'breakfile', $breakfile ) ;

# Window bar title
$smarty->assign ( 'sWindowTitle', $LDManageAccess ) ;

# Buffer page output


ob_start () ;
?>
<ul>

<?php
if (($mode != '' || $error) && $mode != 'edit') {

	?>
	<table border=0>
		<tr>
			<td><img
			<?php
			echo createMascot ( $root_path, 'mascot1_r.gif', '0', 'bottom' ) ?>
				align="absmiddle"></td>
			<td class="warnprompt"><?php
			if ($error)
			echo $LDInputError ;
			elseif ($mode == 'data_saved')
			echo $LDUserInfoSaved ;
			elseif ($mode == 'error_save')
			echo $LDUserInfoNoSave ;
			elseif ($mode == 'error_noareas')
			echo $LDNoAreas ;
			elseif ($mode == 'error_double')
			echo $LDUserDouble ;
			?></td>
		</tr>
	</table>
	<?php
}
?>
	<FONT class="prompt"> <?php

	if (($mode == "") and ($remark != 'fromlist')) {
		$gtime = date ( 'H.i' ) ;
		if ($gtime < '9.00')
		echo $LDGoodMorning ;
		if (($gtime > '9.00') and ($gtime < '18.00'))
		echo $LDGoodDay ;
		if ($gtime > '18.00')
		echo $LDGoodEvening ;
		echo ' ' . care2x_h($_SESSION['sess_user_name'] ?? $_SESSION['sess_login_userid'] ?? '') ;
	}
	?> </FONT>
	<p>


	<FORM action="edv_user_access_list.php" name="all"><input type="hidden"
		name="sid" value="<?php echo care2x_h($sid) ; ?>"> <input type="hidden"
		name="lang" value="<?php echo care2x_h($lang) ; ?>"> <input type="submit"
		name=message value="<?php echo $LDListActual ?>"></FORM>
	<p>


	<form method="post" action="edv_user_access_edit.php" name="user"><?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save')); ?>

		<?php
		if ($mode == 'data_saved' || $edit) {
			echo '<input type="button" value="' . $LDEnterNewUser . '" onClick="javascript:window.location.href=\'edv_user_access_edit.php' . URL_REDIRECT_APPEND . '&remark=fromlist\'">' ;
		}
		?> <input type="button" value="<?php
echo $LDFindEmployee ;
?>"
		onClick="javascript:window.location.href='edv_user_search_employee.php<?php
		echo URL_REDIRECT_APPEND ;
		?>&remark=fromlist'">

	<table border=0 bgcolor="#000000" cellpadding=0 cellspacing=0>
		<tr>
			<td>

			<table border="0" cellpadding="5" cellspacing="1">

				<tr bgcolor="#dddddd">
					<td colspan="3"><?php
					echo $LDNewAccess ?>:</td>
				</tr>

				<tr bgcolor="#dddddd">
					<td><input type=hidden name=route value=validroute> <?php
					if ($errorname) {
						echo "<font color=red > <b>$LDName</b>" ;
					} else {
						echo $LDName ;
					}
					?> <?php

					if ($edit) {
						echo '<input type="hidden" name="username" value="' . care2x_h($user [ 'name' ] ?? '') . '">' . '<b>' . care2x_h($user [ 'name' ] ?? '') . '</b>' ;
					} elseif (isset ( $is_employee ) && $is_employee) {
						?> <input name="username" type="hidden"
						<?php
						if ($username != "")
						echo ' value="' . care2x_h($username) . '"><br><b>' . care2x_h($username) . '</b>' ;
						else
						echo '>' ;
					} else {
						?>
						<input name="username" type="text" <?php if ($username != "")  echo ' value="' . care2x_h($username) . '"' ; ?>>
<?php
}
?>

<br>
</td>
<td>
<?php
if ($erroruser) {
	echo "<font color=red > <b>$LDUserId</b>" ;
} else {
	echo $LDUserId ;
}
?>

<?php
if ($edit)
	echo '<input type="hidden" name="userid" value="' . care2x_h($user [ 'login_id' ] ?? '') . '">' . '<b>' . care2x_h($user [ 'login_id' ] ?? '') . '</b>' ; else {
	?>
	<input type=text name="userid" <?php if ($userid != "") echo 'value="' . care2x_h($userid) . '"' ; 	?>>
	<?php
}
?>

<br>
</td>
<td>
<?php
if ($errorpass) {
	echo "<font color=red > <b>$LDPassword</b>" ;
} else {
	echo $LDPassword ;
}
?>

<?php
if ($edit)
	echo '<input type="hidden" name="pass" value="*">****' ; else {
	?>
	<input type="password" name="pass" value="">
	<?php
}
?>

<br>
</td>
</tr>
<tr bgcolor="#dddddd">
<td valign="top"><b> <?php echo $LDRole ?> : </b>
   	<select name="selected_role">
			<?php
			if (is_array($roles) && count($roles)) {
			foreach($roles as $i=>$v) {
				?>
			   	<option value="<?php echo (int)$v['id'] ?>"<?php
			   		if (isset($user['user_role']) && (int)$v['id'] === (int)$user['user_role']) echo ' selected' ?>>
			 	<?php echo care2x_h($v['role_name'] ?? ''); ?>
				</option>
			<?php
			}
			} else {
				echo '<option value="0">' . care2x_h($LDNoAreas ?? '') . '</option>';
			}
			?>
</select>
</td>
<td colspan="2"><b> <?php echo $LDDept ?> : </b><br>
<?php
$actualDept = array();
if (isset($user) && is_array($user)) {
	$actualDept = care2x_serial_decode((string)($user['dept_nr'] ?? ''),array());
	if (!is_array($actualDept)) $actualDept = array();
	$actualDept = array_map('intval',$actualDept);
}
if (is_array($deptarray)) {
foreach($deptarray as $i=>$dept){
	$subDepts = $dept_obj->getAllSubDepts($dept['nr']);
?>
   	<input type="checkbox" name="dept_nr[]" id="<?php echo (int)$dept['nr'] ?>" value="<?php echo (int)$dept['nr']?>" <?php if( in_array((int)$dept['nr'],$actualDept,true)) echo 'checked' ?>>
 <?php
		$ldvar=(string)($dept['LD_var'] ?? ''); if(preg_match('/^LD[A-Za-z0-9_]*$/',$ldvar)&&!empty(${$ldvar})) echo ${$ldvar} . '<br>';
				else echo care2x_h($dept['name_formal'] ?? '') . '<br>';
		if($subDepts) {
			foreach($subDepts as $j=>$sDept) {
    			?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<sup>L</sup>&nbsp;
    			<input type="checkbox" name="dept_nr[]" id="<?php echo (int)$sDept['nr'] ?>" value="<?php echo (int)$sDept['nr']?>" <?php if( in_array((int)$sDept['nr'],$actualDept,true)) echo 'checked' ?>>
        		<?php
        			$ldvar=(string)($sDept['LD_var'] ?? ''); if(preg_match('/^LD[A-Za-z0-9_]*$/',$ldvar)&&!empty(${$ldvar})) echo ${$ldvar} . '<br>';
        			else echo care2x_h($sDept['name_formal'] ?? '') . '<br>';
			}
		}
}
}
?>
</td>
</tr>
<tr bgcolor="#dddddd">
<td colspan=3>
<p>
<input type="hidden" name="personell_nr" value="<?php echo (int)$personell_nr ; ?>">
<input type="hidden" name="itemname" value="<?php echo care2x_h($itemname) ?>">
<input type="hidden" name="sid" value="<?php echo care2x_h($sid) ; ?>">
<input type="hidden" name="lang" value="<?php echo care2x_h($lang) ; ?>">


<input type="hidden" name="mode" value="<?php
if ($edit || $mode == 'data_saved' || $mode == 'edit')
	echo 'update' ; else
	echo 'save' ;
?>">
<?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save')); ?>
 <input type="reset"  value="<?php
echo $LDReset ?>">
</td>
</tr>
</table>

	</td>
  </tr>
</table>

</form>

<p>
<a href="<?php echo $breakfile ?>" ><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel'),'',array('title'=>($LDCancel ?? ''))); ?></a>

</ul>

<?php

$sTemp = ob_get_contents () ;
ob_end_clean () ;

# Assign page output to the mainframe template


$smarty->assign ( 'sMainFrameBlockData', $sTemp ) ;
/**
 * show Template
 */
$smarty->display ( 'common/mainframe.tpl' ) ;

?>