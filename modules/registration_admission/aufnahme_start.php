<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/**
 * CARE2X Integrated Hospital Information System beta 2.0.1 - 2004-07-04
 * GNU General Public License
 * Copyright 2002,2003,2004,2005,2006 Elpidio Latorilla
 * elpidio@care2x.org,
 *
 * See the file "copy_notice.txt" for the licence notice
 */
///$db->debug=true;
$lang_tables[]='departments.php';
$lang_tables[]='prompt.php';
$lang_tables[]='help.php';
$lang_tables[]='person.php';
define('LANG_FILE','aufnahme.php');
$local_user='aufnahme_user';
require($root_path.'include/core/inc_front_chain_lang.php');

require_once($root_path.'include/core/inc_date_format_functions.php');
require_once($root_path.'include/care_api_classes/class_person.php');
require_once($root_path.'include/care_api_classes/class_insurance.php');
require_once($root_path.'include/care_api_classes/class_ward.php');
require_once($root_path.'include/care_api_classes/class_encounter.php');
require_once($root_path.'include/care_api_classes/class_globalconfig.php');
require_once($root_path.'include/care_api_classes/class_ecombill.php');
require_once($root_path.'include/care_api_classes/class_personell.php');

include_once($root_path.'include/care_api_classes/class_globalconfig.php');
$GLOBAL_CONFIG=array();
$glob_obj=new GlobalConfig($GLOBAL_CONFIG);
$glob_obj->getConfig('kwamoja%');

//gjergji
# Preselect the user's own department only when nothing was posted.
# $_SESSION['department_nr'] is an ARRAY of the user's departments
# (set at login); assigning it unconditionally overwrote the posted
# current_dept_nr and made the select comparison meaningless.
if(empty($current_dept_nr) || is_array($current_dept_nr)){
	$care2x_sess_depts=$_SESSION['department_nr'] ?? '';
	$current_dept_nr=is_array($care2x_sess_depts)
		? (count($care2x_sess_depts)==1 ? (int)reset($care2x_sess_depts) : '')
		: $care2x_sess_depts;
}
//end: gjergji
$thisfile=basename(__FILE__);
if($origin=='patreg_reg') $breakfile = 'patient_register_show.php'.URL_APPEND.'&pid='.$pid;
elseif(($_COOKIE["ck_login_logged".$sid] ?? '')) $breakfile = $root_path.'main/landing.php'.URL_APPEND;
elseif(!empty($_SESSION['sess_path_referer'])) $breakfile=$root_path.($_SESSION['sess_path_referer'] ?? '').URL_APPEND.'&pid='.$pid;
else $breakfile = "aufnahme_pass.php".URL_APPEND."&target=entry";

$newdata=1;

/* Default path for fotos. Make sure that this directory exists! */
$default_photo_path='uploads/photos/registration';
$photo_filename='nopic';
$error=0;

if(!isset($pid)) $pid=0;
if(!isset($encounter_nr)) $encounter_nr=0;
if(!isset($mode)) $mode='';
if(!isset($forcesave)) $forcesave=0;
if(!isset($update)) $update=0;

# Stage 5 GET write-gate: admission save (mode=save or the
# forcesave override flag) is POST-only. The legitimate form is
# method="post"; navigation GETs (mode empty/new) are unaffected.
# NOTE: test $forcesave with !empty(), never $forcesave!='' --
# it defaults to int 0 above, and in PHP 8  0!='' is true, which
# made every navigation GET (Visit/Admission/Admit links) hit
# this gate with a 405.
# care2x_visit_outpatient_fix2: save intent is taken from POST only.
# A GET navigation (Visit - Outpatient / Admission - Stationary /
# Admit links) must never trip the write-gate, whatever stale
# mode/forcesave values arrive via cookie/URL extract. Clearing
# them here also keeps the save branch below unreachable on GET,
# so no write can happen; POST saves stay gated + CSRF-checked.
if(strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET')!=='POST'){
	if($mode=='save') $mode='';
	$forcesave=0;
}
if($mode=='save' || !empty($forcesave))
	care2x_require_post_for_modes('save',array('save'));

if(!isset($_SESSION['sess_pid'])) $_SESSION['sess_pid'] = "";
if(!isset($_SESSION['sess_full_pid'])) $_SESSION['sess_full_pid'] = "";
if(!isset($_SESSION['sess_en'])) $_SESSION['sess_en'] = "";
if(!isset($_SESSION['sess_full_en']))$_SESSION['sess_full_en'] = "";

$patregtable='care_person';  // The table of the patient registration data

$dbtable='care_encounter'; // The table of admission data

/* Create new person's insurance object */
$pinsure_obj=new PersonInsurance($pid);
/* Get the insurance classes */
$insurance_classes=$pinsure_obj->getInsuranceClassInfoObject('class_nr,name,LD_var AS "LD_var"');

/* Create new person object */
$person_obj=new Person($pid);
/* Create encounter object */
$encounter_obj=new Encounter($encounter_nr);
/* Get all encounter classes */
$encounter_classes=$encounter_obj->AllEncounterClassesObject();
/* Create eComBill object */
$eComBill_obj = new eComBill;
/* Create personell object */
$personell_obj = new Personell;



