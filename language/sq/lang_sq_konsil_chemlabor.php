<?php
$LDDiagnosticTest='Porosia e testit diagnostik';
$LDHospitalName='Spitali Qendror';
$LDCentralLab='Laboratori Qendror';
$LDLabel='Etiketa';
$LDRoomNr='Nr. i dhomës';
$LDSamplingTime='Ora e marrjes së mostrës';
$LDDay='Dita';
$LDMinutes='Minuta';
$LDHours='Orë';
$LDBatchNr='Nr. i serisë';
$LDCaseNr='Numri i rastit';
$LDHouse='Shtëpia';
$LDHematology='Hematologjia';
$LDCoagulation='Koagulimi';
$LDUrine='Urina';
$LDSerum='Serumi';
$LDGlucose='Glukoza';
$LD9Hour='9.00';
$LD15Hour='15.00';
$LDSober='esëll';
$LDBloodSugar='BLS';
$LDBLoodSugar1='BLS1';
$LDBloodPlasma='BLP';
$LDDoctorSignature='Nënshkrimi i mjekut';
$LDLifeRisk='Rrezik për jetën';
$LDRarity='Rrallësia';
$LDSpecTest='Teste speciale';
$LDClinicalInfo='informacioni klinik';

$LDShortMonth[0]='';
$LDShortMonth[1]='Jan';
$LDShortMonth[2]='Shk';
$LDShortMonth[3]='Mar';
$LDShortMonth[4]='Pri';
$LDShortMonth[5]='Maj';
$LDShortMonth[6]='Qer';
$LDShortMonth[7]='Kor';
$LDShortMonth[8]='Gus';
$LDShortMonth[9]='Sht';
$LDShortMonth[10]='Tet';
$LDShortMonth[11]='Nën';
$LDShortMonth[12]='Dhj';
									
$LDShortDay[0]='Di';
$LDShortDay[1]='Hë';
$LDShortDay[2]='Ma';
$LDShortDay[3]='Me';
$LDShortDay[4]='En';
$LDShortDay[5]='Pr';
$LDShortDay[6]='Sh';
$LDShortDay[7]='Di';
				
$LDBatchNumber='Nr. i serisë';
$LDMaterial='Materiali:';
$LDEmergencyProgram='Fushat e hijezuara vjollcë i përkasin programit të urgjencës';
$LDPhoneOrder=' = duhet konfirmuar me telefon';
/* 2002-09-03 EL */					  
$LDSearchPatient='Kërko pacientin';
$LDPlsSelectPatientFirst='Ju lutemi kërkoni fillimisht pacientin.';
/* 2002-09-11 EL */
$LDPendingTestRequest='Kërkesa për test në pritje';
/* 2002-10-14 EL */
$LDDone='U krye! Zhvendose formularin në arkiv';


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