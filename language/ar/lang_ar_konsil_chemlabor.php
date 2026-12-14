<?php
$LDDiagnosticTest='طلب فحص تشخيصي';
$LDHospitalName='المستشفى المركزي';
$LDCentralLab='المختبر المركزي';
$LDLabel='الملصق';
$LDRoomNr='رقم الغرفة';
$LDSamplingTime='وقت أخذ العينة';
$LDDay='اليوم';
$LDMinutes='الدقائق';
$LDHours='الساعات';
$LDBatchNr='رقم الدفعة';
$LDCaseNr='رقم الحالة';
$LDHouse='المنزل';
$LDHematology='طب الدم';
$LDCoagulation='التخثر';
$LDUrine='البول';
$LDSerum='المصل';
$LDGlucose='الغلوكوز';
$LD9Hour='9.00';
$LD15Hour='15.00';
$LDSober='صائم';
$LDBloodSugar='BLS';
$LDBLoodSugar1='BLS1';
$LDBloodPlasma='BLP';
$LDDoctorSignature='توقيع الطبيب';
$LDLifeRisk='خطر على الحياة';
$LDRarity='الندرة';
$LDSpecTest='فحوصات خاصة';
$LDClinicalInfo='معلومات سريرية';

$LDShortMonth[0]='';
$LDShortMonth[1]='ينا';
$LDShortMonth[2]='فبر';
$LDShortMonth[3]='مار';
$LDShortMonth[4]='أبر';
$LDShortMonth[5]='مايو';
$LDShortMonth[6]='يون';
$LDShortMonth[7]='يول';
$LDShortMonth[8]='أغس';
$LDShortMonth[9]='سبت';
$LDShortMonth[10]='أكت';
$LDShortMonth[11]='نوف';
$LDShortMonth[12]='ديس';
								   
$LDShortDay[0]='أح';
$LDShortDay[1]='اث';
$LDShortDay[2]='ث';
$LDShortDay[3]='أر';
$LDShortDay[4]='خ';
$LDShortDay[5]='ج';
$LDShortDay[6]='س';
$LDShortDay[7]='أح';
				
$LDBatchNumber='رقم الدفعة';
$LDMaterial='المادة:';
$LDEmergencyProgram='الحقول المظللة بالبنفسجي تخص برنامج الطوارئ';
$LDPhoneOrder=' = يجب التأكيد بالهاتف';
/* 2002-09-03 EL */							  
$LDSearchPatient='بحث مريض';
$LDPlsSelectPatientFirst='يرجى البحث عن المريض أولًا.';
/* 2002-09-11 EL */
$LDPendingTestRequest='طلب فحص معلّق';
/* 2002-10-14 EL */
$LDDone='تم! انقل النموذج إلى الأرشيف';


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