if($pid!='' || $encounter_nr!=''){

	/* Get the patient global configs */
	$glob_obj=new GlobalConfig($GLOBAL_CONFIG);
	$glob_obj->getConfig('patient_%');
	$glob_obj->getConfig('person_photo_path');
	$glob_obj->getConfig('encounter_%');
	$glob_obj->getConfig('show_billable_items');
	$glob_obj->getConfig('show_doctors_list');

	if(!($GLOBAL_CONFIG['patient_service_care_hide'] ?? '')){
		/* Get the care service classes*/
		$care_service=$encounter_obj->AllCareServiceClassesObject();
	}
	if(!($GLOBAL_CONFIG['patient_service_room_hide'] ?? '')){
		/* Get the room service classes */
		$room_service=$encounter_obj->AllRoomServiceClassesObject();
	}
	if(!($GLOBAL_CONFIG['patient_service_att_dr_hide'] ?? '')){
		/* Get the attending doctor service classes */
		$att_dr_service=$encounter_obj->AllAttDrServiceClassesObject();
	}

	/* Check whether config path exists, else use default path */
	$photo_path = (is_dir($root_path.($GLOBAL_CONFIG['person_photo_path'] ?? ''))) ? ($GLOBAL_CONFIG['person_photo_path'] ?? '') : $default_photo_path;

	if ($pid)
	{
		/* Check whether the person is currently admitted. If yes jump to display admission data */
		if(!$update&&$encounter_nr=$encounter_obj->isPIDCurrentlyAdmitted($pid)){
			/* Admit clicked for a patient who already has an open
			   encounter (e.g. admitted via Visit-Outpatient earlier):
			   there is nothing new to admit, so complete the
			   appointment against the open encounter instead of
			   bouncing to admission data with the appointment still
			   pending. POST-only (the Admit button is a POST form,
			   CSRF-checked centrally); a plain GET never writes. */
			$appt_done=0;
			if(!empty($appt_nr)
				&& strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET')==='POST'){
				require_once($root_path.'include/care_api_classes/class_appointment.php');
				$appt_obj=new Appointment();
				$appt_row=$appt_obj->getAppointment((int)$appt_nr);
				if($appt_row && (int)$appt_row['pid']===(int)$pid
					&& ($appt_row['appt_status'] ?? '')==='pending'
					&& $encounter_obj->markAppointmentDone((int)$appt_nr,
						(int)($encounter_class_nr ?? $appt_row['encounter_class_nr']),
						(int)$encounter_nr)){
					$appt_done=1;
				}
			}
			header('Location:aufnahme_daten_zeigen.php'.URL_REDIRECT_APPEND.'&encounter_nr='.(int)$encounter_nr.'&origin=admit&sem=isadmitted&target=entry'
				.'&diag_pid='.(int)$pid.'&diag_appt_nr='.(int)($appt_nr ?? 0)
				.'&diag_appt_done='.$appt_done);
			exit;
		}

		/* Get the related insurance data */
		$p_insurance=$pinsure_obj->getPersonInsuranceObject($pid);
		if($p_insurance==false) {
			$insurance_show=true;
		} else {
			if(!$p_insurance->RecordCount()) {
				$insurance_show=true;
			} elseif ($p_insurance->RecordCount()==1){
				$buffer= $p_insurance->FetchRow();
				extract($buffer);
				$insurance_show=true;
				$insurance_firm_name=$pinsure_obj->getFirmName($insurance_firm_id);
			} else { $insurance_show=false;}
		}


		# !empty(): $forcesave defaults to int 0 and 0!='' is true
		# in PHP 8, which would enter this save branch on plain
		# navigation GETs (see the write-gate note above).
		if (($mode=='save') || !empty($forcesave)) {
			foreach(array('pid','encounter_class_nr','encounter_type','current_ward_nr','current_room_nr','current_dept_nr','insurance_nr','insurance_class_nr','insurance_firm_id','referrer_diagnosis','referrer_dr','referrer_notes','encoder') as $f) if(!isset($_POST[$f]) && isset($_REQUEST[$f])) $_POST[$f]=$_REQUEST[$f];
			if(empty($_POST['pid']) && !empty($pid)) $_POST['pid']=$pid;
			if(!isset($encoder) || $encoder==='') $encoder=$_POST['encoder'] ?? ($_SESSION['sess_user_name'] ?? '');
			if(!isset($insurance_nr)) $insurance_nr=$_POST['insurance_nr'] ?? '';
			if(!isset($encounter_class_nr)) $encounter_class_nr=$_POST['encounter_class_nr'] ?? '';
			if(!$forcesave) {
				//clean and check input data variables
				/**
				*  $error = 1 will cause to show the "save anyway" override button to save the incomplete data
				*  $error = 2 will cause to force the user to enter a data in an input element (no override allowed)
				*/

				//gjergji
				//added the possibility to upload foto here
				// Create image object
				include_once($root_path.'include/care_api_classes/class_image.php');
				$img_obj = new Image();
				$picext='';
				$valid_image=false;
				$photo_filename='';
				$photo_path = $default_photo_path; // ensure photo path is set
				if(!empty($_FILES['photo_filename']) && (int)($_FILES['photo_filename']['size'] ?? 0) > 0 && $img_obj->isValidUploadedImage($_FILES['photo_filename'])){
					$valid_image=TRUE;
					# Get the file extension
					$picext=$img_obj->UploadedImageMimeType();
				}

				if ($valid_image){
					# Compose the new filename
					$photo_filename=$pid.'.'.$picext;
					# Save the file
					$img_obj->saveUploadedImage($_FILES['photo_filename'],$root_path.$photo_path.'/',$photo_filename);
					$person_obj->setPhotoFilename($pid,$photo_filename);
				}

				//end : gjergji
				$encoder=trim($encoder);
				/*if($encoder=='') $encoder=$_SESSION['sess_user_name'];

				$referrer_diagnosis=trim($referrer_diagnosis);
				if ($referrer_diagnosis=='') { $errordiagnose=1; $error=1; $errornum++; };

				$referrer_dr=trim($referrer_dr);
				if ($referrer_dr=='') { $errorreferrer=1; $error=1; $errornum++;};

				$referrer_recom_therapy=trim($referrer_recom_therapy);
				if ($referrer_recom_therapy=='') { $errortherapie=1; $error=1; $errornum++;};

				$referrer_notes=trim($referrer_notes);
				if ($referrer_notes=='') { $errorbesonder=1; $error=1; $errornum++;};

				$encounter_class_nr=trim($encounter_class_nr);
				if ($encounter_class_nr=='') { $errorstatus=1; $error=1; $errornum++;};*/

				if($insurance_show) {
					if(trim($insurance_nr) &&  trim($insurance_firm_name)=='') { $error_ins_co=1; $error=1; $errornum++;}
				}
			}



			if(!$error) {
				if(!($GLOBAL_CONFIG['patient_service_care_hide'] ?? '')){
					if(!empty($sc_care_start)) $sc_care_start=formatDate2STD($sc_care_start,$date_format);
					if(!empty($sc_care_end)) $sc_care_end=formatDate2STD($sc_care_end,$date_format);
					$care_class=compact('sc_care_nr','sc_care_class_nr', 'sc_care_start', 'sc_care_end','encoder');
				}
				if(!($GLOBAL_CONFIG['patient_service_room_hide'] ?? '')){
					if(!empty($sc_room_start)) $sc_room_start=formatDate2STD($sc_room_start,$date_format);
					if(!empty($sc_room_end)) $sc_room_end=formatDate2STD($sc_room_end,$date_format);
					$room_class=compact('sc_room_nr','sc_room_class_nr', 'sc_room_start', 'sc_room_end','encoder');
				}
				if(!($GLOBAL_CONFIG['patient_service_att_dr_hide'] ?? '')){
					if(!empty($sc_att_dr_start)) $sc_att_dr_start=formatDate2STD($sc_att_dr_start,$date_format);
					if(!empty($sc_att_dr_end)) $sc_att_dr_end=formatDate2STD($sc_att_dr_end,$date_format);
					$att_dr_class=compact('sc_att_dr_nr','sc_att_dr_class_nr','sc_att_dr_start', 'sc_att_dr_end','encoder');
				}
				if (($GLOBAL_CONFIG['show_doctors_list'] ?? '') && $encounter_class_nr == 2){
					if(!$update)
						if(!empty($referred_dr_list) ) { $_POST['referrer_dr'] = $referred_dr_list; }
						else { $_POST['referrer_dr'] = '0'; }
				}

				if($update || $encounter_nr) {
					//echo formatDate2STD($geburtsdatum,$date_format);
					$itemno=$itemname;
					$_POST['modify_id']=$encoder;
					if(($_POST['encounter_class_nr'] ?? '')=='1'){
						$_POST['status']='in_ward'; unset($_POST['in_ward']); $_POST['in_dept']=0; $_POST['current_dept_nr']=0; /* preserve in_ward: 1=bed assigned, 0=waiting */
					}elseif(($_POST['encounter_class_nr'] ?? '')=='2'){
						$_POST['status']='in_dept'; $_POST['in_ward']=0; $_POST['in_dept']=1; $_POST['current_ward_nr']=0; $_POST['current_room_nr']=0;
					}
					$_POST['history']=SqlExpr::concatSelf('history',"\n Update: ".date('Y-m-d H:i:s')." = $encoder");
					if(isset($_POST['encounter_nr'])) unset($_POST['encounter_nr']);
					if(isset($_POST['pid'])) unset($_POST['pid']);

					$encounter_obj->setDataArray($_POST);
					if($encounter_obj->updateEncounterFromInternalArray($encounter_nr)) {
						/* Save the service classes */
						if(!($GLOBAL_CONFIG['patient_service_care_hide'] ?? '')){
							$encounter_obj->updateCareServiceClass($care_class);
						}
						if(!($GLOBAL_CONFIG['patient_service_room_hide'] ?? '')){
							$encounter_obj->updateRoomServiceClass($room_class);
						}
						if(!($GLOBAL_CONFIG['patient_service_att_dr_hide'] ?? '')){
							$encounter_obj->updateAttDrServiceClass($att_dr_class);
						}
						header("Location: aufnahme_daten_zeigen.php".URL_REDIRECT_APPEND."&encounter_nr=$encounter_nr&origin=admit&target=entry&newdata=$newdata");
						exit;
					}

				} else {

					$newdata=1;
					/* Determine the format of the encounter number */
					if(($GLOBAL_CONFIG['encounter_nr_fullyear_prepend'] ?? '')) $ref_nr=(int)date('Y').($GLOBAL_CONFIG['encounter_nr_init'] ?? '');
					else $ref_nr=($GLOBAL_CONFIG['encounter_nr_init'] ?? '');
					//echo $ref_nr;
					switch(($_POST['encounter_class_nr'] ?? '')) {
						case '1': $_POST['encounter_nr']=$encounter_obj->getNewEncounterNr($ref_nr+($GLOBAL_CONFIG['patient_inpatient_nr_adder'] ?? ''),1);
						break;
						case '2': $_POST['encounter_nr']=$encounter_obj->getNewEncounterNr($ref_nr+($GLOBAL_CONFIG['patient_outpatient_nr_adder'] ?? ''),2);
					}

					$_POST['encounter_date']=date('Y-m-d H:i:s');
					$_POST['modify_id']=$encoder;
					//$_POST['modify_time']='NULL';
					$_POST['create_id']=$encoder;
					$_POST['create_time']=date('YmdHis');
					$_POST['history']='Create: '.date('Y-m-d H:i:s').' = '.$encoder;
					/* Location flags: without in_ward/in_dept the new
					   encounter is invisible in ward/department lists
					   and its admission-data options render muted
					   (data_entry=false). status alone is not read
					   by those checks. Class 1=inpatient, 2=outpatient. */
					if(($_POST['encounter_class_nr'] ?? '')=='1') {
						$_POST['status']='in_ward';
						$_POST['in_ward']=0 /* waiting for bed; 1 only when nursing assigns bed */;
						$_POST['in_dept']=0;
						$_POST['current_dept_nr']=0;
					} else {
						$_POST['status']='in_dept';
						$_POST['in_ward']=0;
						$_POST['in_dept']=1;
						$_POST['current_ward_nr']=0;
						$_POST['current_room_nr']=0;
					}
					$_POST['encounter_status']='disallow_cancel';


					$encounter_obj->setDataArray($_POST);
					if($encounter_obj->insertDataFromInternalArray()) {
						/* Get last insert id */
						if($dbtype=='mysqli') {
							//$encounter_nr = $db->Insert_ID();
							$encounter_nr = $encounter_obj->buffer_array['encounter_nr'];
						}else{
							$encounter_nr = $encounter_obj->postgre_Insert_ID($dbtable,'encounter_nr',$db->Insert_ID());
						}
						# If appointment number available, mark appointment as "done"
						if(isset($appt_nr) && $appt_nr) $encounter_obj->markAppointmentDone($appt_nr,($_POST['encounter_class_nr'] ?? ''),$encounter_nr);
						if (($GLOBAL_CONFIG['show_billable_items'] ?? '') && $encounter_class_nr == 2 ){
							if(!empty($billable_item_list)) {
								$itemPrice = $eComBill_obj->listServiceItemsByCode($billable_item_list);
								$itemUnitCost = $itemPrice->Fields("item_unit_cost");
								$eComBill_obj->createBillItem($encounter_nr,$billable_item_list,$itemUnitCost,1,$itemUnitCost,date('Y-m-d H:i:s'));
							}
						}
						//echo $encounter_obj->getLastQuery();
						header("Location: aufnahme_daten_zeigen.php".URL_REDIRECT_APPEND."&encounter_nr=$encounter_nr&origin=admit&target=entry&newdata=$newdata");
						exit;
					}else{
						echo $LDDbNoSave;
					}

				}// end of if(update) else()
			}	// end of if($error)
		} // end of if($mode)

	}elseif($encounter_nr!='') {
		/* Load encounter data */
		$encounter_obj->loadEncounterData();
		if($encounter_obj->is_loaded) {
			$zeile=$encounter_obj->encounter;
			//load data
			extract($zeile);

			// Get insurance firm name
			$insurance_firm_name=$pinsure_obj->getFirmName($insurance_firm_id);

			/* GEt the patient's services classes */

			if(!empty($GLOBAL_CONFIG['patient_financial_class_single_result'])) $encounter_obj->setSingleResult(true);

			if(!($GLOBAL_CONFIG['patient_service_care_hide'] ?? '')){
				if($buff=$encounter_obj->CareServiceClass()){
					while($care_class=$buff->FetchRow()){
						extract($care_class);
					}
					reset($care_class);
				}
			}
			if(!($GLOBAL_CONFIG['patient_service_room_hide'] ?? '')){
				if($buff=$encounter_obj->RoomServiceClass()){
					while($room_class=$buff->FetchRow()){
						extract($room_class);
					}
					reset($room_class);
				}
			}
			if(!($GLOBAL_CONFIG['patient_service_att_dr_hide'] ?? '')){
				if($buff=$encounter_obj->AttDrServiceClass()){
					while($att_dr_class=$buff->FetchRow()){
						extract($att_dr_class);
					}
					reset($att_dr_class);
				}
			}
		}

	}

	if(!$encounter_nr||$encounter_class_nr==1){
		# Load all  wards info
		$ward_obj=new Ward;
		$items='nr,name,dept_nr';
		$ward_info=$ward_obj->getAllWardsItemsObject($items);
	}
	if(!$encounter_nr||$encounter_class_nr==2){
		# Load all medical departments
		include_once($root_path.'include/care_api_classes/class_department.php');
		$dept_obj=new Department;
		$all_meds=$dept_obj->getAllMedicalObject();
	}

	$person_obj->setPID($pid);
	if($data=$person_obj->BasicDataArray($pid)){
		//foreach($data as $x=>$v)	${$x}=$v;
		extract($data);
	}

	# Prepare the photo filename
	include_once($root_path.'include/core/inc_photo_filename_resolve.php');
	/* Get the citytown name */
	$addr_citytown_name=$person_obj->CityTownName($addr_citytown_nr);

}
# Prepare text and resolve the numbers
include_once($root_path.'include/core/inc_patient_encounter_type.php');

