<?php
/**
* CARE2X Integrated Hospital Information System
* Language table (Spanish): Vital Statistics Calculator plugin
* (plugins/vital_statistics_calculator/)
*
* The plugin was contributed by Gjergj Sheldija with the form in
* Albanian and the results page already referencing $LD variables
* for which no language table existed. This table supplies the
* Spanish strings following the standard Care2X language approach:
* define('LANG_FILE','vitalcalc.php') in the calling script loads
* language/<lang>/lang_<lang>_vitalcalc.php via inc_front_chain_lang.php,
* falling back to the default language.
*/

$LDPersonalPhysicalEval='Evaluación física personal';
$LDVitalCalcTitle='Calculadora de estadísticas vitales';
$LDVitalCalcJSWarn='Nota: JavaScript debe estar activado';
$LDVitalCalcAge='Su edad (en años) es';
$LDVitalCalcSex='¿Usted es?';
$LDMale='Hombre';
$LDFemale='Mujer';
$LDVitalCalcWeightKg='Su peso (en kg) es';
$LDVitalCalcWeightLbs='Su peso (en lbs) es';
$LDVitalCalcWaistCm='Su cintura (en cm) es';
$LDVitalCalcWaistInch='Su cintura (en pulgadas) es';
$LDVitalCalcHeightCm='Su estatura (en cm) es';
$LDVitalCalcHeightFtIn='Su estatura (en pies y pulgadas) es';
$LDPulseRate='Frecuencia del pulso';
$LDbeatsperminute='latidos por minuto';
$LDVitalCalcBP='Su presión arterial (mm Hg) es';
$LDsystolic='sistólica';
$LDdiastolic='diastólica';
$LDCalculate='Calcular';
$LDClearForm='Borrar formulario';
$LDVitalCalcNote='Ingrese solo un peso (kg o lb) y una estatura (cm o pies). El programa calculará el otro automáticamente.';
$LDVitalCalcDoubt='Si tiene dudas, pida ayuda a una enfermera o a un paramédico';
$LDEnterNumber='Por favor ingrese un número';

$LDResultsInterpretations='Resultados e interpretaciones';
$LDWeight='Peso';
$LDBasalMetabolicRate='Tasa metabólica basal';
$LDyears='años';
$LDand='y';
$LDor='o';
$LDKgs='kg';
$LDKgsor='kg o';
$LDlbs='lbs';
$LDcmsor='cm o';
$LDinches='pulgadas';
$LDtorr='torr';
$LDkPa='kPa';

$LDYoungMen='hombre joven';
$LDman='hombre';
$LDYoungLady='mujer joven';
$LDlady='mujer';
$LDTheBMICalculations='Los cálculos de BMI siguientes se aplican a adultos.';
$LDTheseBMICalculations='Estos cálculos de BMI son aproximados para su grupo de edad.';

$LDNotOverweight='Usted no tiene sobrepeso.';
$LDunderweight='bajo peso';
$LDwithinRange='dentro del rango normal';
$LDoverweight='sobrepeso';
$LDsignificantlyoverweight='sobrepeso significativo';
$LDobese='obeso';
$LDpronetohealthrisks='propenso a riesgos para la salud, ';
$LDbradycardia='bradicardia (pulso lento)';
$LDSinusTachycardia='taquicardia sinusal (pulso rápido)';
$LDTachycardia='taquicardia (pulso muy rápido)';
$LDhypotensive='hipotenso (presión arterial baja)';
$LDmildlyhypertensive='ligeramente hipertenso';
$LDmoderatelyhypertensive='moderadamente hipertenso';
$LDseverelyhypertensive='gravemente hipertenso';
$LDidiopathicHypertension='hipertensión idiopática';

