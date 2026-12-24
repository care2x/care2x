<?php
# Stage 3: include fragment - deny direct web access.
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) { http_response_code(403); exit; }

/*------begin------ This protection code was suggested by Luki R. luki@karet.org ---- */
if (stristr($_SERVER['SCRIPT_NAME'],'save_prescription.inc.php')) 
	die('<meta http-equiv="refresh" content="0; url=../">');	

global $db;

switch($mode){	
		case 'create':
			//prescription 
			$prescription = array(
				'encounter_nr' => ($_POST['encounter_nr'] ?? ''),
				'prescribe_date'=> ($_POST['prescribe_date'] ?? ''),
				'status' => (!empty($_POST['status']) ? $_POST['status'] : 'normal'),
				'prescriber' => ($_POST['prescriber'] ?? ''),
				'notes' => ($_POST['notes'] ?? ''),
				'history' => ($_POST['history'] ?? ''),
				'modify_id' => ($_POST['modify_id'] ?? $_SESSION['sess_user_name'] ?? ''),
				'modify_time' => date('YmdHis'),
				'create_id' => ($_POST['create_id'] ?? ''),
				'create_time' => (!empty($_POST['create_time']) && strtolower($_POST['create_time'])!=='null') ? $_POST['create_time'] : date('YmdHis')
			);
			$obj->insertDataFromArray($prescription);
			
			//prescriptio sub
			$obj->usePrescription('prescription_sub');
			$pk =  $db->Insert_ID();
			$prescription_sub = array(
				'prescription_nr' => $obj->LastInsertPK('nr',$pk),
				'prescription_type_nr' => (int)($_POST['prescription_type_nr'] ?? 0),
				'article' => ($_POST['article'] ?? ''),
				'drug_class' => ($_POST['drug_class'] ?? ''),
				'dosage' => ($_POST['dosage'] ?? ''),
				'application_type_nr' => (int)($_POST['application_type_nr'] ?? 0),
				'notes_sub' => ($_POST['notes'] ?? ''),
				'bestellnum' => ($_POST['order_nr'] ?? $_POST['bestellnum'] ?? ''),
				'color_marker' => ($_POST['color_marker'] ?? ''),
				'is_stopped' => (int)($_POST['is_stopped'] ?? 0),
				'stop_date' => (!empty($_POST['stop_date']) ? $_POST['stop_date'] : null),
				'status' => (!empty($_POST['status']) ? $_POST['status'] : 'normal')
			);
			$obj->insertDataFromArray($prescription_sub);					
			if(!$no_redirect){
				header("location:".$thisfile.URL_REDIRECT_APPEND."&target=$target&type_nr=$type_nr&allow_update=1&pid=".($_SESSION['sess_pid'] ?? ''));
				//echo "<br>$LDDbNoSave";
				exit;
			}
			/*	do i really need it ? booh 
				gjergji
				} else{
		           echo "<br>$LDDbNoSave";
		           $error=TRUE;
		        }*/
			break;
		case 'update': 
						$obj->setWhereCondition('nr=?',array($nr));
						if($obj->updateDataFromInternalArray($nr)) {
							if(!$no_redirect){
								header("location:".$thisfile.URL_REDIRECT_APPEND."&target=$target&type_nr=$type_nr&allow_update=1&pid=".($_SESSION['sess_pid'] ?? ''));
								//echo "$obj->sql<br>$LDDbNoUpdate";
								exit;
							}
						} else{
                          echo "<br>$LDDbNoUpdate";
                          $error=TRUE;
                        }
						break;
}// end of switch

?>