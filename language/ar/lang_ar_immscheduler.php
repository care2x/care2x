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

$LDImmSchTitle='حساب جدول التحصين الموصى به عادةً';
$LDImmSchFormTitle='جدول التحصين';
$LDImmSchChildIs='طفلك';
$LDImmSchMale='ذكر';
$LDImmSchFemale='أنثى';
$LDImmSchBirthdate='تاريخ ولادة طفلك هو';
$LDImmSchSchedule='جدول التحصين';
$LDImmSchCalculate='حساب';
$LDImmSchMonth[1]='يناير';
$LDImmSchMonth[2]='فبراير';
$LDImmSchMonth[3]='مارس';
$LDImmSchMonth[4]='أبريل';
$LDImmSchMonth[5]='مايو';
$LDImmSchMonth[6]='يونيو';
$LDImmSchMonth[7]='يوليو';
$LDImmSchMonth[8]='أغسطس';
$LDImmSchMonth[9]='سبتمبر';
$LDImmSchMonth[10]='أكتوبر';
$LDImmSchMonth[11]='نوفمبر';
$LDImmSchMonth[12]='ديسمبر';

$LDImmSchScheduleLabel['iap2025']='IAP-ACVIP 2025 (الأكاديمية الهندية لطب الأطفال)';
$LDImmSchScheduleLabel['uip']='UIP - برنامج التحصين الشامل في الهند (حكومي، مجاني)';
$LDImmSchScheduleLabel['legacy2003']='القديم 2003 (جدول المكوّن الإضافي الأصلي، IAP حوالي 2003)';
$LDImmSchScheduleLabel['tanzania']='EPI/IVD في تنزانيا - جدول التحصين الوطني';

$LDImmSchInvalidDate='التاريخ المدخل غير صالح. حاول مجددًا...';
$LDImmSchWrongBirthDate='تاريخ ولادة خاطئ';
$LDImmSchHe='هو';
$LDImmSchShe='هي';
$LDImmSchRecommended='جدول التحصين الموصى به لطفلك هو كما يلي:';
$LDImmSchScheduleIs='الجدول:';
$LDImmSchDobIs='تاريخ ولادة طفلك هو';
$LDImmSchIsNow='عمره الآن';
$LDImmSchYearsAndMonths='سنة/سنوات و';
$LDImmSchMonthsOld='شهرًا';
$LDImmSchVaccineName='اسم اللقاح';
$LDImmSchFirstDose='تاريخ استحقاق الجرعة الأولى';
$LDImmSchSecondDose='تاريخ الاستحقاق الثاني';
$LDImmSchThirdDose='تاريخ الاستحقاق الثالث';
$LDImmSchFourthDose='تاريخ الاستحقاق الرابع';
$LDImmSchFifthDose='تاريخ الاستحقاق الخامس';
$LDImmSchMissed='إذا فاتك أي من هذه، يرجى استشارة طبيب أطفال طفلك دون تأخير';
$LDImmSchRedDates='التواريخ بـ<font color=#FF0033>الأحمر</font> تعني أنها انقضت حتى اليوم';
$LDImmSchDoctorFinal='يرجى تذكّر أن قرار الطبيب نهائي. أي تغييرات/إضافات يقترحها الطبيب قطعية';
$LDImmSchControversial='ملاحظة: بعض اللقاحات مثيرة للجدل ولذلك قد لا تُعطى إطلاقًا';
$LDImmSchPrint='يمكنك طباعة هذا الجدول باستخدام زر الطباعة';
$LDImmSchRepeat='تكرار الحسابات';
$LDImmSchCreditTitle='حاسبة جدول التحصين';
$LDImmSchWrittenBy='كتبه الدكتور S. B. Bhattacharyya';
$LDImmSchCopyright='&copy; Sudisa Consultancy Services, Faridabad, India &mdash; 2003&ndash;2014';
$LDImmSchContributed='سُاهم به كمكوّن إضافي في Care2X.';
$LDImmSchFormCopyright='&copy; Sudisa - 2004 إلى 2014';

