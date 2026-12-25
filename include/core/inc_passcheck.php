<?php
/*------begin------ This protection code was suggested by Luki R. luki@karet.org ---- */
if (stristr($_SERVER['SCRIPT_NAME'],'inc_passcheck.php'))
die('<meta http-equiv="refresh" content="0; url=../">');
/*------end------*/

require_once($root_path.'include/core/access_log.php');
require_once($root_path.'include/core/inc_auth_hardening.php');
$logs = new AccessLog();
/**
 * CARE 2002 Integrated Hospital Information System
 * GNU General Public License
 * Copyright 2002 Elpidio Latorilla
 * elpidio@care2x.org,
 *
 * See the file "copy_notice.txt" for the licence notice
 */


# Exact-token area check (Stage 3). The allowed-area entries are
# plain tokens from global_conf/areas_allow.php (e.g.
# '_a_1_admissionwrite'); the old code handed them to preg_match()
# as patterns, where the leading '_' became the delimiter and the
# rest an invalid modifier, so the scan never matched and only the
# System_Admin / _a_0_all substring branches ever passed.
# care2x_permission_allows() matches tokens verbatim against the
# whitespace-separated permission string: legitimate per-area
# access works as intended, crafted substrings grant nothing.
# Signature and 1/0 return are unchanged for existing callers.
if(!function_exists('validarea')){
function validarea($zeile2, $permit_type_all = 1){
	global $allowedarea;
	if(!isset($allowedarea)) $allowedarea=array();
	return care2x_permission_allows($zeile2,$allowedarea,$permit_type_all) ? 1 : 0;
}
}


/*if(!isset($db) || !$db || !$dblink_ok) include_once($root_path.'include/core/inc_db_makelink.php');

if($dblink_ok)
{*/
if(!isset($userid)) $userid = ($_SESSION['sess_login_userid'] ?? '') ?? '';
if(!isset($keyword)) $keyword = '';
if(!isset($lognote)) $lognote = '';
if(!isset($thisfile)) $thisfile = basename($_SERVER['SCRIPT_NAME'] ?? '');
if(!isset($fileforward)) $fileforward = '';
$sql='SELECT name, login_id, password, permission, dept_nr, lockflag FROM care_users WHERE login_id=?';

if($ergebnis=$db->Execute($sql,array((string)$userid)))
{
	$zeile=$ergebnis->FetchRow();

	# Direct access from an already authenticated session: the
	# server-side marker plus matching login id replace the password
	# that used to be kept in the session. A checkintern flag coming
	# from the request alone is not enough; the marker is only set
	# after a successful password login (main/login.php).
	$session_auth=false;
	if(isset($checkintern) && $checkintern)
	{
		$session_auth=care2x_session_authenticated($userid);
		# An idle/absolute-expired session must not walk straight
		# through a pass page: fall back to the password prompt
		# (typed password re-authenticates and restarts the timers).
		if($session_auth && function_exists('care2x_session_expired')
			&& care2x_session_expired()){
			care2x_clear_session_auth();
			$session_auth=false;
		}
		if(!$session_auth) $checkintern=false;
	}else{
		$checkintern=false;
	}

	# Progressive delay after repeated failed password attempts for
	# this login id + IP (typed passwords only, never for session
	# direct access; delay only, never a lockout)
	if(!$session_auth && $keyword!==''){
		$throttle_delay=care2x_login_throttle_delay($logs,$userid,($_SERVER['REMOTE_ADDR'] ?? ''));
		if($throttle_delay>0) sleep($throttle_delay);
	}

	if ($zeile && ($session_auth || care2x_password_verify($keyword,$zeile['password'] ?? ''))&&($zeile['login_id']==$userid))
	{
		if(!$session_auth){
			# Transparently upgrade a legacy stored hash
			care2x_password_upgrade_if_needed($db,$zeile['login_id'],$keyword,$zeile['password'] ?? '');
		}
		if (!($zeile['lockflag']))
		{
			# $screenall skips the area check for pages that only
			# re-verify the user's own password (password change).
			# It is honoured only when set in code: the Stage 2
			# denylist strips it from every request source, and the
			# environment default is ''. The one setter in the tree
			# is modules/myintranet/my-passw-change.php ($screenall=1).
			if ((isset($screenall) && $screenall) || validarea($zeile['permission']))
			{
				if(empty($zeile['name'])) $zeile['name']=' ';

				$success = !empty($passtag) ? 0 : 1;
				$logs->writeline(date('Y-m-d').'/'.date('H:i'),$_SERVER['REMOTE_ADDR'],$lognote,$userid,$zeile['name'],'',$thisfile,$fileforward,$success);

				# Refresh the server-side session auth state from the
				# row just verified against the database: permission
				# tokens, dept and activity time are cached in the
				# session (the chain gate and require_area() read
				# them). A typed password proves the same identity as
				# the main login, so it establishes the marker too -
				# without this, logging in at one module pass page
				# left every other module asking for login again.
				$care2x_auth_time=isset($_SESSION['sess_auth_time'])
					? $_SESSION['sess_auth_time'] : null;
				care2x_establish_session_auth($zeile);
				if($session_auth && $care2x_auth_time!==null){
					$_SESSION['sess_auth_time']=$care2x_auth_time;
				}
				if(!$session_auth && session_status()===PHP_SESSION_ACTIVE){
					# Fresh session id now that the user is authenticated
					# (same as main/login.php). URL sids are ignored in
					# favour of the cookie, so the stale sid inside
					# $fileforward is harmless; compat cookies below
					# are minted under the new sid.
					session_regenerate_id(true);
					$sid=session_id();
				}

				# Rotate the CSRF token on typed-password authentication.
				if(function_exists('care2x_csrf_rotate')) care2x_csrf_rotate();
				# Compat cookies: the per-module user cookie and the
				# login/language flags below are still minted for menu
				# display and the pages that read them, but they grant
				# or deny nothing (Stage 3). Stage 6 removed the
				# HCEMD5 ck_sid/ck_2level_sid chain cookies entirely:
				# nothing decoded them.
				if(!empty($userck)){
					care2x_set_cookie($userck.$sid,$zeile['name'],0,'/');
				}
				care2x_set_cookie('ck_login_logged'.$sid,'true',0,'/');
				if(isset($lang) && $lang){
					# Language cookie is named by sid; keep it in
					# step when the id was regenerated above.
					care2x_set_cookie('ck_lang'.$sid,$lang,0,'/');
				}

				if(!empty($fileforward)){
					# $fileforward is code-assigned (the Stage 2
					# denylist strips it from requests); still,
					# only ever redirect to a local relative path.
					$care2x_forward=strtr($fileforward,' ','+');
					if(care2x_is_local_redirect($care2x_forward)){
						$care2x_forward.=(strpos($care2x_forward,'?')===false?'?':'&')
							.'checkintern='.($checkintern ? 1 : 0);
						header('Location: '.$care2x_forward);
						exit;
					}
					# Invalid forward target: fall through and let the
					# calling page render instead of redirecting away.
				}
				# No forward target: caller included us as an auth check only,
				# so fall through and let the calling page render.
			}else {$passtag=2;};
		}else{
			$passtag=3;
			# Locked after login: the session marker must not keep
			# granting access on other pages.
			if($session_auth) care2x_clear_session_auth();
		}
	}else{
		$passtag=1;
		# Session claimed a user the database no longer knows.
		if($session_auth && !$zeile) care2x_clear_session_auth();
	}
}
else {$passtag=1;};
/*}
 else  print "$LDDbNoLink<br>";*/
?>
