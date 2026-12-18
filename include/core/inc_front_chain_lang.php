<?php
# To see how the script locking is implemented in this script see /development/dev_docs/script_locking.txt

#------begin------ This protection code was suggested by Luki R. luki@karet.org ----
if (stristr($_SERVER['SCRIPT_NAME'],'inc_front_chain_lang.php'))
die('<meta http-equiv="refresh" content="0; url=../">');
#------end-----

# Set  to TRUE if you want to disable the time-out feature,
# Once this value is taken from the database, this will be used as the last resort default value
$TIME_OUT_INACTIVE=TRUE;
# Set for  the time out value. The format is MinutesSeconds, e.g.  530 = 5 minutes, 20 seconds or e.g. 2000 = 20 minutes, 00 seconds
# Once the time-out value is taken from the database, this will be used as the last resort default value
$TIME_OUT_TIME=1500;

# Establish db connection
require_once($root_path.'include/core/inc_db_makelink.php');

# The function getLang gets the language code and stores it to the lang variable
# The ck_language variable is a cookie which holds the language code stored at the beginning of
# browser's session. After acquiring the language code, the existence of the language table is
# checked. If language table does not exist, function returns 0.
#
# param chk_file =  filename of the language table
# return = 1 if language table exists

function getLang($chk_file) {
   global $lang, $root_path, $sid;

   if(!isset($lang)||empty($lang))   {
	  $ck_lang_buffer='ck_lang'.$sid;
      if(!isset($_COOKIE[$ck_lang_buffer])||empty($_COOKIE[$ck_lang_buffer])) include($root_path.'chklang.php');
         else $lang=($_COOKIE[$ck_lang_buffer] ?? '');
   }

   if(file_exists($root_path.'language/'.$lang.'/lang_'.$lang.'_'.$chk_file)) return 1;
      else return 0;
}

# Load charset function
require_once($root_path.'include/core/inc_charset_fx.php'); // charset functions

# Server-side session gate (security Stage 3). This include keeps
# its filename and language duties; what changed is the gate. The
# old script-chaining detector compared the sid in the URL against
# encrypted chain cookies (ck_sid..., ck_2level_sid..., and a
# per-module <local_user> cookie). Those cookies are not consulted
# here at all, and since Stage 6 the encrypted ck_sid/ck_2level_sid
# cookies are not minted anywhere either (nothing decoded them).
# The remaining login/user/language cookies are display/navigation
# compatibility only and neither grant nor deny access. Access is decided by the authenticated
# server-side session (marker + login id, written only after a
# password login) plus, on pass pages and guarded endpoints, the
# exact-token permission check in inc_session_auth.php.
#
# Which pages are gated here:
#  - NO_CHAIN pages: unchanged this stage. They are the public
#    home/menu/help frames and image/popup fragments; auditing
#    them one by one is a separate, deferred list.
#  - Pre-auth pages: main/login.php, main/logout.php,
#    main/logout_confirm.php and the module pass pages
#    (*-pass.php / *_pass.php, plus my-passw-change.php) are not
#    gated here. They must render for a logged-out user: the pass
#    page either forwards a logged-in, area-permitted user
#    straight through or shows the password prompt (inc_passcheck
#    decides, against the database).
#  - Every other chained page requires an authenticated session,
#    whether or not it defines NO_2LEVEL_CHK. That constant used
#    to mean "chain cookie only", and 155 non-pass inside pages
#    carry it (nursing station, cafeteria, calendar, duty plans,
#    ...); exempting them would have left direct URLs to those
#    pages open to anyone. A logged-in user notices nothing; a
#    logged-out direct hit is redirected to the login page with
#    the language preserved, never to a dead-end warning.

require_once($root_path.'include/core/inc_auth_hardening.php');

$care2x_chain_script=isset($_SERVER['SCRIPT_NAME'])
	? basename($_SERVER['SCRIPT_NAME']) : '';
$care2x_chain_no_chain=(defined('NO_CHAIN') && NO_CHAIN==1);
$care2x_chain_pre_auth=in_array($care2x_chain_script,
		array('login.php','logout.php','logout_confirm.php',
			'my-passw-change.php'),true)
	|| preg_match('/(^|[-_])pass\.php$/',$care2x_chain_script);