# Prepare the title
if($encounter_nr) $headframe_title = "$headframe_title $headframe_append ";

# Prepare onLoad JS code
if(!$encounter_nr && !$pid) {
	$sOnLoadJs ='onLoad="if(document.searchform.searchkey.focus) document.searchform.searchkey.focus();"';
} else {
	$sOnLoadJs ='';
}


# Start Smarty templating here
/**
 * LOAD Smarty
 */
# Note: it is advisable to load this after the inc_front_chain_lang.php so
# that the smarty script can use the user configured template theme

require_once($root_path.'gui/smarty_template/smarty_care.class.php');
$smarty = new smarty_care('common');
require_once($root_path.'include/core/inc_default_smarty_values.php');

# Title in the toolbar
$smarty->assign('sWindowTitle',care2x_h($headframe_title));
$smarty->assign('sToolbarTitle',care2x_h($headframe_title));
$smarty->assign('sTitleImage','<img '.createComIcon($root_path,'patdata.gif','0').'>');
# href for help button
$smarty->assign('pbHelp',"javascript:gethelp('admission_how2new.php')");

$smarty->assign('breakfile',$breakfile);

# Window bar title
$smarty->assign('title',$headframe_title);

# Onload Javascript code
$smarty->assign('sOnLoadJs',$sOnLoadJs);

