<?php
/*------begin------ This protection code was suggested by Luki R. luki@karet.org ---- */
if (isset($_SERVER['SCRIPT_NAME']) && stristr($_SERVER['SCRIPT_NAME'],'inc_session_auth.php'))
	die('<meta http-equiv="refresh" content="0; url=../">');
/*------end------*/
/**
 * Server-side session authorization (security Stage 3).
 *
 * The authenticated server-side session is the only credential that
 * grants access: a marker plus login id written only after a password
 * login (main/login.php, or a typed password on a module pass page),
 * together with the user's permission tokens cached at that moment.
 * Chain cookies (ck_sid..., ck_2level_sid..., <local_user>...) may
 * still be minted by login/pass pages for display and navigation
 * compatibility, but nothing in this file - or in the chain include -
 * grants or denies access based on them.
 *
 * Loaded by inc_auth_hardening.php; entry points may also require
 * this file directly. Guard placement and the full contract are in
 * stage3-helper-api.md (security-fixes notes).
 */

if(!function_exists('care2x_set_cookie')){
	require_once(__DIR__.'/inc_auth_hardening.php');
}
require_once(__DIR__.'/inc_serial_json.php'); # Stage 6: JSON instead of serialize()

if(!function_exists('care2x_permission_tokens')){
	# Split a care_users.permission value into exact tokens. The
	# stored format is whitespace-separated area codes such as
	# "_a_1_admissionwrite _a_2_admissionread", "System_Admin" or
	# "_a_0_all" (see global_conf/areas.php and the role editor,
	# which builds the string from checkbox values joined by spaces).
	function care2x_permission_tokens($permission){
		if(is_array($permission)){
			$tokens=array();
			foreach($permission as $token){
				if(is_string($token) && $token!=='') $tokens[]=$token;
			}
			return $tokens;
		}
		if(!is_string($permission) || trim($permission)==='') return array();
		$parts=preg_split('/\s+/',trim($permission));
		return $parts===false ? array() : $parts;
	}
}

if(!function_exists('care2x_permission_allows')){
	# Exact-token area decision. Replaces the old validarea() regex
	# scan, in which the allowed-area entries (plain tokens such as
	# "_a_1_admissionwrite" from global_conf/areas_allow.php) were
	# handed to preg_match() as patterns: "_" became the delimiter
	# and the rest an invalid modifier, so the scan never matched
	# and only the System_Admin / _a_0_all substring branches ever
	# passed. Exact matching restores the intended per-area access
	# for legitimate users while making crafted strings stricter:
	# a token only counts when it appears verbatim, so
	# "xSystem_Admin" or "_a_1_laballx" grant nothing.
	#
	# Semantics preserved from validarea():
	#  - System_Admin token passes every area.
	#  - 'no_allow_type_all' in the allowed list blocks the
	#    _a_0_all shortcut (the 'edp' area: System_Admin only).
	#  - Otherwise the _a_0_all token passes when $permit_type_all.
	#  - Otherwise any allowed token present verbatim passes.
	#    (This includes an explicit '_a_0_all' or 'System_Admin'
	#    entry in the allowed list matching that exact token.)
	function care2x_permission_allows($permission,$allowedarea,$permit_type_all=1){
		$tokens=care2x_permission_tokens($permission);
		if(!is_array($allowedarea)) $allowedarea=array($allowedarea);
		if(in_array('System_Admin',$tokens,true)) return true;
		if(in_array('no_allow_type_all',$allowedarea,true)) return false;
		if($permit_type_all && in_array('_a_0_all',$tokens,true)) return true;
		foreach($allowedarea as $area){
			if(is_string($area) && $area!=='' && in_array($area,$tokens,true)) return true;
		}
		return false;
	}
}

if(!function_exists('care2x_session_permission_tokens')){
	function care2x_session_permission_tokens(){
		if(isset($_SESSION['sess_permission_tokens']) && is_array($_SESSION['sess_permission_tokens'])){
			return $_SESSION['sess_permission_tokens'];
		}
		if(isset($_SESSION['sess_permission'])){
			return care2x_permission_tokens($_SESSION['sess_permission']);
		}
		return array();
	}
}

