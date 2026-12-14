<?PHP

//Variablen allgemein
$LDja="    نعم    ";
$LDnein="  لا  ";

//Variablen fuer sub_modul_neu.php
$LDNeuesModulanlegen = 'إنشاء';
$LD_sub_NeuesModulAnlegenTxt= "ينشئ وحدة جديدة بإعداداتك الافتراضية";
$LD_Hinweise="المراجع";
$LD_HinweiseTxt="مراجع لتوفير تسجيل دخول داخل الوحدة الجديدة";


//Variablen fuer edv_modul_neu.php
$modul_titel="عنوان الوحدة الجديدة:";
$menue_eintrag_ja="هل يجب إنشاء إدخال في القائمة القياسية (القيمة القياسية).";
$menue_eintrag_nein="لا شكرًا، لا إدخال. ستُنشأ قائمة فرعية لوحدة أخرى يدويًا.";
$modulanlegen="إنشاء وحدة";
$LD_menufolge_txt1="يرجى اختيار الموضع الذي تريد إدراج إدخال الوحدة الجديدة فيه.";
$LD_menufolge_txt2="إذا لم تُعطَ تغييرات، فسيكون القياسي نهاية القائمة.";
$LD_automatic="تلقائي";
$LD_stelle="الموضع";
$LD_weiter="الصفحة التالية...";
$LD_mit_untermenu="علّم هذا الحقل إذا خططت لإنشاء أكثر من قائمة فرعية واحدة، وسيُولّد تلقائيًا ملف بقائمة فرعية لسهولة التوسيع.";


//Variablen fuer edv_modul_neu_2.php
$blank_eingabe="أدخلت أكثر من كلمة واحدة أو أحرف مسافة. هذا غير مسموح. يُنصح بالاحتفاظ بالنسخة المختصرة. انقر «لا» لتغيير إدخالك.";
$fehleingabe="أسماء الوحدات الفارغة غير مسموحة.";
$kontrollmeldung_1="سيكون الاسم الجديد للوحدة:";
$kontrollmeldung_2="يُسمى";
$kontrollmeldung_3="إنشاء وحدة بالعنوان الموضح أعلاه؟";

//Variablen fuer edv_modul_neu_3.php
$weiter_info="يرجى النقر على «متابعة» لإنشاء الملف الرئيسي. يلزم مزيد من المعلومات.";
$wichtige_info="انقر هنا لنصائح مهمة لضبط ملفي «Modulname»-main-pass.php وtest_person_search.php";

//Variablen fuer check_patientwahl.php
$LD_headline_frage="يرجى الاختيار. إذا لم يتغير شيء، ستُولّد وحدة قائمة على المريض.";
$haken_info="الوحدة قائمة على المريض. عند بدئها، يمكنك اختيار رقم مريض.";

//Variablen fuer radio_tabwahl.php
$LD_wahl1="تحرير جدول موجود باستخدام dbForm (اكتب الاسم في الحقل أدناه)";
$LD_wahl2="إرسال عبارة CREATE TABLE (يُعطى استعلام افتراضي في حقل تحرير)";
//$LD_wahl3=" Load a DB-designer-file into MySQL (import function)";
$LD_wahl3="لا تغييرات أخرى الآن، أنشئ ملفًا فارغًا.";
$setback_fields="إعادة تعيين الحقول";

//Variablen fuer radio_tabwahl.php  U N D  radio1_memofeld.php
$nenne_tabelle="تحديد اسم الجدول";
$nenne_tabelle2="<strong>(نفس ما في حقل المذكرة!)</strong>";
$nenne_suchfeld="تحديد حقل البحث (عادة «id»)";
$nenne_tab_bezeichner="تحديد اسم نصي لعنوان الجدول";
$nenne_anzeigefeld="تحديد الحقل المعروض في قائمة البحث (مثال: الاسم/الاسم الأول)";
$nenne_server="تحديد خادم قاعدة البيانات";
$fertig="إنشاء الجدول وإنهاء الوحدة $ModulNeuBez.";

//Variablen fuer radio1_memofeld.php
$infoline="غيّر الجدول النموذجي كما تشاء.</br>";

//Variablen fuer editsql.php
$sql_meldung="نُفّذت عبارة SQL التالية في قاعدة بياناتك.";

//Variablen aus inc_datei_array.de
$err_ida_var_fehlt="متغيرا root_path أو MoulNeuBez فارغان. تعذّر الحصول على مسار الهدف.";
$err_keinpfad="توقف. المسار غير موجود. هذا خطأ من ملف inc_datei_array.php.";
$err_mainpass_copy="فشل نسخ ملف main-pass!";
$err_kopieren="حدث خطأ أثناء النسخ ";
$err_fehlgeschlagen=" .<br/>";

//Variablen aus Schlusssatz.php
$ld_gratulation="تهانينا، الوحدة <strong> $ModulNeuBez</strong> انتهت.";


?>
