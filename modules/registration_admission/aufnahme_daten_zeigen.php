<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/*
CARE2X Integrated Information System beta 2.0.1 - 2004-07-04 for Hospitals and Health Care Organizations and Services
Copyright (C) 2002,2003,2004,2005  Elpidio Latorilla & Intellin.org
GNU GPL.
For details read file "copy_notice.txt".
*/

$lang_tables[]='prompt.php';
$lang_tables[]='person.php';
$lang_tables[]='departments.php';
define('LANG_FILE','aufnahme.php');
$local_user='aufnahme_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'include/care_api_classes/class_encounter.php');
require_once($root_path.'include/care_api_classes/class_person.php');
require_once($root_path.'include/care_api_classes/class_insurance.php');
require_once($root_path.'include/care_api_classes/class_ward.php');
require_once($root_path.'include/care_api_classes/class_globalconfig.php');
require_once($root_path.'include/care_api_classes/class_ecombill.php');
require_once($root_path.'include/care_api_classes/class_personell.php');

if(!isset($_SESSION['sess_parent_mod'])) $_SESSION['sess_parent_mod'] = "";
# Create objects
$encounter_obj=new Encounter($encounter_nr);
$person_obj=new Person();
$insurance_obj=new Insurance;
$eComBill_obj = new eComBill;
$personell_obj = new Personell;

$thisfile=basename(__FILE__);

if(($_COOKIE['ck_login_logged'.$sid] ?? '')) $breakfile=$root_path.'main/landing.php'.URL_APPEND;
	else $breakfile='aufnahme_pass.php'.URL_APPEND.'&target=entry';

//$breakfile='aufnahme_pass.php'.URL_APPEND;

$GLOBAL_CONFIG=array();
$glob_obj=new GlobalConfig($GLOBAL_CONFIG);

/* Get the patient global configs */
$glob_obj->getConfig('patient_%');
$glob_obj->getConfig('person_photo_path');
$glob_obj->getConfig('show_billable_items');
$glob_obj->getConfig('show_doctors_list');

$updatefile='aufnahme_start.php';

/* Default path for fotos. Make sure that this directory exists! */
$default_photo_path='uploads/photos/registration';
$photo_filename='nopic';

$dbtable='care_encounter';

