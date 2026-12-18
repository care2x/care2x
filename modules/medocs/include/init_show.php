<?php
$lang_tables[]='prompt.php';
define('LANG_FILE','aufnahme.php');
# Resolve the local user based on the origin of the script
if(($_SESSION['sess_user_origin'] ?? '')=='admission') {
	$breakfile=$root_path.'modules/registration_admission/aufnahme_daten_zeigen.php'.URL_APPEND.'&encounter_nr='.rawurlencode((string)($_SESSION['sess_en'] ?? ''));
	$local_user='aufnahme_user';
}elseif(($_SESSION['sess_user_origin'] ?? '')=='registration'){
	$breakfile=$root_path.'modules/registration_admission/patient_register_show.php'.URL_APPEND.'&pid='.rawurlencode((string)($_SESSION['sess_pid'] ?? ''));
	$local_user='aufnahme_user';
}else{
	$breakfile='medocs_pass.php';
	$local_user='medocs_user';
}

$root_path = $root_path ?? '';
require_once($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'include/core/inc_date_format_functions.php');
require_once($root_path.'include/care_api_classes/class_person.php');

$admissionfile='aufnahme_start.php'.URL_APPEND;

if((!isset($pid)||!$pid) && ($_SESSION['sess_pid'] ?? '')) $pid=($_SESSION['sess_pid'] ?? '');
	elseif($pid) $_SESSION['sess_pid']=$pid;

//$_SESSION['sess_path_referer']=$top_dir.$thisfile;
//$HTPP_SESSION_VARS['sess_pid']=$pid;

/* Default path for fotos. Make sure that this directory exists! */
$default_photo_path='uploads/photos/registration';
$photo_filename='nopic';

if(!isset($user_id) || !$user_id)
{
    # Stage 5: legacy chain-cookie variable-variable replaced by
    # the server-side session user (Stage 3 auth).
    $user_id=($_SESSION['sess_user_name'] ?? '');
}

if(isset($pid) && ($pid!='')) {
	$person_obj=new Person($pid);


	if($data_obj=$person_obj->getAllInfoObject()){
		$zeile=$data_obj->FetchRow();

		# Person columns become page variables (legacy), but never
		# overwrite control variables.
		foreach($zeile as $x=>$v){
			if(in_array($x,array('root_path','db','sid','lang','mode','target','local_user','breakfile','thisfile','obj','enc_obj','glob_obj','person_obj'),true)) continue;
			${$x}=$v;
		}

	}

	$sql='SELECT * FROM care_encounter_appointment WHERE pid=?';

	if($result=$db->Execute($sql,array((int)$pid))){
		$row=$result->RecordCount();
	}
}

require_once($root_path.'include/care_api_classes/class_globalconfig.php');
$glob_obj=new GlobalConfig($GLOBAL_CONFIG);
$glob_obj->getConfig('person_%');
$glob_obj->getConfig('patient_%');

/* Check whether config foto path exists, else use default path */
$photo_path = (!empty($GLOBAL_CONFIG['person_photo_path']) && is_dir($root_path.$GLOBAL_CONFIG['person_photo_path'])) ? $GLOBAL_CONFIG['person_photo_path'] : $default_photo_path;
require_once($root_path.'include/core/inc_photo_filename_resolve.php');

if(($_SESSION['sess_parent_mod'] ?? '')=='admission') {
	$parent_admit=true;
	$page_title=$LDAdmission;
}else{
	$parent_admit=false;
	$page_title=$LDPatientRegister;
}

?>
