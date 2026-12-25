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

$LDImmSchTitle='计算常用推荐免疫接种程序';
$LDImmSchFormTitle='免疫接种程序';
$LDImmSchChildIs='您的孩子是';
$LDImmSchMale='男';
$LDImmSchFemale='女';
$LDImmSchBirthdate='您孩子的出生日期是';
$LDImmSchSchedule='免疫接种程序';
$LDImmSchCalculate='计算';
$LDImmSchMonth[1]='一月';
$LDImmSchMonth[2]='二月';
$LDImmSchMonth[3]='三月';
$LDImmSchMonth[4]='四月';
$LDImmSchMonth[5]='五月';
$LDImmSchMonth[6]='六月';
$LDImmSchMonth[7]='七月';
$LDImmSchMonth[8]='八月';
$LDImmSchMonth[9]='九月';
$LDImmSchMonth[10]='十月';
$LDImmSchMonth[11]='十一月';
$LDImmSchMonth[12]='十二月';

$LDImmSchScheduleLabel['iap2025']='IAP-ACVIP 2025（印度儿科学会）';
$LDImmSchScheduleLabel['uip']='UIP - 印度全民免疫计划（政府免费）';
$LDImmSchScheduleLabel['legacy2003']='旧版 2003（原插件程序，约 2003 年 IAP）';
$LDImmSchScheduleLabel['tanzania']='坦桑尼亚 EPI/IVD - 国家免疫接种程序';

$LDImmSchInvalidDate='输入的日期无效。请重试...';
$LDImmSchWrongBirthDate='出生日期错误';
$LDImmSchHe='他';
$LDImmSchShe='她';
$LDImmSchRecommended='您孩子的推荐免疫接种程序如下：';
$LDImmSchScheduleIs='程序：';
$LDImmSchDobIs='您孩子的出生日期是';
$LDImmSchIsNow='现在是';
$LDImmSchYearsAndMonths='岁零';
$LDImmSchMonthsOld='个月大';
$LDImmSchVaccineName='疫苗名称';
$LDImmSchFirstDose='第一剂到期日期';
$LDImmSchSecondDose='第二剂到期日期';
$LDImmSchThirdDose='第三剂到期日期';
$LDImmSchFourthDose='第四剂到期日期';
$LDImmSchFifthDose='第五剂到期日期';
$LDImmSchMissed='如果错过了其中任何一项，请立即咨询您孩子的儿科医生';
$LDImmSchRedDates='<font color=#FF0033>红色</font>日期表示截至今天已过期';
$LDImmSchDoctorFinal='请记住，医生的决定是最终决定。医生建议的任何更改/补充都是绝对的';
$LDImmSchControversial='注：某些疫苗存在争议，因此可能完全不接种';
$LDImmSchPrint='您可以使用打印按钮打印此程序表';
$LDImmSchRepeat='重新计算';
$LDImmSchCreditTitle='免疫接种程序计算器';
$LDImmSchWrittenBy='作者：S. B. Bhattacharyya 医生';
$LDImmSchCopyright='&copy; Sudisa Consultancy Services，印度法里达巴德 &mdash; 2003&ndash;2014';
$LDImmSchContributed='作为插件贡献给 Care2X。';
$LDImmSchFormCopyright='&copy; Sudisa - 2004 至 2014';

