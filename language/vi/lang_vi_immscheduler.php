<?php
/**
* CARE2X Integrated Hospital Information System
* Language table: Immunisation Schedule Calculator plugin
* (plugins/immune_scheduler/, by Dr. S. B. Bhattacharyya, Sudisa)
*
* define('LANG_FILE','immscheduler.php') in the calling script loads
* language/<lang>/lang_<lang>_immscheduler.php via
* inc_front_chain_lang.php, falling back to the default language.
* Vaccine names, dose notes and schedule labels are keyed arrays;
* im_sch_schedules.inc stores the keys.
*/

$LDImmSchTitle='Tính lịch tiêm chủng được khuyến nghị phổ biến';
$LDImmSchFormTitle='Lịch tiêm chủng';
$LDImmSchChildIs='Con của bạn là';
$LDImmSchMale='Nam';
$LDImmSchFemale='Nữ';
$LDImmSchBirthdate='Ngày sinh của con bạn là';
$LDImmSchSchedule='Lịch tiêm chủng';
$LDImmSchCalculate='Tính';
$LDImmSchMonth[1]='Tháng 1';
$LDImmSchMonth[2]='Tháng 2';
$LDImmSchMonth[3]='Tháng 3';
$LDImmSchMonth[4]='Tháng 4';
$LDImmSchMonth[5]='Tháng 5';
$LDImmSchMonth[6]='Tháng 6';
$LDImmSchMonth[7]='Tháng 7';
$LDImmSchMonth[8]='Tháng 8';
$LDImmSchMonth[9]='Tháng 9';
$LDImmSchMonth[10]='Tháng 10';
$LDImmSchMonth[11]='Tháng 11';
$LDImmSchMonth[12]='Tháng 12';

$LDImmSchScheduleLabel['iap2025']='IAP-ACVIP 2025 (Học viện Nhi khoa Ấn Độ)';
$LDImmSchScheduleLabel['uip']='UIP - Chương trình Tiêm chủng Mở rộng Ấn Độ (chính phủ, miễn phí)';
$LDImmSchScheduleLabel['legacy2003']='Legacy 2003 (lịch plugin gốc, IAP khoảng 2003)';
$LDImmSchScheduleLabel['tanzania']='Tanzania EPI/IVD - lịch tiêm chủng quốc gia';

$LDImmSchInvalidDate='Ngày đã nhập KHÔNG hợp lệ. Thử lại...';
$LDImmSchWrongBirthDate='Ngày sinh sai';
$LDImmSchHe='Cháu trai';
$LDImmSchShe='Cháu gái';
$LDImmSchRecommended='Lịch tiêm chủng được khuyến nghị cho con bạn như sau:';
$LDImmSchScheduleIs='Lịch:';
$LDImmSchDobIs='Ngày sinh của con bạn là';
$LDImmSchIsNow='hiện nay';
$LDImmSchYearsAndMonths='tuổi và';
$LDImmSchMonthsOld='tháng tuổi';
$LDImmSchVaccineName='Tên vắc-xin';
$LDImmSchFirstDose='Ngày đến hạn liều đầu tiên';
$LDImmSchSecondDose='Ngày đến hạn liều thứ hai';
$LDImmSchThirdDose='Ngày đến hạn liều thứ ba';
$LDImmSchFourthDose='Ngày đến hạn liều thứ tư';
$LDImmSchFifthDose='Ngày đến hạn liều thứ năm';
$LDImmSchMissed='Nếu bạn đã bỏ lỡ bất kỳ liều nào, vui lòng tham khảo bác sĩ nhi của con bạn ngay';
$LDImmSchRedDates='Các ngày màu <font color=#FF0033>đỏ</font> nghĩa là đã qua tính đến hôm nay';
$LDImmSchDoctorFinal='Vui lòng nhớ rằng quyết định của bác sĩ là cuối cùng. Mọi thay đổi/bổ sung do bác sĩ đề xuất là tuyệt đối';
$LDImmSchControversial='Lưu ý: Một số vắc-xin còn gây tranh cãi và do đó có thể không được tiêm';
$LDImmSchPrint='Bạn có thể in lịch này bằng nút in';
$LDImmSchRepeat='Tính lại';
$LDImmSchCreditTitle='Máy tính lịch tiêm chủng';
$LDImmSchWrittenBy='Viết bởi Dr. S. B. Bhattacharyya';
$LDImmSchCopyright='&copy; Sudisa Consultancy Services, Faridabad, India &mdash; 2003&ndash;2014';
$LDImmSchContributed='Đóng góp như một plugin cho Care2X.';
$LDImmSchFormCopyright='&copy; Sudisa - 2004 đến 2014';

