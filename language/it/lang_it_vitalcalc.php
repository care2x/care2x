<?php
/**
* CARE2X Integrated Hospital Information System
* Language table (Italian): Vital Statistics Calculator plugin
* (plugins/vital_statistics_calculator/)
*
* The plugin was contributed by Gjergj Sheldija with the form in
* Albanian and the results page already referencing $LD variables
* for which no language table existed. This table supplies the
* Italian strings following the standard Care2X language approach:
* define('LANG_FILE','vitalcalc.php') in the calling script loads
* language/<lang>/lang_<lang>_vitalcalc.php via inc_front_chain_lang.php,
* falling back to the default language.
*/

$LDPersonalPhysicalEval='Valutazione fisica personale';
$LDVitalCalcTitle='Calcolatore delle statistiche vitali';
$LDVitalCalcJSWarn='Nota: JavaScript deve essere attivato';
$LDVitalCalcAge='La sua età (in anni) è';
$LDVitalCalcSex='Lei è?';
$LDMale='Uomo';
$LDFemale='Donna';
$LDVitalCalcWeightKg='Il suo peso (in kg) è';
$LDVitalCalcWeightLbs='Il suo peso (in lbs) è';
$LDVitalCalcWaistCm='Il suo girovita (in cm) è';
$LDVitalCalcWaistInch='Il suo girovita (in pollici) è';
$LDVitalCalcHeightCm='La sua altezza (in cm) è';
$LDVitalCalcHeightFtIn='La sua altezza (in piedi e pollici) è';
$LDPulseRate='Frequenza del polso';
$LDbeatsperminute='battiti al minuto';
$LDVitalCalcBP='La sua pressione arteriosa (mm Hg) è';
$LDsystolic='sistolica';
$LDdiastolic='diastolica';
$LDCalculate='Calcola';
$LDClearForm='Cancella modulo';
$LDVitalCalcNote='Inserisca un solo peso (kg o lb) e una sola altezza (cm o piedi). Il programma calcolerà l\'altro automaticamente.';
$LDVitalCalcDoubt='In caso di dubbio, chieda aiuto a un\'infermiera o a un paramedico';
$LDEnterNumber='Inserisca un numero';

$LDResultsInterpretations='Risultati e interpretazioni';
$LDWeight='Peso';
$LDBasalMetabolicRate='Metabolismo basale';
$LDyears='anni';
$LDand='e';
$LDor='o';
$LDKgs='kg';
$LDKgsor='kg o';
$LDlbs='lbs';
$LDcmsor='cm o';
$LDinches='pollici';
$LDtorr='torr';
$LDkPa='kPa';

$LDYoungMen='giovane uomo';
$LDman='uomo';
$LDYoungLady='giovane donna';
$LDlady='donna';
$LDTheBMICalculations='I calcoli del BMI seguenti si applicano agli adulti.';
$LDTheseBMICalculations='Questi calcoli del BMI sono approssimativi per la sua fascia di età.';

$LDNotOverweight='Lei non è in sovrappeso.';
$LDunderweight='sottopeso';
$LDwithinRange='entro l\'intervallo normale';
$LDoverweight='in sovrappeso';
$LDsignificantlyoverweight='in sovrappeso significativo';
$LDobese='obeso';
$LDpronetohealthrisks='esposto a rischi per la salute, ';
$LDbradycardia='bradicardia (polso lento)';
$LDSinusTachycardia='tachicardia sinusale (polso rapido)';
$LDTachycardia='tachicardia (polso molto rapido)';
$LDhypotensive='ipotenso (pressione arteriosa bassa)';
$LDmildlyhypertensive='lievemente iperteso';
$LDmoderatelyhypertensive='moderatamente iperteso';
$LDseverelyhypertensive='gravemente iperteso';
$LDidiopathicHypertension='ipertensione idiopatica';

