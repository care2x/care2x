<?php
/**
* CARE2X Integrated Hospital Information System
* Language table (French): Vital Statistics Calculator plugin
* (plugins/vital_statistics_calculator/)
*
* The plugin was contributed by Gjergj Sheldija with the form in
* Albanian and the results page already referencing $LD variables
* for which no language table existed. This table supplies the
* French strings following the standard Care2X language approach:
* define('LANG_FILE','vitalcalc.php') in the calling script loads
* language/<lang>/lang_<lang>_vitalcalc.php via inc_front_chain_lang.php,
* falling back to the default language.
*/

$LDPersonalPhysicalEval='Évaluation physique personnelle';
$LDVitalCalcTitle='Calculateur de statistiques vitales';
$LDVitalCalcJSWarn='Remarque : JavaScript doit être activé';
$LDVitalCalcAge='Votre âge (en années) est';
$LDVitalCalcSex='Vous êtes ?';
$LDMale='Homme';
$LDFemale='Femme';
$LDVitalCalcWeightKg='Votre poids (en kg) est';
$LDVitalCalcWeightLbs='Votre poids (en lbs) est';
$LDVitalCalcWaistCm='Votre tour de taille (en cm) est';
$LDVitalCalcWaistInch='Votre tour de taille (en pouces) est';
$LDVitalCalcHeightCm='Votre taille (en cm) est';
$LDVitalCalcHeightFtIn='Votre taille (en pieds et pouces) est';
$LDPulseRate='Fréquence du pouls';
$LDbeatsperminute='battements par minute';
$LDVitalCalcBP='Votre tension artérielle (mm Hg) est';
$LDsystolic='systolique';
$LDdiastolic='diastolique';
$LDCalculate='Calculer';
$LDClearForm='Effacer le formulaire';
$LDVitalCalcNote='Ne remplissez qu\'un seul poids (kg ou lb) et une seule taille (cm ou pieds). Le programme calculera l\'autre automatiquement.';
$LDVitalCalcDoubt='En cas de doute, demandez l\'aide d\'une infirmière ou d\'un ambulancier';
$LDEnterNumber='Veuillez saisir un nombre';

$LDResultsInterpretations='Résultats et interprétations';
$LDWeight='Poids';
$LDBasalMetabolicRate='Métabolisme de base';
$LDyears='ans';
$LDand='et';
$LDor='ou';
$LDKgs='kg';
$LDKgsor='kg ou';
$LDlbs='lbs';
$LDcmsor='cm ou';
$LDinches='pouces';
$LDtorr='torr';
$LDkPa='kPa';

$LDYoungMen='jeune homme';
$LDman='homme';
$LDYoungLady='jeune femme';
$LDlady='femme';
$LDTheBMICalculations='Les calculs de BMI ci-dessous s\'appliquent aux adultes.';
$LDTheseBMICalculations='Ces calculs de BMI sont approximatifs pour votre tranche d\'âge.';

$LDNotOverweight='Vous n\'êtes pas en surpoids.';
$LDunderweight='en sous-poids';
$LDwithinRange='dans la fourchette normale';
$LDoverweight='en surpoids';
$LDsignificantlyoverweight='en surpoids important';
$LDobese='obèse';
$LDpronetohealthrisks='exposé à des risques pour la santé, ';
$LDbradycardia='bradycardie (pouls lent)';
$LDSinusTachycardia='tachycardie sinusale (pouls rapide)';
$LDTachycardia='tachycardie (pouls très rapide)';
$LDhypotensive='hypotendu (tension artérielle basse)';
$LDmildlyhypertensive='légèrement hypertendu';
$LDmoderatelyhypertensive='modérément hypertendu';
$LDseverelyhypertensive='gravement hypertendu';
$LDidiopathicHypertension='hypertension idiopathique';

