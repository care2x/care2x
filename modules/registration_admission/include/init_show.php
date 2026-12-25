<?php
$lang_tables[]='person.php';
$lang_tables[]='prompt.php';
define('LANG_FILE','aufnahme.php');
$local_user='aufnahme_user';
$root_path = $root_path ?? '';
require_once($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'include/core/inc_date_format_functions.php');
require_once($root_path.'modules/news/includes/inc_editor_fx.php');
require_once($root_path.'include/care_api_classes/class_person.php');
# Load the template class
require_once($root_path.'include/care_api_classes/class_template.php');
# Create the template object
$TP_obj=new Template($root_path);

$breakfile='patient.php';
$admissionfile='aufnahme_start.php'.URL_APPEND;

if((!isset($pid)||!$pid) && ($_SESSION['sess_pid'] ?? '')) $pid=($_SESSION['sess_pid'] ?? '');
	elseif((isset($pid) && $pid)&&!($_SESSION['sess_pid'] ?? '')) $_SESSION['sess_pid']=$pid;

$_SESSION['sess_path_referer']=$top_dir.$thisfile;
//$HTPP_SESSION_VARS['sess_pid']=$pid;

/* Default path for fotos. Make sure that this directory exists! */
$default_photo_path='uploads/photos/registration';
$photo_filename='nopic';

if(!isset($user_id) || !$user_id)
{
    $user_id=$local_user.$sid;
    $user_id=${$user_id};
}

if(isset($pid) && ($pid!='')) {
	$person_obj=new Person($pid);
	if($data_obj=$person_obj->getAllInfoObject()){
		$zeile=$data_obj->FetchRow();
		//foreach($zeile as $x=>$v)	${$x}=$v;
		extract($zeile);
	}
}

require_once($root_path.'include/care_api_classes/class_globalconfig.php');
$glob_obj=new GlobalConfig($GLOBAL_CONFIG);
$glob_obj->getConfig('person_%');
//$glob_obj->getConfig('patient_%');
$glob_obj->getConfig('notes_%');
if(!$GLOBAL_CONFIG['notes_preview_maxlen']) $GLOBAL_CONFIG['notes_preview_maxlen']=60; // hardcoded default value;

//$_SESSION['sess_full_pid']=$pid+$GLOBAL_CONFIG['person_id_nr_adder'];
$_SESSION['sess_full_pid']=$pid;

/* Check whether config foto path exists, else use default path */
$photo_path = (is_dir($root_path.$GLOBAL_CONFIG['person_photo_path'])) ? $GLOBAL_CONFIG['person_photo_path'] : $default_photo_path;
require_once($root_path.'include/core/inc_photo_filename_resolve.php');

# set to safe defaults
if(!isset($is_discharged)) $is_discharged=true;
if(!isset($edit)) $edit=false;
# Check if person is currently admitted
if(!isset($person_obj) || !is_object($person_obj)) $person_obj=new Person($pid ?? '');
$current_encounter=$person_obj->CurrentEncounter($pid ?? '');

if(($_SESSION['sess_parent_mod'] ?? '')=='admission') {

	# Resolve the encounter number
	if((!isset($encounter_nr)||!$encounter_nr) && ($_SESSION['sess_en'] ?? '')) $encounter_nr=($_SESSION['sess_en'] ?? '');
		elseif((isset($encounter_nr) && $encounter_nr)&&!($_SESSION['sess_en'] ?? '')) $_SESSION['sess_en']=$encounter_nr;

	$parent_admit=true;
	$page_title=$LDAdmission;

	# Get the overall status
	include_once($root_path.'include/care_api_classes/class_encounter.php');
	$enc_obj=new Encounter;
	if($stat=$enc_obj->AllStatus(($_SESSION['sess_en'] ?? ''))){
		$enc_status=$stat->FetchRow();
	}
	# Discharged state comes from this encounter's own status row.
	# (Previously: only if CurrentEncounter() returned this encounter,
	# but that returns the first open encounter — with more than one
	# open encounter every option menu item was wrongly disabled.)
	if(isset($enc_status) && is_array($enc_status)){
		$is_discharged=!empty($enc_status['is_discharged']);
		$edit=!$is_discharged;
	}elseif($current_encounter==($_SESSION['sess_en'] ?? '')){
		$is_discharged=false;
		$edit=true;
	}
	//echo " curr $current_encounter this ".$_SESSION['sess_en'];
}else{
	$parent_admit=false;
	$page_title=$LDPatientRegister;
	# Some pages (e.g. show_prescription.php) switch to admission
	# context after this include when a current encounter exists.
	# Load that encounter's status now, otherwise $enc_status stays
	# empty and the options menu's located check disables every item
	# even though the encounter is open and in a department.
	$care2x_enc_for_status=($_SESSION['sess_en'] ?? '') ?: $current_encounter;
	if($care2x_enc_for_status){
		include_once($root_path.'include/care_api_classes/class_encounter.php');
		$enc_obj=new Encounter;
		if($stat=$enc_obj->AllStatus($care2x_enc_for_status)){
			$enc_status=$stat->FetchRow();
			if(is_array($enc_status)){
				$is_discharged=!empty($enc_status['is_discharged']);
				$edit=!$is_discharged;
			}
		}
	}
}
?>