//$db->debug=1;

	if(!empty($GLOBAL_CONFIG['patient_financial_class_single_result'])) $encounter_obj->setSingleResult(true);

	if(!isset($GLOBAL_CONFIG['patient_service_care_hide'])){
	/* Get the care service classes*/
		$care_service=$encounter_obj->AllCareServiceClassesObject();

		if($buff=$encounter_obj->CareServiceClass()){
		    $care_class=$buff->FetchRow();
			extract($care_class);
			reset($care_class);
		}
	}
	if(!isset($GLOBAL_CONFIG['patient_service_room_hide'])){
	/* Get the room service classes */
		$room_service=$encounter_obj->AllRoomServiceClassesObject();

		if($buff=$encounter_obj->RoomServiceClass()){
			$room_class=$buff->FetchRow();
			extract($room_class);
			reset($room_class);
		}
	}
	if(!isset($GLOBAL_CONFIG['patient_service_att_dr_hide'])){
		/* Get the attending doctor service classes */
		$att_dr_service=$encounter_obj->AllAttDrServiceClassesObject();

		if($buff=$encounter_obj->AttDrServiceClass()){
			$att_dr_class=$buff->FetchRow();
			//foreach($att_dr_class as $x=>$v)	${$x}=$v;
			extract($att_dr_class);
			reset($att_dr_class);
		}
	}

	$encounter_obj->loadEncounterData();
	if($encounter_obj->is_loaded) {
		$row=$encounter_obj->encounter;
		//load data
		extract($row);
		# Set edit mode
		if(!$is_discharged) $edit=true;
			else $edit=false;
		# Fetch insurance and encounter classes
		$insurance_class=$encounter_obj->getInsuranceClassInfo($insurance_class_nr);
		$encounter_class=$encounter_obj->getEncounterClassInfo($encounter_class_nr);

		//if($data_obj=$person_obj->getAllInfoObject($pid))
		$list='title,name_first,name_last,name_2,name_3,name_middle,name_maiden,name_others,date_birth,
		         sex,addr_str,addr_str_nr,addr_zip,addr_citytown_nr,photo_filename';

		$person_obj->setPID($pid);
		if($row=$person_obj->getValueByList($list)) {
			extract($row);
		}

		$addr_citytown_name=$person_obj->CityTownName($addr_citytown_nr);
		$encoder=$encounter_obj->RecordModifierID();
		# Get current encounter to check if current encounter is this encounter nr
		$current_encounter=$person_obj->CurrentEncounter($pid);

		# Get the overall status
		if($stat=$encounter_obj->AllStatus($encounter_nr)){
			$enc_status=$stat->FetchRow();
		}

		# Get ward and department infos (PDF shows department for every
		# encounter class; the card must too, not only outpatients)
		$current_ward_name='';
		$current_dept_name='';
		$current_dept_LDvar='';
		if(!empty($current_ward_nr)){
			include_once($root_path.'include/care_api_classes/class_ward.php');
			$ward_obj=new Ward;
			$current_ward_name=$ward_obj->WardName($current_ward_nr);
		}
		if(!empty($current_dept_nr)){
			include_once($root_path.'include/care_api_classes/class_department.php');
			$dept_obj=new Department;
			$current_dept_LDvar=$dept_obj->LDvar($current_dept_nr);
			if(!empty($current_dept_LDvar) && isset(${$current_dept_LDvar}) && !empty(${$current_dept_LDvar})) $current_dept_name=${$current_dept_LDvar};
				else $current_dept_name=$dept_obj->FormalName($current_dept_nr);
		}

	}

	include_once($root_path.'include/core/inc_date_format_functions.php');

	/* Update History */
	if(!isset($newdata) || empty($newdata)) $encounter_obj->setHistorySeen(($_SESSION['sess_user_name'] ?? ''),$encounter_nr);
	/* Get insurance firm name*/
	if (isset($insurance_firm_id)) {
		$insurance_firm_name=$insurance_obj->getFirmName($insurance_firm_id);
	}
	/* Check whether config path exists, else use default path */
	$photo_path = (is_dir($root_path.$GLOBAL_CONFIG['person_photo_path'])) ? $GLOBAL_CONFIG['person_photo_path'] : $default_photo_path;


/* Prepare text and resolve the numbers */
require_once($root_path.'include/core/inc_patient_encounter_type.php');

if (!isset($from)) {
	$from = '';
}
/* Save encounter nrs to session */
$_SESSION['sess_pid']=$pid;
$_SESSION['sess_en']=$encounter_nr;
$_SESSION['sess_full_en']=$full_en;
$_SESSION['sess_parent_mod']='admission';
$_SESSION['sess_user_origin']='admission';
$_SESSION['sess_file_return']=$thisfile;

/* Prepare the photo filename */
require_once($root_path.'include/core/inc_photo_filename_resolve.php');

# Start Smarty templating here
 /**
 * LOAD Smarty
 */
 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('common');
 require_once($root_path.'include/core/inc_default_smarty_values.php');

$smarty->assign('error',FALSE);
$smarty->assign('sWindowTitle',$LDPatientData.' ('.(int)($encounter_nr).')');

# Title in the toolbar
 $smarty->assign('sToolbarTitle',$LDPatientData.' ('.(int)($encounter_nr).')');

 # href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('admission_how2new.php')");

 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('title',$LDPatientData.' ('.$encounter_nr.')');

 # href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('admission_show.php',".care2x_h(json_encode((string)($from ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)).")");

 # Hide the return button
 $smarty->assign('pbBack',FALSE);

$smarty->assign('sTitleImage','<img '.createComIcon($root_path,'pers_tree.gif','0').'>');
$smarty->assign('sOnLoadJs','onLoad="if(window.focus) window.focus();document.searchform.searchkey.select();"');

$smarty->assign('bSetAsForm',FALSE);
 # Collect extra javascript

 ob_start();

require($root_path.'main/imgcreator/inc_js_barcode_wristband_popwin.php');
require('./include/js_poprecordhistorywindow.inc.php');

$sTemp = ob_get_contents();

