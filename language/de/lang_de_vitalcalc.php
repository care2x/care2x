<?php
/**
* CARE2X Integrated Hospital Information System
* Language table (German): Vital Statistics Calculator plugin
* (plugins/vital_statistics_calculator/)
*
* The plugin was contributed by Gjergj Sheldija with the form in
* Albanian and the results page already referencing $LD variables
* for which no language table existed. This table supplies the
* German strings following the standard Care2X language approach:
* define('LANG_FILE','vitalcalc.php') in the calling script loads
* language/<lang>/lang_<lang>_vitalcalc.php via inc_front_chain_lang.php,
* falling back to the default language.
*/

$LDPersonalPhysicalEval='Persönliche körperliche Bewertung';
$LDVitalCalcTitle='Rechner für Vitalstatistiken';
$LDVitalCalcJSWarn='Hinweis: JavaScript muss aktiviert sein';
$LDVitalCalcAge='Ihr Alter (in Jahren) ist';
$LDVitalCalcSex='Sie sind?';
$LDMale='Männlich';
$LDFemale='Weiblich';
$LDVitalCalcWeightKg='Ihr Gewicht (in kg) ist';
$LDVitalCalcWeightLbs='Ihr Gewicht (in lbs) ist';
$LDVitalCalcWaistCm='Ihr Taillenumfang (in cm) ist';
$LDVitalCalcWaistInch='Ihr Taillenumfang (in Zoll) ist';
$LDVitalCalcHeightCm='Ihre Körpergröße (in cm) ist';
$LDVitalCalcHeightFtIn='Ihre Körpergröße (in Fuß und Zoll) ist';
$LDPulseRate='Pulsfrequenz';
$LDbeatsperminute='Schläge pro Minute';
$LDVitalCalcBP='Ihr Blutdruck (mm Hg) ist';
$LDsystolic='systolisch';
$LDdiastolic='diastolisch';
$LDCalculate='Berechnen';
$LDClearForm='Formular löschen';
$LDVitalCalcNote='Geben Sie nur ein Gewicht (kg oder lb) und eine Körpergröße (cm oder Fuß) ein. Das Programm berechnet den jeweils anderen Wert automatisch.';
$LDVitalCalcDoubt='Fragen Sie im Zweifel eine Pflegekraft oder einen Sanitäter um Hilfe';
$LDEnterNumber='Bitte geben Sie eine Zahl ein';

$LDResultsInterpretations='Ergebnisse und Interpretationen';
$LDWeight='Gewicht';
$LDBasalMetabolicRate='Grundumsatz';
$LDyears='Jahre';
$LDand='und';
$LDor='oder';
$LDKgs='kg';
$LDKgsor='kg oder';
$LDlbs='lbs';
$LDcmsor='cm oder';
$LDinches='Zoll';
$LDtorr='Torr';
$LDkPa='kPa';

$LDYoungMen='einen jungen Mann';
$LDman='einen Mann';
$LDYoungLady='eine junge Frau';
$LDlady='eine Frau';
$LDTheBMICalculations='Die folgenden BMI-Berechnungen gelten für Erwachsene.';
$LDTheseBMICalculations='Diese BMI-Berechnungen sind für Ihre Altersgruppe nur Näherungswerte.';

$LDNotOverweight='Sie sind nicht übergewichtig.';
$LDunderweight='untergewichtig';
$LDwithinRange='innerhalb des Normalbereichs';
$LDoverweight='übergewichtig';
$LDsignificantlyoverweight='deutlich übergewichtig';
$LDobese='fettleibig';
$LDpronetohealthrisks='gesundheitlichen Risiken ausgesetzt, ';
$LDbradycardia='Bradykardie (langsamer Puls)';
$LDSinusTachycardia='Sinustachykardie (schneller Puls)';
$LDTachycardia='Tachykardie (sehr schneller Puls)';
$LDhypotensive='hypoton (niedriger Blutdruck)';
$LDmildlyhypertensive='leicht hyperton';
$LDmoderatelyhypertensive='mäßig hyperton';
$LDseverelyhypertensive='schwer hyperton';
$LDidiopathicHypertension='idiopathische Hypertonie';

