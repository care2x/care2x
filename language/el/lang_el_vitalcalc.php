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

$LDPersonalPhysicalEval='Προσωπική σωματική αξιολόγηση';
$LDVitalCalcTitle='Υπολογιστής ζωτικών στατιστικών';
$LDVitalCalcJSWarn='Σημείωση: Πρέπει να είναι ενεργοποιημένη η JavaScript';
$LDVitalCalcAge='Η ηλικία σας (σε έτη) είναι';
$LDVitalCalcSex='Είστε;';
$LDMale='Άνδρας';
$LDFemale='Γυναίκα';
$LDVitalCalcWeightKg='Το βάρος σας (σε kg) είναι';
$LDVitalCalcWeightLbs='Το βάρος σας (σε lbs) είναι';
$LDVitalCalcWaistCm='Η περίμετρος μέσης σας (σε cm) είναι';
$LDVitalCalcWaistInch='Η περίμετρος μέσης σας (σε ίντσες) είναι';
$LDVitalCalcHeightCm='Το ύψος σας (σε cm) είναι';
$LDVitalCalcHeightFtIn='Το ύψος σας (σε πόδια και ίντσες) είναι';
$LDPulseRate='Σφυγμός';
$LDbeatsperminute='παλμοί ανά λεπτό';
$LDVitalCalcBP='Η αρτηριακή σας πίεση (mm Hg) είναι';
$LDsystolic='συστολική';
$LDdiastolic='διαστολική';
$LDCalculate='Υπολογισμός';
$LDClearForm='Εκκαθάριση φόρμας';
$LDVitalCalcNote='Συμπληρώστε μόνο ένα βάρος (kg ή lb) και ένα ύψος (cm ή πόδια). Το πρόγραμμα θα υπολογίσει το άλλο αυτόματα.';
$LDVitalCalcDoubt='Εάν έχετε αμφιβολίες, ζητήστε βοήθεια από νοσηλευτή ή παραϊατρικό προσωπικό';
$LDEnterNumber='Παρακαλώ εισαγάγετε έναν αριθμό';

$LDResultsInterpretations='Αποτελέσματα και ερμηνείες';
$LDWeight='Βάρος';
$LDBasalMetabolicRate='Βασικός μεταβολικός ρυθμός';
$LDyears='έτη';
$LDand='και';
$LDor='ή';
$LDKgs='κιλά';
$LDKgsor='κιλά ή';
$LDlbs='λίβρες';
$LDcmsor='εκ. ή';
$LDinches='ίντσες';
$LDtorr='torr';
$LDkPa='kPa';

$LDYoungMen='νεαρός άνδρας';
$LDman='άνδρας';
$LDYoungLady='νεαρή γυναίκα';
$LDlady='γυναίκα';
$LDTheBMICalculations='Οι παρακάτω υπολογισμοί BMI ισχύουν για ενήλικες.';
$LDTheseBMICalculations='Αυτοί οι υπολογισμοί BMI είναι κατά προσέγγιση για την ηλικιακή σας ομάδα.';

$LDNotOverweight='Δεν είστε υπέρβαροι.';
$LDunderweight='ελλιποβαρείς';
$LDwithinRange='εντός του φυσιολογικού εύρους';
$LDoverweight='υπέρβαροι';
$LDsignificantlyoverweight='σημαντικά υπέρβαροι';
$LDobese='παχύσαρκοι';
$LDpronetohealthrisks='με τάση για κινδύνους για την υγεία, ';
$LDbradycardia='βραδυκαρδία (αργός σφυγμός)';
$LDSinusTachycardia='φλεβοκομβική ταχυκαρδία (γρήγορος σφυγμός)';
$LDTachycardia='ταχυκαρδία (πολύ γρήγορος σφυγμός)';
$LDhypotensive='υποτασικοί (χαμηλή αρτηριακή πίεση)';
$LDmildlyhypertensive='ήπια υπερτασικοί';
$LDmoderatelyhypertensive='μέτρια υπερτασικοί';
$LDseverelyhypertensive='σοβαρά υπερτασικοί';
$LDidiopathicHypertension='ιδιοπαθής υπέρταση';

