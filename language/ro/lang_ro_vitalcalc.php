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

$LDPersonalPhysicalEval='Evaluare fizică personală';
$LDVitalCalcTitle='Calculator de statistici vitale';
$LDVitalCalcJSWarn='Notă: JavaScript trebuie să fie activat';
$LDVitalCalcAge='Vârsta dumneavoastră (în ani) este';
$LDVitalCalcSex='Sunteți?';
$LDMale='Bărbat';
$LDFemale='Femeie';
$LDVitalCalcWeightKg='Greutatea dumneavoastră (în kg) este';
$LDVitalCalcWeightLbs='Greutatea dumneavoastră (în livre) este';
$LDVitalCalcWaistCm='Circumferința taliei dumneavoastră (în cm) este';
$LDVitalCalcWaistInch='Circumferința taliei dumneavoastră (în țoli) este';
$LDVitalCalcHeightCm='Înălțimea dumneavoastră (în cm) este';
$LDVitalCalcHeightFtIn='Înălțimea dumneavoastră (în picioare și țoli) este';
$LDPulseRate='Frecvența pulsului';
$LDbeatsperminute='bătăi pe minut';
$LDVitalCalcBP='Tensiunea dumneavoastră arterială (mm Hg) este';
$LDsystolic='sistolică';
$LDdiastolic='diastolică';
$LDCalculate='Calculează';
$LDClearForm='Șterge formularul';
$LDVitalCalcNote='Completați o singură greutate (kg sau livre) și o singură înălțime (cm sau picioare). Programul o va calcula automat pe cealaltă.';
$LDVitalCalcDoubt='Dacă aveți îndoieli, cereți ajutor unei asistente sau unui paramedic';
$LDEnterNumber='Vă rugăm să introduceți un număr';

$LDResultsInterpretations='Rezultate și interpretări';
$LDWeight='Greutate';
$LDBasalMetabolicRate='Rată metabolică bazală';
$LDyears='ani';
$LDand='și';
$LDor='sau';
$LDKgs='kg';
$LDKgsor='kg sau';
$LDlbs='livre';
$LDcmsor='cm sau';
$LDinches='țoli';
$LDtorr='torr';
$LDkPa='kPa';

$LDYoungMen='tânăr';
$LDman='bărbat';
$LDYoungLady='tânără';
$LDlady='doamnă';
$LDTheBMICalculations='Calculele IMC de mai jos se aplică adulților.';
$LDTheseBMICalculations='Aceste calcule IMC sunt aproximative pentru grupa dumneavoastră de vârstă.';

$LDNotOverweight='Nu sunteți supraponderal(ă).';
$LDunderweight='subponderal(ă)';
$LDwithinRange='în intervalul normal';
$LDoverweight='supraponderal(ă)';
$LDsignificantlyoverweight='semnificativ supraponderal(ă)';
$LDobese='obez(ă)';
$LDpronetohealthrisks='predispus(ă) la riscuri pentru sănătate, ';
$LDbradycardia='bradicardie (puls lent)';
$LDSinusTachycardia='tahicardie sinusală (puls rapid)';
$LDTachycardia='tahicardie (puls foarte rapid)';
$LDhypotensive='hipotensiv(ă) (tensiune arterială scăzută)';
$LDmildlyhypertensive='ușor hipertensiv(ă)';
$LDmoderatelyhypertensive='moderat hipertensiv(ă)';
$LDseverelyhypertensive='sever hipertensiv(ă)';
$LDidiopathicHypertension='hipertensiune idiopatică';

