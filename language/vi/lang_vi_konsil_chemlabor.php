<?php
$LDDiagnosticTest='Đơn xét nghiệm chẩn đoán';
$LDHospitalName='Bệnh viện Trung tâm';
$LDCentralLab='Xét nghiệm trung tâm';
$LDLabel='Nhãn';
$LDRoomNr='Số phòng.';
$LDSamplingTime='Thời gian lấy mẫu';
$LDDay='Ngày';
$LDMinutes='Phút';
$LDHours='Giờ';
$LDBatchNr='Số lô.';
$LDCaseNr='Số ca';
$LDHouse='Nhà';
$LDHematology='Huyết học';
$LDCoagulation='Đông máu';
$LDUrine='Nước tiểu';
$LDSerum='Huyết thanh';
$LDGlucose='Glucose';
$LD9Hour='9.00';
$LD15Hour='15.00';
$LDSober='đói';
$LDBloodSugar='BLS';
$LDBLoodSugar1='BLS1';
$LDBloodPlasma='BLP';
$LDDoctorSignature='Chữ ký bác sĩ';
$LDLifeRisk='Nguy cơ tử vong';
$LDRarity='Độ hiếm';
$LDSpecTest='Xét nghiệm đặc biệt';
$LDClinicalInfo='thông tin lâm sàng';

$LDShortMonth[0]='';
$LDShortMonth[1]='Th1';
$LDShortMonth[2]='Th2';
$LDShortMonth[3]='Th3';
$LDShortMonth[4]='Th4';
$LDShortMonth[5]='Tháng 5';
$LDShortMonth[6]='Th6';
$LDShortMonth[7]='Th7';
$LDShortMonth[8]='Th8';
$LDShortMonth[9]='Th9';
$LDShortMonth[10]='Th10';
$LDShortMonth[11]='Th11';
$LDShortMonth[12]='Th12';
								   
$LDShortDay[0]='CN';
$LDShortDay[1]='T2';
$LDShortDay[2]='T3';
$LDShortDay[3]='T4';
$LDShortDay[4]='T5';
$LDShortDay[5]='T6';
$LDShortDay[6]='T7';
$LDShortDay[7]='CN';
				
$LDBatchNumber='Số lô.';
$LDMaterial='Mẫu:';
$LDEmergencyProgram='Các trường tô tím thuộc chương trình cấp cứu';
$LDPhoneOrder=' = phải xác nhận qua điện thoại';
/* 2002-09-03 EL */							  
$LDSearchPatient='Tìm bệnh nhân';
$LDPlsSelectPatientFirst='Vui lòng tìm bệnh nhân trước.';
/* 2002-09-11 EL */
$LDPendingTestRequest='Yêu cầu xét nghiệm đang chờ';
/* 2002-10-14 EL */
$LDDone='Xong! Chuyển biểu mẫu vào lưu trữ';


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