$LDImmSchVaccine['bcg']='BCG';
$LDImmSchVaccine['opv_oral']='OPV (لقاح شلل الأطفال الفموي)';
$LDImmSchVaccine['opv']='OPV';
$LDImmSchVaccine['hepb']='التهاب الكبد B';
$LDImmSchVaccine['hepb_birth']='التهاب الكبد B (جرعة الولادة)';
$LDImmSchVaccine['dtp']='DTP (DTwP/DTaP)';
$LDImmSchVaccine['dpt']='DPT';
$LDImmSchVaccine['dpt_booster']='جرعة DPT المعزّزة';
$LDImmSchVaccine['ipv']='IPV (لقاح شلل الأطفال بالحقن)';
$LDImmSchVaccine['fipv']='fIPV (IPV مجزّأ)';
$LDImmSchVaccine['hib']='Hib';
$LDImmSchVaccine['hib_titre']='عيار HIB';
$LDImmSchVaccine['rotavirus']='الفيروسة العجلية';
$LDImmSchVaccine['rotavirus_rotarix']='الفيروسة العجلية (Rotarix RV1)';
$LDImmSchVaccine['pcv']='PCV (المكورات الرئوية)';
$LDImmSchVaccine['influenza']='الإنفلونزا';
$LDImmSchVaccine['tcv']='لقاح التيفوئيد المقترن (TCV)';
$LDImmSchVaccine['typhoid']='التيفوئيد';
$LDImmSchVaccine['mmr']='MMR';
$LDImmSchVaccine['mr']='MR (الحصبة-الحميراء)';
$LDImmSchVaccine['measles']='الحصبة';
$LDImmSchVaccine['rubella']='الحميراء';
$LDImmSchVaccine['hepa']='التهاب الكبد A';
$LDImmSchVaccine['varicella']='الحماق (جدري الماء)';
$LDImmSchVaccine['chicken_pox']='جدري الماء';
$LDImmSchVaccine['meningitis']='التهاب السحايا';
$LDImmSchVaccine['je']='التهاب الدماغ الياباني (المناطق الموبوءة)';
$LDImmSchVaccine['pentavalent_in']='الخماسي (DPT+HepB+Hib)';
$LDImmSchVaccine['pentavalent_tz']='الخماسي (DTP-HepB-Hib)';
$LDImmSchVaccine['hpv_girls']='HPV (الفتيات)';
$LDImmSchVaccine['hpv_boys']='HPV (الفتيان)';
$LDImmSchVaccine['tdap_td']='Tdap / Td';
$LDImmSchVaccine['td']='Td';
$LDImmSchVaccine['tt']='TT';
$LDImmSchVaccine['hepb_booster']='جرعة التهاب الكبد B المعزّزة';
$LDImmSchVaccine['opv_booster']='جرعة OPV المعزّزة';
$LDImmSchVaccine['dt_booster']='جرعة DT المعزّزة';

$LDImmSchNote['at_birth']='عند الولادة';
$LDImmSchNote['birth_dose']='جرعة الولادة';
$LDImmSchNote['opv0_at_birth']='OPV-0، عند الولادة';
$LDImmSchNote['within_24h']='خلال 24 ساعة';
$LDImmSchNote['within']='خلال';
$LDImmSchNote['hepb_4th_combination']='يُسمح بالجرعة الرابعة في تركيبة';
$LDImmSchNote['booster']='معزّزة';
$LDImmSchNote['booster1_16_18m']='المعزّزة 1، 16-18 شهرًا';
$LDImmSchNote['booster2_4_6y']='المعزّزة 2، 4-6 سنوات';
$LDImmSchNote['booster_16_18m']='معزّزة، 16-18 شهرًا';
$LDImmSchNote['booster_16_24m']='معزّزة، 16-24 شهرًا';
$LDImmSchNote['booster1_16_24m']='المعزّزة 1، 16-24 شهرًا';
$LDImmSchNote['booster2_5_6y']='المعزّزة 2، 5-6 سنوات';
$LDImmSchNote['booster_9_12m']='معزّزة، 9-12 شهرًا';
$LDImmSchNote['rv1_no_third']='غير لازمة لـRV1 ذي الجرعتين';
$LDImmSchNote['rotarix_2dose']='سلسلة من جرعتين، دون جرعة الأسبوع 14';
$LDImmSchNote['flu_yearly']='ثم سنويًا حتى عمر 5 سنوات';
$LDImmSchNote['tcv_single']='6-9 أشهر، جرعة واحدة، دون معزّزة';
$LDImmSchNote['mmr_4_6y']='4-6 سنوات';
$LDImmSchNote['hepa_note']='جرعة واحدة من اللقاح الحي؛ الثانية عند 18-19 شهرًا إذا كان معطّلًا';
$LDImmSchNote['varicella_2nd']='18-19 شهرًا';
$LDImmSchNote['hpv_girls_iap']='جرعة واحدة، 9-15 سنة';
$LDImmSchNote['hpv_boys_1']='الجرعة 1، 9-15 سنة';
$LDImmSchNote['hpv_boys_2']='الجرعة 2، بعد 6 أشهر من الجرعة 1';
$LDImmSchNote['tdap_preferred']='يُفضّل Tdap';
$LDImmSchNote['td_16_18y']='Td أو Tdap، 16-18 سنة';
$LDImmSchNote['with_mr1']='مع MR-1';
$LDImmSchNote['window_9_12m']='9-12 شهرًا';
$LDImmSchNote['window_16_24m']='16-24 شهرًا';
$LDImmSchNote['single_dose']='جرعة واحدة';
$LDImmSchNote['hepb_approx_1m']='بعد شهر تقريبًا من الجرعة 1';
$LDImmSchNote['hepb_approx_6m']='بعد 6 أشهر تقريبًا من الجرعة 2';
$LDImmSchNote['typhoid_every_3y']='كل ثلاث سنوات بعد ذلك';
$LDImmSchNote['tt_every_10y']='مرة كل 10 سنوات';
$LDImmSchNote['ipv2_39w']='الجرعة 2 عند 39 أسبوعًا، أُدخلت عام 2025';
$LDImmSchNote['hpv_tz']='جرعة واحدة؛ الفتيات المصابات بفيروس نقص المناعة البشرية يتلقين 3 جرعات';
