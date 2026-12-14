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

$LDPersonalPhysicalEval='التقييم البدني الشخصي';
$LDVitalCalcTitle='حاسبة الإحصاءات الحيوية';
$LDVitalCalcJSWarn='ملاحظة: يجب تفعيل JavaScript';
$LDVitalCalcAge='عمرك (بالسنوات) هو';
$LDVitalCalcSex='أنت؟';
$LDMale='ذكر';
$LDFemale='أنثى';
$LDVitalCalcWeightKg='وزنك (بالكغ) هو';
$LDVitalCalcWeightLbs='وزنك (بالرطل) هو';
$LDVitalCalcWaistCm='خصرك (بالسم) هو';
$LDVitalCalcWaistInch='خصرك (بالبوصة) هو';
$LDVitalCalcHeightCm='طولك (بالسم) هو';
$LDVitalCalcHeightFtIn='طولك (بالقدم والبوصة) هو';
$LDPulseRate='معدل النبض';
$LDbeatsperminute='نبضة في الدقيقة';
$LDVitalCalcBP='ضغط دمك (مم زئبق) هو';
$LDsystolic='انقباضي';
$LDdiastolic='انبساطي';
$LDCalculate='حساب';
$LDClearForm='مسح النموذج';
$LDVitalCalcNote='املأ وزنًا واحدًا فقط (كغ أو رطل) وطولًا واحدًا (سم أو قدم). سيحسب البرنامج الآخر تلقائيًا.';
$LDVitalCalcDoubt='إذا شككت، اطلب مساعدة ممرضة أو مسعف';
$LDEnterNumber='يرجى إدخال رقم';

$LDResultsInterpretations='النتائج والتفسيرات';
$LDWeight='الوزن';
$LDBasalMetabolicRate='معدل الأيض الأساسي';
$LDyears='سنوات';
$LDand='و';
$LDor='أو';
$LDKgs='كغ';
$LDKgsor='كغ أو';
$LDlbs='رطل';
$LDcmsor='سم أو';
$LDinches='بوصة';
$LDtorr='تور';
$LDkPa='كيلوباسكال';

$LDYoungMen='شاب';
$LDman='رجل';
$LDYoungLady='شابة';
$LDlady='سيدة';
$LDTheBMICalculations='حسابات مؤشر كتلة الجسم أدناه تنطبق على البالغين.';
$LDTheseBMICalculations='حسابات مؤشر كتلة الجسم هذه تقريبية لفئتك العمرية.';

$LDNotOverweight='لست زائد الوزن.';
$LDunderweight='ناقص الوزن';
$LDwithinRange='ضمن النطاق الطبيعي';
$LDoverweight='زائد الوزن';
$LDsignificantlyoverweight='زائد الوزن بشكل ملحوظ';
$LDobese='بدين';
$LDpronetohealthrisks='عرضة لمخاطر صحية، ';
$LDbradycardia='بطء القلب (نبض بطيء)';
$LDSinusTachycardia='تسرع القلب الجيبي (نبض سريع)';
$LDTachycardia='تسرع القلب (نبض سريع جدًا)';
$LDhypotensive='منخفض ضغط الدم';
$LDmildlyhypertensive='مرتفع ضغط الدم قليلًا';
$LDmoderatelyhypertensive='مرتفع ضغط الدم باعتدال';
$LDseverelyhypertensive='مرتفع ضغط الدم بشدة';
$LDidiopathicHypertension='ارتفاع ضغط دم مجهول السبب';