# href for help button
$smarty->assign('pbHelp',"javascript:gethelp('person_admit.php')");

# Hide the return button
$smarty->assign('pbBack',FALSE);


# Start collectiong extra Javascript code
ob_start();

# If  pid exists, output the form checker javascript
if(isset($pid) && $pid){

	?>

<script language="javascript">
<!--

function chkform(d) {
	encr=<?php if ($encounter_class_nr) {echo (int)($encounter_class_nr); } else {echo '0';} ?>;
	if(d.encounter_class_nr[0]&&d.encounter_class_nr[1]&&!d.encounter_class_nr[0].checked&&!d.encounter_class_nr[1].checked){
		alert(<?php echo json_encode($LDPlsSelectAdmissionType ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		return false;
	}
	/*
	else if(d.encounter_class_nr[0]&&d.encounter_class_nr[0].checked&&!d.current_ward_nr.value){
		alert(<?php echo json_encode($LDPlsSelectWard ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.current_ward_nr.focus();
		return false;
	}else if(d.encounter_class_nr[1]&&d.encounter_class_nr[1].checked&&!d.current_dept_nr.value){
		alert(<?php echo json_encode($LDPlsSelectDept ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.current_dept_nr.focus();
		return false;
	}else if(!d.encounter_class_nr[0]&&encr==1&&!d.current_ward_nr.value){
		alert(<?php echo json_encode($LDPlsSelectWard ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.current_ward_nr.focus();
		return false;
	}else if(!d.encounter_class_nr[1]&&encr==2&&!d.current_dept_nr.value){
		alert(<?php echo json_encode($LDPlsSelectDept ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.current_dept_nr.focus();
		return false;
	}
	else if(d.referrer_diagnosis.value==""){
		alert(<?php echo json_encode($LDPlsEnterRefererDiagnosis ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.referrer_diagnosis.focus();
		return false;
	}else if(d.referrer_dr.value==""){
		alert(<?php echo json_encode($LDPlsEnterReferer ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.referrer_dr.focus();
		return false;
	}else if(d.referrer_recom_therapy.value==""){
		alert(<?php echo json_encode($LDPlsEnterRefererTherapy ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.referrer_recom_therapy.focus();
		return false;
	}else if(d.referrer_notes.value==""){
		alert(<?php echo json_encode($LDPlsEnterRefererNotes ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.referrer_notes.focus();
		return false;
	}*/
	else if(d.encoder.value==""){
		alert(<?php echo json_encode($LDPlsEnterFullName ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.encoder.focus();
		return false;
	}else{
		return true;
	}
}
function resolveLoc(){
	d=document.aufnahmeform;
	if(d.encounter_class_nr[0].checked==true) d.current_dept_nr.selectedIndex=0;
		else d.current_ward_nr.selectedIndex=0;
}

<?php require($root_path.'include/core/inc_checkdate_lang.php'); ?>

-->
</script>
<?php

} // End of if(isset(pid))

require('./include/js_popsearchwindow.inc.php');

$sTemp = ob_get_contents();
ob_end_clean();

$smarty->append('JavaScript',$sTemp);

# Load tabs
$target='entry';

$parent_admit = TRUE;

include('./gui_bridge/default/gui_tabs_patadmit.php');

# If the origin is admission link, show the search prompt
if(!isset($pid) || !$pid){

	# Set color values for the search mask
	$searchmask_bgcolor="#f3f3f3";
	$searchprompt=$LDEntryPrompt;
	$entry_block_bgcolor='#fff3f3';
	$entry_body_bgcolor='#ffffff';

	$smarty->assign('entry_border_bgcolor','#6666ee');

	$smarty->assign('sSearchPromptImg','<img '.createComIcon($root_path,'angle_down_l.gif','0','',TRUE).'>');

	$smarty->assign('LDPlsSelectPatientFirst',$LDPlsSelectPatientFirst);
	$smarty->assign('sMascotImg','<img '.createMascot($root_path,'mascot1_l.gif','0','absmiddle').'>');

	# Start buffering the searchmask

	ob_start();

	$search_script='patient_register_search.php';
	$user_origin='admit';
	include($root_path.'include/core/inc_patient_searchmask.php');

	$sTemp = ob_get_contents();

	ob_end_clean();

	$smarty->assign('sSearchMask',$sTemp);
	$smarty->assign('sWarnIcon','<img '.createComIcon($root_path,'warn.gif','0','absmiddle',TRUE).'>');
	$smarty->assign('LDRedirectToRegistry',$LDRedirectToRegistry);

}else{

	$smarty->assign('bSetAsForm',TRUE);
	$smarty->assign('LDPlsSelectPatientFirst',False);

	if($error > 0){
		$smarty->assign('error',TRUE);
		$smarty->assign('sMascotImg','<img '.createMascot($root_path,'mascot1_r.gif','0','bottom').' align="absmiddle">');

		if ($errornum>1) $smarty->assign('LDError',$LDErrorS);
		else 	$smarty->assign('LDError',$LDError);
	}

	$smarty->assign('LDCaseNr',$LDCaseNr);
	$smarty->assign('thisfile',$thisfile);
	if(isset($encounter_nr) && $encounter_nr) 	$smarty->assign('encounter_nr',(int)($encounter_nr));
	else  $smarty->assign('encounter_nr','<font color="red">'.$LDNotYetAdmitted.'</font>');

	$smarty->assign('img_source',"<img $img_source>");
	//gjergji
	if ($photo_filename=='' || $photo_filename=='nopic' || !file_exists($root_path.$default_photo_path.'/'.$photo_filename)){
		$smarty->assign('sFileBrowserInput','<input name="photo_filename" type="file" size="15"   onChange="showpic(this)" value="'.care2x_h($photo_filename).'">');
	}
	//end : gjergji
	$smarty->assign('LDAdmitDate',$LDAdmitDate);
	$smarty->assign('sEncBarcode',"<img src='".$root_path."classes/barcode/image.php?code=".(int)($encounter_nr)."&style=68&type=I25&width=180&height=40&xres=2&font=5' border=0>");
	$smarty->assign('sHiddenBarcode',False);
	if(isset($encounter_nr)) {
		$smarty->assign('sAdmitDate',care2x_h(@formatDate2Local(date('Y-m-d'),$date_format)));
	}
	$smarty->assign('LDAdmitTime',$LDAdmitTime);
	if(isset($encounter_nr))  $smarty->assign('sAdmitTime',care2x_h(@convertTimeToLocal(date('H:i:s'))));

# If person is dead show a black cross and assign death date

	if(isset($death_date) && $death_date != DBF_NODATE){
		$smarty->assign('sCrossImg','<img '.createComIcon($root_path,'blackcross_sm.gif','0','',TRUE).'>');
		$smarty->assign('sDeathDate',care2x_h(@formatDate2Local($death_date,$date_format)));
	} else {
		$smarty->assign('sCrossImg','');
		$smarty->assign('sDeathDate','');
	}

	$smarty->assign('LDTitle',$LDTitle);
	$smarty->assign('title',$title);
	$smarty->assign('LDLastName',$LDLastName);
	$smarty->assign('name_last',$name_last);
	$smarty->assign('LDFirstName',$LDFirstName);
	$smarty->assign('name_first',$name_first);
	$smarty->assign('LDAdmitShowTypeInput',$LDAdmitShowTypeInput);
	# Set a row span counter, initialize with 6
	$iRowSpan = 6;

	if($GLOBAL_CONFIG['patient_name_2_show']&&$name_2){
		$smarty->assign('LDName2',$LDName2);
		$smarty->assign('name_2',$name_2);
		$iRowSpan++;
	} else {
		$smarty->assign('LDName2','');
		$smarty->assign('name_2','');
	}

	if($GLOBAL_CONFIG['patient_name_3_show']&&$name_3){
		$smarty->assign('LDName3',$LDName3);
		$smarty->assign('name_3',$name_3);
		$iRowSpan++;
	} else {
		$smarty->assign('LDName3','');
		$smarty->assign('name_3','');
	}

	if(($GLOBAL_CONFIG['patient_name_middle_show'] ?? '')&&$name_middle){
		$smarty->assign('LDNameMid',$LDNameMid);
		$smarty->assign('name_middle',$name_middle);
		$iRowSpan++;
	} else {
		$smarty->assign('LDNameMid','');
		$smarty->assign('name_middle','');
	}
	$smarty->assign('sRowSpan',"rowspan=\"".care2x_h($iRowSpan)."\"");

	$smarty->assign('LDBday',$LDBday);
	$smarty->assign('sBdayDate',care2x_h(@formatDate2Local($date_birth,$date_format)));

	$smarty->assign('LDSex',$LDSex);
	if($sex=='m') $smarty->assign('sSexType',$LDMale);
	elseif($sex=='f') $smarty->assign('sSexType',$LDFemale);

	$smarty->assign('LDBloodGroup',$LDBloodGroup);
	if($blood_group){
		$buf='LD'.$blood_group;
		$smarty->assign('blood_group',${$buf});
	}

	$smarty->assign('LDAddress',$LDAddress);

	$smarty->assign('addr_str',$addr_str);
	$smarty->assign('addr_str_nr',$addr_str_nr);
	$smarty->assign('addr_zip',$addr_zip);
	$smarty->assign('addr_citytown_name',$addr_citytown_name);
	//start gjergji
	//simple admission type, how the patietnt came in
	if(!isset($admit_type)) {
		$enc_type = $encounter_obj->getEncounterType();
		$sTemp = '<select name="admit_type">';
		while( $typeResults = $enc_type->FetchRow()) {
			$sTemp .= '<option value="' . (int)($typeResults['type_nr']) . '">' . care2x_h($typeResults['name']) . '</option>';
		}
		$sTemp .= "</select>";
	} else {
		$enc_type = $encounter_obj->getEncounterType();
		while( $typeResults = $enc_type->FetchRow()) {
			if($typeResults['type_nr'] == $admit_type )$sTemp = $typeResults['name'] ;
		}
	}
	$smarty->assign('sAdmitShowTypeInput',$sTemp);
	//end : simple admission type, how the patietnt came in
	//start simple triage
	$smarty->assign('sAdmitTriageWhite','White');
	$smarty->assign('sAdmitTriageGreen','Green');
	$smarty->assign('sAdmitTriageYellow','Yellow');
	$smarty->assign('sAdmitTriageRed','Red');
	$smarty->assign('sAdmitTriageChecked', isset($triage)?$triage:'');
	$smarty->assign('sAdmitTriage','');
	$smarty->assign('sDeptInput','');
	$smarty->assign('LDShowTriageData','');
	//end simple triage
	//end : gjergji
	$smarty->assign('LDAdmitClass',$LDAdmitClass);

	if(is_object($encounter_classes)){
		$sTemp = '';
		while($result=$encounter_classes->FetchRow()) {
			$LD=$result['LD_var'];
			if($encounter_nr ){ # If admitted, freeze encounter class
				if ($encounter_class_nr==$result['class_nr']){
					if(isset(${$LD})&&!empty(${$LD})) $sTemp = $sTemp.${$LD};
					else $sTemp = $sTemp.$result['name'];
					$sTemp = $sTemp.'<input name="encounter_class_nr" type="hidden"  value="'.(int)($encounter_class_nr).'">';
					break;
				}
			}else{
				$sTemp = $sTemp.'<input name="encounter_class_nr" onClick="resolveLoc()" type="radio"  value="'.(int)($result['class_nr']).'" ';
				if($encounter_class_nr==$result['class_nr']) $sTemp = $sTemp.'checked';
				$sTemp = $sTemp.'>';

				if(isset(${$LD})&&!empty(${$LD})) $sTemp = $sTemp.${$LD};
				else $sTemp = $sTemp.$result['name'];
			}
		}
		$smarty->assign('sAdmitClassInput',$sTemp);
	}

	# If no encounter nr or inpatient, show ward/station info, 1 = inpatient
	if( $encounter_class_nr == 1 ) {

		if ($encounter_class_nr==1) $smarty->assign('LDWard',"<font color=red>$LDWard</font>");
		$smarty->assign('LDDepartment','');
		$smarty->assign('LDWard',$LDWard);
		$sTemp = '';
		if(isset($in_ward)){
			while($station=$ward_info->FetchRow()){
				if(isset($current_ward_nr)&&($current_ward_nr==$station['nr'])){
					$sTemp = $sTemp.$station['name'];
					$sTemp = $sTemp.'<input name="current_ward_nr" type="hidden"  value="'.(int)($current_ward_nr).'">';
					break;
				}
			}
		}else{
			$sTemp = $sTemp.'<select name="current_ward_nr"><option value=""></option>';
			if(!empty($ward_info) && $ward_info->RecordCount()){
				while($station=$ward_info->FetchRow()){
					//if(in_array($station['dept_nr'],$current_dept_nr)) {
						$sTemp = $sTemp.'<option value="'.(int)($station['nr']).'"'.((isset($current_ward_nr) && (int)$current_ward_nr==(int)$station['nr']) ? ' selected' : '').'>' . care2x_h($station['name']).'</option>';
					//}
				}
			}
			$sTemp = $sTemp.'</select>
							<font size=1><img '.createComIcon($root_path,'redpfeil_l.gif','0','',TRUE).'> '.$LDForInpatient.'</font>';
		}
		$smarty->assign('sWardInput',$sTemp);
	} else { // End of if no encounter nr
		# If no encounter nr or outpatient, show clinic/department info, 2 = outpatient
		if ($encounter_class_nr == 2) $smarty->assign('LDDepartment',"<font color=red>$LDDepartment</font>");
		else $smarty->assign('LDDepartment',"$LDDepartment");
		$smarty->assign('LDWard','');
		$sTemp = '';
		if(isset($in_dept)){
			while($deptrow=$all_meds->FetchRow()){
				if(isset($current_dept_nr)&&($current_dept_nr==$deptrow['nr'])){
					$sTemp = $sTemp.$deptrow['name_formal'];
					$sTemp = $sTemp.'<input name="current_dept_nr" type="hidden"  value="'.(int)($current_dept_nr).'">';
					break;
				}
			}
		}else{
			$sTemp = $sTemp.'<select name="current_dept_nr"><option value=""></option>';

			if(is_object($all_meds)){
				while($deptrow=$all_meds->FetchRow()){

					//if(in_array($deptrow['nr'],$current_dept_nr)) {
						$sTemp = $sTemp.'<option value="'.(int)($deptrow['nr']).'"'.((isset($current_dept_nr) && !is_array($current_dept_nr) && (int)$current_dept_nr==(int)$deptrow['nr']) ? ' selected' : '').'>';
						if($deptrow['LD_var']!='') $sTemp = $sTemp.${$deptrow['LD_var']};
						else $sTemp = $sTemp.$deptrow['name_formal'];
						$sTemp = $sTemp.'</option>';
					//}
				}
			}
			$sTemp = $sTemp.'</select><font size=1><img '.createComIcon($root_path,'redpfeil_l.gif','0','',TRUE).'> '.$LDForOutpatient.'</font>';
		}
		$smarty->assign('sDeptInput',$sTemp);
	} // End of if no encounter nr

	if (!isset($referrer_diagnosis)) {$referrer_diagnosis='';}
	if (!isset($referrer_dr)) {$referrer_dr='';}
	if (!isset($referrer_recom_therapy)) {$referrer_recom_therapy='';}
	if (!isset($referrer_notes)) {$referrer_notes='';}
	$smarty->assign('LDDiagnosis',$LDDiagnosis);
	$smarty->assign('referrer_diagnosis','<input name="referrer_diagnosis" type="text" size="60" value="'.care2x_h($referrer_diagnosis).'">');
	$smarty->assign('LDRecBy',$LDRecBy);
	$smarty->assign('referrer_dr','<input name="referrer_dr" type="text" size="60" value="'.care2x_h($referrer_dr).'">');
	$smarty->assign('LDTherapy',$LDTherapy);
	$smarty->assign('referrer_recom_therapy','<input name="referrer_recom_therapy" type="text" size="60" value="'.care2x_h($referrer_recom_therapy).'">');
	$smarty->assign('LDSpecials',$LDSpecials);
	$smarty->assign('referrer_notes','<input name="referrer_notes" type="text" size="60" value="'.care2x_h($referrer_notes).'">');

	if(($GLOBAL_CONFIG['kwamoja_database'] ?? '')!='') {
		$smarty->assign('LDBillingClass',False);
		$smarty->assign('LDInsuranceCompany',True);
		if (isset($errorinsclass)) $smarty->assign('LDBillType',"<font color=red>$LDBillType</font>");
		else  $smarty->assign('LDBillType',$LDBillType);

		$sTemp = '';
		if(is_object($insurance_classes)){
			while($result=$insurance_classes->FetchRow()) {

				$sTemp = $sTemp.'<input name="insurance_class_nr" type="radio"  value="'.(int)($result['class_nr']).'" ';
				if(isset($insurance_class_nr) and $insurance_class_nr==$result['class_nr']) $sTemp = $sTemp.'checked';
				$sTemp = $sTemp.'>';

				$LD=$result['LD_var'];
				if(isset(${$LD})&&!empty(${$LD})) $sTemp = $sTemp.${$LD};
				else $sTemp = $sTemp.$result['name'];
			}
		}
		$smarty->assign('sBillTypeInput',$sTemp);
		$sTemp = '';
		if (isset($error_ins_nr)) $smarty->assign('LDInsuranceNr',"<font color=red>$LDInsuranceNr</font>");
		else  $smarty->assign('LDInsuranceNr',$LDInsuranceNr);
		if(isset($insurance_nr) && $insurance_nr) $sTemp = $insurance_nr;
		$smarty->assign('insurance_nr','<input name="insurance_nr" type="text" size="60" value="'.$sTemp.'">');

		$sTemp = '';
		if(isset($insurance_firm_name)) $sTemp = $insurance_firm_name;
		if (isset($error_ins_co)) $smarty->assign('LDInsuranceCo',"<font color=red>$LDInsuranceCo</font>");
		else $smarty->assign('LDInsuranceCo',$LDInsuranceCo);

		$sBuffer ="<a href=\"javascript:popSearchWin('insurance','aufnahmeform.insurance_firm_id','aufnahmeform.insurance_firm_name')\"><img ".createComIcon($root_path,'l-arrowgrnlrg.gif','0','',TRUE)."></a>";
		$smarty->assign('insurance_firm_name','<input name="insurance_firm_name" type="text" size="60" value="'.$sTemp.'">'.$sBuffer);
	} else {
		$smarty->assign('LDBillingClass',False);
		$smarty->assign('LDInsuranceCompany',False);
		$smarty->assign('LDBillType','');
		$smarty->assign('sBillTypeInput','');
		$smarty->assign('LDInsuranceNr','');
		$smarty->assign('insurance_nr','');
		$smarty->assign('LDInsuranceCo','');
		$smarty->assign('insurance_firm_name','');
	}

	if (!($GLOBAL_CONFIG['patient_service_care_hide'] ?? '')&& is_object($care_service)){
		$smarty->assign('LDCareServiceClass',$LDCareServiceClass);
		$sTemp = '';

		$sTemp = $sTemp.'<select name="sc_care_class_nr" >';

		while($buffer=$care_service->FetchRow()){
			$sTemp = $sTemp.'
						<option value="'.(int)($buffer['class_nr']).'" ';
			if($sc_care_class_nr==$buffer['class_nr']) $sTemp = $sTemp.'selected';
			$sTemp = $sTemp.'>';
			if(empty(${$buffer['LD_var']})) $sTemp = $sTemp.$buffer['name'];
			else $sTemp = $sTemp.${$buffer['LD_var']};
			$sTemp = $sTemp.'</option>';
		}
		$sTemp = $sTemp.'</select>';

		$smarty->assign('sCareServiceInput',$sTemp);

		$smarty->assign('LDFrom',$LDFrom);
		$sTemp = '';
		if(!empty($sc_care_start)) $sTemp = @formatDate2Local($sc_care_start,$date_format);

		$smarty->assign('sCSFromInput','<input type="text" name="sc_care_start"  value="'.$sTemp.'" size=9 maxlength=10   onBlur="IsValidDate(this,\''.$date_format.'\')" onKeyUp="setDate(this,\''.$date_format.'\',\''.$lang.'\')">');
		$smarty->assign('LDTo',$LDTo);
		$sTemp = '';
		if(!empty($sc_care_end)) $sTemp = @formatDate2Local($sc_care_end,$date_format);
		$smarty->assign('sCSToInput','<input type="text" name="sc_care_end"  value="'.$sTemp.'"  size=9 maxlength=10   onBlur="IsValidDate(this,\''.$date_format.'\')" onKeyUp="setDate(this,\''.$date_format.'\',\''.$lang.'\')">');
		$smarty->assign('sCSHidden','<input type="hidden" name="sc_care_nr" value="'.care2x_h($sc_care_nr).'">');

	} else {
		$smarty->assign('LDCareServiceClass','');
		$smarty->assign('LDFrom','');
		$smarty->assign('LDTo','');
	}

	if (!($GLOBAL_CONFIG['patient_service_room_hide'] ?? '')&& is_object($room_service)){
		$smarty->assign('LDRoomServiceClass',$LDRoomServiceClass);
		$sTemp = '';

		$sTemp = $sTemp.'<select name="sc_room_class_nr" >';

		while($buffer=$room_service->FetchRow()){
			$sTemp = $sTemp.'
						<option value="'.(int)($buffer['class_nr']).'" ';
			if($sc_room_class_nr==$buffer['class_nr']) $sTemp = $sTemp.'selected';
			$sTemp = $sTemp.'>';
			if(empty(${$buffer['LD_var']})) $sTemp = $sTemp.$buffer['name'];
			else $sTemp = $sTemp.${$buffer['LD_var']};
			$sTemp = $sTemp.'</option>';
		}
		$sTemp = $sTemp.'</select>';

		$smarty->assign('sCareRoomInput',$sTemp);

		//$smarty->assign('LDFrom',$LDFrom);
		$sTemp = '';
		if(!empty($sc_room_start)) $sTemp = @formatDate2Local($sc_room_start,$date_format);

		$smarty->assign('sRSFromInput','<input type="text" name="sc_room_start"  value="'.$sTemp.'" size=9 maxlength=10   onBlur="IsValidDate(this,\''.$date_format.'\')" onKeyUp="setDate(this,\''.$date_format.'\',\''.$lang.'\')">');
		//$smarty->assign('LDTo',$LDTo);
		$sTemp = '';
		if(!empty($sc_room_end)) $sTemp = @formatDate2Local($sc_room_end,$date_format);
		$smarty->assign('sRSToInput','<input type="text" name="sc_room_end"  value="'.$sTemp.'"  size=9 maxlength=10   onBlur="IsValidDate(this,\''.$date_format.'\')" onKeyUp="setDate(this,\''.$date_format.'\',\''.$lang.'\')">');
		$smarty->assign('sRSHidden','<input type="hidden" name="sc_room_nr" value="'.care2x_h($sc_room_nr).'">');

	} else {
		$smarty->assign('LDRoomServiceClass',$LDRoomServiceClass);
		$smarty->assign('sCareRoomInput',$sTemp);
		$smarty->assign('sRSFromInput','');
		$smarty->assign('sRSToInput','');
		$smarty->assign('sRSHidden','');
	}

	if (!($GLOBAL_CONFIG['patient_service_att_dr_hide'] ?? '')&& is_object($att_dr_service)){
		$smarty->assign('LDAttDrServiceClass',$LDAttDrServiceClass);
		$sTemp = '';

		$sTemp = $sTemp.'<select name="sc_att_dr_class_nr" >';

		while($buffer=$att_dr_service->FetchRow()){
			$sTemp = $sTemp.'
						<option value="'.(int)($buffer['class_nr']).'" ';
			if($sc_att_dr_class_nr==$buffer['class_nr']) $sTemp = $sTemp.'selected';
			$sTemp = $sTemp.'>';
			if(empty(${$buffer['LD_var']})) $sTemp = $sTemp.$buffer['name'];
			else $sTemp = $sTemp.${$buffer['LD_var']};
			$sTemp = $sTemp.'</option>';
		}
		$sTemp = $sTemp.'</select>';

		$smarty->assign('sCareDrInput',$sTemp);

		$sTemp = '';
		if(!empty($sc_att_dr_start)) $sTemp = @formatDate2Local($sc_att_dr_start,$date_format);

		$smarty->assign('sDSFromInput','<input type="text" name="sc_att_dr_start"  value="'.$sTemp.'" size=9 maxlength=10   onBlur="IsValidDate(this,\''.$date_format.'\')" onKeyUp="setDate(this,\''.$date_format.'\',\''.$lang.'\')">');
		$sTemp = '';
		if(!empty($sc_att_dr_end)) $sTemp = @formatDate2Local($sc_att_dr_end,$date_format);
		$smarty->assign('sDSToInput','<input type="text" name="sc_att_dr_end"  value="'.$sTemp.'"  size=9 maxlength=10   onBlur="IsValidDate(this,\''.$date_format.'\')" onKeyUp="setDate(this,\''.$date_format.'\',\''.$lang.'\')">');
		$smarty->assign('sDSHidden','<input type="hidden" name="sc_att_dr_nr" value="'.care2x_h($sc_att_dr_nr).'">');

	} else {
		$smarty->assign('LDAttDrServiceClass','');
	}

	if (!empty($GLOBAL_CONFIG['show_billable_items']) && $encounter_class_nr == 2){
		$smarty->assign('LDAdmitBillItem',$LDAdmitBillItem);
		$eComBillItems = $eComBill_obj->listServiceItems();
		$eComBillsForPatient = $eComBill_obj->listBillsByEncounter($encounter_nr);

		if(isset($eComBillsForPatient) && !empty($eComBillsForPatient)) $bi = $eComBillsForPatient->Fields("bill_item_code");

		$sTemp = '';
		$sTemp = $sTemp.'<select name="billable_item_list"';
		if($update) $sTemp .= 'disabled="disabled"';
		$sTemp .= '>';

		while($buffer = $eComBillItems->FetchRow()){
			$sTemp = $sTemp.'
						<option value="'.care2x_h($buffer['item_code']).'" ';
			if($bi == $buffer['item_code']) $sTemp = $sTemp.'selected';
			$sTemp = $sTemp.'>';
			$sTemp = $sTemp . $buffer['item_code'] . ' - ' . $buffer['item_description'];
			$sTemp = $sTemp.'</option>';
		}
		$sTemp = $sTemp.'</select>';

		$smarty->assign('sBIFromInput',$sTemp);
		$smarty->assign('sDSHidden','<input type="hidden" name="billable_item_hidden" value="'.care2x_h($sc_billable_item).'">');
	} else {
		$smarty->assign('LDAdmitBillItem','');
	}

	if (!empty($GLOBAL_CONFIG['show_doctors_list']) && $encounter_class_nr == 2){
		$smarty->assign('LDAdmitDoctorRefered',$LDAdmitDoctorRefered);
		$personellItems = $personell_obj->_getAllPersonellByRole(17);

		$bufferBill = $encounter_obj->ReferredDoctor($encounter_nr);
		$tmpPersonell = $personell_obj->_getPersonellById($bufferBill);

		if(isset($tmpPersonell) && !empty($tmpPersonell)) $referred_dr = $tmpPersonell->Fields("personell_nr");

		$sTemp = '';
		$sTemp = $sTemp.'<select name="referred_dr_list"';
		if($update) $sTemp .= 'disabled="disabled"';
		$sTemp .= '>';
		while($buffer = $personellItems->FetchRow()) {
			$sTemp = $sTemp.'
						<option value="'.care2x_h($buffer['personell_nr']).'" ';
			if($referred_dr == $buffer['personell_nr']) $sTemp = $sTemp.'selected';
			$sTemp = $sTemp.'>';
			$sTemp = $sTemp . $buffer['name_first'] . ' ' . $buffer['name_last'];
			$sTemp = $sTemp.'</option>';
		}
		$sTemp = $sTemp.'</select>';

		$smarty->assign('sRefDrFromInput',$sTemp);
		$smarty->assign('sRefDrHidden','<input type="hidden" name="referred_dr_hidden" value="'.care2x_h($referred_dr).'">');
	} else {
		$smarty->assign('LDAdmitDoctorRefered','');
	}

	$smarty->assign('LDAdmitBy',$LDAdmitBy);
	if (empty($encoder)) $encoder = ($_COOKIE[$local_user.$sid] ?? '');
	$smarty->assign('encoder','<input  name="encoder" type="text" value="'.care2x_h($encoder).'" size="28" readonly>');

	if (!isset($appt_nr)) {$appt_nr='';}
	if (!isset($insurance_firm_id)) {$insurance_firm_id='';}
	if (!isset($insurance_show)) {$insurance_show='';}
	$sTemp = '<input type="hidden" name="pid" value="'.(int)($pid).'">
				<input type="hidden" name="encounter_nr" value="'.(int)($encounter_nr).'">
				<input type="hidden" name="appt_nr" value="'.care2x_h($appt_nr).'">
				<input type="hidden" name="sid" value="'.$sid.'">
				<input type="hidden" name="lang" value="'.$lang.'">
				<input type="hidden" name="mode" value="save">
				<input type="hidden" name="insurance_firm_id" value="'.care2x_h($insurance_firm_id).'">
				<input type="hidden" name="insurance_show" value="'.care2x_h($insurance_show).'">
				<input type="hidden" name="MAX_FILE_SIZE" value="1000000">'; // <-- this line gjergji

	if($update) $sTemp = $sTemp.'<input type="hidden" name=update value=1>';

	$smarty->assign('sHiddenInputs',$sTemp);

	$smarty->assign('pbSave',createCssSubmitButton($LDSave,'','',array('title'=>$LDSaveData)));

	$smarty->assign('pbRegData',createCssButton($LDRegistration,'patient_register_show.php'.URL_APPEND.'&pid='.(int)($pid),array('title'=>$LDRegistration)));
	$smarty->assign('pbCancel',createCssButton($LDCancel,$breakfile,array('title'=>$LDCancelClose)));
	// Reset capsule intentionally not shown (pbRefresh stays empty)
	$smarty->assign('pbRefresh','');
	if($error==1) {
		$smarty->assign('sErrorHidInputs','<input type="hidden" name="forcesave" value="1">'.createCssSubmitButton($LDForceSave));
	} else {
		$smarty->assign('sErrorHidInputs','');
	}
	$smarty->assign('sUpdateHidInputs','');
	$smarty->assign('is_discharged',False);
	$smarty->assign('error',$error);

	if (!($newdata)) {

		$sTemp = '
		<form action='.$thisfile.' method=post>
		<input type="hidden" name=sid value='.$sid.'>
		<input type="hidden" name=patnum value="">
		<input type="hidden" name="lang" value="'.$lang.'">
		'.createCssSubmitButton($LDNewForm).'
		</form>';

		$smarty->assign('sNewDataForm',$sTemp);
	} else {
		$smarty->assign('sNewDataForm','');
	}

}  // end of if !isset($pid...

# Prepare shortcut links to other functions

$smarty->assign('sSearchLink','<img '.createComIcon($root_path,'varrow.gif','0').'> <a href="aufnahme_daten_such.php'.URL_APPEND.'">'.$LDPatientSearch.'</a>');
$smarty->assign('sArchiveLink','<img '.createComIcon($root_path,'varrow.gif','0').'> <a href="aufnahme_list.php'.URL_APPEND.'&newdata=1&from=entry">'.$LDArchive.'</a>');

$smarty->assign('sMainBlockIncludeFile','registration_admission/admit_input.tpl');

$smarty->display('common/mainframe.tpl');
?>
