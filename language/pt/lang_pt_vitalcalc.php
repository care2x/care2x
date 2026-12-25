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

$LDPersonalPhysicalEval='Avaliação física pessoal';
$LDVitalCalcTitle='Calculadora de estatísticas vitais';
$LDVitalCalcJSWarn='Observação: o JavaScript deve estar ativado';
$LDVitalCalcAge='Sua idade (em anos) é';
$LDVitalCalcSex='Você é?';
$LDMale='Menino';
$LDFemale='Menina';
$LDVitalCalcWeightKg='Seu peso (em kg) é';
$LDVitalCalcWeightLbs='Seu peso (em libras) é';
$LDVitalCalcWaistCm='Sua cintura (em cm) é';
$LDVitalCalcWaistInch='Sua cintura (em polegadas) é';
$LDVitalCalcHeightCm='Sua altura (em cm) é';
$LDVitalCalcHeightFtIn='Sua altura (em pés e polegadas) é';
$LDPulseRate='Frequência de pulso';
$LDbeatsperminute='batimentos por minuto';
$LDVitalCalcBP='Sua pressão arterial (mm Hg) é';
$LDsystolic='systolic';
$LDdiastolic='diastolic';
$LDCalculate='Calcular';
$LDClearForm='Limpar formulário';
$LDVitalCalcNote='Preencha somente um peso (kg ou lb) e uma altura (cm ou pés). O programa calculará o outro automaticamente.';
$LDVitalCalcDoubt='Em caso de dúvida, peça ajuda a um enfermeiro ou paramédico';
$LDEnterNumber='Digite um número';

$LDResultsInterpretations='Resultados e interpretações';
$LDWeight='Peso';
$LDBasalMetabolicRate='Taxa metabólica basal';
$LDyears='anos';
$LDand='e';
$LDor='ou';
$LDKgs='kgs';
$LDKgsor='kgs ou';
$LDlbs='lbs';
$LDcmsor='cms ou';
$LDinches='polegadas';
$LDtorr='torr';
$LDkPa='kPa';

$LDYoungMen='jovem';
$LDman='homem';
$LDYoungLady='jovem';
$LDlady='mulher';
$LDTheBMICalculations='Os cálculos de IMC abaixo se aplicam a adultos.';
$LDTheseBMICalculations='Estes cálculos de IMC são aproximados para sua faixa etária.';

$LDNotOverweight='Você não está com sobrepeso.';
$LDunderweight='abaixo do peso';
$LDwithinRange='dentro da faixa normal';
$LDoverweight='sobrepeso';
$LDsignificantlyoverweight='sobrepeso significativo';
$LDobese='obeso';
$LDpronetohealthrisks='propenso a riscos de saúde, ';
$LDbradycardia='bradicardia (pulso lento)';
$LDSinusTachycardia='taquicardia sinusal (pulso rápido)';
$LDTachycardia='taquicardia (pulso muito rápido)';
$LDhypotensive='hipotenso (pressão arterial baixa)';
$LDmildlyhypertensive='levemente hipertenso';
$LDmoderatelyhypertensive='moderadamente hipertenso';
$LDseverelyhypertensive='gravemente hipertenso';
$LDidiopathicHypertension='hipertensão idiopática';

$LDVitalCalcTxt[0]='Você está com sobrepeso.';
$LDVitalCalcTxt[1]='Você está com sobrepeso e sua cintura está acima do máximo recomendado.';
$LDVitalCalcTxt[2]='Você está obeso (grau I).';
$LDVitalCalcTxt[3]='Você está obeso (grau I) e sua cintura está acima do máximo recomendado.';
$LDVitalCalcTxt[4]='Você está obeso (grau II).';
$LDVitalCalcTxt[5]='Você está gravemente obeso (grau III).';
$LDVitalCalcTxt[6]='Seu peso é igual ao seu peso corporal ideal.';
$LDVitalCalcTxt[7]='Seu peso corporal ideal é';
$LDVitalCalcTxt[8]='Esta pressão de pulso está anormal.';
$LDVitalCalcTxt[9]='';
$LDVitalCalcTxt[10]='Esta pressão de pulso está normal.';
$LDVitalCalcTxt[11]='Seu pulso está perigosamente lento. Consulte um médico.';
$LDVitalCalcTxt[12]='taquicardia extrema. Consulte um médico.';
$LDVitalCalcTxt[13]='normal';
$LDVitalCalcTxt[14]='normal';
$LDVitalCalcTxt[15]=' e você está <font color="red">obeso</font>';
$LDVitalCalcTxt[16]=' e você está <font color="red">com sobrepeso</font>';
$LDVitalCalcTxt[17]=' e você está dentro da faixa normal.';
$LDVitalCalcTxt[18]='que está acima da faixa normal.';
$LDVitalCalcTxt[19]='que está abaixo da faixa normal.';
$LDVitalCalcTxt[20]='que está dentro da faixa normal.';
$LDVitalCalcTxt[21]='Isso pode ser hipertensão secundária. Consulte um médico.';
$LDVitalCalcTxt[22]='Sua pressão arterial está normal para sua idade.';
$LDVitalCalcTxt[23]='Resultados para um';
$LDVitalCalcTxt[24]='com idade de';
$LDVitalCalcTxt[25]='Para um';
$LDVitalCalcTxt[26]='da sua altura, a faixa de peso saudável está entre';
$LDVitalCalcTxt[27]='kgs. Acima de';
$LDVitalCalcTxt[28]='Em libras, essa faixa está entre';
$LDVitalCalcTxt[29]='libras é o limiar da obesidade.';
$LDVitalCalcTxt[30]='Índice de Massa Corporal (IMC)';
$LDVitalCalcTxt[31]='A uma altura de';
$LDVitalCalcTxt[32]='seu IMC é';
$LDVitalCalcTxt[33]='Necessidade diária de calorias';
$LDVitalCalcTxt[34]='Sua necessidade diária estimada de calorias está entre';
$LDVitalCalcTxt[35]='calorias por dia.';
$LDVitalCalcTxt[36]='Superfície corporal e gordura corporal';
$LDVitalCalcTxt[37]='Sua superfície corporal é';
$LDVitalCalcTxt[38]='Seu percentual estimado de gordura corporal é';
$LDVitalCalcTxt[39]='que é';
$LDVitalCalcTxt[40]='Sua pressão arterial é';
$LDVitalCalcTxt[41]='Você está';
$LDVitalCalcTxt[42]='. Para sua idade:';
$LDVitalCalcTxt[43]='Sua pressão de pulso é';
$LDVitalCalcTxt[44]='mm Hg.';
$LDVitalCalcTxt[45]='Sua frequência de pulso é';
$LDVitalCalcTxt[46]='batimentos por minuto, que é';
$LDVitalCalcTxt[47]='Sua frequência cardíaca máxima alvo é';
$LDVitalCalcTxt[48]='Sua frequência cardíaca ideal de treinamento é cerca de';
$LDVitalCalcTxt[49]='batimentos por minuto.';
$LDVitalCalcTxt[50]='Seu índice de taxa metabólica basal é';
$LDVitalCalcTxt[51]='1 torr = 1 mm Hg.';
$LDVitalCalcTxt[52]='Estes resultados são apenas estimativas e não substituem um exame médico.';
$LDVitalCalcTxt[53]='Em caso de dúvida, consulte seu médico.';
$LDVitalCalcTxt[54]='Recalcular';
$LDVitalCalcTxt[55]='Seu peso é';
$LDVitalCalcBPHeading='Pressão arterial';
