<?php
$LDDiagnosticTest='Solicitare test de diagnostic';
$LDHospitalName='Spitalul Central';
$LDCentralLab='Laboratorul Central';
$LDLabel='Etichetă';
$LDRoomNr='Nr. salon';
$LDSamplingTime='Ora recoltării';
$LDDay='Zi';
$LDMinutes='Minute';
$LDHours='Ore';
$LDBatchNr='Nr. lot';
$LDCaseNr='Număr caz';
$LDHouse='Clădire';
$LDHematology='Hematologie';
$LDCoagulation='Coagulare';
$LDUrine='Urină';
$LDSerum='Ser';
$LDGlucose='Glucoză';
$LD9Hour='9.00';
$LD15Hour='15.00';
$LDSober='pe nemâncate';
$LDBloodSugar='BLS';
$LDBLoodSugar1='BLS1';
$LDBloodPlasma='BLP';
$LDDoctorSignature='Semnătura medicului';
$LDLifeRisk='Risc vital';
$LDRarity='Raritate';
$LDSpecTest='Teste speciale';
$LDClinicalInfo='Informații clinice';

$LDShortMonth[0]='';
$LDShortMonth[1]='Ian';
$LDShortMonth[2]='Feb';
$LDShortMonth[3]='Mar';
$LDShortMonth[4]='Apr';
$LDShortMonth[5]='Mai';
$LDShortMonth[6]='Iun';
$LDShortMonth[7]='Iul';
$LDShortMonth[8]='Aug';
$LDShortMonth[9]='Sep';
$LDShortMonth[10]='Oct';
$LDShortMonth[11]='Nov';
$LDShortMonth[12]='Dec';
								   
$LDShortDay[0]='Du';
$LDShortDay[1]='Lu';
$LDShortDay[2]='Ma';
$LDShortDay[3]='Mi';
$LDShortDay[4]='Jo';
$LDShortDay[5]='Vi';
$LDShortDay[6]='Sâ';
$LDShortDay[7]='Du';
				
$LDBatchNumber='Nr. lot';
$LDMaterial='Material:';
$LDEmergencyProgram='Câmpurile umbrite în violet aparțin programului de urgență';
$LDPhoneOrder=' = trebuie confirmat telefonic';
/* 2002-09-03 EL */							  
$LDSearchPatient='Caută pacient';
$LDPlsSelectPatientFirst='Vă rugăm să căutați pacientul mai întâi.';
/* 2002-09-11 EL */
$LDPendingTestRequest='Solicitare test în așteptare';
/* 2002-10-14 EL */
$LDDone='Gata! Mutați formularul în arhivă';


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