<?php
/**
* CARE2X Integrated Hospital Information System
* Language table: Vital Statistics Calculator plugin
* (plugins/vital_statistics_calculator/)
*
* The plugin was contributed by Gjergj Sheldija with the form in
* Albanian and the results page already referencing $LD variables
* for which no language table existed. This table supplies the
* English strings following the standard Care2X language approach:
* define('LANG_FILE','vitalcalc.php') in the calling script loads
* language/<lang>/lang_<lang>_vitalcalc.php via inc_front_chain_lang.php,
* falling back to the default language.
*/

$LDPersonalPhysicalEval='Đánh giá thể chất cá nhân';
$LDVitalCalcTitle='Máy tính thống kê sinh tồn';
$LDVitalCalcJSWarn='Lưu ý: JavaScript phải được bật';
$LDVitalCalcAge='Tuổi của bạn (năm) là';
$LDVitalCalcSex='Bạn là?';
$LDMale='Nam';
$LDFemale='Nữ';
$LDVitalCalcWeightKg='Cân nặng của bạn (kg) là';
$LDVitalCalcWeightLbs='Cân nặng của bạn (lbs) là';
$LDVitalCalcWaistCm='Vòng eo của bạn (cm) là';
$LDVitalCalcWaistInch='Vòng eo của bạn (inch) là';
$LDVitalCalcHeightCm='Chiều cao của bạn (cm) là';
$LDVitalCalcHeightFtIn='Chiều cao của bạn (feet và inch) là';
$LDPulseRate='Nhịp mạch';
$LDbeatsperminute='nhịp mỗi phút';
$LDVitalCalcBP='Huyết áp của bạn (mm Hg) là';
$LDsystolic='tâm thu';
$LDdiastolic='tâm trương';
$LDCalculate='Tính';
$LDClearForm='Xóa biểu mẫu';
$LDVitalCalcNote='Chỉ điền một cân nặng (kg hoặc lb) và một chiều cao (cm hoặc feet). Chương trình sẽ tự tính cái còn lại.';
$LDVitalCalcDoubt='Nếu nghi ngờ, nhờ điều dưỡng hoặc nhân viên y tế giúp đỡ';
$LDEnterNumber='Vui lòng nhập số';

$LDResultsInterpretations='Kết quả và diễn giải';
$LDWeight='Cân nặng';
$LDBasalMetabolicRate='Tốc độ chuyển hóa cơ bản';
$LDyears='tuổi';
$LDand='và';
$LDor='hoặc';
$LDKgs='kg';
$LDKgsor='kg hoặc';
$LDlbs='lbs';
$LDcmsor='cm hoặc';
$LDinches='inch';
$LDtorr='torr';
$LDkPa='kPa';

$LDYoungMen='nam thanh niên';
$LDman='nam';
$LDYoungLady='nữ thanh niên';
$LDlady='nữ';
$LDTheBMICalculations='Các tính toán BMI dưới đây áp dụng cho người lớn.';
$LDTheseBMICalculations='Các tính toán BMI này là gần đúng cho nhóm tuổi của bạn.';

$LDNotOverweight='Bạn không thừa cân.';
$LDunderweight='thiếu cân';
$LDwithinRange='trong khoảng bình thường';
$LDoverweight='thừa cân';
$LDsignificantlyoverweight='thừa cân đáng kể';
$LDobese='béo phì';
$LDpronetohealthrisks='dễ có nguy cơ sức khỏe, ';
$LDbradycardia='nhịp chậm (mạch chậm)';
$LDSinusTachycardia='nhịp nhanh xoang (mạch nhanh)';
$LDTachycardia='nhịp nhanh (mạch rất nhanh)';
$LDhypotensive='hạ huyết áp (huyết áp thấp)';
$LDmildlyhypertensive='tăng huyết áp nhẹ';
$LDmoderatelyhypertensive='tăng huyết áp vừa';
$LDseverelyhypertensive='tăng huyết áp nặng';
$LDidiopathicHypertension='tăng huyết áp vô căn';