$LDVitalCalcTxt[0]='Sie sind übergewichtig.';
$LDVitalCalcTxt[1]='Sie sind übergewichtig und Ihr Taillenumfang liegt über dem empfohlenen Maximum.';
$LDVitalCalcTxt[2]='Sie sind fettleibig (Grad I).';
$LDVitalCalcTxt[3]='Sie sind fettleibig (Grad I) und Ihr Taillenumfang liegt über dem empfohlenen Maximum.';
$LDVitalCalcTxt[4]='Sie sind fettleibig (Grad II).';
$LDVitalCalcTxt[5]='Sie sind schwer fettleibig (Grad III).';
$LDVitalCalcTxt[6]='Ihr Gewicht entspricht Ihrem idealen Körpergewicht.';
$LDVitalCalcTxt[7]='Ihr ideales Körpergewicht ist';
$LDVitalCalcTxt[8]='Dieser Pulsdruck ist abnormal.';
$LDVitalCalcTxt[9]='';
$LDVitalCalcTxt[10]='Dieser Pulsdruck ist normal.';
$LDVitalCalcTxt[11]='Ihr Puls ist gefährlich langsam. Bitte konsultieren Sie einen Arzt.';
$LDVitalCalcTxt[12]='extreme Tachykardie. Bitte konsultieren Sie einen Arzt.';
$LDVitalCalcTxt[13]='normal';
$LDVitalCalcTxt[14]='normal';
$LDVitalCalcTxt[15]=' und Sie sind <font color="red">fettleibig</font>';
$LDVitalCalcTxt[16]=' und Sie sind <font color="red">übergewichtig</font>';
$LDVitalCalcTxt[17]=' und Sie liegen innerhalb des Normalbereichs.';
$LDVitalCalcTxt[18]='was über dem Normalbereich liegt.';
$LDVitalCalcTxt[19]='was unter dem Normalbereich liegt.';
$LDVitalCalcTxt[20]='was innerhalb des Normalbereichs liegt.';
$LDVitalCalcTxt[21]='Dies könnte eine sekundäre Hypertonie sein. Bitte konsultieren Sie einen Arzt.';
$LDVitalCalcTxt[22]='Ihr Blutdruck ist für Ihr Alter normal.';
$LDVitalCalcTxt[23]='Ergebnisse für';
$LDVitalCalcTxt[24]='im Alter von';
$LDVitalCalcTxt[25]='Für';
$LDVitalCalcTxt[26]='Ihrer Größe liegt der gesunde Gewichtsbereich zwischen';
$LDVitalCalcTxt[27]='kg. Über';
$LDVitalCalcTxt[28]='In Pfund liegt dieser Bereich zwischen';
$LDVitalCalcTxt[29]='lbs liegt die Schwelle zur Fettleibigkeit.';
$LDVitalCalcTxt[30]='Body-Mass-Index (BMI)';
$LDVitalCalcTxt[31]='Bei einer Körpergröße von';
$LDVitalCalcTxt[32]='beträgt Ihr BMI';
$LDVitalCalcTxt[33]='Täglicher Kalorienbedarf';
$LDVitalCalcTxt[34]='Ihr geschätzter täglicher Kalorienbedarf liegt zwischen';
$LDVitalCalcTxt[35]='Kalorien pro Tag.';
$LDVitalCalcTxt[36]='Körperoberfläche und Körperfett';
$LDVitalCalcTxt[37]='Ihre Körperoberfläche beträgt';
$LDVitalCalcTxt[38]='Ihr geschätzter Körperfettanteil beträgt';
$LDVitalCalcTxt[39]='was';
$LDVitalCalcTxt[40]='Ihr Blutdruck beträgt';
$LDVitalCalcTxt[41]='Sie sind';
$LDVitalCalcTxt[42]='. Für Ihr Alter:';
$LDVitalCalcTxt[43]='Ihr Pulsdruck beträgt';
$LDVitalCalcTxt[44]='mm Hg.';
$LDVitalCalcTxt[45]='Ihre Pulsfrequenz beträgt';
$LDVitalCalcTxt[46]='Schläge pro Minute, was';
$LDVitalCalcTxt[47]='Ihre maximale Zielherzfrequenz beträgt';
$LDVitalCalcTxt[48]='Ihre optimale Trainingsherzfrequenz beträgt etwa';
$LDVitalCalcTxt[49]='Schläge pro Minute.';
$LDVitalCalcTxt[50]='Ihr Grundumsatz-Index beträgt';
$LDVitalCalcTxt[51]='1 Torr = 1 mm Hg.';
$LDVitalCalcTxt[52]='Diese Ergebnisse sind nur Schätzwerte und ersetzen keine ärztliche Untersuchung.';
$LDVitalCalcTxt[53]='Konsultieren Sie im Zweifel bitte Ihren Arzt.';
$LDVitalCalcTxt[54]='Neu berechnen';
$LDVitalCalcTxt[55]='Ihr Gewicht beträgt';
$LDVitalCalcBPHeading='Blutdruck';
