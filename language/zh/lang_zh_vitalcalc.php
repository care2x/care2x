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

$LDPersonalPhysicalEval='个人身体评估';
$LDVitalCalcTitle='生命体征统计计算器';
$LDVitalCalcJSWarn='注意：必须启用 JavaScript';
$LDVitalCalcAge='您的年龄（岁）是';
$LDVitalCalcSex='您是？';
$LDMale='男';
$LDFemale='女';
$LDVitalCalcWeightKg='您的体重（公斤）是';
$LDVitalCalcWeightLbs='您的体重（磅）是';
$LDVitalCalcWaistCm='您的腰围（厘米）是';
$LDVitalCalcWaistInch='您的腰围（英寸）是';
$LDVitalCalcHeightCm='您的身高（厘米）是';
$LDVitalCalcHeightFtIn='您的身高（英尺和英寸）是';
$LDPulseRate='脉搏率';
$LDbeatsperminute='次/分钟';
$LDVitalCalcBP='您的血压（mm Hg）是';
$LDsystolic='收缩压';
$LDdiastolic='舒张压';
$LDCalculate='计算';
$LDClearForm='清除表格';
$LDVitalCalcNote='仅填写一个体重（公斤或磅）和一个身高（厘米或英尺）。程序将自动计算另一个。';
$LDVitalCalcDoubt='如有疑问，请向护士或医护人员求助';
$LDEnterNumber='请输入数字';

$LDResultsInterpretations='结果和解释';
$LDWeight='体重';
$LDBasalMetabolicRate='基础代谢率';
$LDyears='岁';
$LDand='和';
$LDor='或';
$LDKgs='公斤';
$LDKgsor='公斤或';
$LDlbs='磅';
$LDcmsor='厘米或';
$LDinches='英寸';
$LDtorr='托（torr）';
$LDkPa='kPa';

$LDYoungMen='年轻男性';
$LDman='男性';
$LDYoungLady='年轻女性';
$LDlady='女性';
$LDTheBMICalculations='以下 BMI 计算适用于成人。';
$LDTheseBMICalculations='这些 BMI 计算对于您的年龄组是近似的。';

$LDNotOverweight='您没有超重。';
$LDunderweight='体重过轻';
$LDwithinRange='在正常范围内';
$LDoverweight='超重';
$LDsignificantlyoverweight='明显超重';
$LDobese='肥胖';
$LDpronetohealthrisks='易患健康风险，';
$LDbradycardia='心动过缓（脉搏慢）';
$LDSinusTachycardia='窦性心动过速（脉搏快）';
$LDTachycardia='心动过速（脉搏非常快）';
$LDhypotensive='低血压（血压低）';
$LDmildlyhypertensive='轻度高血压';
$LDmoderatelyhypertensive='中度高血压';
$LDseverelyhypertensive='重度高血压';
$LDidiopathicHypertension='特发性高血压';

$LDVitalCalcTxt[0]='您超重。';
$LDVitalCalcTxt[1]='您超重，且腰围超过推荐最大值。';
$LDVitalCalcTxt[2]='您肥胖（I 级）。';
$LDVitalCalcTxt[3]='您肥胖（I 级），且腰围超过推荐最大值。';
$LDVitalCalcTxt[4]='您肥胖（II 级）。';
$LDVitalCalcTxt[5]='您严重肥胖（III 级）。';
$LDVitalCalcTxt[6]='您的体重等于理想体重。';
$LDVitalCalcTxt[7]='您的理想体重是';
$LDVitalCalcTxt[8]='此脉压异常。';
$LDVitalCalcTxt[9]='';
$LDVitalCalcTxt[10]='此脉压正常。';
$LDVitalCalcTxt[11]='您的脉搏危险地缓慢。请咨询医生。';
$LDVitalCalcTxt[12]='极度心动过速。请咨询医生。';
$LDVitalCalcTxt[13]='正常';
$LDVitalCalcTxt[14]='正常';
$LDVitalCalcTxt[15]='，您<font color="red">肥胖</font>';
$LDVitalCalcTxt[16]='，您<font color="red">超重</font>';
$LDVitalCalcTxt[17]='，您在正常范围内。';
$LDVitalCalcTxt[18]='高于正常范围。';
$LDVitalCalcTxt[19]='低于正常范围。';
$LDVitalCalcTxt[20]='在正常范围内。';
$LDVitalCalcTxt[21]='这可能是继发性高血压。请咨询医生。';
$LDVitalCalcTxt[22]='您的血压对于您的年龄是正常的。';
$LDVitalCalcTxt[23]='结果，对象：';
$LDVitalCalcTxt[24]='年龄';
$LDVitalCalcTxt[25]='对于';
$LDVitalCalcTxt[26]='身高的您，健康体重范围在';
$LDVitalCalcTxt[27]='公斤之间。高于';
$LDVitalCalcTxt[28]='以磅计，该范围在';
$LDVitalCalcTxt[29]='磅是肥胖阈值。';
$LDVitalCalcTxt[30]='体重指数（BMI）';
$LDVitalCalcTxt[31]='身高为';
$LDVitalCalcTxt[32]='时，您的 BMI 是';
$LDVitalCalcTxt[33]='每日热量需求';
$LDVitalCalcTxt[34]='您估计的每日热量需求在';
$LDVitalCalcTxt[35]='卡路里/天之间。';
$LDVitalCalcTxt[36]='体表面积和体脂';
$LDVitalCalcTxt[37]='您的体表面积是';
$LDVitalCalcTxt[38]='您估计的体脂百分比是';
$LDVitalCalcTxt[39]='即';
$LDVitalCalcTxt[40]='您的血压是';
$LDVitalCalcTxt[41]='您是';
$LDVitalCalcTxt[42]='。对于您的年龄：';
$LDVitalCalcTxt[43]='您的脉压是';
$LDVitalCalcTxt[44]='mm Hg。';
$LDVitalCalcTxt[45]='您的脉搏率是';
$LDVitalCalcTxt[46]='次/分钟，即';
$LDVitalCalcTxt[47]='您的最大目标心率是';
$LDVitalCalcTxt[48]='您的最佳训练心率约为';
$LDVitalCalcTxt[49]='次/分钟。';
$LDVitalCalcTxt[50]='您的基础代谢率指数是';
$LDVitalCalcTxt[51]='1 torr = 1 mm Hg。';
$LDVitalCalcTxt[52]='这些结果仅为估计，不能替代医学检查。';
$LDVitalCalcTxt[53]='如有疑问，请咨询您的医生。';
$LDVitalCalcTxt[54]='重新计算';
$LDVitalCalcTxt[55]='您的体重是';
$LDVitalCalcBPHeading='血压';
