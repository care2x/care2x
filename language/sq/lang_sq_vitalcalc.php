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

$LDPersonalPhysicalEval='Vlerësimi fizik personal';
$LDVitalCalcTitle='Llogaritësi i statistikave jetësore';
$LDVitalCalcJSWarn='Shënim: JavaScript duhet të jetë i aktivizuar';
$LDVitalCalcAge='Mosha juaj (në vite) është';
$LDVitalCalcSex='Ju jeni?';
$LDMale='Mashkull';
$LDFemale='Femër';
$LDVitalCalcWeightKg='Pesha juaj (në kg) është';
$LDVitalCalcWeightLbs='Pesha juaj (në lbs) është';
$LDVitalCalcWaistCm='Beli juaj (në cm) është';
$LDVitalCalcWaistInch='Beli juaj (në inç) është';
$LDVitalCalcHeightCm='Gjatësia juaj (në cm) është';
$LDVitalCalcHeightFtIn='Gjatësia juaj (në këmbë dhe inç) është';
$LDPulseRate='Frekuenca e pulsit';
$LDbeatsperminute='rrahje në minutë';
$LDVitalCalcBP='Presioni juaj i gjakut (mm Hg) është';
$LDsystolic='sistolik';
$LDdiastolic='diastolik';
$LDCalculate='Llogarit';
$LDClearForm='Pastro formularin';
$LDVitalCalcNote='Plotësoni vetëm një peshë (kg ose lb) dhe një gjatësi (cm ose këmbë). Programi do ta llogarisë tjetrën automatikisht.';
$LDVitalCalcDoubt='Nëse keni dyshim, kërkoni ndihmë nga infermieri ose paramediku';
$LDEnterNumber='Ju lutemi futni një numër';

$LDResultsInterpretations='Rezultatet dhe interpretimet';
$LDWeight='Pesha';
$LDBasalMetabolicRate='Shkalla bazale metabolike';
$LDyears='vite';
$LDand='dhe';
$LDor='ose';
$LDKgs='kg';
$LDKgsor='kg ose';
$LDlbs='lbs';
$LDcmsor='cm ose';
$LDinches='inç';
$LDtorr='torr';
$LDkPa='kPa';

$LDYoungMen='djalë i ri';
$LDman='burrë';
$LDYoungLady='vajzë e re';
$LDlady='zonjë';
$LDTheBMICalculations='Llogaritjet e mëposhtme të BMI-së vlejnë për të rriturit.';
$LDTheseBMICalculations='Këto llogaritje të BMI-së janë të përafërta për grupmoshën tuaj.';

$LDNotOverweight='Nuk jeni mbipeshë.';
$LDunderweight='nënpeshë';
$LDwithinRange='brenda kufirit normal';
$LDoverweight='mbipeshë';
$LDsignificantlyoverweight='dukshëm mbipeshë';
$LDobese='obez';
$LDpronetohealthrisks='i prirur ndaj rreziqeve shëndetësore, ';
$LDbradycardia='bradikardi (puls i ngadaltë)';
$LDSinusTachycardia='takikardi sinusale (puls i shpejtë)';
$LDTachycardia='takikardi (puls shumë i shpejtë)';
$LDhypotensive='hipotensiv (presion i ulët i gjakut)';
$LDmildlyhypertensive='lehtësisht hipertensiv';
$LDmoderatelyhypertensive='mesatarisht hipertensiv';
$LDseverelyhypertensive='rëndë hipertensiv';
$LDidiopathicHypertension='hipertension idiopatik';