$LDVitalCalcTxt[0]='Bạn thừa cân.';
$LDVitalCalcTxt[1]='Bạn thừa cân và vòng eo của bạn trên mức tối đa khuyến nghị.';
$LDVitalCalcTxt[2]='Bạn béo phì (độ I).';
$LDVitalCalcTxt[3]='Bạn béo phì (độ I) và vòng eo của bạn trên mức tối đa khuyến nghị.';
$LDVitalCalcTxt[4]='Bạn béo phì (độ II).';
$LDVitalCalcTxt[5]='Bạn béo phì nặng (độ III).';
$LDVitalCalcTxt[6]='Cân nặng của bạn bằng cân nặng cơ thể lý tưởng.';
$LDVitalCalcTxt[7]='Cân nặng cơ thể lý tưởng của bạn là';
$LDVitalCalcTxt[8]='Hiệu áp này bất thường.';
$LDVitalCalcTxt[9]='';
$LDVitalCalcTxt[10]='Hiệu áp này bình thường.';
$LDVitalCalcTxt[11]='Mạch của bạn chậm nguy hiểm. Vui lòng tham khảo bác sĩ.';
$LDVitalCalcTxt[12]='nhịp nhanh cực độ. Vui lòng tham khảo bác sĩ.';
$LDVitalCalcTxt[13]='bình thường';
$LDVitalCalcTxt[14]='bình thường';
$LDVitalCalcTxt[15]=' và bạn <font color="red">béo phì</font>';
$LDVitalCalcTxt[16]=' và bạn <font color="red">thừa cân</font>';
$LDVitalCalcTxt[17]=' và bạn trong khoảng bình thường.';
$LDVitalCalcTxt[18]='trên khoảng bình thường.';
$LDVitalCalcTxt[19]='dưới khoảng bình thường.';
$LDVitalCalcTxt[20]='trong khoảng bình thường.';
$LDVitalCalcTxt[21]='Đây có thể là tăng huyết áp thứ phát. Vui lòng tham khảo bác sĩ.';
$LDVitalCalcTxt[22]='Huyết áp của bạn bình thường theo tuổi.';
$LDVitalCalcTxt[23]='Kết quả cho một';
$LDVitalCalcTxt[24]='tuổi';
$LDVitalCalcTxt[25]='Đối với một';
$LDVitalCalcTxt[26]='với chiều cao của bạn, khoảng cân nặng khỏe mạnh là giữa';
$LDVitalCalcTxt[27]='kg. Trên';
$LDVitalCalcTxt[28]='Theo pound, khoảng đó là giữa';
$LDVitalCalcTxt[29]='lbs là ngưỡng béo phì.';
$LDVitalCalcTxt[30]='Chỉ số khối cơ thể (BMI)';
$LDVitalCalcTxt[31]='Ở chiều cao';
$LDVitalCalcTxt[32]='BMI của bạn là';
$LDVitalCalcTxt[33]='Nhu cầu calo hằng ngày';
$LDVitalCalcTxt[34]='Nhu cầu calo hằng ngày ước tính của bạn là giữa';
$LDVitalCalcTxt[35]='calo mỗi ngày.';
$LDVitalCalcTxt[36]='Diện tích bề mặt cơ thể và mỡ cơ thể';
$LDVitalCalcTxt[37]='Diện tích bề mặt cơ thể của bạn là';
$LDVitalCalcTxt[38]='Phần trăm mỡ cơ thể ước tính của bạn là';
$LDVitalCalcTxt[39]='là';
$LDVitalCalcTxt[40]='Huyết áp của bạn là';
$LDVitalCalcTxt[41]='Bạn là';
$LDVitalCalcTxt[42]='. Theo tuổi của bạn:';
$LDVitalCalcTxt[43]='Hiệu áp của bạn là';
$LDVitalCalcTxt[44]='mm Hg.';
$LDVitalCalcTxt[45]='Nhịp mạch của bạn là';
$LDVitalCalcTxt[46]='nhịp mỗi phút, là';
$LDVitalCalcTxt[47]='Nhịp tim mục tiêu tối đa của bạn là';
$LDVitalCalcTxt[48]='Nhịp tim tập luyện tối ưu của bạn khoảng';
$LDVitalCalcTxt[49]='nhịp mỗi phút.';
$LDVitalCalcTxt[50]='Chỉ số tốc độ chuyển hóa cơ bản của bạn là';
$LDVitalCalcTxt[51]='1 torr = 1 mm Hg.';
$LDVitalCalcTxt[52]='Các kết quả này chỉ là ước tính và không thay thế khám y khoa.';
$LDVitalCalcTxt[53]='Nếu nghi ngờ, vui lòng tham khảo bác sĩ của bạn.';
$LDVitalCalcTxt[54]='Tính lại';
$LDVitalCalcTxt[55]='Cân nặng của bạn là';
$LDVitalCalcBPHeading='Huyết áp';