ob_end_clean();

$smarty->append('JavaScript',$sTemp);
# Admission options AJAX (menu clicks load contents card only)
$smarty->append('JavaScript','<script language="javascript" src="'.$root_path.'js/care2x-options-ajax.js?v='.@filemtime($root_path.'js/care2x-options-ajax.js').'"></script>');

if(($_GET['sem'] ?? '')==='isadmitted'){
	/* Diagnostic (ids only, no names): why Admit landed here. */
	$subtitle='Already admitted: pid='.(int)($_GET['diag_pid'] ?? $pid ?? 0)
		.' open_encounter='.(int)$encounter_nr
		.' class='.(int)($encounter_class_nr ?? 0)
		.' appt_nr='.(int)($_GET['diag_appt_nr'] ?? 0)
		.' appt_done='.(int)($_GET['diag_appt_done'] ?? 0);
}
# Load tabs
$parent_admit = TRUE;
//$target='entry';
include('./gui_bridge/default/gui_tabs_patadmit.php');

if($is_discharged){

	$smarty->assign('is_discharged',TRUE);
	$smarty->assign('sWarnIcon',"<img ".createComIcon($root_path,'warn.gif','0','absmiddle').">");
	if($current_encounter) $smarty->assign('sDischarged',$LDEncounterClosed);
		else $smarty->assign('sDischarged',$LDPatientIsDischarged);
}else {
	$smarty->assign('is_discharged',FALSE);
}

$smarty->assign('LDCaseNr',$LDCaseNr);
$smarty->assign('encounter_nr',(int)($encounter_nr));

# Create the encounter barcode image

if(file_exists($root_path.'cache/barcodes/en_'.$encounter_nr.'.png')) {
	$smarty->assign('sHiddenBarcode',"");
	$smarty->assign('sEncBarcode','<img src="'.$root_path.'cache/barcodes/en_'.(int)($encounter_nr).'.png" border=0 width=180 height=35>');
}else{
	$smarty->assign('sHiddenBarcode',"<img src='".$root_path."classes/barcode/image.php?code=".(int)($encounter_nr)."&style=68&type=I25&width=180&height=50&xres=2&font=5&label=2&form_file=en' border=0 width=0 height=0>");
	$smarty->assign('sEncBarcode',"<img src='".$root_path."classes/barcode/image.php?code=".(int)($encounter_nr)."&style=68&type=I25&width=180&height=40&xres=2&font=5' border=0>");
}
$smarty->assign('img_source',"<img $img_source>");

$smarty->assign('LDAdmitDate',$LDAdmitDate);

$smarty->assign('sAdmitDate', care2x_h(@formatDate2Local($encounter_date,$date_format)));

$smarty->assign('LDAdmitTime',$LDAdmitTime);

$smarty->assign('sAdmitTime',care2x_h(@formatDate2Local($encounter_date,$date_format,1,1)));

$smarty->assign('LDTitle',$LDTitle);
$smarty->assign('title',$title);
$smarty->assign('LDLastName',$LDLastName);
$smarty->assign('name_last',$name_last);
$smarty->assign('LDFirstName',$LDFirstName);
$smarty->assign('name_first',$name_first);

# If person is dead show a black cross and assign death date

