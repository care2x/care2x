<?php
#
# Page generation time measurement
# define to 1 to measure page generation time
#
define('USE_PAGE_GEN_TIME',0);

#
# HTML output escaping helper care2x_h() (security Stage 5).
# Loaded first so every page/template builder can escape data.
#
require_once($root_path.'include/core/inc_escape.php');

#
# JSON storage helper care2x_serial_encode()/care2x_serial_decode()
# (security Stage 6, replaces serialize()/unserialize() for app data).
#
require_once($root_path.'include/core/inc_serial_json.php');

#
# Doctors on duty change time
# Define the time when the doc-on-duty will change in 24 hours H.M format (eg. 3 PM = 15.00, 12 PM = 0.00)
#
define('DOC_CHANGE_TIME','7.30');

#
# Nurse on duty change time
# Define the time when the nurse-on-duty will change in 24 hours H.M format (eg. 3 PM = 15.00, 12 PM = 0.00)
#
define('NOC_CHANGE_TIME','7.30');

#
# Html output base 64 encryption
# Define to TRUE if you want to send the html output in base64 encrypted form
#
define('ENCRYPT_PAGE_BASE64',FALSE);

#
# SQL "no-date" values for different database types
#Define the "no-date" values for the db date field
#
define('NODATE_MYSQL','1970-01-01');
define('NODATE_POSTGRE','0001-01-01');
define('NODATE_ORACLE','0001-01-01');
define('NODATE_DEFAULT','1970-01-01');

#
# Admission module�s extended tabs. Care2x >= 2.0.2
# Define to TRUE for extended tabs mode
#
define('ADMISSION_EXT_TABS',TRUE);

#
# Template theme for Care2x`s own template object
# Set the default template theme
#
$template_theme='biju';
//$template_theme='default';
#
# Set the template path
#
$template_path=$root_path.'gui/html_template/';

#
# ---------- Do not edit below this ---------------------------------------------
# Load the html page encryptor
#
if(defined('ENCRYPT_PAGE_BASE64')&&ENCRYPT_PAGE_BASE64){
	include_once($root_path.'classes/html_encryptor/csource.php');
}