$LDImmSchVaccine['bcg']='BCG';
$LDImmSchVaccine['opv_oral']='OPV (bại liệt đường uống)';
$LDImmSchVaccine['opv']='OPV';
$LDImmSchVaccine['hepb']='Viêm gan B';
$LDImmSchVaccine['hepb_birth']='Viêm gan B (liều sơ sinh)';
$LDImmSchVaccine['dtp']='DTP (DTwP/DTaP)';
$LDImmSchVaccine['dpt']='DPT';
$LDImmSchVaccine['dpt_booster']='DPT nhắc lại';
$LDImmSchVaccine['ipv']='IPV (bại liệt tiêm)';
$LDImmSchVaccine['fipv']='fIPV (IPV phân liều)';
$LDImmSchVaccine['hib']='Hib';
$LDImmSchVaccine['hib_titre']='Hiệu giá HIB';
$LDImmSchVaccine['rotavirus']='Rotavirus';
$LDImmSchVaccine['rotavirus_rotarix']='Rotavirus (Rotarix RV1)';
$LDImmSchVaccine['pcv']='PCV (phế cầu)';
$LDImmSchVaccine['influenza']='Cúm';
$LDImmSchVaccine['tcv']='Liên hợp thương hàn (TCV)';
$LDImmSchVaccine['typhoid']='Thương hàn';
$LDImmSchVaccine['mmr']='MMR';
$LDImmSchVaccine['mr']='MR (sởi-rubella)';
$LDImmSchVaccine['measles']='Sởi';
$LDImmSchVaccine['rubella']='Rubella';
$LDImmSchVaccine['hepa']='Viêm gan A';
$LDImmSchVaccine['varicella']='Thủy đậu (varicella)';
$LDImmSchVaccine['chicken_pox']='Thủy đậu';
$LDImmSchVaccine['meningitis']='Viêm màng não';
$LDImmSchVaccine['je']='Viêm não Nhật Bản (huyện lưu hành)';
$LDImmSchVaccine['pentavalent_in']='Ngũ giá (DPT+HepB+Hib)';
$LDImmSchVaccine['pentavalent_tz']='Ngũ giá (DTP-HepB-Hib)';
$LDImmSchVaccine['hpv_girls']='HPV (bé gái)';
$LDImmSchVaccine['hpv_boys']='HPV (bé trai)';
$LDImmSchVaccine['tdap_td']='Tdap / Td';
$LDImmSchVaccine['td']='Td';
$LDImmSchVaccine['tt']='TT';
$LDImmSchVaccine['hepb_booster']='Viêm gan B nhắc lại';
$LDImmSchVaccine['opv_booster']='OPV nhắc lại';
$LDImmSchVaccine['dt_booster']='DT nhắc lại';

$LDImmSchNote['at_birth']='lúc sinh';
$LDImmSchNote['birth_dose']='liều sơ sinh';
$LDImmSchNote['opv0_at_birth']='OPV-0, lúc sinh';
$LDImmSchNote['within_24h']='trong vòng 24 giờ';
$LDImmSchNote['within']='trong vòng';
$LDImmSchNote['hepb_4th_combination']='liều thứ 4 được phép kết hợp';
$LDImmSchNote['booster']='nhắc lại';
$LDImmSchNote['booster1_16_18m']='nhắc lại 1, 16-18 tháng';
$LDImmSchNote['booster2_4_6y']='nhắc lại 2, 4-6 tuổi';
$LDImmSchNote['booster_16_18m']='nhắc lại, 16-18 tháng';
$LDImmSchNote['booster_16_24m']='nhắc lại, 16-24 tháng';
$LDImmSchNote['booster1_16_24m']='nhắc lại 1, 16-24 tháng';
$LDImmSchNote['booster2_5_6y']='nhắc lại 2, 5-6 tuổi';
$LDImmSchNote['booster_9_12m']='nhắc lại, 9-12 tháng';
$LDImmSchNote['rv1_no_third']='không cần cho RV1 2 liều';
$LDImmSchNote['rotarix_2dose']='loạt 2 liều, không có liều 14 tuần';
$LDImmSchNote['flu_yearly']='sau đó hằng năm đến 5 tuổi';
$LDImmSchNote['tcv_single']='6-9 tháng, liều duy nhất, không nhắc lại';
$LDImmSchNote['mmr_4_6y']='4-6 tuổi';
$LDImmSchNote['hepa_note']='1 liều vắc-xin sống; liều 2 lúc 18-19 tháng nếu bất hoạt';
$LDImmSchNote['varicella_2nd']='18-19 tháng';
$LDImmSchNote['hpv_girls_iap']='liều duy nhất, 9-15 tuổi';
$LDImmSchNote['hpv_boys_1']='liều 1, 9-15 tuổi';
$LDImmSchNote['hpv_boys_2']='liều 2, 6 tháng sau liều 1';
$LDImmSchNote['tdap_preferred']='ưu tiên Tdap';
$LDImmSchNote['td_16_18y']='Td hoặc Tdap, 16-18 tuổi';
$LDImmSchNote['with_mr1']='cùng MR-1';
$LDImmSchNote['window_9_12m']='9-12 tháng';
$LDImmSchNote['window_16_24m']='16-24 tháng';
$LDImmSchNote['single_dose']='liều duy nhất';
$LDImmSchNote['hepb_approx_1m']='khoảng 1 tháng sau liều 1';
$LDImmSchNote['hepb_approx_6m']='khoảng 6 tháng sau liều 2';
$LDImmSchNote['typhoid_every_3y']='Mỗi ba năm sau đó';
$LDImmSchNote['tt_every_10y']='Mỗi 10 năm một lần';
$LDImmSchNote['ipv2_39w']='liều 2 lúc 39 tuần, giới thiệu 2025';
$LDImmSchNote['hpv_tz']='liều duy nhất; bé gái sống chung với HIV nhận 3 liều';