if($death_date && $death_date != DBF_NODATE){
	$smarty->assign('sCrossImg','<img '.createComIcon($root_path,'blackcross_sm.gif','0').'>');
	$smarty->assign('sDeathDate',care2x_h(@formatDate2Local($death_date,$date_format)));
} else {
	$smarty->assign('sCrossImg','');
	$smarty->assign('sDeathDate','');
}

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

	if($GLOBAL_CONFIG['patient_name_middle_show']&&$name_middle){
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
$smarty->assign('sFileBrowserInput','');
$smarty->assign('LDSex',$LDSex);
if($sex=='m') $smarty->assign('sSexType',$LDMale);
	elseif($sex=='f') $smarty->assign('sSexType',$LDFemale);

$smarty->assign('LDBloodGroup',$LDBloodGroup);
if($blood_group){
	$buf='LD'.$blood_group;
	$smarty->assign('blood_group',${$buf});
} else {
	$buf='LD'.$blood_group;
	$smarty->assign('blood_group','N/A');
}
$smarty->assign('sHiddenInputs','');
$smarty->assign('LDAddress',$LDAddress);

$smarty->assign('addr_str',$addr_str);
$smarty->assign('addr_str_nr',$addr_str_nr);
$smarty->assign('addr_zip',$addr_zip);
$smarty->assign('addr_citytown_name',$addr_citytown_name);

//start gjergji
//simple admission type, how the patietnt came in
$enc_type = $encounter_obj->getEncounterType();
while( $typeResults = $enc_type->FetchRow()) {
	if(isset($admit_type) and $typeResults['type_nr'] == $admit_type )$sTemp = $typeResults['name'] ;
}

$smarty->assign('LDAdmitShowTypeInput',$LDAdmitShowTypeInput);
$smarty->assign('sAdmitShowTypeInput',$sTemp);

//start simple triage
$smarty->assign('sAdmitTriageWhite', isset($triage)&&$triage=='white' ? 'White' : '');
$smarty->assign('sAdmitTriageGreen', isset($triage)&&$triage=='green' ? 'Green' : '');
$smarty->assign('sAdmitTriageYellow', isset($triage)&&$triage=='yellow' ? 'Yellow' : '');
$smarty->assign('sAdmitTriageRed', isset($triage)&&$triage=='red' ? 'Red' : '');
$smarty->assign('sAdmitTriage','');
$smarty->assign('sDeptInput','');
$smarty->assign('LDShowTriageData',1);
//end simple triage
//end : gjergji

$smarty->assign('LDAdmitClass',$LDAdmitClass);

# Suggested by Dr. Sarat Nayak to emphasize the OUTPATIENT encounter type
if (isset(${$encounter_class['LD_var']}) && !empty(${$encounter_class['LD_var']})){
	$eclass=${$encounter_class['LD_var']};
	//$fcolor='red';
}else{
	$eclass= care2x_h($encounter_class['name']);
}

if($encounter_class_nr==1){
	$fcolor='black';
}else{
	$fcolor='red';
	$eclass='<b>'.strtoupper((string)$eclass).'</b>';
}

$smarty->assign('sAdmitClassInput',"<font color=".care2x_h($fcolor).">$eclass</font>");

# Ward row only when a ward is set; Clinic/Department row whenever a
# department is set (previously the department link was assigned to
# sWardInput while LDWard was blanked, so the row never rendered and
# sDeptInput stayed empty -- PDF, which prints it unconditionally, was right)
if(!empty($current_ward_nr) && !empty($current_ward_name)){
	$smarty->assign('LDWard',$LDWard);
	$smarty->assign('sWardInput','<a href="'.$root_path.'modules/nursing/'.strtr('nursing-station-pass.php'.URL_APPEND.'&rt=pflege&edit=1&station='.rawurlencode((string)$current_ward_name).'&location_id='.rawurlencode((string)$current_ward_name).'&ward_nr='.(int)($current_ward_nr),' ',' ').'">'.care2x_h($current_ward_name).'</a>');
}else{
	$smarty->assign('LDWard',"");
	$smarty->assign('sWardInput',"");
}
if(!empty($current_dept_nr)){
	$smarty->assign('LDDepartment',"$LDClinic/$LDDepartment");
	$dept_label=(!empty($current_dept_LDvar) && isset(${$current_dept_LDvar})) ? ${$current_dept_LDvar} : ($current_dept_name ?? '');
	$dept_display=!empty($current_dept_name) ? $current_dept_name : (string)(int)$current_dept_nr;
	$smarty->assign('sDeptInput','<a href="'.$root_path.'modules/ambulatory/'.strtr('amb_clinic_patients_pass.php'.URL_APPEND.'&rt=pflege&edit=1&dept='.rawurlencode((string)$dept_label).'&location_id='.rawurlencode((string)$dept_label).'&dept_nr='.(int)($current_dept_nr),' ',' ').'">'.care2x_h($dept_display).'</a>');
}else{
	$smarty->assign('LDDepartment',"");
	$smarty->assign('sDeptInput',"");
}

$smarty->assign('LDDiagnosis',$LDDiagnosis);
$smarty->assign('referrer_diagnosis',care2x_h($referrer_diagnosis));
$smarty->assign('LDRecBy',$LDRecBy);
$smarty->assign('referrer_dr',care2x_h($referrer_dr));
$smarty->assign('LDTherapy',$LDTherapy);
$smarty->assign('referrer_recom_therapy',care2x_h($referrer_recom_therapy));
$smarty->assign('LDSpecials',$LDSpecials);
$smarty->assign('referrer_notes',care2x_h($referrer_notes));

$smarty->assign('LDBillType',$LDBillType);

if (is_array($insurance_class) && !empty($insurance_class['LD_var']) && isset(${$insurance_class['LD_var']}) && !empty(${$insurance_class['LD_var']})) $smarty->assign('sBillTypeInput',${$insurance_class['LD_var']});
    else $smarty->assign('sBillTypeInput',is_array($insurance_class) ? (care2x_h($insurance_class['name'] ?? '')) : '');

$smarty->assign('LDInsuranceNr',$LDInsuranceNr);
if(isset($insurance_nr) && $insurance_nr) {
	$smarty->assign('insurance_nr',care2x_h($insurance_nr));
} else {
	$smarty->assign('insurance_nr','');
}

$smarty->assign('LDInsuranceCo',$LDInsuranceCo);
$smarty->assign('insurance_firm_name',care2x_h($insurance_firm_name));

$smarty->assign('LDFrom',$LDFrom);
$smarty->assign('LDTo',$LDTo);

if(!isset($GLOBAL_CONFIG['patient_service_care_hide']) && $sc_care_class_nr){
	$smarty->assign('LDCareServiceClass',$LDCareServiceClass);

	while($buffer=$care_service->FetchRow()){
		if($sc_care_class_nr==$buffer['class_nr']){
			if(empty(${$buffer['LD_var']})) $smarty->assign('sCareServiceInput',care2x_h($buffer['name']));
				else $smarty->assign('sCareServiceInput',${$buffer['LD_var']});
			break;
		}
	}

	if($sc_care_start && $sc_care_start != DBF_NODATE){
		$smarty->assign('sCSFromInput',' [ '.care2x_h(@formatDate2Local($sc_care_start,$date_format)).' ] ');
		$smarty->assign('sCSToInput',' [ '.care2x_h(@formatDate2Local($sc_care_end,$date_format)).' ]');
	}
} else {
	$smarty->assign('LDCareServiceClass','');
}


if(!isset($GLOBAL_CONFIG['patient_service_room_hide']) && $sc_room_class_nr){
	$smarty->assign('LDRoomServiceClass',$LDRoomServiceClass);

	while($buffer=$room_service->FetchRow()){
		if($sc_room_class_nr==$buffer['class_nr']){
			if(empty(${$buffer['LD_var']})) $smarty->assign('sCareRoomInput',care2x_h($buffer['name']));
				else $smarty->assign('sCareRoomInput',${$buffer['LD_var']});
				break;
		}
	}
	if($sc_room_start && $sc_room_start != DBF_NODATE){
		$smarty->assign('sRSFromInput',' [ '.care2x_h(@formatDate2Local($sc_room_start,$date_format)).' ] ');
		$smarty->assign('sRSToInput',' [ '.care2x_h(@formatDate2Local($sc_room_end,$date_format)).' ]');
	}
} else {
	$smarty->assign('LDRoomServiceClass','');
}

if(!isset($GLOBAL_CONFIG['patient_service_att_dr_hide']) && $sc_att_dr_class_nr){
	$smarty->assign('LDAttDrServiceClass',$LDAttDrServiceClass);

	while($buffer=$att_dr_service->FetchRow()){
		if($sc_att_dr_class_nr==$buffer['class_nr']){
			if(empty(${$buffer['LD_var']})) $smarty->assign('sCareDrInput',care2x_h($buffer['name']));
				else $smarty->assign('sCareDrInput',${$buffer['LD_var']});
			break;
		}
	}
	if($sc_att_dr_start && $sc_att_dr_start != DBF_NODATE){
		$smarty->assign('sDSFromInput',' [ '.care2x_h(@formatDate2Local($sc_att_dr_start,$date_format)).' ] ');
		$smarty->assign('sDSToInput',' [ '.care2x_h(@formatDate2Local($sc_att_dr_end,$date_format)).' ]');
	}
} else {
	$smarty->assign('LDAttDrServiceClass','');
}

//gjergji : billable items list
if(isset($GLOBAL_CONFIG['show_billable_items']) && $encounter_class_nr == 2){
	$smarty->assign('LDAdmitBillItem',$LDAdmitBillItem);
	if($att_bill_item = $eComBill_obj->checkBillExist($encounter_nr)) {
		$bufferBill=$att_bill_item->FetchRow();
		$smarty->assign('sAdmitBillItem',care2x_h($bufferBill['bill_item_code']));
	} else {
		$smarty->assign('sAdmitBillItem',"----");
	}

} else {
	$smarty->assign('LDAdmitBillItem','');
}

//gjergji : refered to doctor
if(isset($GLOBAL_CONFIG['show_doctors_list']) && $encounter_class_nr == 2){
	$smarty->assign('LDAdmitDoctorRefered',$LDAdmitDoctorRefered);

	$bufferBill = $encounter_obj->ReferredDoctor($encounter_nr);
	if(!empty($bufferBill) && isset($bufferBill))
		$personellNr = $bufferBill->Fields("referred_dr");

	if($att_doctor = $personell_obj->_getPersonellById($personellNr)) {
		//TODO : gjergji : change to list appointments by doctor...
		$smarty->assign('sAdmitDoctorRefered','<a href="'.$root_path.'modules/personell_admin/'.strtr('personell_register_show.php'.URL_APPEND.'&from=such&target=personell_search&personell_nr=' .$att_doctor->Fields("personell_nr") .'&sem=1',' ',' ').'">'.$att_doctor->Fields("name_first") . ' '  .$att_doctor->Fields("name_last") .'</a>');
	} else {
		$smarty->assign('sAdmitDoctorRefered',"----");
	}
} else {
	$smarty->assign('LDAdmitDoctorRefered','');
}
//end gjergji : refered to doctor

$smarty->assign('LDAdmitBy',$LDAdmitBy);
if (empty($encoder)) $encoder = ($_COOKIE[$local_user.$sid] ?? '');
$smarty->assign('encoder',care2x_h($encoder));
$smarty->assign('pbRefresh','');
$smarty->assign('pbSave','');
$smarty->assign('pbRegData','');
$smarty->assign('pbCancel','');
# Buffer the options block
$smarty->assign('sErrorHidInputs','');
$smarty->assign('sUpdateHidInputs','');
$smarty->assign('sNewDataForm','');

ob_start();

	require('./gui_bridge/default/gui_patient_encounter_showdata_options.php');
	$sTemp = ob_get_contents();

ob_end_clean();

$smarty->assign('sAdmitOptions',$sTemp);
$sTemp = '';

if(!$is_discharged){

	# Buffer the control buttons
	ob_start();

		include('./include/bottom_controls_admission.inc.php');
		$sTemp = ob_get_contents();

	ob_end_clean();

	$smarty->assign('sAdmitBottomControls',$sTemp);
}

$smarty->assign('pbBottomClose',createCssButton($LDClose,$breakfile,array('title'=>$LDCancel)));

$smarty->assign('sAdmitLink','<img '.createComIcon($root_path,'varrow.gif','0').'> <a href="aufnahme_start.php'.URL_APPEND.'&mode=?">'.$LDAdmWantEntry.'</a>');
$smarty->assign('sSearchLink','<img '.createComIcon($root_path,'varrow.gif','0').'> <a href="aufnahme_daten_such.php'.URL_APPEND.'">'.$LDAdmWantSearch.'</a>');
$smarty->assign('sArchiveLink','<img '.createComIcon($root_path,'varrow.gif','0').'> <a href="aufnahme_list.php'.URL_APPEND.'&newdata=1">'.$LDAdmWantArchive.'</a>');

$smarty->assign('sMainBlockIncludeFile','registration_admission/admit_show.tpl');

$smarty->display('common/mainframe.tpl');

?>