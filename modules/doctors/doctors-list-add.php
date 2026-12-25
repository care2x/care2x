<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2002,2003,2004,2005 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/
//define('LANG_FILE','doctors.php');
if(($_SESSION['sess_user_origin'] ?? '')=='personell_admin'){
	$local_user='aufnahme_user';
}else{
	$local_user='ck_doctors_dienstplan_user';
}
require_once($root_path.'include/core/inc_front_chain_lang.php');

# Stage 5: save/update/delete are state-changing; POST only (the
# central Stage 4 CSRF check covers the POST token). Callers are the
# Add/delete POST forms in doctors-dienst-personalliste.php.
$mode=(string)($mode ?? '');
care2x_require_post_for_modes($mode,array('save','update','delete'));
$nr=(int)($nr ?? 0);
$dept_nr=(int)($dept_nr ?? 0);
$item_nr=(int)($item_nr ?? 0);
$retpath=(string)($retpath ?? '');
$ipath=(string)($ipath ?? '');
$user_origin=(string)($user_origin ?? '');

require_once($root_path.'include/care_api_classes/class_personell.php');
$pers_obj=new Personell;
$pers_obj->useAssignmentTable();
$data=array();
$saved=1;

if($mode!='delete'){
	$data['personell_nr']=$nr;
	$data['role_nr']=17; // 17 = doctor (role person)
	$data['location_type_nr']=1; // 1 = dept (location type)
	$data['location_nr']=$dept_nr;
	$data['date_start']=date('Y-m-d');
}

$data['modify_id']=($_SESSION['sess_user_name'] ?? '');

# Stage 5 duplicate check: an active doctor assignment for the same
# person/department already exists (same active criteria as
# Personell::_getAllPersonell). Bound parameters only.
$assignment_exists=function($exclude_nr=0) use ($nr,$dept_nr){
	global $db,$dbf_nodate;
	if(!isset($db)||!$db) return false;
	$sql="SELECT nr FROM care_personell_assignment
		WHERE personell_nr=? AND role_nr=17 AND location_type_nr=1
		AND location_nr=? AND status NOT IN ('deleted','hidden','inactive','void')
		AND (date_end=? OR date_end>=?)";
	$params=array($nr,$dept_nr,(string)($dbf_nodate ?? '0000-00-00'),date('Y-m-d'));
	if($exclude_nr){
		$sql.=" AND nr<>?";
		$params[]=(int)$exclude_nr;
	}
	$res=$db->Execute($sql,$params);
	return is_object($res) && $res->RecordCount()>0;
};

switch($mode){
	case 'save':
					if($assignment_exists()){
						# Already assigned: idempotent no-op instead of a duplicate row.
						break;
					}
					$data['history']="Add: ".date('Y-m-d H:i:s')." = ".($_SESSION['sess_user_name'] ?? '')."\n";
					$data['create_id']=($_SESSION['sess_user_name'] ?? '');
					$data['create_time']=date('YmdHis');
					$pers_obj->setDataArray($data);
					if(!$pers_obj->insertDataFromInternalArray()) $saved=0;
					break;
	case 'update':
					if($assignment_exists($item_nr)){
						$saved=0;
						break;
					}
					$data['history']=$pers_obj->ConcatHistory("Update: ".date('Y-m-d H:i:s')." = ".($_SESSION['sess_user_name'] ?? '')."\n");
					$data['modify_id']=($_SESSION['sess_user_name'] ?? '');
					$data['modify_time']=date('YmdHis');
					$pers_obj->setDataArray($data);
					if(!$pers_obj->updateDataFromInternalArray($item_nr)) $saved=0;
					break;
	case 'delete':
					$data['status']='deleted';
					$data['date_end']=date('Y-m-d');
					$data['history']=$pers_obj->ConcatHistory("Deleted: ".date('Y-m-d H:i:s')." = ".($_SESSION['sess_user_name'] ?? '')."\n");
					$data['modify_id']=($_SESSION['sess_user_name'] ?? '');
					$data['modify_time']=date('YmdHis');
					$pers_obj->setDataArray($data);
					if(!$pers_obj->updateDataFromInternalArray($item_nr)) $saved=0;
					break;
}
header("location:doctors-dienst-personalliste.php".URL_REDIRECT_APPEND."&saved=$saved&retpath=".rawurlencode($retpath)."&ipath=".rawurlencode($ipath)."&dept_nr=$dept_nr&user_origin=".rawurlencode($user_origin)."&nr=$nr");
exit;
?>
