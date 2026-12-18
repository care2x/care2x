<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
require_once($root_path.'include/core/access_log.php');
$logs = new AccessLog();
/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2002,2003,2004,2005 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/
//$db->debug = true;
define('LANG_FILE','stdpass.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');
// reset all 2nd level lock cookies
require($root_path.'include/core/inc_2level_reset.php');

$fileforward='login-pc-config.php'.URL_REDIRECT_APPEND;
$thisfile='login.php';
$breakfile='startframe.php'.URL_APPEND;

if(!isset($pass)) $pass='';
if(!isset($keyword)) $keyword='';
if(!isset($userid)) $userid='';

if(!isset($_SESSION['sess_login_userid'])) $_SESSION['sess_login_userid'] = "";
if(!isset($_SESSION['sess_login_username'])) $_SESSION['sess_login_username'] = "";
if(!isset($_SESSION['sess_login_authenticated'])) $_SESSION['sess_login_authenticated'] = "";

if ((($pass=='check')&&($keyword!=''))&&($userid!=''))
{
	# Progressive delay after repeated failures for this login id + IP
	# (delay only, never a lockout; see inc_auth_hardening.php)
	$throttle_delay=care2x_login_throttle_delay($logs,$userid,($_SERVER['REMOTE_ADDR'] ?? ($REMOTE_ADDR ?? '')));
	if($throttle_delay>0) sleep($throttle_delay);

	include_once($root_path.'include/care_api_classes/class_access.php');
	$user = new  Access($userid,$keyword);

	if($user->isKnown() && $user->hasValidPassword())
	{
		if($user->isNotLocked())
		{
			# Establish the server-side session auth state (Stage
			# 3): marker, login id, name, permission tokens, dept
			# and auth/activity timestamps. The password itself is
			# never kept in the session. Permission/dept are read
			# fresh with a bound parameter; the Access object does
			# not load dept_nr. (department_nr is set from the
			# stored dept list when the user has one - the ward
			# filtering the old PermittedDepartment() call intended.)
			$care2x_user_row=array(
				'name'=>$user->Name(),
				'login_id'=>$user->LoginName(),
				'permission'=>$user->PermissionAreas(),
				'dept_nr'=>'',
			);
			if(isset($db) && is_object($db)){
				$care2x_res=$db->Execute(
					'SELECT name, login_id, permission, dept_nr FROM care_users WHERE login_id=?',
					array($user->LoginName()));
				if($care2x_res && ($care2x_row=$care2x_res->FetchRow())){
					$care2x_user_row=$care2x_row;
				}
			}
			care2x_establish_session_auth($care2x_user_row);

			# Fresh session id now that the user is authenticated.
			# The sid also rides in URLs and in cookie names, so
			# issue the cookies below under the new sid and send
			# the redirect with the new sid to keep them in step.
			if(session_status()===PHP_SESSION_ACTIVE){
				session_regenerate_id(true);
				$sid=session_id();
			}
			# Rotate the CSRF token now that the user is authenticated.
			if(function_exists('care2x_csrf_rotate')) care2x_csrf_rotate();
			# Stage 6: the HCEMD5 ck_sid<sid> chain cookie is no
			# longer minted; nothing decoded it and the session
			# above is the credential. Set the login flag (menu
			# display only), and keep the sid-named language
			# cookie in step with the regenerated id.
			care2x_set_cookie('ck_login_logged'.$sid,'true',0,'/');
			if(isset($lang) && $lang) care2x_set_cookie('ck_lang'.$sid,$lang,0,'/');

			$logs->writeline(date('Y-m-d').'/'.date('H:i'),$REMOTE_ADDR,'Main Login: OK',$user->LoginName(),$user->Name(),'','','',1);

			header('Location: login-pc-config.php?sid='.$sid.'&lang='.$lang);
			exit;

		}else { $passtag=3;}
	}else {$passtag=1;}
}

$errbuf='Log in';
$minimal=1;
require($root_path.'include/core/inc_passcheck_head.php');
?>

<?php echo setCharSet(); ?>

<BODY onLoad="<?php if(isset($is_logged_out) && $is_logged_out) echo "window.parent.STARTPAGE.location.href='indexframe.php?sid=$sid&lang=$lang';"; ?>document.passwindow.userid.focus();" bgcolor=<?php echo $cfg['body_bgcolor']; ?>
<?php if (!$cfg['dhtml']){ echo ' link='.$cfg['idx_txtcolor'].' alink='.$cfg['body_alink'].' vlink='.$cfg['idx_txtcolor']; } ?>>
&nbsp;
<p>
<?php
if(isset($is_logged_out) && $is_logged_out) {
	echo '<div align="center"><FONT  FACE="Arial" SIZE=+4 ><b>'.$LDLoggedOut.'</b></FONT><p><font size=4>'.$LDNewLogin.':</font></p></div>';
}
?>
<p>
<table width=100% border=0 cellpadding="0" cellspacing="0">
<tr>
<td colspan=3><img <?php echo createLDImgSrc($root_path,'login-b.gif') ?>></td>
</tr>

<?php require($root_path.'include/core/inc_passcheck_mask.php') ?>

<p><!--
<img src="../img/small_help.gif" > <a href="<?php echo $root_path; ?>main/ucons.php<?php echo URL_APPEND; ?>">Was ist login?</a><br>
<img src="../img/small_help.gif" > <a href="<?php echo $root_path; ?>main/ucons.php<?php echo URL_APPEND; ?>">Wieso soll ich mich einloggen?</a><br>
<img src="../img/small_help.gif" > <a href="<?php echo $root_path; ?>main/ucons.php<?php echo URL_APPEND; ?>">Was bewirkt das einloggen?</a><br>
 -->
<p>
<?php
require($root_path.'include/core/inc_load_copyrite.php');
?>
</FONT>
</BODY>
</HTML>