if(!function_exists('care2x_establish_session_auth')){
	# Write the authenticated state into the session. Core only:
	# called after a password has been verified (main/login.php and
	# inc_passcheck.php typed-password path). $user_row is a
	# care_users row (name, login_id, permission, dept_nr). The
	# password itself is never stored.
	function care2x_establish_session_auth($user_row){
		$login_id=isset($user_row['login_id']) ? (string)$user_row['login_id'] : '';
		$name=isset($user_row['name']) ? (string)$user_row['name'] : '';
		$permission=isset($user_row['permission']) ? (string)$user_row['permission'] : '';
		$dept=array();
		if(isset($user_row['dept_nr'])){
			if(is_array($user_row['dept_nr'])){
				$dept=$user_row['dept_nr'];
			}elseif(is_string($user_row['dept_nr']) && $user_row['dept_nr']!==''){
				$unserialized=care2x_serial_decode($user_row['dept_nr']); # dual-read, allowed_classes=false for legacy
				if(is_array($unserialized)) $dept=$unserialized;
			}
		}
		$_SESSION['sess_login_userid']=$login_id;
		$_SESSION['sess_login_username']=$name;
		$_SESSION['sess_user_name']=$name;
		$_SESSION['sess_login_authenticated']=1;
		unset($_SESSION['sess_login_pw']);
		$_SESSION['sess_permission']=$permission;
		$_SESSION['sess_permission_tokens']=care2x_permission_tokens($permission);
		$_SESSION['sess_permission_time']=time();
		$_SESSION['sess_dept_nr']=$dept;
		if(!empty($dept)) $_SESSION['department_nr']=$dept;
		$_SESSION['sess_auth_time']=time();
		$_SESSION['sess_last_activity']=time();
	}
}

if(!function_exists('care2x_clear_session_auth')){
	# Remove every authentication key from the session (logout,
	# timeout, locked/deleted user discovered on refresh). Other
	# session data (language, patient context) is left to the
	# caller; logout destroys the whole session itself.
	function care2x_clear_session_auth(){
		foreach(array('sess_login_userid','sess_login_username',
			'sess_login_authenticated','sess_login_pw','sess_user_name',
			'sess_permission','sess_permission_tokens',
			'sess_permission_time','sess_dept_nr','department_nr',
			'sess_auth_time','sess_last_activity') as $key){
			unset($_SESSION[$key]);
		}
	}
}

if(!function_exists('care2x_auth_bootstrap_session')){
	# Start the session when an entry point reaches a guard without
	# inc_environment_global.php. Mirrors that include's cookie
	# settings. Preferred placement is still after the environment
	# include (which restarts any pre-existing session); see the
	# helper API notes.
	function care2x_auth_bootstrap_session(){
		if(session_status()===PHP_SESSION_ACTIVE) return;
		ini_set('session.save_handler','files');
		ini_set('session.name','sid');
		ini_set('session.cookie_httponly','1');
		ini_set('session.cookie_samesite','Lax');
		ini_set('session.cookie_secure',
			(function_exists('care2x_is_https') && care2x_is_https()) ? '1' : '0');
		ini_set('session.use_only_cookies','1');
		ini_set('session.gc_maxlifetime',10800);
		session_start();
	}
}

if(!function_exists('care2x_refresh_session_permission')){
	# Re-read the session user's permission/dept/lock state from the
	# database and refresh the session cache. The chain gate itself
	# never queries (it runs on every page; the marker is enough
	# there). Pass pages always query. require_area() queries only
	# when the cache is missing or older than 300 seconds, so a
	# permission change or lock takes effect within five minutes on
	# guarded endpoints and immediately at the next pass page.
	# Returns false when there is no authenticated session or the
	# user no longer exists / is locked (auth keys are cleared).
	function care2x_refresh_session_permission($root_path,$force=false){
		global $db;
		if(!function_exists('care2x_session_authenticated')
			|| !care2x_session_authenticated()) return false;
		if(!$force && isset($_SESSION['sess_permission_time'])
			&& (time()-(int)$_SESSION['sess_permission_time'])<300
			&& isset($_SESSION['sess_permission_tokens'])){
			return true;
		}
		if(!isset($db) || !is_object($db)){
			if($root_path) include_once($root_path.'include/core/inc_db_makelink.php');
		}
		if(!isset($db) || !is_object($db)) return false;
		$result=$db->Execute(
			'SELECT name, login_id, permission, dept_nr, lockflag FROM care_users WHERE login_id=?',
			array((string)$_SESSION['sess_login_userid'])
		);
		if(!$result) return false;
		$row=$result->FetchRow();
		if(!$row || !empty($row['lockflag'])){
			care2x_clear_session_auth();
			return false;
		}
		$auth_time=isset($_SESSION['sess_auth_time']) ? $_SESSION['sess_auth_time'] : time();
		care2x_establish_session_auth($row);
		$_SESSION['sess_auth_time']=$auth_time;
		return true;
	}
}

