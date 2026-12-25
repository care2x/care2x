<?php
/*------begin------ This protection code was suggested by Luki R. luki@karet.org ---- */
if (isset($_SERVER['SCRIPT_NAME']) && stristr($_SERVER['SCRIPT_NAME'],'inc_hxp_guard.php'))
	die('<meta http-equiv="refresh" content="0; url=../">');
/*------end------*/
/**
 * HXP XML-RPC endpoint guard (security Stage 6).
 *
 * modules/hxp/server.php, person.php and encounter.php expose
 * patient/encounter data (and writes) over XML-RPC. Their only
 * credential was a usr/pw pair inside each RPC call checked
 * against the _a_1_hxpserver area (inc_access.php), with no
 * session and a CSRF exemption: an unauthenticated-era machine
 * interface left reachable by default.
 *
 * Decision: disabled by default. A request may proceed only if
 * either
 *  - it carries an authenticated server-side session with the
 *    System_Admin permission (Stage 3 session auth; the normal
 *    CSRF token requirement then applies to POSTs as well), or
 *  - the operator has explicitly opted in by defining
 *        define('CARE2X_ENABLE_HXP', true);
 *    in include/core/inc_init_main.php, which re-enables the
 *    legacy machine-client behaviour: no session required, the
 *    per-call usr/pw + _a_1_hxpserver check in inc_access.php is
 *    the credential, and the endpoints are CSRF-exempt
 *    (inc_csrf.php checks the same flag).
 * Anything else gets a plain 403 before any RPC handling or
 * patient-data class is loaded.
 *
 * Include right after inc_environment_global.php (which loads
 * inc_init_main.php, so the opt-in constant is already defined).
 */
if(!(defined('CARE2X_ENABLE_HXP') && CARE2X_ENABLE_HXP===true)){
	care2x_require_area($root_path,'System_Admin',array('mode'=>'403'));
}
?>
