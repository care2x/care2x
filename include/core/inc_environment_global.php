<?php
#
# Page generation time measurement
# define to 1 to measure page generation time
#
define('USE_PAGE_GEN_TIME',0);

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
# globalize the POST, GET, & COOKIE variables
#
if (!ini_get('register_globals')) {
    $superglobals = array($_SERVER, $_ENV,
        $_FILES, $_COOKIE, $_POST, $_GET);
    if (isset($_SESSION)) {
        array_unshift($superglobals, $_SESSION);
    }
    foreach ($superglobals as $superglobal) {
        extract($superglobal, EXTR_SKIP);
    }
    # Explicit request language wins over any stale session value
    if(!empty($_GET['lang'])) $lang=$_GET['lang'];
    elseif(!empty($_POST['lang'])) $lang=$_POST['lang'];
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
	if(!ini_get('session.use_trans_sid')) ini_set('session.use_trans_sid',1);
	//ini_set('session.use_trans_sid',0);
	# Set session name to "sid"
	ini_set('session.name','sid');
	# Set garbage collection max lifetime
	ini_set('session.gc_maxlifetime',10800); # = 3 Hours
	# Set cache lifetime
	//ini_set('session.cache_expire',1); # = 3 Hours
	session_start();
	# Defaults for session keys legacy pages read without isset() checks
	foreach(array('sess_user_name','sess_pid','sess_en','sess_user_origin','sess_file_return','sess_searchkey','sess_path_referer','sess_login_userid','sess_full_en','department_nr','sess_full_pid','sess_parent_mod','sess_dept_nr','sess_dept_name','sess_file_break','sess_file_editor','sess_title','sess_comdat','current_order','sess_serial_buffer','sess_login_username','sess_dicom_viewer','sess_tos','sess_file_reader','sess_nursing_station','sess_login_pw','sess_file_forward','sess_date_process','sess_personell_nr','sess_pnr','sess_full_pnr','sess_user_id','sess_news_nr','sess_level2_user_id','sess_level1_user_id','ispopup','sess_opfclic_rt','sess_opfclic_filename','sess_level2_logged','sess_level1_logged','sess_appt_doc','sess_appt_dept_nr') as $care2x_sess_key){
		if(!isset($_SESSION[$care2x_sess_key])) $_SESSION[$care2x_sess_key]='';
	}
	unset($care2x_sess_key);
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
