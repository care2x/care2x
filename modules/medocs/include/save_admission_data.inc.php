<?php
/*------begin------ This protection code was suggested by Luki R. luki@karet.org ---- */
if (stristr(($_SERVER['SCRIPT_NAME'] ?? ''),'save_admission_data.inc.php')) 
	die('<meta http-equiv="refresh" content="0; url=../">');	

	
# Stage 5: writes only via POST (form carries the central CSRF token).
care2x_require_post_for_modes(($mode ?? ''),array('create','update'));

$obj->setDataArray($_POST);
	
switch($mode)
{	
	case 'create': 
								if($obj->insertDataFromInternalArray()) {
									if(isset($redirect) && $redirect){
										header("location:".$thisfile.URL_REDIRECT_APPEND."&target=".rawurlencode((string)($target ?? ''))."&mode=details&encounter_nr=".rawurlencode((string)($_SESSION['sess_en'] ?? ''))."&nr=".(int)($_POST['ref_notes_nr'] ?? 0));
										exit;
									}
								} else echo $LDDbNoSave;
								break;
	case 'update': 
								$obj->setWhereCondition('nr=?',array($nr));
								if($obj->updateDataFromInternalArray($nr)) {
									if($redirect){
										header("location:".$thisfile.URL_REDIRECT_APPEND."&target=".rawurlencode((string)($target ?? ''))."&encounter_nr=".rawurlencode((string)($_SESSION['sess_en'] ?? '')));
										exit;
									}
								} else echo $LDDbNoUpdate;
								break;
}// end of switch

?>
