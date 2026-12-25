<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2002,2003,2004,2005 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/

define('AUTOSHOW_ONERESULT',0);

# Stage 5: archive criteria are built inline in the search branch
# below with bound parameters (the old Cond()/fCond() helpers
# interpolated raw $_POST values into the SQL string).

define('LANG_FILE','aufnahme.php');
$local_user='medocs_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'include/core/inc_config_color.php');
require_once($root_path.'include/core/inc_date_format_functions.php');




$rows=0;
$ergebnis=null;
$where='';
$search_desc='';

if (isset($mode) && ($mode=='search'))
{
    if(!isset($db) || !$db) include_once($root_path.'include/core/inc_db_makelink.php');
    if($dblink_ok) {

	$select="SELECT p.name_last,p.name_first,p.date_birth,e.encounter_nr,e.encounter_class_nr,e.is_discharged,e.encounter_date FROM ";

	# Stage 5: every criterion value is bound. Column names come
	# only from the allowlists below. LIKE prefix matching is as
	# before; backslash escaped, typed %/_ remain wildcards (same
	# policy as the swept admission search/archive).
	$like_esc=function($v){ return str_replace('\\','\\\\',(string)$v); };
	$conds=array('p.pid=e.pid');
	$sql_params=array();
	$desc=array();
	$add_like=function($column,$field) use (&$conds,&$sql_params,&$desc,$like_esc){
		if(!isset($_POST[$field]) || !is_string($_POST[$field]) || $_POST[$field]==='') return;
		$conds[]="$column LIKE ?";
		$sql_params[]=$like_esc($_POST[$field]).'%';
		$desc[]=$field.'='.$_POST[$field];
	};

	# Person criteria (name_2/name_3/name_middle were posted by the
	# form but silently ignored before).
	foreach(array('name_last','name_first','name_2','name_3','name_middle') as $f)
		$add_like('p.'.$f,$f);
	if(!empty($_POST['date_birth']) && is_string($_POST['date_birth'])){
		$std=@formatDate2STD($_POST['date_birth'],$date_format);
		if(is_string($std) && preg_match('/^\d{4}-\d{2}-\d{2}$/',$std)){
			$conds[]='p.date_birth=?';
			$sql_params[]=$std;
		}else{
			$conds[]='p.date_birth LIKE ?';
			$sql_params[]=$like_esc($_POST['date_birth']).'%';
		}
		$desc[]='date_birth='.$_POST['date_birth'];
	}
	if(!empty($_POST['sex']) && is_string($_POST['sex'])){
		$conds[]='p.sex=?';
		$sql_params[]=$_POST['sex'];
		$desc[]='sex='.$_POST['sex'];
	}

	# Encounter criteria (insurance_nr was posted but ignored).
	foreach(array('encounter_nr','encounter_class_nr','current_ward_nr',
		'referrer_diagnosis','referrer_dr','referrer_recom_therapy',
		'referrer_notes','insurance_class_nr','insurance_nr') as $f)
		$add_like('e.'.$f,$f);

	# Admission-date range (date_start/date_end were posted but ignored).
	$date_start='';
	$date_end='';
	if(!empty($_POST['date_start']) && is_string($_POST['date_start'])){
		$std=@formatDate2STD($_POST['date_start'],$date_format);
		if(is_string($std) && preg_match('/^\d{4}-\d{2}-\d{2}$/',$std)) $date_start=$std;
	}
	if(!empty($_POST['date_end']) && is_string($_POST['date_end'])){
		$std=@formatDate2STD($_POST['date_end'],$date_format);
		if(is_string($std) && preg_match('/^\d{4}-\d{2}-\d{2}$/',$std)) $date_end=$std;
	}
	if($date_start && $date_end){
		$conds[]='e.encounter_date>=? AND e.encounter_date<=?';
		$sql_params[]=$date_start.' 00:00:00';
		$sql_params[]=$date_end.' 23:59:59';
		$desc[]='date_start='.$_POST['date_start'];
		$desc[]='date_end='.$_POST['date_end'];
	}elseif($date_start){
		$conds[]='e.encounter_date>=?';
		$sql_params[]=$date_start.' 00:00:00';
		$desc[]='date_start='.$_POST['date_start'];
	}elseif($date_end){
		$conds[]='e.encounter_date<=?';
		$sql_params[]=$date_end.' 23:59:59';
		$desc[]='date_end='.$_POST['date_end'];
	}

	# Insurance firm name (posted but ignored): encounter stores
	# insurance_firm_id, the name lives in care_insurance_firm.
	$from=" care_person AS p, care_encounter AS e"
		." LEFT JOIN care_insurance_firm AS firm ON firm.firm_id=e.insurance_firm_id";
	$add_like('firm.name','insurance_firm_name');

	# Financial-class criteria: OR group as before.
	$orconds=array();
	foreach(array('sc_care_class_nr','sc_room_class_nr','sc_att_dr_class_nr') as $f){
		if(!isset($_POST[$f]) || !is_string($_POST[$f]) || $_POST[$f]==='') continue;
		$orconds[]='f.class_nr LIKE ?';
		$sql_params[]=$like_esc($_POST[$f]).'%';
		$desc[]=$f.'='.$_POST[$f];
	}
	if($orconds){
		$from.=", care_encounter_financial_class AS f";
		$conds[]='e.encounter_nr=f.encounter_nr';
		$conds[]='('.implode(' OR ',$orconds).')';
	}

	$where=implode(' AND ',$conds);
	$search_desc=implode(', ',$desc);
	$sql=$select.$from.' WHERE '.$where.' ORDER by e.create_time DESC';
	# No criterion given: redisplay the form (as before), do not
	# list every encounter in the archive.
	if($desc && ($ergebnis=$db->Execute($sql,$sql_params))) {
		$rows=$ergebnis->RecordCount();

		if(AUTOSHOW_ONERESULT){
			if($rows==1){
				$result=$ergebnis->FetchRow();
				header("Location:".$root_path."modules/registration_admission/aufnahme_daten_zeigen.php".URL_REDIRECT_APPEND."&target=archiv&origin=archiv&encounter_nr=".(int)$result['encounter_nr']);
				exit;
			}
		}
	}elseif($desc) { echo $LDDbNoRead; $rows=0; $ergebnis=null;}

  }
  else
  { echo "$LDDbNoLink<br>"; }

}
require_once($root_path.'include/care_api_classes/class_globalconfig.php');

