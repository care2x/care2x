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

# Create measurement object
require_once($root_path.'include/care_api_classes/class_medocs.php');
$obj=new Medocs;

if(empty($mode)) $mode='show';

require('./include/init_show.php');

if($parent_admit){
	# Get the medocs records data of this encounter
	$med_obj=$obj->encMedocsList(($_SESSION['sess_en'] ?? ''));
}else{
	# Get all medocs records  of this person
	$med_obj=$obj->pidMedocsList(($_SESSION['sess_pid'] ?? ''));
}
$rows=$obj->LastRecordCount();
$notestype='medocs';
$subtitle=$LDMedocs;
$_SESSION['sess_file_return']=$thisfile;

$name_last = $name_last ?? '';
$title = $title ?? '';
$buffer=str_replace('~tag~',care2x_h($title).' '.care2x_h($name_last),$LDNoRecordFor);
$norecordyet=str_replace('~obj~',care2x_h(strtolower((string)$subtitle)),$buffer);

/* Load GUI page */
require('./gui_bridge/default/gui_show.php');
?>
