<?php
/*------begin------ This protection code was suggested by Luki R. luki@karet.org ---- */
if (stristr($_SERVER['SCRIPT_NAME'],'inc_vars_resolve.php'))
die('<meta http-equiv="refresh" content="0; url=../">');
/*------end------*/
/**
 * importGlobalVariable solves the different global variable names
 * in different versions of php
 * original idea by Chris Burkert
 */
function importGlobalVariable($variable)
{
	switch (strtolower($variable))
	{ case 'server' :
		if (isset($_SERVER))  { return $_SERVER; }
		else
		{ return $GLOBALS['$_SERVER']; }
		break;
		/*      case 'session' :
		 if (isset($_SESSION)) { return $_SESSION; }
		 else
		 { return $GLOBALS['HTTP_SESSION_VARS']; }
		 break;*/
	case 'post' :
		if (isset($_POST))    { return $_POST; }
		else
		{ return $GLOBALS['HTTP_POST_VARS']; }
		break;
	case 'get' :
		if (isset($_GET))     { return $_GET; }
		else
		{ return $GLOBALS['HTTP_GET_VARS']; }
		break;
	case 'cookie' :
		if (isset($_COOKIE))     { return $_COOKIE; }
		else
		{ return $GLOBALS['HTTP_COOKIE_VARS']; }
		break;
	default:return null;
	break;
	}
}


/**
 * Hardened 2026-12-22: this legacy globalizer must not undo the
 * Stage 2 denylist in inc_environment_global.php. Only two callers
 * remain (nursing occupancy pie chart, barcode image); both need
 * plain display parameters only.
 */
function care2x_vars_resolve_denied($name)
{
	if(function_exists('care2x_request_var_denied')) {
		return care2x_request_var_denied($name);
	}
	static $exact=null;
	if($exact===null) {
		$exact=array_flip(array(
			'allowedarea','screenall','local_user','root_path','top_dir',
			'fileforward','dbtype','dblink_ok','GLOBAL_CONFIG','cfg',
			'lang_tables','TP_obj','template_theme','template_path',
			'permissions','passtag','thisfile','append','GLOBALCONFIG',
			'USERCONFIG','config_exists','main_domain','httprotocol',
			'timezone','ErrorLevel','TIME_OUT_INACTIVE','TIME_OUT_TIME',
			'checkintern','sid','lang','date_format',
			'_GET','_POST','_COOKIE','_SERVER','_ENV','_FILES','_SESSION',
			'_REQUEST','GLOBALS'
		));
	}
	if(isset($exact[$name])) return true;
	if($name==='keyword'||$name==='keytype'||$name==='keywords') return false;
	foreach(array('db','key','sess_','care2x_','LD','ck_') as $prefix) {
		if(strpos($name,$prefix)===0) return true;
	}
	return false;
}

/**
 * This routine will check whether the register_globals of php is on or off.
 * If it is off, all GET,POST, and COOKIE variables will be explicitely 'globalized' here
 * Note: this uses the $ variable which will not work in php3
 */
$reg_glob_ini=ini_get('register_globals');

if(empty($reg_glob_ini)||(!$reg_glob_ini)) {

	/* Process GET vars */

	//if(sizeof($_GET))
	if(sizeof($global_vars=importGlobalVariable('get'))) {
		//foreach( as =>)
		foreach($global_vars as $x=>$v) {
			if(!care2x_vars_resolve_denied($x)) ${$x}=$v;
		}
		reset($global_vars);
	}

	/* Process POST vars */

	//if(sizeof($_POST))
	if(sizeof($global_vars=importGlobalVariable('post'))) {
		//foreach( as =>)
		foreach($global_vars as $x=>$v) {
			if(!care2x_vars_resolve_denied($x)) ${$x}=$v;
		}
		//reset($_POST);
		reset($global_vars);
	}

	/* Process COOKIE vars */

	//if(sizeof($_COOKIE))
	if(sizeof($global_vars=importGlobalVariable('cookie'))) {
		//foreach( as =>)
		foreach($global_vars as $x=>$v) {
			if(!care2x_vars_resolve_denied($x)) ${$x}=$v;
		}
		//reset($_COOKIE);
		reset($global_vars);
	}

	/* Get cookie vars equivalent */
	$_COOKIE=importGlobalVariable('cookie');

	/* SERVER vars are no longer extracted into globals (Stage 2). */

	/* Get server vars equivalent */
	$CARE_SERVER_VARS=importGlobalVariable('server');

	/* Process SESSION vars */
	/*  if(sizeof($global_vars=&importGlobalVariable('session')))
	 {
	 //foreach( as =>)
	 foreach($global_vars as $x=>$v)
	 {
		${$x}=$v;
		}
		//reset($_SERVER);
		reset($global_vars);
		}

		*/


	//$_SESSION=&importGlobalVariable('session');

}


?>