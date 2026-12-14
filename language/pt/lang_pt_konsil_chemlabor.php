<?php
$LDDiagnosticTest='Pedido de exame diagnóstico';
$LDHospitalName='Hospital Central';
$LDCentralLab='Laboratório Central';
$LDLabel='Etiqueta';
$LDRoomNr='Nº do quarto';
$LDSamplingTime='Hora da coleta';
$LDDay='Dia';
$LDMinutes='Minutos';
$LDHours='Horas';
$LDBatchNr='Nº do lote';
$LDCaseNr='Número do caso';
$LDHouse='Prédio';
$LDHematology='Hematologia';
$LDCoagulation='Coagulação';
$LDUrine='Urina';
$LDSerum='Soro';
$LDGlucose='Glicose';
$LD9Hour='9.00';
$LD15Hour='15.00';
$LDSober='em jejum';
$LDBloodSugar='BLS';
$LDBLoodSugar1='BLS1';
$LDBloodPlasma='BLP';
$LDDoctorSignature='Assinatura do médico';
$LDLifeRisk='Risco de vida';
$LDRarity='Raridade';
$LDSpecTest='Exames especiais';
$LDClinicalInfo='informações clínicas';

$LDShortMonth[0]='';
$LDShortMonth[1]='Jan';
$LDShortMonth[2]='Fev';
$LDShortMonth[3]='Mar';
$LDShortMonth[4]='Abr';
$LDShortMonth[5]='Mai';
$LDShortMonth[6]='Jun';
$LDShortMonth[7]='Jul';
$LDShortMonth[8]='Ago';
$LDShortMonth[9]='Set';
$LDShortMonth[10]='Out';
$LDShortMonth[11]='Nov';
$LDShortMonth[12]='Dez';
								   
$LDShortDay[0]='D';
$LDShortDay[1]='S';
$LDShortDay[2]='T';
$LDShortDay[3]='Q';
$LDShortDay[4]='Q';
$LDShortDay[5]='S';
$LDShortDay[6]='S';
$LDShortDay[7]='D';
				
$LDBatchNumber='Nº do lote';
$LDMaterial='Material:';
$LDEmergencyProgram='Os campos sombreados em violeta pertencem ao programa de emergência';
$LDPhoneOrder=' = deve ser confirmado por telefone';
/* 2002-09-03 EL */							  
$LDSearchPatient='Buscar paciente';
$LDPlsSelectPatientFirst='Busque o paciente primeiro.';
/* 2002-09-11 EL */
$LDPendingTestRequest='Solicitação de exame pendente';
/* 2002-10-14 EL */
$LDDone='Pronto! Mova o formulário para o arquivo';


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