#
# Register-globals emulation, hardened (security Stage 2, gear 1).
#
# Pages were written for register_globals and still read request
# variables as bare globals, so COOKIE/POST/GET are still extracted
# (in that order, EXTR_SKIP: cookie wins over POST wins over GET,
# exactly as before). What changed:
#  - $_SERVER, $_ENV, $_FILES and $_SESSION are no longer extracted.
#    Upload code reads $_FILES directly; the one bare server variable
#    pages rely on ($REMOTE_ADDR) is assigned explicitly below.
#  - A denylist of application-internal names (auth, config, crypto,
#    database, language strings, session/chain internals) is stripped
#    from every source, array forms included, so request data can no
#    longer pre-set them. Each denied name was audited: none is a
#    legitimate form field or link parameter, and each is assigned by
#    bootstrap/page code after this include.
#  - sid, lang and checkintern are taken explicitly, never extracted.
#  - ck_* cookie names are denied except a whitelist of nine cookies
#    that pages read as bare variables.
# Gear 2 (per-module allowlists) is staged with the module sweeps;
# the optional keys-only log below collects the observed request
# keys per script to build those allowlists from evidence.
#
if(!function_exists('care2x_request_var_denied')){
	function care2x_request_var_denied($name,$source=''){
		static $exact=null;
		if($exact===null){
			$exact=array_flip(array(
				'allowedarea','screenall','local_user','root_path','top_dir',
				'fileforward','dbtype','dblink_ok','GLOBAL_CONFIG','cfg',
				'lang_tables','TP_obj','template_theme','template_path',
				'TP_ALIGN','TP_ANTIALIGN','TP_DIR','not_trans_id','permissions',
				'allow_area','passtag','thisfile','append','GLOBALCONFIG',
				'USERCONFIG','config_exists','main_domain','photoserver_ip',
				'httprotocol','timezone','ErrorLevel','TIME_OUT_INACTIVE',
				'TIME_OUT_TIME','logs',
				'smarty','gc_obj','cfg_obj','lang_path','available_languages',
				'sql_LIKE','no_valid','level2_ok','time_out','superglobals',
				'superglobal','care2x_var_defaults','stored_request','breakfile',
				'checkintern','sid','lang','date_format',
				'_GET','_POST','_COOKIE','_SERVER','_ENV','_FILES','_SESSION',
				'_REQUEST','GLOBALS'
			));
		}
		if(isset($exact[$name])) return true;
		# Legitimate request names that share a denied prefix.
		if($name==='keyword'||$name==='keytype'||$name==='keywords') return false;
		if(strpos($name,'db')===0) return true;
		if(strpos($name,'key')===0) return true;
		if(strpos($name,'sess_')===0) return true;
		if(strpos($name,'care2x_')===0) return true;
		if(strpos($name,'LD')===0) return true;
		if(strpos($name,'ck_')===0){
			if($source==='cookie'){
				static $ck_ok=null;
				if($ck_ok===null){
					$ck_ok=array_flip(array(
						'ck_thispc_dept','ck_thispc_station','ck_config',
						'ck_language','ck_edv_db_user','ck_edvzugang_src',
						'ck_plan','ck_op_dienstplan_user','ck_edv_admin_user'
					));
				}
				if(isset($ck_ok[$name])) return false;
			}
			return true;
		}
		return false;
	}
}
if (!ini_get('register_globals')) {
	# Optional dry-run log for gear 2: keys only, never values.
	# Off unless a flag file care2x-extract-log.on exists in the
	# application root. Cookie names that embed a session id are
	# generalized before logging.
	$care2x_extract_log=file_exists($root_path.'care2x-extract-log.on');
	# Gear 2 allowlists: enforcement OFF unless flag file exists.
	# With only the log flag on, would-drop keys are logged as
	# dropped=[...] and still extracted (dry run).
	$care2x_allow_enforce=file_exists($root_path.'care2x-extract-allowlist.on');
	$care2x_allow=null;
	$care2x_allowed=null;
	if($care2x_extract_log||$care2x_allow_enforce){
		$care2x_allow=require($root_path.'include/core/inc_extract_allowlist.php');
		$care2x_script_name=isset($_SERVER['SCRIPT_NAME'])?$_SERVER['SCRIPT_NAME']:'';
		$care2x_module='';
		if(preg_match('#/modules/([A-Za-z0-9_]+)/#',$care2x_script_name,$care2x_mm)){
			$care2x_module=$care2x_mm[1];
		}
		$care2x_allowed=array_flip($care2x_allow['common']);
		if($care2x_module!==''&&isset($care2x_allow['modules'][$care2x_module])){
			foreach($care2x_allow['modules'][$care2x_module] as $care2x_f){
				$care2x_allowed[$care2x_f]=1;
			}
		}else{
			# Unlisted area: never enforce, denylist only.
			$care2x_allow_enforce=false;
			$care2x_allowed=null;
		}
	}
	$care2x_log_parts=array();
	foreach(array('cookie'=>$_COOKIE,'post'=>$_POST,'get'=>$_GET) as $care2x_src=>$care2x_arr){
		$care2x_filtered=array();
		$care2x_seen=array();
		$care2x_denied=array();
		$care2x_dropped=array();
		foreach($care2x_arr as $care2x_k=>$care2x_v){
			if($care2x_extract_log && count($care2x_seen)<200
				&& preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/',$care2x_k)){
				$care2x_logk=preg_replace('/[0-9a-f]{16,}$/','*',$care2x_k);
				if(strlen($care2x_logk)>40) $care2x_logk=substr($care2x_logk,0,20).'*';
				$care2x_seen[]=$care2x_logk;
			}
			if(care2x_request_var_denied($care2x_k,$care2x_src)){
				if($care2x_extract_log && count($care2x_denied)<50
					&& preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/',$care2x_k)){
					$care2x_denied[]=preg_replace('/[0-9a-f]{16,}$/','*',$care2x_k);
				}
				continue;
			}
			if($care2x_allowed!==null&&!isset($care2x_allowed[$care2x_k])){
				# Numbered variants of an allowed base (bdata1, tdata2,
				# row_eyes_1 style suffixes) stay allowed.
				$care2x_base=preg_replace('/(_?[0-9]+)+$/','',$care2x_k);
				if(!isset($care2x_allowed[$care2x_base])&&!isset($care2x_allowed[$care2x_base.'_'])
					&&!preg_match('/^(bdata|tdata|btime|ttime)[0-9]+$/',$care2x_k)
					# Chain cookie aufnahme_user<sid> (dry-run log 2026-12-24:
					# only would-drop left). Sid suffix is alphanumeric.
					&&!preg_match('/^aufnahme_user[A-Za-z0-9]{16,}$/',$care2x_k)){
					if($care2x_extract_log&&count($care2x_dropped)<50
						&&preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/',$care2x_k)){
						$care2x_dropped[]=preg_replace('/[0-9a-f]{16,}$/','*',$care2x_k);
					}
					if($care2x_allow_enforce) continue;
				}
			}
			$care2x_filtered[$care2x_k]=$care2x_v;
		}
		extract($care2x_filtered, EXTR_SKIP);
		if($care2x_extract_log){
			$care2x_log_parts[]=$care2x_src.'=['.implode(',',$care2x_seen).']'
				.' denied=['.implode(',',$care2x_denied).']'
				.' dropped=['.implode(',',$care2x_dropped).']'
				.($care2x_allow_enforce?' enforce=1':'');
		}
	}
	if($care2x_extract_log){
		$care2x_script=isset($_SERVER['SCRIPT_NAME'])
			? preg_replace('/[^A-Za-z0-9_\/.-]/','',$_SERVER['SCRIPT_NAME']) : '';
		error_log('[care2x-extract-log] '.$care2x_script.' '.implode(' ',$care2x_log_parts));
	}
	unset($care2x_extract_log,$care2x_log_parts,$care2x_src,$care2x_arr,
		$care2x_filtered,$care2x_seen,$care2x_denied,$care2x_k,$care2x_v,
		$care2x_logk,$care2x_script,$care2x_allow_enforce,$care2x_allow,
		$care2x_allowed,$care2x_script_name,$care2x_module,$care2x_mm,
		$care2x_f,$care2x_dropped,$care2x_base);
	# The one bare $_SERVER variable pages rely on.
	$REMOTE_ADDR=isset($_SERVER['REMOTE_ADDR'])?$_SERVER['REMOTE_ADDR']:'';
	# Explicit request language wins over any stale session value.
	# Precedence GET > POST > cookie, as before; the value must be an
	# installed language directory, anything else falls back to 'en'.
	$care2x_lang_req=null;
	if(isset($_GET['lang'])) $care2x_lang_req=$_GET['lang'];
	elseif(isset($_POST['lang'])) $care2x_lang_req=$_POST['lang'];
	elseif(isset($_COOKIE['lang'])) $care2x_lang_req=$_COOKIE['lang'];
	if($care2x_lang_req!==null){
		$lang=(is_string($care2x_lang_req)
			&& preg_match('/^[a-z]{2}$/',$care2x_lang_req)
			&& is_dir($root_path.'language/'.$care2x_lang_req))
			? $care2x_lang_req : 'en';
	}
	unset($care2x_lang_req);
	# userck is used as a cookie-name prefix and legitimately arrives
	# by request from some pages; constrain it to a plain identifier.
	if(isset($userck) && !is_string($userck)) $userck='';
	if(isset($userck) && $userck!==''
		&& !preg_match('/^[a-z][a-z0-9_]*$/',$userck)) $userck='';
}
#
# Defaults for common request/control variables. Pages were written for
# register_globals and assume these exist; PHP 8 warns when they don't.
# Only fills in variables that are not already set.
#
$care2x_var_defaults=array(
	'mode'=>'','pn'=>'','pass'=>'','showlist'=>'','edit'=>'','target'=>'','subtarget'=>'',
	'station'=>'','cat'=>'','dept_nr'=>'','keyword'=>'','searchkey'=>'',
	'user_origin'=>'','userck'=>'','order_nr'=>'','batch_nr'=>'',
	'origin'=>'','from'=>'','newdata'=>'','checkintern'=>'',
	'screenall'=>'','passtag'=>'','lognote'=>'','breakfile'=>'',
	'local_user'=>'','status'=>'','full_en'=>'','tdbgcolor'=>'',
	'konsil'=>'','lang'=>'en','sid'=>'','searchform_count'=>0,
	'read_form'=>0,'edit_form'=>0,'no_proc_assist'=>0,
	'stored_request'=>array(),'retpath'=>'','ipath'=>'',
	'pmonth'=>'','pyear'=>'','saved'=>'','ward_nr'=>'','station_nr'=>'','update'=>'','pid'=>'','personell_nr'=>'','remark'=>'','parent_admit'=>'','aux'=>'','hilitedept'=>'','addr_citytown_nr'=>'','encounter_class_nr'=>'','encounter_nr'=>'','pday'=>'','dept'=>'','userid'=>'','username'=>'','item'=>'','week'=>'','mday'=>'','mmonth'=>'','myear'=>'','rows'=>null,'row'=>null,'result'=>null,'content'=>array(),'toggler'=>0,'bgc'=>'','aufnahme_user'=>'','w_waitlist'=>0,'currDay'=>'','currMonth'=>'','currYear'=>'','such_date'=>'','such_dept'=>'','such_prio'=>'','ofset'=>0,'invalid'=>'','nrows'=>0,'dt'=>'','linecount'=>0,'saveok'=>'','updateok'=>'','sure'=>'','keytype'=>'','bcat'=>'','complete_info'=>'','nofocus'=>'','bestellnum'=>'','artikelname'=>'','artname'=>'','clerk'=>'','statseen'=>'','vpw'=>'','final_orderlist'=>'','lockflag'=>'','ref_bnum'=>'','ref_artnum'=>'','ref_indusnum'=>'','ref_artname'=>'','searchfile'=>'','returnfile'=>'',
);
foreach($care2x_var_defaults as $care2x_var=>$care2x_val){
	if(!isset($$care2x_var)) $$care2x_var=$care2x_val;
}
unset($care2x_var_defaults,$care2x_var,$care2x_val);

