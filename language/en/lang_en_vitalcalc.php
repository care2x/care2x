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

$LDPersonalPhysicalEval='Personal Physical Evaluation';
$LDVitalCalcTitle='Vital Statistics Calculator';
$LDVitalCalcJSWarn='Note: JavaScript must be enabled';
$LDVitalCalcAge='Your age (in years) is';
$LDVitalCalcSex='You are?';
$LDMale='Male';
$LDFemale='Female';
$LDVitalCalcWeightKg='Your weight (in kg) is';
$LDVitalCalcWeightLbs='Your weight (in lbs) is';
$LDVitalCalcWaistCm='Your waist (in cm) is';
$LDVitalCalcWaistInch='Your waist (in inches) is';
$LDVitalCalcHeightCm='Your height (in cm) is';
$LDVitalCalcHeightFtIn='Your height (in feet and inches) is';
$LDPulseRate='Pulse rate';
$LDbeatsperminute='beats per minute';
$LDVitalCalcBP='Your blood pressure (mm Hg) is';
$LDsystolic='systolic';
$LDdiastolic='diastolic';
$LDCalculate='Calculate';
$LDClearForm='Clear Form';
$LDVitalCalcNote='Fill in only one weight (kg or lb) and one height (cm or feet). The program will calculate the other automatically.';
$LDVitalCalcDoubt='If in doubt, ask a nurse or paramedic for help';
$LDEnterNumber='Please enter a number';

$LDResultsInterpretations='Results and Interpretations';
$LDWeight='Weight';
$LDBasalMetabolicRate='Basal Metabolic Rate';
$LDyears='years';
$LDand='and';
$LDor='or';
$LDKgs='kgs';
$LDKgsor='kgs or';
$LDlbs='lbs';
$LDcmsor='cms or';
$LDinches='inches';
$LDtorr='torr';
$LDkPa='kPa';

$LDYoungMen='young man';
$LDman='man';
$LDYoungLady='young lady';
$LDlady='lady';
$LDTheBMICalculations='The BMI calculations below apply to adults.';
$LDTheseBMICalculations='These BMI calculations are approximate for your age group.';

$LDNotOverweight='You are not overweight.';
$LDunderweight='underweight';
$LDwithinRange='within the normal range';
$LDoverweight='overweight';
$LDsignificantlyoverweight='significantly overweight';
$LDobese='obese';
$LDpronetohealthrisks='prone to health risks, ';
$LDbradycardia='bradycardia (slow pulse)';
$LDSinusTachycardia='sinus tachycardia (fast pulse)';
$LDTachycardia='tachycardia (very fast pulse)';
$LDhypotensive='hypotensive (low blood pressure)';
$LDmildlyhypertensive='mildly hypertensive';
$LDmoderatelyhypertensive='moderately hypertensive';
$LDseverelyhypertensive='severely hypertensive';
$LDidiopathicHypertension='idiopathic hypertension';

$LDVitalCalcTxt[0]='You are overweight.';
$LDVitalCalcTxt[1]='You are overweight and your waist size is above the recommended maximum.';
$LDVitalCalcTxt[2]='You are obese (grade I).';
$LDVitalCalcTxt[3]='You are obese (grade I) and your waist size is above the recommended maximum.';
$LDVitalCalcTxt[4]='You are obese (grade II).';
$LDVitalCalcTxt[5]='You are severely obese (grade III).';
$LDVitalCalcTxt[6]='Your weight equals your ideal body weight.';
$LDVitalCalcTxt[7]='Your ideal body weight is';
$LDVitalCalcTxt[8]='This pulse pressure is abnormal.';
$LDVitalCalcTxt[9]='';
$LDVitalCalcTxt[10]='This pulse pressure is normal.';
$LDVitalCalcTxt[11]='Your pulse is dangerously slow. Please consult a doctor.';
$LDVitalCalcTxt[12]='extreme tachycardia. Please consult a doctor.';
$LDVitalCalcTxt[13]='normal';
$LDVitalCalcTxt[14]='normal';
$LDVitalCalcTxt[15]=' and you are <font color="red">obese</font>';
$LDVitalCalcTxt[16]=' and you are <font color="red">overweight</font>';
$LDVitalCalcTxt[17]=' and you are within the normal range.';
$LDVitalCalcTxt[18]='which is above the normal range.';
$LDVitalCalcTxt[19]='which is below the normal range.';
$LDVitalCalcTxt[20]='which is within the normal range.';
$LDVitalCalcTxt[21]='This may be secondary hypertension. Please consult a doctor.';
$LDVitalCalcTxt[22]='Your blood pressure is normal for your age.';
$LDVitalCalcTxt[23]='Results for a';
$LDVitalCalcTxt[24]='aged';
$LDVitalCalcTxt[25]='For a';
$LDVitalCalcTxt[26]='of your height, the healthy weight range is between';
$LDVitalCalcTxt[27]='kgs. Above';
$LDVitalCalcTxt[28]='In pounds, that range is between';
$LDVitalCalcTxt[29]='lbs is the obesity threshold.';
$LDVitalCalcTxt[30]='Body Mass Index (BMI)';
$LDVitalCalcTxt[31]='At a height of';
$LDVitalCalcTxt[32]='your BMI is';
$LDVitalCalcTxt[33]='Daily Calorie Requirement';
$LDVitalCalcTxt[34]='Your estimated daily calorie requirement is between';
$LDVitalCalcTxt[35]='calories per day.';
$LDVitalCalcTxt[36]='Body Surface Area and Body Fat';
$LDVitalCalcTxt[37]='Your body surface area is';
$LDVitalCalcTxt[38]='Your estimated body fat percentage is';
$LDVitalCalcTxt[39]='which is';
$LDVitalCalcTxt[40]='Your blood pressure is';
$LDVitalCalcTxt[41]='You are';
$LDVitalCalcTxt[42]='. For your age:';
$LDVitalCalcTxt[43]='Your pulse pressure is';
$LDVitalCalcTxt[44]='mm Hg.';
$LDVitalCalcTxt[45]='Your pulse rate is';
$LDVitalCalcTxt[46]='beats per minute, which is';
$LDVitalCalcTxt[47]='Your maximum target heart rate is';
$LDVitalCalcTxt[48]='Your optimal training heart rate is about';
$LDVitalCalcTxt[49]='beats per minute.';
$LDVitalCalcTxt[50]='Your basal metabolic rate index is';
$LDVitalCalcTxt[51]='1 torr = 1 mm Hg.';
$LDVitalCalcTxt[52]='These results are estimates only and do not replace a medical examination.';
$LDVitalCalcTxt[53]='If in doubt, please consult your doctor.';
$LDVitalCalcTxt[54]='Re-calculate';
$LDVitalCalcTxt[55]='Your weight is';
$LDVitalCalcBPHeading='Blood Pressure';
