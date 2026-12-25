<?php
/*------begin------ This protection code was suggested by Luki R. luki@karet.org ---- */
if (isset($_SERVER['SCRIPT_NAME']) && stristr($_SERVER['SCRIPT_NAME'],'inc_auth_hardening.php'))
	die('<meta http-equiv="refresh" content="0; url=../">');
/*------end------*/
/**
 * Central helpers for authentication hardening: password hashing with
 * legacy-hash compatibility, hardened cookie options, and the
 * server-side session authentication marker.
 *
 * Loaded by inc_environment_global.php; other entry points that need
 * these helpers before that include may require this file directly.
 */

if(!function_exists('care2x_is_https')){
	# True when the current request arrived over TLS (directly or via a
	# TLS-terminating proxy that sets X-Forwarded-Proto).
	function care2x_is_https(){
		if(!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS'])!=='off') return true;
		if(!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string)$_SERVER['HTTP_X_FORWARDED_PROTO'])==='https') return true;
		return isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT']===443;
	}
}

if(!function_exists('care2x_cookie_options')){
	# Options array for setcookie(): HttpOnly + SameSite=Lax always,
	# Secure added when the request is over HTTPS. SameSite=Lax keeps
	# normal same-site navigation, frames and form posts working.
	function care2x_cookie_options($expires=0,$path='/'){
		return array(
			'expires'=>(int)$expires,
			'path'=>$path,
			'secure'=>care2x_is_https(),
			'httponly'=>true,
			'samesite'=>'Lax',
		);
	}
}

if(!function_exists('care2x_set_cookie')){
	function care2x_set_cookie($name,$value,$expires=0,$path='/'){
		return setcookie($name,$value,care2x_cookie_options($expires,$path));
	}
}

if(!function_exists('care2x_password_hash')){
	# Hash a new/changed password for storage. PASSWORD_DEFAULT is
	# bcrypt (60 chars) on PHP 8.3; care_users.password is varchar(255).
	function care2x_password_hash($plain){
		return password_hash((string)$plain,PASSWORD_DEFAULT);
	}
}

if(!function_exists('care2x_password_is_legacy')){
	# Legacy stored values are unsalted MD5: exactly 32 hex chars.
	function care2x_password_is_legacy($stored){
		return is_string($stored) && preg_match('/^[a-f0-9]{32}$/i',$stored)===1;
	}
}

if(!function_exists('care2x_password_verify')){
	# Verify a submitted password against a stored value in either the
	# current password_hash() format or the legacy MD5 format.
	function care2x_password_verify($plain,$stored){
		if(!is_string($stored) || $stored==='') return false;
		if(care2x_password_is_legacy($stored)){
			return hash_equals(strtolower($stored),md5((string)$plain));
		}
		return password_verify((string)$plain,$stored);
	}
}

if(!function_exists('care2x_password_needs_upgrade')){
	function care2x_password_needs_upgrade($stored){
		if(care2x_password_is_legacy($stored)) return true;
		return is_string($stored) && $stored!=='' && password_needs_rehash($stored,PASSWORD_DEFAULT);
	}
}

if(!function_exists('care2x_password_upgrade_if_needed')){
	# After a successful verification, transparently replace a legacy
	# (or outdated) stored hash with a current password_hash() value.
	# Best effort: a failed UPDATE must not break the login that just
	# succeeded, so errors are logged, not raised.
	function care2x_password_upgrade_if_needed($db,$login_id,$plain,$stored){
		if(!care2x_password_needs_upgrade($stored)) return false;
		if(!is_object($db) || (string)$login_id==='') return false;
		$new_hash=care2x_password_hash($plain);
		if($new_hash===false) return false;
		$ok=$db->Execute(
			'UPDATE care_users SET password=? WHERE login_id=?',
			array($new_hash,(string)$login_id)
		);
		if(!$ok){
			error_log('care2x: password hash upgrade failed for login_id '.(string)$login_id);
			return false;
		}
		return true;
	}
}

if(!function_exists('care2x_session_authenticated')){
	# True when this server-side session completed a password login.
	# Optionally also require that it belongs to the given login id.
	# This replaces re-authenticating module pages with a password
	# kept in the session: only the login id and this marker are kept.
	function care2x_session_authenticated($login_id=null){
		if(empty($_SESSION['sess_login_authenticated'])) return false;
		if(empty($_SESSION['sess_login_userid'])) return false;
		if($login_id!==null && (string)$login_id!==(string)$_SESSION['sess_login_userid']) return false;
		return true;
	}
}

if(!function_exists('care2x_login_throttle_delay')){
	# Progressive delay (seconds, capped) based on how many failed
	# attempts for this login id + IP were logged recently. Delay-only:
	# a correct password is never refused, so staff cannot be locked
	# out, but guessing slows to a crawl. $logs is an AccessLog.
	function care2x_login_throttle_delay($logs,$login_id,$ip){
		if(!is_object($logs) || !method_exists($logs,'recentFailureCount')) return 0;
		$failures=$logs->recentFailureCount($login_id,$ip,15);
		if($failures<3) return 0;
		$delay=$failures-2;
		if($delay>5) $delay=5;
		return $delay;
	}
}

# Server-side session authorization helpers (Stage 3): exact-token
# permission checks, session auth state, and the require_login /
# require_area guards for entry points.
require_once(__DIR__.'/inc_session_auth.php');
?>
