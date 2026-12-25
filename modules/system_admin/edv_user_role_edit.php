<?php
require ('./roots.php') ;
require ($root_path . 'include/core/inc_environment_global.php') ;
$id = $id ?? '';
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
require_once($root_path.'include/care_api_classes/class_core.php');
///$db->debug=true;
/**
 * The following require loads the access areas that can be assigned for
 * user permissions.
 */
require ($root_path . 'include/core/inc_accessplan_areas_functions.php') ;
require_once($root_path.'include/care_api_classes/class_access.php');
$role = new Access();

$breakfile = 'edv-system-admi-welcome.php' . URL_APPEND ;
$returnfile = basename((string)($_SESSION [ 'sess_file_return' ] ?? 'edv-system-admi-welcome.php')) . URL_APPEND ;
$_SESSION [ 'sess_file_return' ] = basename ( __FILE__ ) ;

$edit = 0 ;
$error = 0 ;

if (! isset ( $mode ))
	$mode = '' ;
if (! isset ( $role_name ))
	$role_name = '' ;
if (! isset ( $errorbereich ))
	$errorbereich = '' ;
$errorname = 0;
$erroruser = 0;
$id = (int)$id;
if(!is_scalar($role_name)) $role_name='';
care2x_require_post_for_modes($mode ?? '',array('save','update')); // Stage 5: POST-only writes (form is method=post)