if(!function_exists('care2x_auth_deny')){
	# End the request for an unauthenticated ($forbidden=false) or
	# area-denied ($forbidden=true) guard. Never a dead end: HTML
	# pages go to the login page (or get a 403 with a login link
	# when already logged in as the wrong user); image/ajax modes
	# get a bare status instead of login HTML.
	function care2x_auth_deny($root_path,$options,$forbidden){
		$mode=isset($options['mode']) ? $options['mode'] : 'redirect';
		if($mode==='403'){
			header('HTTP/1.1 403 Forbidden');
			header('Content-Type: text/plain; charset=utf-8');
			echo 'Forbidden';
			exit;
		}
		if($mode==='json'){
			header('HTTP/1.1 '.($forbidden ? '403 Forbidden' : '401 Unauthorized'));
			header('Content-Type: application/json; charset=utf-8');
			echo json_encode(array('error'=>$forbidden ? 'forbidden' : 'unauthenticated'));
			exit;
		}
		$lang='en';
		if(isset($options['lang']) && is_string($options['lang'])) $lang=$options['lang'];
		elseif(isset($GLOBALS['lang']) && is_string($GLOBALS['lang'])) $lang=$GLOBALS['lang'];
		if(!preg_match('/^[a-z]{2}$/',$lang)
			|| ($root_path && !is_dir($root_path.'language/'.$lang))){
			$lang='en';
		}
		$sid=session_id();
		$login_url=$root_path.'main/login.php?sid='.$sid.'&lang='.$lang;
		if(!$forbidden){
			header('Location: '.$login_url);
			exit;
		}
		header('HTTP/1.1 403 Forbidden');
		header('Content-Type: text/html; charset=utf-8');
		echo '<!DOCTYPE html><html><head><title>Forbidden</title></head><body>'
			.'<p>You do not have access to this area.</p>'
			.'<p><a href="'.htmlspecialchars($login_url,ENT_QUOTES,'UTF-8')
			.'">Log in</a></p></body></html>';
		exit;
	}
}

if(!function_exists('care2x_is_local_redirect')){
	# True only for a local relative redirect target such as
	# "aufnahme_start.php?sid=...&lang=en" or "../main/login.php".
	# Rejects absolute URLs, protocol-relative "//host/...",
	# backslashes, whitespace/control characters and scheme-like
	# "javascript:..." values. Used to validate the code-assigned
	# $fileforward on pass pages before redirecting to it.
	function care2x_is_local_redirect($url){
		if(!is_string($url) || $url==='') return false;
		if(preg_match('/[\x00-\x20\x7f\\\\]/',$url)) return false;
		if($url[0]==='/' || $url[0]==='#') return false;
		if(preg_match('/^[a-z][a-z0-9+.-]*:/i',$url)) return false;
		return true;
	}
}

if(!function_exists('care2x_require_login')){
	# Guard: any authenticated session may proceed. See the helper
	# API notes for placement and deny modes.
	function care2x_require_login($root_path,$options=array()){
		care2x_auth_bootstrap_session();
		if(function_exists('care2x_session_authenticated')
			&& care2x_session_authenticated()){
			$_SESSION['sess_last_activity']=time();
			return true;
		}
		care2x_auth_deny($root_path,$options,false);
		return false;
	}
}

if(!function_exists('care2x_require_area')){
	# Guard: authenticated session plus exact-token area permission.
	# $area is an $allow_area key ('admit'), an array of tokens, or
	# a single token ('System_Admin').
	function care2x_require_area($root_path,$area,$options=array()){
		care2x_auth_bootstrap_session();
		if(!function_exists('care2x_session_authenticated')
			|| !care2x_session_authenticated()){
			care2x_auth_deny($root_path,$options,false);
			return false;
		}
		$allowedarea=$area;
		if(is_string($area)){
			global $allow_area;
			if(!isset($allow_area) || !is_array($allow_area)){
				if($root_path) include_once($root_path.'global_conf/areas_allow.php');
			}
			if(isset($allow_area) && is_array($allow_area)
				&& isset($allow_area[$area]) && is_array($allow_area[$area])){
				$allowedarea=$allow_area[$area];
			}else{
				$allowedarea=array($area);
			}
		}
		# Refresh (exists/not-locked/permission) when the cache is
		# missing or stale; a fresh cache costs no query.
		if(!care2x_refresh_session_permission($root_path)){
			care2x_auth_deny($root_path,$options,false);
			return false;
		}
		$permit_type_all=isset($options['permit_type_all'])
			? $options['permit_type_all'] : 1;
		if(care2x_permission_allows(
			care2x_session_permission_tokens(),$allowedarea,$permit_type_all)){
			$_SESSION['sess_last_activity']=time();
			return true;
		}
		care2x_auth_deny($root_path,$options,true);
		return false;
	}
}
?>