if(!$care2x_chain_no_chain && !$care2x_chain_pre_auth){
	if(!care2x_session_authenticated()){
		$care2x_chain_options=array();
		if(isset($_SERVER['HTTP_X_REQUESTED_WITH'])
			&& strtolower($_SERVER['HTTP_X_REQUESTED_WITH'])==='xmlhttprequest'){
			$care2x_chain_options['mode']='403';
		}
		care2x_auth_deny($root_path,$care2x_chain_options,false);
	}

	# Idle timeout, based on the session's last activity. The
	# configuration semantics are preserved exactly as the chain
	# code had them: $TIME_OUT_INACTIVE defaults to TRUE above
	# (timeout disabled) and the database value only ever replaces
	# it when truthy, so with the seeded timeout_inactive='0' the
	# timeout has in fact never fired. Changing that default
	# would suddenly expire every install's sessions after
	# $TIME_OUT_TIME, so it stays a deliberate, separate decision;
	# the mechanism below is correct once enabled.
	if($care2x_chain_script!=='edv_system_timeout.php'){
		include_once($root_path.'include/care_api_classes/class_globalconfig.php');
		if(!isset($GLOBAL_CONFIG) || !is_array($GLOBAL_CONFIG)) $GLOBAL_CONFIG=array();
		$gc_obj=new GlobalConfig($GLOBAL_CONFIG);
		$gc_obj->getConfig('timeout_%');
		if(!empty($GLOBAL_CONFIG['timeout_inactive']))
			$TIME_OUT_INACTIVE=$GLOBAL_CONFIG['timeout_inactive'];
		if(!empty($GLOBAL_CONFIG['timeout_time'])
			&& (int)$GLOBAL_CONFIG['timeout_time'])
			$TIME_OUT_TIME=(int)$GLOBAL_CONFIG['timeout_time'];

		if(!$TIME_OUT_INACTIVE){
			# $TIME_OUT_TIME is HHMMSS when saved by the timeout
			# admin page (e.g. 001500) and MMSS as the file default
			# (1500 = 15 minutes). Normalize to seconds.
			$care2x_timeout_seconds=$TIME_OUT_TIME>=10000
				? (int)($TIME_OUT_TIME/10000)*3600
					+ (int)(($TIME_OUT_TIME%10000)/100)*60
					+ ($TIME_OUT_TIME%100)
				: (int)($TIME_OUT_TIME/100)*60 + ($TIME_OUT_TIME%100);
			$care2x_last_activity=isset($_SESSION['sess_last_activity'])
				? (int)$_SESSION['sess_last_activity'] : 0;
			if($care2x_last_activity>0 && $care2x_timeout_seconds>0
				&& (time()-$care2x_last_activity)>=$care2x_timeout_seconds){
				care2x_clear_session_auth();
				include($root_path.'include/core/inc_session_timeout_warning.php');
				exit;
			}
		}
	}
	$_SESSION['sess_last_activity']=time();
	$_SESSION['sess_tos']=date('His');
}
unset($care2x_chain_script,$care2x_chain_no_chain,$care2x_chain_pre_auth,
	$care2x_chain_options,$care2x_timeout_seconds,$care2x_last_activity);

# The constant LANG_FILE contains the file name of the language table without the lang_xx_ component.
# This constant  must be set by the script that calls this file.
# If the calling script does not need a language table, the constant LANG_FILE must be set to empty string ''

if(defined('LANG_FILE')&&LANG_FILE!='') {
    if(getLang(LANG_FILE)) include($root_path.'language/'.$lang.'/lang_'.$lang.'_'.LANG_FILE);
	    elseif(file_exists($root_path.'language/'.LANG_DEFAULT.'/lang_'.LANG_DEFAULT.'_'.LANG_FILE)) include ($root_path.'language/'.LANG_DEFAULT.'/lang_'.LANG_DEFAULT.'_'.LANG_FILE);
}

# Load additional language tables
if(isset($lang_tables)&&is_array($lang_tables)&&sizeof($lang_tables)) include_once('inc_load_lang_tables.php');

#  Load additional environment files
require_once('inc_config_color.php'); # load user configurations
require_once('inc_img_fx.php'); # image functions

# Resolve the template theme
if(isset($cfg['template_theme'])&&!empty($cfg['template_theme'])) $template_theme=$cfg['template_theme'];
	else $template_theme = 'default';

# Load template class by default
if(!defined('NO_TEMPLATE')||!NO_TEMPLATE){
	require_once($root_path.'include/care_api_classes/class_template.php'); // template class
	# Template object
	$TP_obj=new Template($root_path,$template_path,$template_theme);
}
?>