$LDVitalCalcTxt[0]='Lei è in sovrappeso.';
$LDVitalCalcTxt[1]='Lei è in sovrappeso e il suo girovita supera il massimo raccomandato.';
$LDVitalCalcTxt[2]='Lei è obeso (grado I).';
$LDVitalCalcTxt[3]='Lei è obeso (grado I) e il suo girovita supera il massimo raccomandato.';
$LDVitalCalcTxt[4]='Lei è obeso (grado II).';
$LDVitalCalcTxt[5]='Lei è gravemente obeso (grado III).';
$LDVitalCalcTxt[6]='Il suo peso è uguale al suo peso corporeo ideale.';
$LDVitalCalcTxt[7]='Il suo peso corporeo ideale è';
$LDVitalCalcTxt[8]='Questa pressione differenziale è anormale.';
$LDVitalCalcTxt[9]='';
$LDVitalCalcTxt[10]='Questa pressione differenziale è normale.';
$LDVitalCalcTxt[11]='Il suo polso è pericolosamente lento. Consulti un medico.';
$LDVitalCalcTxt[12]='tachicardia estrema. Consulti un medico.';
$LDVitalCalcTxt[13]='normale';
$LDVitalCalcTxt[14]='normale';
$LDVitalCalcTxt[15]=' e lei è <font color="red">obeso</font>';
$LDVitalCalcTxt[16]=' e lei è <font color="red">in sovrappeso</font>';
$LDVitalCalcTxt[17]=' e lei è entro l\'intervallo normale.';
$LDVitalCalcTxt[18]='il che è al di sopra dell\'intervallo normale.';
$LDVitalCalcTxt[19]='il che è al di sotto dell\'intervallo normale.';
$LDVitalCalcTxt[20]='il che è entro l\'intervallo normale.';
$LDVitalCalcTxt[21]='Potrebbe trattarsi di ipertensione secondaria. Consulti un medico.';
$LDVitalCalcTxt[22]='La sua pressione arteriosa è normale per la sua età.';
$LDVitalCalcTxt[23]='Risultati per un(a)';
$LDVitalCalcTxt[24]='di';
$LDVitalCalcTxt[25]='Per un(a)';
$LDVitalCalcTxt[26]='della sua altezza, l\'intervallo di peso sano è compreso tra';
$LDVitalCalcTxt[27]='kg. Al di sopra di';
$LDVitalCalcTxt[28]='In libbre, tale intervallo è compreso tra';
$LDVitalCalcTxt[29]='lbs si trova la soglia di obesità.';
$LDVitalCalcTxt[30]='Indice di massa corporea (BMI)';
$LDVitalCalcTxt[31]='Con un\'altezza di';
$LDVitalCalcTxt[32]='il suo BMI è';
$LDVitalCalcTxt[33]='Fabbisogno calorico giornaliero';
$LDVitalCalcTxt[34]='Il suo fabbisogno calorico giornaliero stimato è compreso tra';
$LDVitalCalcTxt[35]='calorie al giorno.';
$LDVitalCalcTxt[36]='Superficie corporea e grasso corporeo';
$LDVitalCalcTxt[37]='La sua superficie corporea è';
$LDVitalCalcTxt[38]='La sua percentuale stimata di grasso corporeo è';
$LDVitalCalcTxt[39]='il che è';
$LDVitalCalcTxt[40]='La sua pressione arteriosa è';
$LDVitalCalcTxt[41]='Lei è';
$LDVitalCalcTxt[42]='. Per la sua età:';
$LDVitalCalcTxt[43]='La sua pressione differenziale è';
$LDVitalCalcTxt[44]='mm Hg.';
$LDVitalCalcTxt[45]='La sua frequenza del polso è';
$LDVitalCalcTxt[46]='battiti al minuto, il che è';
$LDVitalCalcTxt[47]='La sua frequenza cardiaca massima obiettivo è';
$LDVitalCalcTxt[48]='La sua frequenza cardiaca ottimale di allenamento è di circa';
$LDVitalCalcTxt[49]='battiti al minuto.';
$LDVitalCalcTxt[50]='Il suo indice di metabolismo basale è';
$LDVitalCalcTxt[51]='1 torr = 1 mm Hg.';
$LDVitalCalcTxt[52]='Questi risultati sono solo stime e non sostituiscono una visita medica.';
$LDVitalCalcTxt[53]='In caso di dubbio, consulti il suo medico.';
$LDVitalCalcTxt[54]='Ricalcola';
$LDVitalCalcTxt[55]='Il suo peso è';
$LDVitalCalcBPHeading='Pressione arteriosa';
