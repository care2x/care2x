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
	/* empty temp */
}

# ICD table suffix is an identifier: strict allowlist, never bound.
$icdlang=($lang==='de') ? 'de' : 'en';

$lang_tables=array('drg.php');
require('./include/init_show.php');

$m_sql="SELECT d.*, c.description, pr.description AS parent_desc,
			cat.LD_var AS cat_LD_var,
			cat.LD_var_short_code AS cat_LD_var_short_code,
			cat.short_code AS cat_short_code,
			cat.name AS cat_name,
			loc.LD_var AS loc_LD_var,
			loc.LD_var_short_code AS loc_LD_var_short_code,
			loc.short_code AS loc_short_code,
			loc.name AS loc_name
		FROM   ( care_person AS p , care_encounter AS e, care_encounter_diagnosis AS d, care_icd10_$icdlang AS c )
			LEFT JOIN care_icd10_$icdlang AS pr ON d.code_parent=pr.diagnosis_code
			LEFT JOIN care_category_diagnosis AS cat ON d.category_nr=cat.nr
			LEFT JOIN care_type_localization AS loc ON d.localization=loc.nr";

if($parent_admit){
	$sql=$m_sql." WHERE p.pid=?
		 	AND p.pid=e.pid
		 	AND e.encounter_nr=?
			AND e.encounter_nr=d.encounter_nr
		 	AND d.code=c.diagnosis_code
		 ORDER BY d.modify_time DESC";
	$sql_params=array(($_SESSION['sess_pid'] ?? ''),($_SESSION['sess_en'] ?? ''));
}else{
	$sql=$m_sql." WHERE  p.pid=?
		 	AND p.pid=e.pid
			AND e.encounter_nr=d.encounter_nr
			AND d.code=c.diagnosis_code
		 ORDER BY d.modify_time DESC";
	$sql_params=array(($_SESSION['sess_pid'] ?? ''));
}

if($result=$db->Execute($sql,$sql_params)){
	$rows=$result->RecordCount();
}

$subtitle=$LDDiagnoses;
$_SESSION['sess_file_return']=$thisfile;

$name_last = $name_last ?? '';
$title = $title ?? '';
$buffer=str_replace('~tag~',care2x_h($title).' '.care2x_h($name_last),$LDNoRecordFor);
$norecordyet=str_replace('~obj~',care2x_h(strtolower((string)$subtitle)),$buffer);

/* Load GUI page */
require('./gui_bridge/default/gui_show.php');
?>