$LDVitalCalcTxt[0]='Είστε υπέρβαροι.';
$LDVitalCalcTxt[1]='Είστε υπέρβαροι και η περίμετρος μέσης σας υπερβαίνει το συνιστώμενο μέγιστο.';
$LDVitalCalcTxt[2]='Είστε παχύσαρκοι (βαθμού I).';
$LDVitalCalcTxt[3]='Είστε παχύσαρκοι (βαθμού I) και η περίμετρος μέσης σας υπερβαίνει το συνιστώμενο μέγιστο.';
$LDVitalCalcTxt[4]='Είστε παχύσαρκοι (βαθμού II).';
$LDVitalCalcTxt[5]='Είστε σοβαρά παχύσαρκοι (βαθμού III).';
$LDVitalCalcTxt[6]='Το βάρος σας ισούται με το ιδανικό σωματικό σας βάρος.';
$LDVitalCalcTxt[7]='Το ιδανικό σωματικό σας βάρος είναι';
$LDVitalCalcTxt[8]='Αυτή η πίεση παλμού είναι μη φυσιολογική.';
$LDVitalCalcTxt[9]='';
$LDVitalCalcTxt[10]='Αυτή η πίεση παλμού είναι φυσιολογική.';
$LDVitalCalcTxt[11]='Ο σφυγμός σας είναι επικίνδυνα αργός. Παρακαλώ συμβουλευτείτε γιατρό.';
$LDVitalCalcTxt[12]='ακραία ταχυκαρδία. Παρακαλώ συμβουλευτείτε γιατρό.';
$LDVitalCalcTxt[13]='φυσιολογικό';
$LDVitalCalcTxt[14]='φυσιολογικό';
$LDVitalCalcTxt[15]=' και είστε <font color="red">παχύσαρκοι</font>';
$LDVitalCalcTxt[16]=' και είστε <font color="red">υπέρβαροι</font>';
$LDVitalCalcTxt[17]=' και είστε εντός του φυσιολογικού εύρους.';
$LDVitalCalcTxt[18]='το οποίο είναι πάνω από το φυσιολογικό εύρος.';
$LDVitalCalcTxt[19]='το οποίο είναι κάτω από το φυσιολογικό εύρος.';
$LDVitalCalcTxt[20]='το οποίο είναι εντός του φυσιολογικού εύρους.';
$LDVitalCalcTxt[21]='Αυτό μπορεί να είναι δευτεροπαθής υπέρταση. Παρακαλώ συμβουλευτείτε γιατρό.';
$LDVitalCalcTxt[22]='Η αρτηριακή σας πίεση είναι φυσιολογική για την ηλικία σας.';
$LDVitalCalcTxt[23]='Αποτελέσματα για';
$LDVitalCalcTxt[24]='ηλικίας';
$LDVitalCalcTxt[25]='Για';
$LDVitalCalcTxt[26]='με το ύψος σας, το υγιές εύρος βάρους είναι μεταξύ';
$LDVitalCalcTxt[27]='κιλών. Πάνω από';
$LDVitalCalcTxt[28]='Σε λίβρες, αυτό το εύρος είναι μεταξύ';
$LDVitalCalcTxt[29]='λίβρες είναι το όριο παχυσαρκίας.';
$LDVitalCalcTxt[30]='Δείκτης Μάζας Σώματος (BMI)';
$LDVitalCalcTxt[31]='Σε ύψος';
$LDVitalCalcTxt[32]='το BMI σας είναι';
$LDVitalCalcTxt[33]='Ημερήσια ανάγκη σε θερμίδες';
$LDVitalCalcTxt[34]='Η εκτιμώμενη ημερήσια ανάγκη σας σε θερμίδες είναι μεταξύ';
$LDVitalCalcTxt[35]='θερμίδες ανά ημέρα.';
$LDVitalCalcTxt[36]='Επιφάνεια σώματος και σωματικό λίπος';
$LDVitalCalcTxt[37]='Η επιφάνεια του σώματός σας είναι';
$LDVitalCalcTxt[38]='Το εκτιμώμενο ποσοστό σωματικού λίπους σας είναι';
$LDVitalCalcTxt[39]='το οποίο είναι';
$LDVitalCalcTxt[40]='Η αρτηριακή σας πίεση είναι';
$LDVitalCalcTxt[41]='Είστε';
$LDVitalCalcTxt[42]='. Για την ηλικία σας:';
$LDVitalCalcTxt[43]='Η πίεση παλμού σας είναι';
$LDVitalCalcTxt[44]='mm Hg.';
$LDVitalCalcTxt[45]='Ο σφυγμός σας είναι';
$LDVitalCalcTxt[46]='παλμοί ανά λεπτό, που είναι';
$LDVitalCalcTxt[47]='Ο μέγιστος καρδιακός ρυθμός-στόχος σας είναι';
$LDVitalCalcTxt[48]='Ο βέλτιστος καρδιακός ρυθμός προπόνησής σας είναι περίπου';
$LDVitalCalcTxt[49]='παλμοί ανά λεπτό.';
$LDVitalCalcTxt[50]='Ο δείκτης βασικού μεταβολικού ρυθμού σας είναι';
$LDVitalCalcTxt[51]='1 torr = 1 mm Hg.';
$LDVitalCalcTxt[52]='Αυτά τα αποτελέσματα είναι μόνο εκτιμήσεις και δεν αντικαθιστούν την ιατρική εξέταση.';
$LDVitalCalcTxt[53]='Εάν έχετε αμφιβολίες, συμβουλευτείτε τον γιατρό σας.';
$LDVitalCalcTxt[54]='Επαναϋπολογισμός';
$LDVitalCalcTxt[55]='Το βάρος σας είναι';
$LDVitalCalcBPHeading='Αρτηριακή πίεση';