$LDVitalCalcTxt[0]='Sunteți supraponderal(ă).';
$LDVitalCalcTxt[1]='Sunteți supraponderal(ă), iar circumferința taliei dumneavoastră este peste maximul recomandat.';
$LDVitalCalcTxt[2]='Sunteți obez(ă) (gradul I).';
$LDVitalCalcTxt[3]='Sunteți obez(ă) (gradul I), iar circumferința taliei dumneavoastră este peste maximul recomandat.';
$LDVitalCalcTxt[4]='Sunteți obez(ă) (gradul II).';
$LDVitalCalcTxt[5]='Sunteți sever obez(ă) (gradul III).';
$LDVitalCalcTxt[6]='Greutatea dumneavoastră este egală cu greutatea corporală ideală.';
$LDVitalCalcTxt[7]='Greutatea dumneavoastră corporală ideală este';
$LDVitalCalcTxt[8]='Această presiune a pulsului este anormală.';
$LDVitalCalcTxt[9]='';
$LDVitalCalcTxt[10]='Această presiune a pulsului este normală.';
$LDVitalCalcTxt[11]='Pulsul dumneavoastră este periculos de lent. Vă rugăm să consultați un medic.';
$LDVitalCalcTxt[12]='tahicardie extremă. Vă rugăm să consultați un medic.';
$LDVitalCalcTxt[13]='normal';
$LDVitalCalcTxt[14]='normal(ă)';
$LDVitalCalcTxt[15]=' și sunteți <font color="red">obez(ă)</font>';
$LDVitalCalcTxt[16]=' și sunteți <font color="red">supraponderal(ă)</font>';
$LDVitalCalcTxt[17]=' și sunteți în intervalul normal.';
$LDVitalCalcTxt[18]='care este peste intervalul normal.';
$LDVitalCalcTxt[19]='care este sub intervalul normal.';
$LDVitalCalcTxt[20]='care este în intervalul normal.';
$LDVitalCalcTxt[21]='Aceasta ar putea fi hipertensiune secundară. Vă rugăm să consultați un medic.';
$LDVitalCalcTxt[22]='Tensiunea dumneavoastră arterială este normală pentru vârsta dumneavoastră.';
$LDVitalCalcTxt[23]='Rezultate pentru:';
$LDVitalCalcTxt[24]='în vârstă de';
$LDVitalCalcTxt[25]='Pentru un/o';
$LDVitalCalcTxt[26]='de înălțimea dumneavoastră, intervalul de greutate sănătoasă este între';
$LDVitalCalcTxt[27]='kg. Peste';
$LDVitalCalcTxt[28]='În livre, acest interval este între';
$LDVitalCalcTxt[29]='livre reprezintă pragul obezității.';
$LDVitalCalcTxt[30]='Indice de masă corporală (IMC)';
$LDVitalCalcTxt[31]='La o înălțime de';
$LDVitalCalcTxt[32]='IMC-ul dumneavoastră este';
$LDVitalCalcTxt[33]='Necesar zilnic de calorii';
$LDVitalCalcTxt[34]='Necesarul dumneavoastră zilnic estimat de calorii este între';
$LDVitalCalcTxt[35]='calorii pe zi.';
$LDVitalCalcTxt[36]='Suprafață corporală și grăsime corporală';
$LDVitalCalcTxt[37]='Suprafața dumneavoastră corporală este';
$LDVitalCalcTxt[38]='Procentul estimat de grăsime corporală este';
$LDVitalCalcTxt[39]='care este';
$LDVitalCalcTxt[40]='Tensiunea dumneavoastră arterială este';
$LDVitalCalcTxt[41]='Sunteți';
$LDVitalCalcTxt[42]='. Pentru vârsta dumneavoastră:';
$LDVitalCalcTxt[43]='Presiunea pulsului dumneavoastră este';
$LDVitalCalcTxt[44]='mm Hg.';
$LDVitalCalcTxt[45]='Frecvența pulsului dumneavoastră este';
$LDVitalCalcTxt[46]='bătăi pe minut, care este';
$LDVitalCalcTxt[47]='Frecvența cardiacă maximă țintă este';
$LDVitalCalcTxt[48]='Frecvența cardiacă optimă de antrenament este de aproximativ';
$LDVitalCalcTxt[49]='bătăi pe minut.';
$LDVitalCalcTxt[50]='Indicele ratei metabolice bazale este';
$LDVitalCalcTxt[51]='1 torr = 1 mm Hg.';
$LDVitalCalcTxt[52]='Aceste rezultate sunt doar estimări și nu înlocuiesc un examen medical.';
$LDVitalCalcTxt[53]='Dacă aveți îndoieli, vă rugăm să vă consultați medicul.';
$LDVitalCalcTxt[54]='Recalculează';
$LDVitalCalcTxt[55]='Greutatea dumneavoastră este';
$LDVitalCalcBPHeading='Tensiune arterială';