$LDVitalCalcTxt[0]='Vous êtes en surpoids.';
$LDVitalCalcTxt[1]='Vous êtes en surpoids et votre tour de taille dépasse le maximum recommandé.';
$LDVitalCalcTxt[2]='Vous êtes obèse (grade I).';
$LDVitalCalcTxt[3]='Vous êtes obèse (grade I) et votre tour de taille dépasse le maximum recommandé.';
$LDVitalCalcTxt[4]='Vous êtes obèse (grade II).';
$LDVitalCalcTxt[5]='Vous êtes gravement obèse (grade III).';
$LDVitalCalcTxt[6]='Votre poids est égal à votre poids corporel idéal.';
$LDVitalCalcTxt[7]='Votre poids corporel idéal est';
$LDVitalCalcTxt[8]='Cette pression pulsée est anormale.';
$LDVitalCalcTxt[9]='';
$LDVitalCalcTxt[10]='Cette pression pulsée est normale.';
$LDVitalCalcTxt[11]='Votre pouls est dangereusement lent. Veuillez consulter un médecin.';
$LDVitalCalcTxt[12]='tachycardie extrême. Veuillez consulter un médecin.';
$LDVitalCalcTxt[13]='normal';
$LDVitalCalcTxt[14]='normale';
$LDVitalCalcTxt[15]=' et vous êtes <font color="red">obèse</font>';
$LDVitalCalcTxt[16]=' et vous êtes <font color="red">en surpoids</font>';
$LDVitalCalcTxt[17]=' et vous êtes dans la fourchette normale.';
$LDVitalCalcTxt[18]='ce qui est au-dessus de la fourchette normale.';
$LDVitalCalcTxt[19]='ce qui est en dessous de la fourchette normale.';
$LDVitalCalcTxt[20]='ce qui est dans la fourchette normale.';
$LDVitalCalcTxt[21]='Il pourrait s\'agir d\'une hypertension secondaire. Veuillez consulter un médecin.';
$LDVitalCalcTxt[22]='Votre tension artérielle est normale pour votre âge.';
$LDVitalCalcTxt[23]='Résultats pour un(e)';
$LDVitalCalcTxt[24]='âgé(e) de';
$LDVitalCalcTxt[25]='Pour un(e)';
$LDVitalCalcTxt[26]='de votre taille, la fourchette de poids sain se situe entre';
$LDVitalCalcTxt[27]='kg. Au-dessus de';
$LDVitalCalcTxt[28]='En livres, cette fourchette se situe entre';
$LDVitalCalcTxt[29]='lbs se trouve le seuil d\'obésité.';
$LDVitalCalcTxt[30]='Indice de masse corporelle (BMI)';
$LDVitalCalcTxt[31]='Pour une taille de';
$LDVitalCalcTxt[32]='votre BMI est';
$LDVitalCalcTxt[33]='Besoin calorique quotidien';
$LDVitalCalcTxt[34]='Votre besoin calorique quotidien estimé se situe entre';
$LDVitalCalcTxt[35]='calories par jour.';
$LDVitalCalcTxt[36]='Surface corporelle et masse grasse';
$LDVitalCalcTxt[37]='Votre surface corporelle est';
$LDVitalCalcTxt[38]='Votre pourcentage estimé de masse grasse est';
$LDVitalCalcTxt[39]='ce qui est';
$LDVitalCalcTxt[40]='Votre tension artérielle est';
$LDVitalCalcTxt[41]='Vous êtes';
$LDVitalCalcTxt[42]='. Pour votre âge :';
$LDVitalCalcTxt[43]='Votre pression pulsée est';
$LDVitalCalcTxt[44]='mm Hg.';
$LDVitalCalcTxt[45]='Votre fréquence de pouls est';
$LDVitalCalcTxt[46]='battements par minute, ce qui est';
$LDVitalCalcTxt[47]='Votre fréquence cardiaque maximale cible est';
$LDVitalCalcTxt[48]='Votre fréquence cardiaque d\'entraînement optimale est d\'environ';
$LDVitalCalcTxt[49]='battements par minute.';
$LDVitalCalcTxt[50]='Votre indice de métabolisme de base est';
$LDVitalCalcTxt[51]='1 torr = 1 mm Hg.';
$LDVitalCalcTxt[52]='Ces résultats ne sont que des estimations et ne remplacent pas un examen médical.';
$LDVitalCalcTxt[53]='En cas de doute, veuillez consulter votre médecin.';
$LDVitalCalcTxt[54]='Recalculer';
$LDVitalCalcTxt[55]='Votre poids est';
$LDVitalCalcBPHeading='Tension artérielle';