$LDVitalCalcTxt[0]='Usted tiene sobrepeso.';
$LDVitalCalcTxt[1]='Usted tiene sobrepeso y su cintura supera el máximo recomendado.';
$LDVitalCalcTxt[2]='Usted es obeso (grado I).';
$LDVitalCalcTxt[3]='Usted es obeso (grado I) y su cintura supera el máximo recomendado.';
$LDVitalCalcTxt[4]='Usted es obeso (grado II).';
$LDVitalCalcTxt[5]='Usted es gravemente obeso (grado III).';
$LDVitalCalcTxt[6]='Su peso es igual a su peso corporal ideal.';
$LDVitalCalcTxt[7]='Su peso corporal ideal es';
$LDVitalCalcTxt[8]='Esta presión de pulso es anormal.';
$LDVitalCalcTxt[9]='';
$LDVitalCalcTxt[10]='Esta presión de pulso es normal.';
$LDVitalCalcTxt[11]='Su pulso es peligrosamente lento. Por favor consulte a un médico.';
$LDVitalCalcTxt[12]='taquicardia extrema. Por favor consulte a un médico.';
$LDVitalCalcTxt[13]='normal';
$LDVitalCalcTxt[14]='normal';
$LDVitalCalcTxt[15]=' y usted es <font color="red">obeso</font>';
$LDVitalCalcTxt[16]=' y usted tiene <font color="red">sobrepeso</font>';
$LDVitalCalcTxt[17]=' y usted está dentro del rango normal.';
$LDVitalCalcTxt[18]='lo cual está por encima del rango normal.';
$LDVitalCalcTxt[19]='lo cual está por debajo del rango normal.';
$LDVitalCalcTxt[20]='lo cual está dentro del rango normal.';
$LDVitalCalcTxt[21]='Esto podría ser hipertensión secundaria. Por favor consulte a un médico.';
$LDVitalCalcTxt[22]='Su presión arterial es normal para su edad.';
$LDVitalCalcTxt[23]='Resultados para un(a)';
$LDVitalCalcTxt[24]='de';
$LDVitalCalcTxt[25]='Para un(a)';
$LDVitalCalcTxt[26]='de su estatura, el rango de peso saludable está entre';
$LDVitalCalcTxt[27]='kg. Por encima de';
$LDVitalCalcTxt[28]='En libras, ese rango está entre';
$LDVitalCalcTxt[29]='lbs está el umbral de obesidad.';
$LDVitalCalcTxt[30]='Índice de masa corporal (BMI)';
$LDVitalCalcTxt[31]='Con una estatura de';
$LDVitalCalcTxt[32]='su BMI es';
$LDVitalCalcTxt[33]='Requerimiento calórico diario';
$LDVitalCalcTxt[34]='Su requerimiento calórico diario estimado está entre';
$LDVitalCalcTxt[35]='calorías por día.';
$LDVitalCalcTxt[36]='Superficie corporal y grasa corporal';
$LDVitalCalcTxt[37]='Su superficie corporal es';
$LDVitalCalcTxt[38]='Su porcentaje estimado de grasa corporal es';
$LDVitalCalcTxt[39]='lo cual es';
$LDVitalCalcTxt[40]='Su presión arterial es';
$LDVitalCalcTxt[41]='Usted es';
$LDVitalCalcTxt[42]='. Para su edad:';
$LDVitalCalcTxt[43]='Su presión de pulso es';
$LDVitalCalcTxt[44]='mm Hg.';
$LDVitalCalcTxt[45]='Su frecuencia de pulso es';
$LDVitalCalcTxt[46]='latidos por minuto, lo cual es';
$LDVitalCalcTxt[47]='Su frecuencia cardíaca máxima objetivo es';
$LDVitalCalcTxt[48]='Su frecuencia cardíaca óptima de entrenamiento es de unos';
$LDVitalCalcTxt[49]='latidos por minuto.';
$LDVitalCalcTxt[50]='Su índice de tasa metabólica basal es';
$LDVitalCalcTxt[51]='1 torr = 1 mm Hg.';
$LDVitalCalcTxt[52]='Estos resultados son solo estimaciones y no reemplazan un examen médico.';
$LDVitalCalcTxt[53]='Si tiene dudas, por favor consulte a su médico.';
$LDVitalCalcTxt[54]='Recalcular';
$LDVitalCalcTxt[55]='Su peso es';
$LDVitalCalcBPHeading='Presión arterial';