$LDImmSchVaccine['bcg']='BCG（卡介苗）';
$LDImmSchVaccine['opv_oral']='OPV（口服脊髓灰质炎疫苗）';
$LDImmSchVaccine['opv']='OPV';
$LDImmSchVaccine['hepb']='乙型肝炎疫苗';
$LDImmSchVaccine['hepb_birth']='乙型肝炎疫苗（出生剂量）';
$LDImmSchVaccine['dtp']='DTP（DTwP/DTaP，百白破疫苗）';
$LDImmSchVaccine['dpt']='DPT（百白破疫苗）';
$LDImmSchVaccine['dpt_booster']='DPT 加强剂';
$LDImmSchVaccine['ipv']='IPV（注射型脊髓灰质炎疫苗）';
$LDImmSchVaccine['fipv']='fIPV（分剂量 IPV）';
$LDImmSchVaccine['hib']='Hib（b 型流感嗜血杆菌疫苗）';
$LDImmSchVaccine['hib_titre']='HIB 滴度';
$LDImmSchVaccine['rotavirus']='轮状病毒疫苗';
$LDImmSchVaccine['rotavirus_rotarix']='轮状病毒疫苗（Rotarix RV1）';
$LDImmSchVaccine['pcv']='PCV（肺炎球菌疫苗）';
$LDImmSchVaccine['influenza']='流感疫苗';
$LDImmSchVaccine['tcv']='伤寒结合疫苗（TCV）';
$LDImmSchVaccine['typhoid']='伤寒疫苗';
$LDImmSchVaccine['mmr']='MMR（麻腮风疫苗）';
$LDImmSchVaccine['mr']='MR（麻疹-风疹疫苗）';
$LDImmSchVaccine['measles']='麻疹疫苗';
$LDImmSchVaccine['rubella']='风疹疫苗';
$LDImmSchVaccine['hepa']='甲型肝炎疫苗';
$LDImmSchVaccine['varicella']='水痘疫苗';
$LDImmSchVaccine['chicken_pox']='水痘疫苗';
$LDImmSchVaccine['meningitis']='脑膜炎疫苗';
$LDImmSchVaccine['je']='日本脑炎疫苗（流行地区）';
$LDImmSchVaccine['pentavalent_in']='五联疫苗（DPT+HepB+Hib）';
$LDImmSchVaccine['pentavalent_tz']='五联疫苗（DTP-HepB-Hib）';
$LDImmSchVaccine['hpv_girls']='HPV（女孩）';
$LDImmSchVaccine['hpv_boys']='HPV（男孩）';
$LDImmSchVaccine['tdap_td']='Tdap / Td';
$LDImmSchVaccine['td']='Td';
$LDImmSchVaccine['tt']='TT（破伤风类毒素）';
$LDImmSchVaccine['hepb_booster']='乙型肝炎疫苗加强剂';
$LDImmSchVaccine['opv_booster']='OPV 加强剂';
$LDImmSchVaccine['dt_booster']='DT 加强剂';

$LDImmSchNote['at_birth']='出生时';
$LDImmSchNote['birth_dose']='出生剂量';
$LDImmSchNote['opv0_at_birth']='OPV-0，出生时';
$LDImmSchNote['within_24h']='24 小时内';
$LDImmSchNote['within']='在……内';
$LDImmSchNote['hepb_4th_combination']='允许第 4 剂联合接种';
$LDImmSchNote['booster']='加强剂';
$LDImmSchNote['booster1_16_18m']='加强剂 1，16-18 个月';
$LDImmSchNote['booster2_4_6y']='加强剂 2，4-6 岁';
$LDImmSchNote['booster_16_18m']='加强剂，16-18 个月';
$LDImmSchNote['booster_16_24m']='加强剂，16-24 个月';
$LDImmSchNote['booster1_16_24m']='加强剂 1，16-24 个月';
$LDImmSchNote['booster2_5_6y']='加强剂 2，5-6 岁';
$LDImmSchNote['booster_9_12m']='加强剂，9-12 个月';
$LDImmSchNote['rv1_no_third']='2 剂 RV1 无需此剂';
$LDImmSchNote['rotarix_2dose']='2 剂系列，无 14 周剂量';
$LDImmSchNote['flu_yearly']='此后每年一次至 5 岁';
$LDImmSchNote['tcv_single']='6-9 个月，单剂，无加强剂';
$LDImmSchNote['mmr_4_6y']='4-6 岁';
$LDImmSchNote['hepa_note']='1 剂活疫苗；如为灭活疫苗，第 2 剂在 18-19 个月';
$LDImmSchNote['varicella_2nd']='18-19 个月';
$LDImmSchNote['hpv_girls_iap']='单剂，9-15 岁';
$LDImmSchNote['hpv_boys_1']='第 1 剂，9-15 岁';
$LDImmSchNote['hpv_boys_2']='第 2 剂，第 1 剂后 6 个月';
$LDImmSchNote['tdap_preferred']='首选 Tdap';
$LDImmSchNote['td_16_18y']='Td 或 Tdap，16-18 岁';
$LDImmSchNote['with_mr1']='与 MR-1 同时';
$LDImmSchNote['window_9_12m']='9-12 个月';
$LDImmSchNote['window_16_24m']='16-24 个月';
$LDImmSchNote['single_dose']='单剂';
$LDImmSchNote['hepb_approx_1m']='约第 1 剂后 1 个月';
$LDImmSchNote['hepb_approx_6m']='约第 2 剂后 6 个月';
$LDImmSchNote['typhoid_every_3y']='此后每三年一次';
$LDImmSchNote['tt_every_10y']='每 10 年一次';
$LDImmSchNote['ipv2_39w']='第 2 剂在 39 周，2025 年引入';
$LDImmSchNote['hpv_tz']='单剂；感染 HIV 的女孩接种 3 剂';
