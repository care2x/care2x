<?php
/*------begin------ This protection code was suggested by Luki R. luki@karet.org --- */
if (stristr($_SERVER['SCRIPT_NAME'],'inc_passcheck_internchk.php')) 
	die('<meta http-equiv="refresh" content="0; url=../">');
/*------end------*/
/*
 * Direct access: a user who already proved their password in this
 * server-side session (main login, or a module pass page - see
 * inc_passcheck.php) goes straight through the pass page; the
 * passcheck still verifies lockflag and exact-token area
 * permission against the database and refreshes the session
 * permission cache. A logged-out user, or one whose area does
 * not allow this module, gets the password prompt instead.
 *
 * The old test also required a 'ck_login_logged<sid>' cookie.
 * That cookie is only a flag anyone can set, and its name embeds
 * the sid, so it silently stopped matching whenever the sid in
 * the URL/frames differed from the session id (login regenerates
 * the id) - every module then asked for login again. The
 * server-side session marker is the real credential; trust it.
 */
if(isset($root_path)) require_once($root_path.'include/core/inc_auth_hardening.php');
if((!isset($nointern)||!$nointern)
	&& function_exists('care2x_session_authenticated')
	&& care2x_session_authenticated())
{
	$userid=($_SESSION['sess_login_userid'] ?? '');
	$checkintern=1;
	$lognote='Direct access '.($lognote ?? '');
	$pass='check';
}
?>