#
# each() was removed in PHP 8; legacy code still calls it.
#
if(!function_exists('each')){
	function each(&$array){
		$key=key($array);
		if($key===null) return false;
		$value=current($array);
		next($array);
		return array(1=>$value,'value'=>$value,0=>$key,'key'=>$key);
	}
}

#
# Set global defines
#
if(!defined('LANG_DEFAULT')) define ('LANG_DEFAULT','en');

#
# Authentication hardening helpers (password hashing, cookie options,
# session authentication marker)
#
require_once($root_path.'include/core/inc_auth_hardening.php');

#
# Establish db connection
#
require_once($root_path.'include/core/inc_db_makelink.php');

#
# Session configurations
#
if(!defined('NOSTART_SESSION')||(defined('NOSTART_SESSION')&&!NOSTART_SESSION)){
	# If the session is existing, destroy it. This is a workaround for php engines which are configured to session autostart = On
	if(session_id()) session_destroy();
	# Set sessions handler to "user"
	ini_set('session.save_handler','files');
	# Set transparent session id
	# NOTE: trans-sid stays enabled for now. The chain check on module
	# pages expects the sid in the URL, URL_APPEND deliberately omits
	# it while trans-sid rewriting is on, and many forms/links rely on
	# that rewriting. Turning it off needs a staged runtime test of
	# the whole navigation flow first.
	if(!ini_get('session.use_trans_sid')) ini_set('session.use_trans_sid',1);
	//ini_set('session.use_trans_sid',0);
	# Set session name to "sid"
	ini_set('session.name','sid');
	# Harden the session cookie: not readable from JavaScript, not
	# sent on cross-site POSTs, and HTTPS-only when on HTTPS.
	ini_set('session.cookie_httponly','1');
	ini_set('session.cookie_samesite','Lax');
	ini_set('session.cookie_secure',care2x_is_https()?'1':'0');
	# The session id comes from the cookie only. A sid in the URL
	# (stale frames still carry the pre-login sid after login
	# regenerates the id) must not make session_start() adopt that
	# old, deleted session - that emptied the login state and made
	# every module pass page ask for login again.
	ini_set('session.use_only_cookies','1');
	# Set garbage collection max lifetime
	ini_set('session.gc_maxlifetime',10800); # = 3 Hours
	# Set cache lifetime
	//ini_set('session.cache_expire',1); # = 3 Hours
	session_start();
	# $sid was extracted from cookie/GET before the session started
	# and can disagree with the real session id (stale URL sid).
	# Chain cookies, login cookies and generated links are all
	# named/keyed by $sid, so keep it in step with the session.
	$sid=session_id();
	# Defaults for session keys legacy pages read without isset() checks
	foreach(array('sess_user_name','sess_pid','sess_en','sess_user_origin','sess_file_return','sess_searchkey','sess_path_referer','sess_login_userid','sess_full_en','department_nr','sess_full_pid','sess_parent_mod','sess_dept_nr','sess_dept_name','sess_file_break','sess_file_editor','sess_title','sess_comdat','current_order','sess_serial_buffer','sess_login_username','sess_dicom_viewer','sess_tos','sess_file_reader','sess_nursing_station','sess_file_forward','sess_date_process','sess_personell_nr','sess_pnr','sess_full_pnr','sess_user_id','sess_news_nr','sess_level2_user_id','sess_level1_user_id','ispopup','sess_opfclic_rt','sess_opfclic_filename','sess_level2_logged','sess_level1_logged','sess_appt_doc','sess_appt_dept_nr') as $care2x_sess_key){
		if(!isset($_SESSION[$care2x_sess_key])) $_SESSION[$care2x_sess_key]='';
	}
	unset($care2x_sess_key);
	if(!isset($_SESSION['sess_login_authenticated'])) $_SESSION['sess_login_authenticated']='';
	# Sessions created before this hardening round may still carry a
	# stored login password. Convert such a session to the
	# authenticated marker (so a logged-in user is not thrown out by
	# the upgrade) and drop the stored password either way.
	if(!empty($_SESSION['sess_login_pw'])){
		if(!empty($_SESSION['sess_login_userid']) && empty($_SESSION['sess_login_authenticated'])){
			$_SESSION['sess_login_authenticated']=1;
		}
		unset($_SESSION['sess_login_pw']);
	}
}

