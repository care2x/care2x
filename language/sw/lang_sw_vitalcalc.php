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

$LDPersonalPhysicalEval='Tathmini ya Kimwili ya Mtu Binafsi';
$LDVitalCalcTitle='Kikokotoo cha Takwimu Muhimu za Mwili';
$LDVitalCalcJSWarn='Kumbuka: JavaScript lazima iwashwe';
$LDVitalCalcAge='Umri wako (kwa miaka) ni';
$LDVitalCalcSex='Wewe ni?';
$LDMale='Mwanaume';
$LDFemale='Mwanamke';
$LDVitalCalcWeightKg='Uzito wako (kwa kg) ni';
$LDVitalCalcWeightLbs='Uzito wako (kwa lbs) ni';
$LDVitalCalcWaistCm='Mzunguko wa kiuno chako (kwa cm) ni';
$LDVitalCalcWaistInch='Mzunguko wa kiuno chako (kwa inchi) ni';
$LDVitalCalcHeightCm='Urefu wako (kwa cm) ni';
$LDVitalCalcHeightFtIn='Urefu wako (kwa futi na inchi) ni';
$LDPulseRate='Kiwango cha mapigo ya moyo';
$LDbeatsperminute='mapigo kwa dakika';
$LDVitalCalcBP='Shinikizo la damu lako (mm Hg) ni';
$LDsystolic='systolic';
$LDdiastolic='diastolic';
$LDCalculate='Kokotoa';
$LDClearForm='Futa Fomu';
$LDVitalCalcNote='Jaza uzito mmoja tu (kg au lb) na urefu mmoja tu (cm au futi). Programu itakokotoa kingine kiotomatiki.';
$LDVitalCalcDoubt='Ukiwa na shaka, muombe muuguzi au mhudumu wa afya msaada';
$LDEnterNumber='Tafadhali ingiza namba';

$LDResultsInterpretations='Matokeo na Tafsiri';
$LDWeight='Uzito';
$LDBasalMetabolicRate='Kiwango cha Msingi cha Umeng\'enyaji wa Mwili';
$LDyears='miaka';
$LDand='na';
$LDor='au';
$LDKgs='kgs';
$LDKgsor='kgs au';
$LDlbs='lbs';
$LDcmsor='cms au';
$LDinches='inchi';
$LDtorr='torr';
$LDkPa='kPa';

$LDYoungMen='kijana wa kiume';
$LDman='mwanaume';
$LDYoungLady='binti';
$LDlady='mwanamke';
$LDTheBMICalculations='Mahesabu ya BMI hapa chini yanawahusu watu wazima.';
$LDTheseBMICalculations='Mahesabu haya ya BMI ni ya kukadiria kwa kundi lako la umri.';

$LDNotOverweight='Huna uzito kupita kiasi.';
$LDunderweight='uzito pungufu';
$LDwithinRange='ndani ya kiwango cha kawaida';
$LDoverweight='uzito kupita kiasi';
$LDsignificantlyoverweight='uzito kupita kiasi sana';
$LDobese='unenepaji kupita kiasi';
$LDpronetohealthrisks='mwenye hatari ya matatizo ya afya, ';
$LDbradycardia='bradycardia (mapigo ya moyo polepole)';
$LDSinusTachycardia='sinus tachycardia (mapigo ya moyo haraka)';
$LDTachycardia='tachycardia (mapigo ya moyo haraka sana)';
$LDhypotensive='hypotensive (shinikizo la damu la chini)';
$LDmildlyhypertensive='shinikizo la damu lililopanda kidogo';
$LDmoderatelyhypertensive='shinikizo la damu lililopanda kiasi';
$LDseverelyhypertensive='shinikizo la damu lililopanda sana';
$LDidiopathicHypertension='shinikizo la damu lisilo na sababu inayojulikana';