$LDVitalCalcTxt[0]='أنت زائد الوزن.';
$LDVitalCalcTxt[1]='أنت زائد الوزن وحجم خصرك فوق الحد الأقصى الموصى به.';
$LDVitalCalcTxt[2]='أنت بدين (الدرجة I).';
$LDVitalCalcTxt[3]='أنت بدين (الدرجة I) وحجم خصرك فوق الحد الأقصى الموصى به.';
$LDVitalCalcTxt[4]='أنت بدين (الدرجة II).';
$LDVitalCalcTxt[5]='أنت بدين بشدة (الدرجة III).';
$LDVitalCalcTxt[6]='وزنك يساوي وزن جسمك المثالي.';
$LDVitalCalcTxt[7]='وزن جسمك المثالي هو';
$LDVitalCalcTxt[8]='ضغط النبض هذا غير طبيعي.';
$LDVitalCalcTxt[9]='';
$LDVitalCalcTxt[10]='ضغط النبض هذا طبيعي.';
$LDVitalCalcTxt[11]='نبضك بطيء بشكل خطير. يرجى استشارة طبيب.';
$LDVitalCalcTxt[12]='تسرع قلب شديد. يرجى استشارة طبيب.';
$LDVitalCalcTxt[13]='طبيعي';
$LDVitalCalcTxt[14]='طبيعي';
$LDVitalCalcTxt[15]=' وأنت <font color="red">بدين</font>';
$LDVitalCalcTxt[16]=' وأنت <font color="red">زائد الوزن</font>';
$LDVitalCalcTxt[17]=' وأنت ضمن النطاق الطبيعي.';
$LDVitalCalcTxt[18]='وهو فوق النطاق الطبيعي.';
$LDVitalCalcTxt[19]='وهو دون النطاق الطبيعي.';
$LDVitalCalcTxt[20]='وهو ضمن النطاق الطبيعي.';
$LDVitalCalcTxt[21]='قد يكون هذا ارتفاع ضغط دم ثانويًا. يرجى استشارة طبيب.';
$LDVitalCalcTxt[22]='ضغط دمك طبيعي لعمرك.';
$LDVitalCalcTxt[23]='نتائج لـ';
$LDVitalCalcTxt[24]='بعمر';
$LDVitalCalcTxt[25]='لـ';
$LDVitalCalcTxt[26]='بطولك، نطاق الوزن الصحي بين';
$LDVitalCalcTxt[27]='كغ. فوق';
$LDVitalCalcTxt[28]='بالرطل، ذلك النطاق بين';
$LDVitalCalcTxt[29]='رطل هو عتبة السمنة.';
$LDVitalCalcTxt[30]='مؤشر كتلة الجسم (BMI)';
$LDVitalCalcTxt[31]='عند طول';
$LDVitalCalcTxt[32]='مؤشر كتلة جسمك هو';
$LDVitalCalcTxt[33]='متطلبات السعرات اليومية';
$LDVitalCalcTxt[34]='متطلبات سعراتك اليومية التقديرية بين';
$LDVitalCalcTxt[35]='سعرة في اليوم.';
$LDVitalCalcTxt[36]='مساحة سطح الجسم ودهون الجسم';
$LDVitalCalcTxt[37]='مساحة سطح جسمك هي';
$LDVitalCalcTxt[38]='نسبة دهون جسمك التقديرية هي';
$LDVitalCalcTxt[39]='وهي';
$LDVitalCalcTxt[40]='ضغط دمك هو';
$LDVitalCalcTxt[41]='أنت';
$LDVitalCalcTxt[42]='. لعمرك:';
$LDVitalCalcTxt[43]='ضغط نبضك هو';
$LDVitalCalcTxt[44]='مم زئبق.';
$LDVitalCalcTxt[45]='معدل نبضك هو';
$LDVitalCalcTxt[46]='نبضة في الدقيقة، وهو';
$LDVitalCalcTxt[47]='معدل ضربات قلبك الأقصى المستهدف هو';
$LDVitalCalcTxt[48]='معدل ضربات قلبك الأمثل للتمرين حوالي';
$LDVitalCalcTxt[49]='نبضة في الدقيقة.';
$LDVitalCalcTxt[50]='مؤشر معدل أيضك الأساسي هو';
$LDVitalCalcTxt[51]='1 تور = 1 مم زئبق.';
$LDVitalCalcTxt[52]='هذه النتائج تقديرات فقط ولا تحل محل فحص طبي.';
$LDVitalCalcTxt[53]='إذا شككت، يرجى استشارة طبيبك.';
$LDVitalCalcTxt[54]='إعادة الحساب';
$LDVitalCalcTxt[55]='وزنك هو';
$LDVitalCalcBPHeading='ضغط الدم';