$glob_obj=new GlobalConfig($GLOBAL_CONFIG);
$glob_obj->getConfig('patient%');
$glob_obj->getConfig('person%');

$thisfile=basename(__FILE__);
$breakfile='medocs_pass.php';
$newdata=1;
$target='archiv';

if(!AUTOSHOW_ONERESULT) {

	include($root_path.'include/care_api_classes/class_encounter.php');
	include($root_path.'include/care_api_classes/class_ward.php');
	include($root_path.'include/care_api_classes/class_insurance.php');

	/* Create encounter object */
	$encounter_obj=new Encounter();
	/* Load the wards info */
	$ward_obj=new Ward;
	$items='nr,name';
	$ward_info=$ward_obj->getAllWardsItemsObject($items);
	/* Create new person's insurance object */
	$insurance_obj=new Insurance;
	/* Get the insurance classes */
	$insurance_classes=$insurance_obj->getInsuranceClassInfoObject('class_nr,name,LD_var');
		/* Get all encounter classes */
	$encounter_classes=$encounter_obj->AllEncounterClassesObject();

	if(empty($GLOBAL_CONFIG['patient_service_care_hide'])){
		/* Get the care service classes*/
		$care_service=$encounter_obj->AllCareServiceClassesObject();
	}
	if(empty($GLOBAL_CONFIG['patient_service_room_hide'])){
		/* Get the room service classes */
		$room_service=$encounter_obj->AllRoomServiceClassesObject();
	}
	if(empty($GLOBAL_CONFIG['patient_service_att_dr_hide'])){
		/* Get the attending doctor service classes */
		$att_dr_service=$encounter_obj->AllAttDrServiceClassesObject();
	}
}


foreach(array('encounter_nr','encounter_class_nr','current_ward_nr','sex',
	'referrer_diagnosis','referrer_dr','referrer_recom_therapy','referrer_notes',
	'insurance_nr','insurance_firm_name','insurance_class_nr',
	'sc_care_class_nr','sc_room_class_nr','sc_att_dr_class_nr',
	'name_last','name_first','name_2','name_3','name_middle','date_birth',
	'errorkassetype') as $care2x_f){
	if(!isset($$care2x_f)) $$care2x_f='';
}

/* Load GUI page */
require('./gui_bridge/default/gui_medocs_archive.php');

?>