$LDVitalCalcTxt[0]='Una uzito kupita kiasi.';
$LDVitalCalcTxt[1]='Una uzito kupita kiasi na ukubwa wa kiuno chako unazidi kiwango cha juu kinachopendekezwa.';
$LDVitalCalcTxt[2]='Una unenepaji kupita kiasi (daraja I).';
$LDVitalCalcTxt[3]='Una unenepaji kupita kiasi (daraja I) na ukubwa wa kiuno chako unazidi kiwango cha juu kinachopendekezwa.';
$LDVitalCalcTxt[4]='Una unenepaji kupita kiasi (daraja II).';
$LDVitalCalcTxt[5]='Una unenepaji kupita kiasi sana (daraja III).';
$LDVitalCalcTxt[6]='Uzito wako unalingana na uzito wako bora wa mwili.';
$LDVitalCalcTxt[7]='Uzito wako bora wa mwili ni';
$LDVitalCalcTxt[8]='Shinikizo hili la mapigo ya moyo si la kawaida.';
$LDVitalCalcTxt[9]='';
$LDVitalCalcTxt[10]='Shinikizo hili la mapigo ya moyo ni la kawaida.';
$LDVitalCalcTxt[11]='Mapigo yako ya moyo ni polepole kwa hatari. Tafadhali muone daktari.';
$LDVitalCalcTxt[12]='tachycardia kali. Tafadhali muone daktari.';
$LDVitalCalcTxt[13]='kawaida';
$LDVitalCalcTxt[14]='kawaida';
$LDVitalCalcTxt[15]=' na una <font color="red">unenepaji kupita kiasi</font>';
$LDVitalCalcTxt[16]=' na una <font color="red">uzito kupita kiasi</font>';
$LDVitalCalcTxt[17]=' na uko ndani ya kiwango cha kawaida.';
$LDVitalCalcTxt[18]='ambacho kinazidi kiwango cha kawaida.';
$LDVitalCalcTxt[19]='ambacho kiko chini ya kiwango cha kawaida.';
$LDVitalCalcTxt[20]='ambacho kiko ndani ya kiwango cha kawaida.';
$LDVitalCalcTxt[21]='Hili linaweza kuwa shinikizo la damu linalosababishwa na ugonjwa mwingine. Tafadhali muone daktari.';
$LDVitalCalcTxt[22]='Shinikizo la damu lako ni la kawaida kwa umri wako.';
$LDVitalCalcTxt[23]='Matokeo kwa';
$LDVitalCalcTxt[24]='mwenye umri wa';
$LDVitalCalcTxt[25]='Kwa';
$LDVitalCalcTxt[26]='mwenye urefu wako, kiwango cha uzito wenye afya ni kati ya';
$LDVitalCalcTxt[27]='kgs. Zaidi ya';
$LDVitalCalcTxt[28]='Kwa pauni, kiwango hicho ni kati ya';
$LDVitalCalcTxt[29]='lbs ni kiwango cha kuanzia unenepaji kupita kiasi.';
$LDVitalCalcTxt[30]='Kielezo cha Uzito wa Mwili (BMI)';
$LDVitalCalcTxt[31]='Kwa urefu wa';
$LDVitalCalcTxt[32]='BMI yako ni';
$LDVitalCalcTxt[33]='Mahitaji ya Kalori ya Kila Siku';
$LDVitalCalcTxt[34]='Makadirio ya mahitaji yako ya kalori ya kila siku ni kati ya';
$LDVitalCalcTxt[35]='kalori kwa siku.';
$LDVitalCalcTxt[36]='Eneo la Uso wa Mwili na Mafuta ya Mwili';
$LDVitalCalcTxt[37]='Eneo la uso wa mwili wako ni';
$LDVitalCalcTxt[38]='Makadirio ya asilimia ya mafuta ya mwili wako ni';
$LDVitalCalcTxt[39]='ambacho ni';
$LDVitalCalcTxt[40]='Shinikizo la damu lako ni';
$LDVitalCalcTxt[41]='Wewe ni';
$LDVitalCalcTxt[42]='. Kwa umri wako:';
$LDVitalCalcTxt[43]='Shinikizo la mapigo yako ya moyo ni';
$LDVitalCalcTxt[44]='mm Hg.';
$LDVitalCalcTxt[45]='Kiwango cha mapigo yako ya moyo ni';
$LDVitalCalcTxt[46]='mapigo kwa dakika, ambayo ni';
$LDVitalCalcTxt[47]='Kiwango chako cha juu cha mapigo ya moyo kinacholengwa ni';
$LDVitalCalcTxt[48]='Kiwango chako bora cha mapigo ya moyo wakati wa mazoezi ni takribani';
$LDVitalCalcTxt[49]='mapigo kwa dakika.';
$LDVitalCalcTxt[50]='Kielezo cha kiwango chako cha msingi cha umeng\'enyaji wa mwili ni';
$LDVitalCalcTxt[51]='1 torr = 1 mm Hg.';
$LDVitalCalcTxt[52]='Matokeo haya ni makadirio tu na hayachukui nafasi ya uchunguzi wa kitabibu.';
$LDVitalCalcTxt[53]='Ukiwa na shaka, tafadhali muone daktari wako.';
$LDVitalCalcTxt[54]='Kokotoa tena';
$LDVitalCalcTxt[55]='Uzito wako ni';
$LDVitalCalcBPHeading='Shinikizo la Damu';

