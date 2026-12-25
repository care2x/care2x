<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
care2x_require_area($root_path, 'admit'); // Stage 3 guard
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System beta 2.0.1 - 2004-07-04
* GNU General Public License
* Copyright 2002,2003,2004,2005,2006 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/
$thisfile=basename(__FILE__);
if(empty($mode)){
	$mode='show';
} elseif($mode=='create'||$mode=='update') {

}
$lang_tables=array('departments.php');
require('./include/init_show.php');

if($parent_admit){
$sql="SELECT dr.*, e.encounter_class_nr FROM care_encounter AS e, care_person AS p, care_encounter_diagnostics_report AS dr
		WHERE p.pid=?
			AND p.pid=e.pid
			AND e.encounter_nr=?
			AND e.encounter_nr=dr.encounter_nr
		ORDER BY dr.create_time DESC";
$sql_params=array(($_SESSION['sess_pid'] ?? ''),($_SESSION['sess_en'] ?? ''));
}else{
$sql="SELECT dr.*, e.encounter_class_nr FROM care_encounter AS e, care_person AS p, care_encounter_diagnostics_report AS dr
		WHERE p.pid=? AND p.pid=e.pid AND e.encounter_nr=dr.encounter_nr
		ORDER BY dr.create_time DESC";
$sql_params=array(($_SESSION['sess_pid'] ?? ''));
}


if($result=$db->Execute($sql,$sql_params)){
	$rows=$result->RecordCount();
	include_once($root_path.'include/care_api_classes/class_department.php');
	$dept_obj=new Department();
	$depts_array=$dept_obj->getAll();
}

$subtitle=$LDDiagXResults;
$notestype='diagnostics';

$_SESSION['sess_file_return']=$thisfile;

$name_last = $name_last ?? '';
$title = $title ?? '';
$buffer=str_replace('~tag~',care2x_h($title).' '.care2x_h($name_last),$LDNoRecordFor);
$norecordyet=str_replace('~obj~',care2x_h(strtolower((string)$subtitle)),$buffer);

/* Load GUI page */
require('./gui_bridge/default/gui_show.php');
?>
