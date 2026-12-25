<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
care2x_require_area($root_path, 'admit'); // Stage 3 guard
error_reporting($ErrorLevel);
///$db->debug = true;
$thisfile=basename(__FILE__);

if(!isset($type_nr)||!$type_nr) $type_nr=1; //* 1 = history physical notes

require_once($root_path.'include/care_api_classes/class_notes.php');
$obj=new Notes;
$types=$obj->getAllTypesSort('name');
$this_type=$obj->getType($type_nr);

if(empty($mode)){
	$mode='show';
} elseif($mode=='create'||$mode=='update') {
	care2x_require_post_for_modes($mode,array('create','update'));
	include_once($root_path.'include/core/inc_date_format_functions.php');
	# Set the date, default is today
	if(empty($_POST['date'])) $_POST['date']=date('Y-m-d');
		else $_POST['date']=@formatDate2STD(($_POST['date'] ?? ''),$date_format);
	$_POST['time']=date('H:i:s');
	include('./include/save_admission_data.inc.php');
}
# Load the emr language table
$lang_tables=array('emr.php');
require('./include/init_show.php');
if(isset($current_encounter) && $current_encounter) {
	$parent_admit=true;
	$is_discharged=false;
	$_SESSION['sess_en'] = $current_encounter;
}
$page_title.=" :: $LDNotes $LDAndSym $LDReports";

if($parent_admit){
	$sql="SELECT n.nr,n.notes,n.short_notes, n.encounter_nr,n.date,n.staff_nr,n.staff_name,e.encounter_class_nr
		FROM care_encounter AS e,
			care_person AS p,
			care_encounter_notes AS n
		WHERE p.pid=?
			AND p.pid=e.pid
			AND e.encounter_nr=?
			AND e.encounter_nr=n.encounter_nr
			AND n.type_nr=?
		ORDER BY n.date DESC";
	$sql_params=array(($_SESSION['sess_pid'] ?? ''),($_SESSION['sess_en'] ?? ''),$type_nr);
}else{
	$sql="SELECT n.nr,n.notes,n.short_notes, n.encounter_nr,n.date,n.staff_nr,n.staff_name,e.encounter_class_nr
		FROM care_encounter AS e,
			care_person AS p,
			care_encounter_notes AS n
		WHERE	p.pid=?
			AND	p.pid=e.pid
			AND e.encounter_nr=n.encounter_nr
			AND n.type_nr=?
		ORDER BY n.date DESC";
	$sql_params=array(($_SESSION['sess_pid'] ?? ''),$type_nr);
}


if($result=$db->Execute($sql,$sql_params)){
	$rows=$result->RecordCount();
}

if(isset(${$this_type['LD_var']})&&!empty(${$this_type['LD_var']})) {
	$subtitle=${$this_type['LD_var']};
}else{
	$subtitle=$this_type['name'];
}

# Tag for help file
$notestype='notes';

$name_last = $name_last ?? '';
$title = $title ?? '';
$buffer=str_replace('~tag~',care2x_h($title).' '.care2x_h($name_last),$LDNoRecordFor);
$norecordyet=str_replace('~obj~',care2x_h(strtolower((string)$subtitle)),$buffer);

/* Hide tabs */
$notabs=true;

$GLOBAL_CONFIG=array();
$glob_obj=new GlobalConfig($GLOBAL_CONFIG);

/* Get the patient global configs */
$glob_obj->getConfig('patient_%');
$glob_obj->getConfig('person_photo_path');
$glob_obj->getConfig('show_billable_items');
$glob_obj->getConfig('show_doctors_list');

/* Load GUI page */
require('./gui_bridge/default/gui_show_notes.php');
?>
