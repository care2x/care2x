<?php
$LDDiagnosticTest='诊断检查医嘱';
$LDHospitalName='中心医院';
$LDCentralLab='中心检验科';
$LDLabel='标签';
$LDRoomNr='房间号';
$LDSamplingTime='采样时间';
$LDDay='天';
$LDMinutes='分钟';
$LDHours='小时';
$LDBatchNr='批号';
$LDCaseNr='病例号';
$LDHouse='房屋';
$LDHematology='血液学';
$LDCoagulation='凝血';
$LDUrine='尿液';
$LDSerum='血清';
$LDGlucose='葡萄糖';
$LD9Hour='9.00';
$LD15Hour='15.00';
$LDSober='空腹';
$LDBloodSugar='BLS';
$LDBLoodSugar1='BLS1';
$LDBloodPlasma='BLP';
$LDDoctorSignature='医生签名';
$LDLifeRisk='生命风险';
$LDRarity='罕见程度';
$LDSpecTest='特殊检查';
$LDClinicalInfo='临床信息';

$LDShortMonth[0]='';
$LDShortMonth[1]='1月';
$LDShortMonth[2]='2月';
$LDShortMonth[3]='3月';
$LDShortMonth[4]='4月';
$LDShortMonth[5]='五月';
$LDShortMonth[6]='6月';
$LDShortMonth[7]='7月';
$LDShortMonth[8]='8月';
$LDShortMonth[9]='9月';
$LDShortMonth[10]='10月';
$LDShortMonth[11]='11月';
$LDShortMonth[12]='12月';
								   
$LDShortDay[0]='日';
$LDShortDay[1]='一';
$LDShortDay[2]='二';
$LDShortDay[3]='三';
$LDShortDay[4]='四';
$LDShortDay[5]='五';
$LDShortDay[6]='六';
$LDShortDay[7]='日';
				
$LDBatchNumber='批号';
$LDMaterial='材料：';
$LDEmergencyProgram='紫色阴影字段属于急诊项目';
$LDPhoneOrder=' = 必须通过电话确认';
/* 2002-09-03 EL */							  
$LDSearchPatient='搜索患者';
$LDPlsSelectPatientFirst='请先搜索患者。';
/* 2002-09-11 EL */
$LDPendingTestRequest='待处理检查申请';
/* 2002-10-14 EL */
$LDDone='已完成！将表格移至档案';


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