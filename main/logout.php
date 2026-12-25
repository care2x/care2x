<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
define('LANG_FILE','stdpass.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');

# Logout (Stage 3): destroy the server-side session outright and
# expire the session and login cookies, then go to the login page.
# The confirm form posts logout=1; a bare hit without it also lands
# on the login page instead of the old dead-end warning.
$care2x_lang=(isset($lang) && preg_match('/^[a-z]{2}$/',$lang)) ? $lang : 'en';

if(isset($logout) && $logout){
	# Expire the per-module second-level user cookies (compat).
	require($root_path.'include/core/inc_2level_reset.php');
	foreach(array('ck_login_logged','ck_login_reset','ck_sid',
		'ck_2level_sid') as $care2x_cookie){
		care2x_set_cookie($care2x_cookie.$sid,'',time()-3600,'/');
	}
	# Destroy the session and expire its cookie.
	$_SESSION=array();
	if(session_status()===PHP_SESSION_ACTIVE){
		$care2x_params=session_get_cookie_params();
		setcookie(session_name(),'',array(
			'expires'=>time()-3600,
			'path'=>isset($care2x_params['path']) ? $care2x_params['path'] : '/',
			'secure'=>care2x_is_https(),
			'httponly'=>true,
			'samesite'=>'Lax',
		));
		session_destroy();
	}
	header('Location: login.php?lang='.$care2x_lang.'&is_logged_out=1');
	exit;
}

header('Location: login.php?lang='.$care2x_lang);
exit;
?>
