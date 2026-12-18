<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
care2x_require_area($root_path, 'admit'); // Stage 3 guard
care2x_require_post_for_modes(($mode ?? ''),array('create','update')); // Stage 5: POST-only save (CSRF token enforced centrally)
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2002,2003,2004,2005 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/
$thisfile=basename(__FILE__);

if(!isset($type_nr)||!$type_nr) $type_nr=1; //* 1 = history physical notes

require_once($root_path.'include/care_api_classes/class_notes.php');
$obj=new Notes;
$types=$obj->getAllTypesSort('name');
$this_type=$obj->getType($type_nr);

//$db->debug=1;

if(empty($mode)){
	$mode='show';
} elseif(($mode=='create'||$mode=='update')
				&&!empty($_POST['text_diagnosis'])
				&&!empty($_POST['text_therapy'])) {
	# Prepare the posted data for saving in databank
	include_once($root_path.'include/core/inc_date_format_functions.php');
	# If date is empty,default to today
	if(empty($_POST['date'])){
		$_POST['date']=date('Y-m-d');
	}else{
		$_POST['date']=@formatDate2STD(($_POST['date'] ?? ''),$date_format);
	}

	# Prune the aux_notes  data to max 255
		$_POST['aux_notes']=substr(($_POST['aux_notes'] ?? ''),0,255);

	# Prepare history
	$_POST['history']='Entry: '.date('Y-m-d H:i:s').' '.($_SESSION['sess_user_name'] ?? '');
	$_POST['time']=date('H:i:s');
	$_POST['type_nr']=12; // 12 = text_diagnosis
	$_POST['notes']=($_POST['text_diagnosis'] ?? '');
	# Prevent redirection
	$redirect=false;
	include('./include/save_admission_data.inc.php');
	$insid=$db->Insert_ID();
	$_POST['ref_notes_nr']=$obj->LastInsertPK('nr',$insid);
	$_POST['notes']=($_POST['text_therapy'] ?? '');
	$_POST['type_nr']=13; // 13 = text_therapy
	$_POST['short_notes']='';
	$_POST['aux_notes']='';
	$redirect=true;
	include('./include/save_admission_data.inc.php');
}

require('./include/init_show.php');

$target=$target ?? '';
$rows=0;
$row=array();
if(!isset($edit)) $edit=1;

$page_title=$LDMedocs;

# Resolve the encounter from the session BEFORE loading it, so
# entry without encounter_nr (Back link passes only pid) does not
# load an empty encounter and offer new records for a discharged
# patient (audit medocs #8).
if(empty($encounter_nr)&&!empty($_SESSION['sess_en'])){
	$encounter_nr=($_SESSION['sess_en'] ?? '');
}elseif(!empty($encounter_nr)) {
	$_SESSION['sess_en']=$encounter_nr;
}

# Load the entire encounter data
require_once($root_path.'include/care_api_classes/class_encounter.php');
$enc_obj=new Encounter($encounter_nr ?? 0);
$enc_obj->loadEncounterData();
# Get encounter class
$enc_class=$enc_obj->EncounterClass();
/*if($enc_class==2)  $_SESSION['sess_full_en']=$GLOBAL_CONFIG['patient_outpatient_nr_adder']+$encounter_nr;
	else $_SESSION['sess_full_en']=$GLOBAL_CONFIG['patient_inpatient_nr_adder']+$encounter_nr;
*/
$_SESSION['sess_full_en']=$encounter_nr ?? '';

if($mode=='show')
{
	$sql="SELECT e.encounter_nr,e.is_discharged,nd.nr, nd.notes AS diagnosis,nd.short_notes, nd.date,nd.staff_nr,nd.staff_name, nt.notes AS therapy
		FROM 	care_encounter AS e,
					care_encounter_notes AS nd
					LEFT JOIN care_encounter_notes AS nt ON nt.ref_notes_nr=nd.nr
			WHERE  e.encounter_nr=?
			AND e.encounter_nr=nd.encounter_nr
			AND nd.type_nr=12
			ORDER BY nd.create_time DESC";

		/* 12 = text_diagnosis type of notes
		*  13 = text_therapy type of notes
		*/
	if($result=$db->Execute($sql,array((int)($encounter_nr ?? 0)))){
		if($rows=$result->RecordCount()){
			# Resync the encounter_nr
			if(($_SESSION['sess_en'] ?? '')!=$encounter_nr) $_SESSION['sess_en']=$encounter_nr;
			if($rows==1){
				$row=$result->FetchRow();
				if($row['is_discharged']) $edit=0;

				header("location:".$thisfile.URL_REDIRECT_APPEND."&target=".rawurlencode((string)$target)."&mode=details&nolist=1&pid=".rawurlencode((string)($pid ?? ''))."&encounter_nr=".rawurlencode((string)($encounter_nr ?? ''))."&nr=".(int)$row['nr']."&edit=".rawurlencode((string)$edit)."&is_discharged=".(int)$row['is_discharged']);
				exit;
			}
		}
	}else{
		echo $LDDbNoRead;
	}
}elseif(($mode=='details')&&!empty($nr)){
	$sql="SELECT nd.notes AS diagnosis,
						nd.short_notes,
						nd.aux_notes,
						nd.date,
						nd.staff_nr,
						nd.staff_name,
						nd.staff_nr AS personell_nr,
						nd.staff_name AS personell_name,
						nt.notes AS therapy
		FROM 	care_encounter_notes AS nd LEFT JOIN care_encounter_notes AS nt ON nd.nr=nt.ref_notes_nr
			WHERE   nd.nr=?";

	if($result=$db->Execute($sql,array((int)$nr))){
		if($rows=$result->RecordCount()) $row=$result->FetchRow();
	}else{
		echo $LDDbNoRead;
	}
}

$subtitle=$LDMedocs;

$name_last = $name_last ?? '';
$title = $title ?? '';
# Plain data inside the LD label template: escape the data only,
# the label itself is printed raw by the template.
$buffer=str_replace('~tag~',care2x_h($title).' '.care2x_h($name_last),$LDNoRecordFor);
$norecordyet=str_replace('~obj~',strtolower($subtitle),$buffer);
$_SESSION['sess_file_return']=$thisfile;

# Set break file
require('include/inc_breakfile.php');

if($mode=='show') $glob_obj->getConfig('medocs_%');
/* Load GUI page */
require('./gui_bridge/default/gui_show_medocs.php');
?>
