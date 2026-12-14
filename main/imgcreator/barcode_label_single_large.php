<?php
ini_set('display_errors','0'); ob_start(); // warnings must never corrupt the PNG stream
require ('./roots.php');
require ($root_path . 'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);

$lang_tables [] = 'aufnahme.php';
define ( 'LANG_FILE', 'konsil.php' );
define ( 'NO_CHAIN', 1 );
require_once ($root_path . 'include/core/inc_front_chain_lang.php');
header ( 'Content-type: image/png' );

include_once ($root_path . 'include/care_api_classes/class_ward.php');
$obj = new Ward ( );
$en = $en ?? '';
$result = array();
$location = array();
if ($obj->loadEncounterData ( $en )) {
	$result = &$obj->encounter;
}

# Create insurance object
include_once ($root_path . 'include/care_api_classes/class_insurance.php');
$ins_obj = new Insurance ( );

$fen = !empty($fen) ? $fen : $en;
include_once ($root_path . 'include/core/inc_date_format_functions.php');

# Get location data
$location = &$obj->EncounterLocationsInfo ( $en );

# Localize date data
$result = (isset($result) && is_array($result)) ? $result : array();
$result ['date_birth'] = @formatDate2Local ( ($result ['date_birth'] ?? ''), ($date_format ?? 'yyyy-mm-dd') );
$result ['pdate'] = @formatDate2Local ( ($result ['encounter_date'] ?? ''), ($date_format ?? 'yyyy-mm-dd') );
# Decode admission class
switch (($result ['encounter_class_nr'] ?? '')) {
	case 1 :
		$admit_type = $LDStationary ?? 'Inpatient';
		break;
	case 2 :
		$admit_type = $LDAmbulant ?? 'Outpatient';
		break;
	default :
		$admit_type = '';
}
$child_img = $child_img ?? '';
$subtarget = $subtarget ?? '';
$batch_nr = $batch_nr ?? '';
if ($child_img) {
	if ($subtarget == 'chemlabor' || $subtarget == 'baclabor') {
		$sql = "SELECT * FROM care_test_request_" . $subtarget . " ";
		$sql .= "INNER JOIN care_test_request_" . $subtarget . "_sub ON ";
		$sql .= "( care_test_request_" . $subtarget . ".batch_nr = care_test_request_" . $subtarget . "_sub.batch_nr) ";
		$sql .= "WHERE care_test_request_" . $subtarget . ".batch_nr='" . $batch_nr . "'";
		if (!empty($db) && ($ergebnis = $db->Execute ( $sql ))) {
			if ($editable_rows = $ergebnis->RecordCount ()) {

				$stored_request = $ergebnis->FetchRow ();

				while ( $ergebnis->MoveNext () ) {
					if (isset ( $ergebnis->fields ['paramater_name'] )) {
						$stored_param [$ergebnis->fields ['paramater_name']] = ($ergebnis->fields ['parameter_value'] ?? '');
					}
					// parse the material type
					if (isset ( $ergebnis->fields ['material'] )) {
						$stored_param [$ergebnis->fields ['material']] = $ergebnis->fields ['material'];
					}
					// parse the test type
					if (isset ( $ergebnis->fields ['test_type'] )) {
						$stored_param [$ergebnis->fields ['material']] = $ergebnis->fields ['material'];
					}
				}
			}
		}
	}

	if ($subtarget == 'baclabor') {
		$sql = "SELECT * FROM care_test_request_" . $subtarget . " ";
		$sql .= "INNER JOIN care_test_request_" . $subtarget . "_sub ON ";
		$sql .= "( care_test_request_" . $subtarget . ".batch_nr = care_test_request_" . $subtarget . "_sub.batch_nr) ";
		$sql .= "WHERE care_test_request_" . $subtarget . ".batch_nr='" . $batch_nr . "'";
		if (!empty($db) && ($ergebnis = $db->Execute ( $sql ))) {
			if ($editable_rows = $ergebnis->RecordCount ()) {

			    while ( !$ergebnis->EOF ) {
					$parsed_type[($ergebnis->fields['type_general'] ?? '')] = ($ergebnis->fields['type_general'] ?? '');
					$parsed_resist_anaerob[($ergebnis->fields['resist_anaerob'] ?? '')] = ($ergebnis->fields['resist_anaerob'] ?? '');
					$parsed_resist_aerob[($ergebnis->fields['resist_aerob'] ?? '')] = ($ergebnis->fields['resist_aerob'] ?? '');
					$parsed_findings[($ergebnis->fields['findings'] ?? '')] = ($ergebnis->fields['findings'] ?? '');
					$stored_findings=$ergebnis->GetRowAssoc($toUpper=false);
					$ergebnis->MoveNext();
				}
			}
		}

	}
} // end of if($child_img)


$addr = explode ( "\r\n", (string)($result ['address'] ?? '') );


# Load the image generation script based on the language
include ($root_path . 'main/imgcreator/inc_label_single_large.php');
?>