$LDVitalCalcTxt[0]='Jeni mbipeshë.';
$LDVitalCalcTxt[1]='Jeni mbipeshë dhe madhësia e belit tuaj është mbi maksimumin e rekomanduar.';
$LDVitalCalcTxt[2]='Jeni obez (shkalla I).';
$LDVitalCalcTxt[3]='Jeni obez (shkalla I) dhe madhësia e belit tuaj është mbi maksimumin e rekomanduar.';
$LDVitalCalcTxt[4]='Jeni obez (shkalla II).';
$LDVitalCalcTxt[5]='Jeni rëndë obez (shkalla III).';
$LDVitalCalcTxt[6]='Pesha juaj është e barabartë me peshën tuaj ideale trupore.';
$LDVitalCalcTxt[7]='Pesha juaj ideale trupore është';
$LDVitalCalcTxt[8]='Ky presion pulsi është jonormal.';
$LDVitalCalcTxt[9]='';
$LDVitalCalcTxt[10]='Ky presion pulsi është normal.';
$LDVitalCalcTxt[11]='Pulsi juaj është rrezikshëm i ngadaltë. Ju lutemi konsultohuni me mjekun.';
$LDVitalCalcTxt[12]='takikardi ekstreme. Ju lutemi konsultohuni me mjekun.';
$LDVitalCalcTxt[13]='normal';
$LDVitalCalcTxt[14]='normal';
$LDVitalCalcTxt[15]=' dhe jeni <font color="red">obez</font>';
$LDVitalCalcTxt[16]=' dhe jeni <font color="red">mbipeshë</font>';
$LDVitalCalcTxt[17]=' dhe jeni brenda kufirit normal.';
$LDVitalCalcTxt[18]='që është mbi kufirin normal.';
$LDVitalCalcTxt[19]='që është nën kufirin normal.';
$LDVitalCalcTxt[20]='që është brenda kufirit normal.';
$LDVitalCalcTxt[21]='Ky mund të jetë hipertension sekondar. Ju lutemi konsultohuni me mjekun.';
$LDVitalCalcTxt[22]='Presioni juaj i gjakut është normal për moshën tuaj.';
$LDVitalCalcTxt[23]='Rezultatet për';
$LDVitalCalcTxt[24]='në moshën';
$LDVitalCalcTxt[25]='Për';
$LDVitalCalcTxt[26]='me gjatësinë tuaj, kufiri i shëndetshëm i peshës është midis';
$LDVitalCalcTxt[27]='kg. Mbi';
$LDVitalCalcTxt[28]='Në paund, ai kufi është midis';
$LDVitalCalcTxt[29]='lbs është pragu i obezitetit.';
$LDVitalCalcTxt[30]='Indeksi i masës trupore (BMI)';
$LDVitalCalcTxt[31]='Në gjatësinë';
$LDVitalCalcTxt[32]='BMI-ja juaj është';
$LDVitalCalcTxt[33]='Nevoja ditore për kalori';
$LDVitalCalcTxt[34]='Nevoja juaj e vlerësuar ditore për kalori është midis';
$LDVitalCalcTxt[35]='kalorive në ditë.';
$LDVitalCalcTxt[36]='Sipërfaqja trupore dhe yndyra trupore';
$LDVitalCalcTxt[37]='Sipërfaqja juaj trupore është';
$LDVitalCalcTxt[38]='Përqindja juaj e vlerësuar e yndyrës trupore është';
$LDVitalCalcTxt[39]='që është';
$LDVitalCalcTxt[40]='Presioni juaj i gjakut është';
$LDVitalCalcTxt[41]='Ju jeni';
$LDVitalCalcTxt[42]='. Për moshën tuaj:';
$LDVitalCalcTxt[43]='Presioni juaj i pulsit është';
$LDVitalCalcTxt[44]='mm Hg.';
$LDVitalCalcTxt[45]='Frekuenca juaj e pulsit është';
$LDVitalCalcTxt[46]='rrahje në minutë, që është';
$LDVitalCalcTxt[47]='Frekuenca juaj maksimale e synuar e zemrës është';
$LDVitalCalcTxt[48]='Frekuenca juaj optimale e zemrës gjatë stërvitjes është rreth';
$LDVitalCalcTxt[49]='rrahje në minutë.';
$LDVitalCalcTxt[50]='Indeksi juaj i shkallës bazale metabolike është';
$LDVitalCalcTxt[51]='1 torr = 1 mm Hg.';
$LDVitalCalcTxt[52]='Këto rezultate janë vetëm vlerësime dhe nuk e zëvendësojnë ekzaminimin mjekësor.';
$LDVitalCalcTxt[53]='Nëse keni dyshim, ju lutemi konsultohuni me mjekun tuaj.';
$LDVitalCalcTxt[54]='Rillogarit';
$LDVitalCalcTxt[55]='Pesha juaj është';
$LDVitalCalcBPHeading='Presioni i gjakut';
