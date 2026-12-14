<?php
$LDDiagnosticTest='Agizo la Kipimo cha Utambuzi';
$LDHospitalName='Hospitali Kuu';
$LDCentralLab='Maabara Kuu';
$LDLabel='Lebo';
$LDRoomNr='Na. ya chumba';
$LDSamplingTime='Muda wa kuchukua sampuli';
$LDDay='Siku';
$LDMinutes='Dakika';
$LDHours='Saa';
$LDBatchNr='Na. ya kundi';
$LDCaseNr='Namba ya kesi';
$LDHouse='Nyumba';
$LDHematology='Hematolojia';
$LDCoagulation='Mgundu wa damu (Coagulation)';
$LDUrine='Mkojo';
$LDSerum='Seramu';
$LDGlucose='Glukosi';
$LD9Hour='9.00';
$LD15Hour='15.00';
$LDSober='bila kula';
$LDBloodSugar='BLS';
$LDBLoodSugar1='BLS1';
$LDBloodPlasma='BLP';
$LDDoctorSignature='Sahihi ya daktari';
$LDLifeRisk='Hatari kwa uhai';
$LDRarity='Uhaba';
$LDSpecTest='Vipimo maalum';
$LDClinicalInfo='taarifa za kliniki';

$LDShortMonth[0]='';
$LDShortMonth[1]='Jan';
$LDShortMonth[2]='Feb';
$LDShortMonth[3]='Mac';
$LDShortMonth[4]='Apr';
$LDShortMonth[5]='Mei';
$LDShortMonth[6]='Jun';
$LDShortMonth[7]='Jul';
$LDShortMonth[8]='Ago';
$LDShortMonth[9]='Sep';
$LDShortMonth[10]='Okt';
$LDShortMonth[11]='Nov';
$LDShortMonth[12]='Des';
								   
$LDShortDay[0]='Jpili';
$LDShortDay[1]='Jtatu';
$LDShortDay[2]='Jnne';
$LDShortDay[3]='Jtano';
$LDShortDay[4]='Alh';
$LDShortDay[5]='Iju';
$LDShortDay[6]='Jmosi';
$LDShortDay[7]='Jpili';
				
$LDBatchNumber='Na. ya kundi';
$LDMaterial='Sampuli:';
$LDEmergencyProgram='Sehemu zenye kivuli cha zambarau ni za programu ya dharura';
$LDPhoneOrder=' = lazima ithibitishwe kwa simu';
/* 2002-09-03 EL */							  
$LDSearchPatient='Tafuta mgonjwa';
$LDPlsSelectPatientFirst='Tafadhali mtafute mgonjwa kwanza.';
/* 2002-09-11 EL */
$LDPendingTestRequest='Ombi la Kipimo Linalosubiri';
/* 2002-10-14 EL */
$LDDone='Imekamilika! Hamisha fomu kwenye kumbukumbu';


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