#
# CSRF protection (security Stage 4): enforce the session token on
# POST and destructive GET requests, and start the output filter
# that inserts the token field into rendered POST forms and
# destructive GET links. See inc_csrf.php for design/exemptions.
#
if(session_status()===PHP_SESSION_ACTIVE){
	require_once($root_path.'include/core/inc_csrf.php');
	care2x_csrf_enforce();
	ob_start('care2x_csrf_inject');
}

#
# Set the url append data
#

if (ini_get('session.use_trans_sid')!=1) {
    define('URL_APPEND', '?sid='.$sid.'&lang='.$lang);
	$not_trans_id=true;
} else {
	# Patch to avoid missing constant
	 define('URL_APPEND', '?ntid=false&lang='.$lang);
	//define('URL_APPEND','?lang='.$lang);
	$not_trans_id=false;
}

define('URL_REDIRECT_APPEND','?sid='.$sid.'&lang='.$lang);

#
# Page generation time start
#
if(defined('USE_PAGE_GEN_TIME')&&USE_PAGE_GEN_TIME){
	include($root_path.'classes/ladezeit/ladezeitclass.php');
	$pgt=new ladezeit();
	$pgt->start();
}
//echo URL_APPEND; echo URL_REDIRECT_APPEND;
#
# Template align tags, default values
#
$TP_ALIGN='left'; # template variable for document direction
$TP_ANTIALIGN='right';
$TP_DIR='ltr';

#
# Function to return the <html> or <html dir-rtl> tag
#
function html_ret_rtl($lang){
	global $TP_ALIGN,$TP_ANTIALIGN, $TP_DIR;
	if(($lang=='ar')||($lang=='fa')){
		$TP_ANTIALIGN=$TP_ALIGN;
		$TP_ALIGN='right';
		$TP_DIR='rtl';
		return '<HTML dir=rtl>';
		}else{
			return '<HTML>';
		}
}

#
# Function to echo the returned value from function html_ret_rtl()
#
function html_rtl($lang){
	echo html_ret_rtl($lang);
}

# LD defaults for common strings missing from some language files
foreach(array('LDCancel'=>'Cancel','LDClose'=>'Close','LDSave'=>'Save','LDSearch'=>'Search','LDCreate'=>'Create','LDEdit'=>'Edit','LDDelete'=>'Delete','LDName'=>'Name') as $ldk=>$ldv){
	if(!isset($$ldk)) $$ldk=$ldv;
}
?>