if ($mode != '') {
	if ($mode != 'edit' && $mode != 'update' && $mode != 'data_saved') {
		/* Trim white spaces off */
		$role_name = trim ( $role_name ) ;

		if ($role_name == '') {
			$errorname = 1 ;
			$error = 1 ;
		}
	}

	if (($mode == 'save' && ! $error) || ($mode == 'update' && ! $erroruser)) {

		/* Permission areas: only known area codes from the
		   allowlist, posted as name=value pairs. Arbitrary
		   _a_* POST fields cannot inject permission strings. */
		$p_areas = '';
		foreach ((array)($area_opt ?? array()) as $x => $v) {
			if (isset($_POST[$x]) && $_POST[$x] === $x) $p_areas .= $x . ' ';
		}
		$modify_id = (string)($_SESSION['sess_user_name'] ?? $_SESSION['sess_login_userid'] ?? '');

		if ($p_areas != '') {
			if ($mode == 'save') {
				if ($role->roleExistsByName($role_name)) {
					$mode = 'error_double';
				} else {
					$db->BeginTrans();
					$ok = $db->Execute(
						"INSERT INTO care_user_roles (role_name,permission,history,modify_id,modify_time,create_id,create_time)
						 VALUES (?,?,?,?,NOW(),?,NOW())",
						array($role_name,$p_areas,
							'Created by '.$modify_id.' on '.date('Y-m-d H:i:s'),
							$modify_id,$modify_id));
					if ($ok && $db->CommitTrans()) {
						header('Location:edv_user_role_edit.php' . URL_REDIRECT_APPEND . '&id=' . (int)$db->Insert_ID() . '&mode=data_saved');
						exit();
					}
					$db->RollbackTrans();
					$mode = 'error_double';
				}
			} else {
				/* Update by id (audit #10): the old code built SQL
				   only if the role name resolved, else executed an
				   undefined statement. Both the role row and its
				   users are updated, and both results are checked. */
				if (!$role->roleExists($id)) {
					$edit = 1;
					$mode = 'error_double';
				} else {
					$db->BeginTrans();
					$ok = $db->Execute(
						"UPDATE care_user_roles SET permission=?, modify_id=?, modify_time=NOW() WHERE id=?",
						array($p_areas,$modify_id,$id));
					$okUsers = $ok ? $db->Execute(
						"UPDATE care_users SET permission=?, modify_id=? WHERE user_role=?",
						array($p_areas,$modify_id,$id)) : false;
					if ($ok && $okUsers && $db->CommitTrans()) {
						header('Location:edv_user_role_edit.php' . URL_REDIRECT_APPEND . '&id=' . $id . '&mode=data_saved');
						exit();
					}
					$db->RollbackTrans();
					$edit = 1;
					$mode = 'error_double';
				}
			}
		} else {
			if ($mode != 'save') $edit = 1;
			$mode = 'error_noareas';
		}
	}

	if ($mode == 'edit' || $mode == 'data_saved' || $edit) {
		$sql = "SELECT id, role_name, permission FROM care_user_roles WHERE id=?" ;
		if ($ergebnis = $db->Execute ( $sql, array($id) )) {
			if ($ergebnis->RecordCount ()) {
				$userRole = $ergebnis->FetchRow () ;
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
$smarty->assign ( 'sWindowTitle', $LDManageAccess   . " - "  . $LDRoles) ;

# Buffer page output


ob_start () ;
?>

<ul>

<?php
if (($mode != '' || $error) && $mode != 'edit') {

	?>
<table border=0>
	<tr>
		<td><img <?php echo createMascot ( $root_path, 'mascot1_r.gif', '0', 'bottom' ) ?> align="absmiddle"></td>
		<td class="warnprompt">
			<?php
			if ($error)
				echo $LDInputError ;
			elseif ($mode == 'data_saved')
				echo $LDRoleInfoSaved ;
			elseif ($mode == 'error_save')
				echo $LDRoleInfoNoSave ;
			elseif ($mode == 'error_noareas')
				echo $LDNoAreas ;
			elseif ($mode == 'error_double')
				echo $LDRoleDouble ;
			?>
		</td>
	</tr>
</table>
<?php
}
?>

<FONT class="prompt">

<?php
if (($mode == "") and (isset($remark) and $remark != 'fromlist')) {
	$gtime = date ( 'H.i' ) ;
	if ($gtime < '9.00')
		echo $LDGoodMorning ;
	if (($gtime > '9.00') and ($gtime < '18.00'))
		echo $LDGoodDay ;
	if ($gtime > '18.00')
		echo $LDGoodEvening ;
	echo ' ' . care2x_h($_SESSION['sess_user_name'] ?? $_SESSION['sess_login_userid'] ?? '') ;
}
?>

<p>
<FORM action="edv_user_role_list.php" name="all">
	<input type="hidden" name="sid" value="<?php echo care2x_h($sid) ;?>">
	<input type="hidden" name="lang" value="<?php echo care2x_h($lang) ; ?>">
	<input type="submit" name=message value="<?php echo $LDListActual ?>">
</form>
<p>
<form method="post" action="edv_user_role_edit.php" name="user">
	<?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save')); ?>

<?php
if ($mode == 'data_saved' || $edit) {
	echo '<input type="button" value="' . $LDEnterNewRole . '" onClick="javascript:window.location.href=\'edv_user_role_edit.php' . URL_REDIRECT_APPEND . '&remark=fromlist\'">' ;
}
?>
<input type="button" value="<?php echo $LDFindRole ; ?>" onClick="javascript:window.location.href='edv_user_role_search.php<?php echo URL_REDIRECT_APPEND; ?>&remark=fromlist'">
	<table border=0 bgcolor="#000000" cellpadding=0 cellspacing=0>
		<tr>
			<td>
			<table border="0" cellpadding="5" cellspacing="1">
				<tr bgcolor="#dddddd">
					<td colspan="3">
						<?php
						echo $LDNewRole ?>:
					</td>
				</tr>

				<tr bgcolor="#dddddd">
					<td><input type=hidden name=route value=validroute>
						<?php
						if (!empty($errorname)) {
							echo "<font color=red > <b>$LDRole</b> : " ;
						} else {
							echo $LDRole . " : " ;
						}
						if ($edit) {
							echo '<input type="hidden" name="role_name" value="' . care2x_h($userRole [ 'role_name' ] ?? '') . '">' . '<b>' . care2x_h($userRole [ 'role_name' ] ?? '') . '</b>' ;
						} elseif (isset ( $is_employee ) && $is_employee) {
							?>
							<input name="role_name" type="hidden"
								<?php
							if ($role_name != "")
								echo ' value="' . care2x_h($role_name) . '"><br><b>' . care2x_h($role_name) . '</b>' ; else
								echo '>' ;
						} else {
							?>
							<input name="role_name" type="text" <?php
							if ($role_name != "")
								echo ' value="' . care2x_h($role_name) . '"' ;
							?>>
						<?php
						}
						?>
						&nbsp;
						</td>
						<td>
						&nbsp;
						</td>
						<td>
						&nbsp;
						</td>
				</tr>
<tr bgcolor="#dddddd">
<td  colspan=3>
<?php
if ($errorbereich) {
	echo "<font color=red > <b>$LDAllowedArea</b> </font>" ;
} else {
	echo $LDAllowedArea ;
}
?>
</td>
</tr>


<tr bgcolor="#dddddd">
<td  colspan=3>
<table border=0 cellspacing=0 width=100%>

<!--  The list of the permissible areas are displayed here  -->

<?php

/* Loop through the elements of the access area tags */
$access_areas = (isset($area_opt) && is_array($area_opt)) ? $area_opt : array();
foreach($access_areas as $x => $v) {
	echo '<tr  bgcolor="white">' ;

	if (stristr ( 'title', $x )) { // If title print it out
		echo '
     <td  valign=top bgcolor="#81eff5" colspan=5><FONT SIZE=2  FACE="Arial">' . $v . '</td>' ;
	} else {
		// get the colum index
		$cindex = substr ( $x, 3, 1 ) ;
		// extract the actual index name
		switch ( $cindex) {
			case 0 :
				echo '
		                      <td  valign=top colspan=5><img  ' . createComIcon ( $root_path, 'redpfeil.gif', '0', 'absmiddle' ) . '>';
				if (substr($x, 0, 5) != 'title') {
					echo '<input type="checkbox" name="' . care2x_h($x) . '" value="' . care2x_h($x) . '" ' ;
					if ($edit && strstr ( (string)($userRole [ 'permission' ] ?? ''), $x ))
						echo 'checked ><FONT SIZE=2  FACE="Arial" color="#ff0000">	' ; else
						echo '>' ;
				}
				echo $v . '</td>' ;
			break ;
			case 1 :
				echo '
		                      <td><img src="p.gif" width=15></td><td  valign=top colspan=4><img src="tl2-blue.gif" border=0 width=20 height=21 align="absmiddle"><input type="checkbox" name="' . care2x_h($x) . '" value="' . care2x_h($x) . '" ' ;
				if ($edit && strstr ( (string)($userRole [ 'permission' ] ?? ''), $x ))
					echo 'checked ><FONT    SIZE=2  FACE="Arial" color="#ff0000">' ; else
					echo '>' ;
				echo $v . '</td>' ;
			break ;
			case 2 :
				echo '
		                      <td><img src="p.gif" width=15><td><img src="p.gif" width=15><td  valign=top colspan=3><img src="tl2-blue.gif" border=0 width=20 height=21 align="absmiddle"><input type="checkbox" name="' . care2x_h($x) . '" value="' . care2x_h($x) . '" ' ;
				if ($edit && strstr ( (string)($userRole [ 'permission' ] ?? ''), $x ))
					echo 'checked ><FONT    SIZE=2  FACE="Arial" color="#ff0000">' ; else
					echo '>' ;
				echo $v . '</td>' ;
			break ;
			case 3 :
				echo '
		                       <td><img src="p.gif" width=15><td><img src="p.gif" width=15><td><img src="p.gif" width=15><td  valign=top colspan=2><img src="tl2-blue.gif" border=0 width=20 height=21 align="absmiddle"><input type="checkbox" name="' . care2x_h($x) . '" value="' . care2x_h($x) . '" ' ;
				if ($edit && strstr ( (string)($userRole [ 'permission' ] ?? ''), $x ))
					echo 'checked ><FONT    SIZE=2  FACE="Arial" color="#ff0000">' ; else
					echo '>' ;
				echo $v . '</td>' ;
			break ;
			case 4 :
				echo '
		                       <td><img src="p.gif" width=15><td><img src="p.gif" width=15><td><img src="p.gif" width=15><td><img src="p.gif" width=15><td  valign=top colspan=1><img src="tl2-blue.gif" border=0 width=20 height=21 align="absmiddle"><input type="checkbox" name="' . care2x_h($x) . '" value="' . care2x_h($x) . '" ' ;
				if ($edit && strstr ( (string)($userRole [ 'permission' ] ?? ''), $x ))
					echo 'checked ><FONT    SIZE=2  FACE="Arial" color="#ff0000">' ; else
					echo '>' ;
				echo $v . '</td>' ;
			break ;
		}
	}

	echo '
  </tr>' ;
}

?>

</table>
</td>
</tr>

<tr bgcolor="#dddddd">
<td colspan=3>
<p>
<input type="hidden" name="id" value="<?php echo (int)$id ; ?>">
<input type="hidden" name="sid" value="<?php echo care2x_h($sid) ; ?>">
<input type="hidden" name="lang" value="<?php echo care2x_h($lang); ?>">
<input type="hidden" name="mode" value="<?php
	if ($edit || $mode == 'data_saved' || $mode == 'edit')
		echo 'update' ; else
		echo 'save' ;
?>">
<?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save')); ?>
<input type="reset"  value="<?php echo $LDReset ?>">
</td>
</tr>
</table>

	</td>
  </tr>
</table>

</form>

<p>
<a href="<?php
echo $breakfile ?>" ><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel'),'',array('title'=>($LDCancel ?? ''))); ?></a>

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
