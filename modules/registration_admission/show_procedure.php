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

///$db->debug=true;
$thisfile=basename(__FILE__);
if(empty($mode)){
	$mode='show';
}

$lang_tables=array('drg.php');
require('./include/init_show.php');

$m_sql="SELECT d.*, c.description, pr.description AS parent_desc,
			cat.LD_var AS cat_LD_var,
			cat.name AS cat_name,
			loc.LD_var AS loc_LD_var,
			loc.name AS loc_name";


if($parent_admit){
	$sql=$m_sql." FROM  care_encounter_procedure AS d, care_ops301_de AS c
			LEFT JOIN care_ops301_de AS pr ON d.code_parent=pr.code
			LEFT JOIN care_category_procedure AS cat ON d.category_nr=cat.nr
			LEFT JOIN care_type_localization AS loc ON d.localization=loc.nr
         WHERE d.encounter_nr=?  AND d.code=c.code";
	$sql_params=array(($_SESSION['sess_en'] ?? ''));
}else{
/*$sql="SELECT d.*, c.description FROM care_person AS p ,care_encounter AS e, care_encounter_procedure AS d, care_ops301_de AS c
         WHERE  p.pid='".$_SESSION['sess_pid']."' AND p.pid=e.pid AND e.encounter_nr=d.encounter_nr AND d.code=c.code";
*/
	$sql=$m_sql." FROM   ( care_person AS p , care_encounter AS e, care_encounter_procedure AS d, care_ops301_de AS c )
			LEFT JOIN care_ops301_de AS pr ON d.code_parent=pr.code
			LEFT JOIN care_category_procedure AS cat ON d.category_nr=cat.nr
			LEFT JOIN care_type_localization AS loc ON d.localization=loc.nr
		 WHERE  p.pid=? AND p.pid=e.pid AND e.encounter_nr=d.encounter_nr AND d.code=c.code";
	$sql_params=array(($_SESSION['sess_pid'] ?? ''));
}
if($result=$db->Execute($sql,$sql_params)){
	$rows=$result->RecordCount();
}

$subtitle=$LDProcedures;
$_SESSION['sess_file_return']=$thisfile;

$name_last = $name_last ?? '';
$title = $title ?? '';
$buffer=str_replace('~tag~',care2x_h($title).' '.care2x_h($name_last),$LDNoRecordFor);
$norecordyet=str_replace('~obj~',care2x_h(strtolower((string)$subtitle)),$buffer);

/* Load GUI page */
require('./gui_bridge/default/gui_show.php');
?>
