<?php
# Stage 3: include fragment - deny direct web access.
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) { http_response_code(403); exit; }

/*------begin------ This protection code was suggested by Luki R. luki@karet.org ---- */
if (stristr($_SERVER['SCRIPT_NAME'],'save_immunization.inc.php')) 
	die('<meta http-equiv="refresh" content="0; url=../">');

$root_path = $root_path ?? '';
require_once($root_path.'include/care_api_classes/class_prescription.php');
if(!isset($obj)) $obj=new Prescription;

require_once($root_path.'include/core/inc_date_format_functions.php');

if(!isset($db)||!$db) include_once($root_path.'include/core/inc_db_makelink.php');
if($dblink_ok){
	switch($mode)
	{	
		case 'create': 
								$_POST['prescribe_date']=@formatDate2STD(($_POST['prescribe_date'] ?? ''),$date_format);
								$obj->setDataArray($_POST);
								if($obj->insertDataFromInternalArray()) 
									{
										header("location:".$thisfile.URL_REDIRECT_APPEND."&target=$target&pid=".($_SESSION['sess_pid'] ?? ''));
										exit;
									}
									else echo "<br>$LDDbNoSave";
								break;
		case 'update': 
								$_POST['date']=@formatDate2STD(($_POST['date'] ?? ''),$date_format);
								$obj->setDataArray($_POST);
								$obj->setWhereCondition('nr=?',array($imm_nr));
								if($obj->updateDataFromInternalArray($dept_nr)) 
									{
										header("location:".$thisfile.URL_REDIRECT_APPEND."&target=$target&pid=".($_SESSION['sess_pid'] ?? ''));
										exit;
									}
									else echo "$sql<br>$LDDbNoUpdate";
								break;
					
	}// end of switch
} else { echo "$LDDbNoLink<br>"; } 

?>
