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

///$db->debug=1;

$thisfile=basename(__FILE__);
if(empty($mode)){
	$mode='show';
} elseif($mode=='create'||$mode=='update') {
	care2x_require_post_for_modes($mode,array('create','update'));
	include_once($root_path.'include/care_api_classes/class_prescription.php');
	if(!isset($obj)) $obj=new Prescription;
	include_once($root_path.'include/core/inc_date_format_functions.php');

	if(($_POST['prescribe_date'] ?? '')) $_POST['prescribe_date']=@formatDate2STD(($_POST['prescribe_date'] ?? ''),$date_format);
	else $_POST['prescribe_date']=date('Y-m-d');

	$_POST['create_id']=($_SESSION['sess_user_name'] ?? '');

	//$db->debug=true;
	# Check the important items
	//gjergji : new prescription..
	//used save_prescription instead of save_admission
	if(!empty($_POST['article'])&&!empty($_POST['dosage'])&&!empty($_POST['application_type_nr'])&&!empty($_POST['prescriber'])){
		include('./include/save_prescription.inc.php');
		//include('./include/save_admission_data.inc.php');
	}
	//end : gjergji
}

require('./include/init_show.php');
if(isset($current_encounter) && $current_encounter) {
	$parent_admit=true;
	$is_discharged=false;
	$_SESSION['sess_en'] = $current_encounter;
}
//gjergji : new prescription management
/* Explicit aliased columns: prs.*,pr.* duplicates nr/status and
   PDO assoc fetch lets the later table overwrite the earlier;
   LEFT JOIN sub + type tables so saved values always display. */
$pres_cols="pr.nr AS prescription_main_nr, pr.encounter_nr, pr.prescribe_date,
			pr.prescriber, pr.notes, prs.prescription_type_nr, prs.article,
			prs.drug_class, prs.dosage, prs.application_type_nr, prs.notes_sub,
			prs.bestellnum, pt.name AS prescription_type_name, pt.LD_var AS prescription_type_ld,
			at.name AS application_type_name, at.LD_var AS application_type_ld,
			e.encounter_class_nr";
$pres_from="care_encounter AS e, care_person AS p,
		   care_encounter_prescription AS pr
		   LEFT JOIN care_encounter_prescription_sub prs ON pr.nr = prs.prescription_nr
		   LEFT JOIN care_type_prescription pt ON pt.nr = prs.prescription_type_nr
		   LEFT JOIN care_type_application at ON at.nr = prs.application_type_nr";
if($parent_admit){
	$sql="SELECT $pres_cols FROM $pres_from
		WHERE p.pid=? AND p.pid=e.pid AND e.encounter_nr=?
			AND e.encounter_nr=pr.encounter_nr
		ORDER BY pr.modify_time DESC";
	$sql_params=array(($_SESSION['sess_pid'] ?? ''),($_SESSION['sess_en'] ?? ''));
}else{
	$sql="SELECT $pres_cols FROM $pres_from
		WHERE p.pid=? AND p.pid=e.pid AND e.encounter_nr=pr.encounter_nr
		ORDER BY pr.modify_time DESC";
	$sql_params=array(($_SESSION['sess_pid'] ?? ''));
}
//end : gjergji

if($result=$db->Execute($sql,$sql_params)){
	$rows=$result->RecordCount();
}

$subtitle=$LDPrescriptions;
$notestype='prescription';

$_SESSION['sess_file_return']=$thisfile;

$name_last = $name_last ?? '';
$title = $title ?? '';
$buffer=str_replace('~tag~',care2x_h($title).' '.care2x_h($name_last),$LDNoRecordFor);
$norecordyet=str_replace('~obj~',care2x_h(strtolower((string)$subtitle)),$buffer);


/* Load GUI page */
require('./gui_bridge/default/gui_show.php');
?>
