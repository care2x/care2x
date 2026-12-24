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
require_once($root_path.'include/care_api_classes/class_obstetrics.php');
$obj=new Obstetrics;

//$db->debug=true;

if(!isset($allow_update)) $allow_update=false;

if(empty($mode)){
	$mode='show';
}elseif($mode=='newdata') {
	care2x_require_post_for_modes($mode,array('newdata'));

	include_once($root_path.'include/core/inc_date_format_functions.php');
	$saved=false;

	# Prepare additional info for saving
	$_POST['modify_id']=($_SESSION['sess_user_name'] ?? '');
	$_POST['modify_time']=date('YmdHis'); # Create own timestamp for cross db compatibility
	if(($_POST['docu_by'] ?? '')) $_POST['modify_id']=($_POST['docu_by'] ?? '');
		else $_POST['modify_id']=($_SESSION['sess_user_name'] ?? '');
	if(empty($_POST['delivery_date'])||!preg_match('/^\d{4}-\d{2}-\d{2}$/',$_POST['delivery_date'])) $_POST['delivery_date']=date('Y-m-d');
	# Empty numeric form fields must not reach int/float columns as ''
	# (rejected under strict sql_mode; silently 0 otherwise).
	foreach(array('parent_encounter_nr','delivery_nr','delivery_rank','apgar_1_min','apgar_5_min','apgar_10_min','time_to_spont_resp','disease_category') as $f){
		if(isset($_POST[$f])&&$_POST[$f]==='') $_POST[$f]=0;
	}
	foreach(array('weight','length','head_circumference','scored_gestational_age') as $f){
		if(isset($_POST[$f])&&$_POST[$f]==='') $_POST[$f]=null;
	}
		//else $_POST['delivery_date']=@formatDate2STD($_POST['delivery_date'],$date_format);

	# Update child encounter to parent encounter
	if(!empty($_POST['parent_encounter_nr'])) $obj->AddChildNrToParent(($_SESSION['sess_en'] ?? ''),($_POST['parent_encounter_nr'] ?? ''),$_POST);
	//echo $obj->getLastQuery();

	if($allow_update){
		$obj->setWhereCondition('pid=? AND status NOT IN ('.$obj->dead_stat.')',array(($_POST['pid'] ?? '')));
		$obj->setDataArray($_POST);

		if($obj->updateDataFromInternalArray(($_POST['pid'] ?? ''))) {
			$saved=true;
		}else{
			echo "<br>$LDDbNoUpdate";
		}
	}else{
		# Deactivate the old record first if exists
		$obj->deactivateBirthDetails(($_SESSION['sess_pid'] ?? ''));

		$_POST['status']='normal';
		$_POST['history']="Create ".date('Y-m-d H:i:s')." ".($_SESSION['sess_user_name'] ?? '')."\n";
		if(($_POST['docu_by'] ?? '')) $_POST['create_id']=($_POST['docu_by'] ?? '');
			else $_POST['create_id']=($_SESSION['sess_user_name'] ?? '');
		$_POST['create_time']=date('YmdHis'); # Create own timestamp for cross db compatibility
		$obj->setDataArray($_POST);

		if($obj->insertDataFromInternalArray()) {
			$saved=true;
		}else{
			echo "<br>$LDDbNoSave";
		}
	}
	if($saved){
		header("location:".$thisfile.URL_REDIRECT_APPEND."&target=$target&allow_update=1&pid=".($_SESSION['sess_pid'] ?? ''));
		exit;
	}
}

# Add extra language table
$lang_tables=array('obstetrics.php');
require('./include/init_show.php');
if(isset($current_encounter) && $current_encounter) {
	$parent_admit=true;
	$is_discharged=false;
	$_SESSION['sess_en'] = $current_encounter;
}
# Get all birth details data of the person
$result=$obj->BirthDetails(($_SESSION['sess_pid'] ?? ''));
if($rows=$obj->LastRecordCount()){
	$birth=$result->FetchRow();
}
$notestype='birth';
$subtitle=$LDBirthDetails;

$_SESSION['sess_file_return']=$thisfile;

$name_last = $name_last ?? '';
$title = $title ?? '';
$buffer=str_replace('~tag~',care2x_h($title).' '.care2x_h($name_last),$LDNoRecordFor);
$norecordyet=str_replace('~obj~',care2x_h(strtolower((string)$subtitle)),$buffer);

/* Load GUI page */
require('./gui_bridge/default/gui_show.php');
?>
