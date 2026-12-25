<?php
$LDDiagnosticTest='Παραγγελία διαγνωστικής εξέτασης';
$LDHospitalName='Κεντρικό Νοσοκομείο';
$LDCentralLab='Κεντρικό Εργαστήριο';
$LDLabel='Ετικέτα';
$LDRoomNr='Αρ. δωματίου';
$LDSamplingTime='Ώρα δειγματοληψίας';
$LDDay='Ημέρα';
$LDMinutes='Λεπτά';
$LDHours='Ώρες';
$LDBatchNr='Αρ. παρτίδας';
$LDCaseNr='Αριθμός περιστατικού';
$LDHouse='Κτίριο';
$LDHematology='Αιματολογία';
$LDCoagulation='Πήξη';
$LDUrine='Ούρα';
$LDSerum='Ορός';
$LDGlucose='Γλυκόζη';
$LD9Hour='9.00';
$LD15Hour='15.00';
$LDSober='νηστικός';
$LDBloodSugar='BLS';
$LDBLoodSugar1='BLS1';
$LDBloodPlasma='BLP';
$LDDoctorSignature='Υπογραφή γιατρού';
$LDLifeRisk='Κίνδυνος για τη ζωή';
$LDRarity='Σπανιότητα';
$LDSpecTest='ειδικές εξετάσεις';
$LDClinicalInfo='κλινικές πληροφορίες';

$LDShortMonth[0]='';
$LDShortMonth[1]='Ιαν';
$LDShortMonth[2]='Φεβ';
$LDShortMonth[3]='Μαρ';
$LDShortMonth[4]='Απρ';
$LDShortMonth[5]='Μαΐ';
$LDShortMonth[6]='Ιουν';
$LDShortMonth[7]='Ιουλ';
$LDShortMonth[8]='Αυγ';
$LDShortMonth[9]='Σεπ';
$LDShortMonth[10]='Οκτ';
$LDShortMonth[11]='Νοε';
$LDShortMonth[12]='Δεκ';

$LDShortDay[0]='Κυ';
$LDShortDay[1]='Δε';
$LDShortDay[2]='Τρ';
$LDShortDay[3]='Τε';
$LDShortDay[4]='Πε';
$LDShortDay[5]='Πα';
$LDShortDay[6]='Σα';
$LDShortDay[7]='Κυ';

$LDBatchNumber='Αρ. παρτίδας';
$LDMaterial='Υλικό:';
$LDEmergencyProgram='Τα πεδία με βιολετί σκίαση ανήκουν στο πρόγραμμα έκτακτης ανάγκης';
$LDPhoneOrder=' = πρέπει να επιβεβαιωθεί τηλεφωνικά';
/* 2002-09-03 EL */
$LDSearchPatient='Αναζήτηση ασθενή';
$LDPlsSelectPatientFirst='Αναζητήστε πρώτα τον ασθενή.';
/* 2002-09-11 EL */
$LDPendingTestRequest='Εκκρεμές αίτημα εξέτασης';
/* 2002-10-14 EL */
$LDDone='Ολοκληρώθηκε! Μετακινήστε το έντυπο στο αρχείο';


//gjergji
//used to calculate the max_rows per column
$SQLStatementNum = "SELECT id,name,status FROM care_test_param WHERE status NOT IN ('deleted','hidden') ORDER BY name";
$rowNum = $db->Execute($SQLStatementNum);
$numRows = $rowNum->numRows();
$max_row = round($numRows / 7);


//gjergji : thanx to Robert Mengle for the idea...a for the code also :)
$SQLStatement = "SELECT id , name FROM care_test_param WHERE group_id = -1 AND status NOT IN ('deleted','hidden') ORDER BY sort_nr";
$top_rs = $db->Execute($SQLStatement);

if(!empty($top_rs) && isset($top_rs)) {
	$column=0;
	$row=-1;
	while ($categories = $top_rs->FetchRow()) {
		$row++;
		if($row>=$max_row) {
			$column++;
			$row=0;
		}
		$LD_Elements[$column][$row]['type'] = 'top';
		$LD_Elements[$column][$row]['value'] = strtoupper($categories['name']);
		$LD_Elements[$column][$row]['id'] = $categories['id'];
		$SQLStatementParam = "SELECT id,name,status FROM care_test_param WHERE group_id = '".$categories['id']."' AND status NOT IN ('deleted','hidden') ORDER BY name";
		$row_rs = $db->Execute($SQLStatementParam);
		if(!empty($row_rs) && isset($row_rs)) {
			while ($parameters = $row_rs->FetchRow()) {
				$row++;
				if($row>=$max_row) {
					$column++;
					$row=0;
				}
			$LD_Elements[$column][$row]['type'] = 'normal';
			$LD_Elements[$column][$row]['value'] = $parameters['name'];
			$LD_Elements[$column][$row]['id'] = $parameters['id'];
			}
		}
	}
}
?>
