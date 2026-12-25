<?php
/**
 * eComBill 1.0.04 for Care2002 beta 1.0.04
 * (2003-04-30)
 * adapted from eComBill beta 0.2
 * developed by ecomscience.com http://www.ecomscience.com
 * GPL License
 */
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
define('LANG_FILE','billing.php');
define('NO_CHAIN',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'include/core/inc_date_format_functions.php');
require($root_path.'include/care_api_classes/class_ecombill.php');
require($root_path.'include/care_api_classes/class_encounter.php');
$eComBill = new eComBill;
$Encounter = new Encounter;

$patientno = $patientno ?? '';
$Encounter->loadEncounterData($patientno);

$discount = $discount ?? 0;
$totalbill = $totalbill ?? 0;
$amtwithdisc=$totalbill-($discount*$totalbill/100);
$paidamt = $paidamt ?? 0;
$amtdue=$amtwithdisc-$paidamt;

if($discount=="") $discount=0;
$presdate=date("Y-m-d");

$breakfile='final_bill.php'.URL_APPEND.'&patientno='.rawurlencode((string)$patientno).'&full_en='.rawurlencode((string)($full_en ?? ''));
$returnfile='final_bill.php'.URL_APPEND.'&patientno='.rawurlencode((string)$patientno).'&full_en='.rawurlencode((string)($full_en ?? ''));

# Start Smarty templating here
 /**
 * LOAD Smarty
 */

 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
$final_bill_no = $final_bill_no ?? '';
 $smarty = new smarty_care('common');

# Toolbar title

 $smarty->assign('sToolbarTitle',$LDBilling . ' - ' . $LDFinalBillPreview);

 # href for the return button
 $smarty->assign('pbBack',$returnfile);

# href for the  button
 $smarty->assign('pbHelp',"javascript:gethelp('billing.php','final-bill')");

 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('title',$LDBilling . ' - ' . $LDFinalBillPreview);

 # Collect extra javascrit code

 ob_start();
?>
<SCRIPT language="JavaScript">
<!--
	function submitform() {
		document.confirmfrmfinal.action = "postfinalbill.php";
		document.confirmfrmfinal.submit();
	}
//-->
</SCRIPT>
<?php
$sTemp = ob_get_contents();
ob_end_clean();

$smarty->append('JavaScript',$sTemp);

$smarty->assign('FormTitle',$LDFinalBillPreview . ' - ' . care2x_h($full_en ?? ''));

$smarty->assign('sFormTag','<form name="confirmfrmfinal" method="POST" action="postfinalbill.php">');

$smarty->assign('LDGeneralInfo',$LDGeneralInfo);
$smarty->assign('LDPatientName',$LDPatientName);
$smarty->assign('LDPatientNameData',care2x_h($Encounter->encounter['title'] ?? '') . ' - ' . care2x_h($Encounter->encounter['name_first'] ?? '').' '.care2x_h($Encounter->encounter['name_last'] ?? ''));
$smarty->assign('LDReceiptNumber',$LDBillNo);

$smarty->assign('LDReceiptNumberData',$final_bill_no);
$smarty->assign('LDPatientAddress',$LDPatientAddress);
$smarty->assign('LDPatientAddressData',care2x_h($Encounter->encounter['addr_str'] ?? '').' '.care2x_h($Encounter->encounter['addr_str_nr'] ?? '').'<br>'.care2x_h($Encounter->encounter['addr_zip'] ?? '').' '.care2x_h($Encounter->encounter['addr_citytown_nr'] ?? ''));
$smarty->assign('LDPaymentDate', $LDBillDate);
$smarty->assign('LDPaymentDateData', formatDate2Local($presdate,$date_format));
$smarty->assign('LDPatientType', $LDPatientType );
$smarty->assign('LDPatientTypeData', ($Encounter->encounter['encounter_class_nr'] ?? '') );
$smarty->assign('LDDateofBirth', $LDDateofBirth );
$smarty->assign('LDDateofBirthData', formatDate2Local(($Encounter->encounter['date_birth'] ?? ''),$date_format) );
$smarty->assign('LDSex', $LDSex );
$smarty->assign('LDSexData', ($Encounter->encounter['sex'] ?? '') );
$smarty->assign('LDPatientNumber', $LDPatientNumber);
$smarty->assign('LDPatientNumberData', $full_en);
$smarty->assign('LDDateofAdmission', $LDDateofAdmission);
$smarty->assign('LDDateofAdmissionData', formatDate2Local(($Encounter->encounter['encounter_date'] ?? ''),$date_format));
$smarty->assign('LDPaymentInformation', $LDBillInfo);

$smarty->assign('LDConfirmBill', TRUE);

$smarty->assign('LDTotal', $LDTotal);
$totalbill = $totalbill ?? '';
$smarty->assign('totalbill', $totalbill);
$smarty->assign('LDDiscountonTotalAmount', $LDDiscountonTotalAmount);
$smarty->assign('discount', $discount);
$smarty->assign('LDAmountAfterDiscount', $LDAmountAfterDiscount);
$smarty->assign('totpayment', $amtwithdisc);
$smarty->assign('LDAmountPreviouslyReceived', $LDAmountPreviouslyReceived);
$paidamt = $paidamt ?? 0;
$smarty->assign('paidamt', $paidamt);
$smarty->assign('LDAmountDue', $LDAmountDue);
$smarty->assign('amtdue', $amtdue);
$smarty->assign('LDCurrentPaidAmount', $LDCurrentPaidAmount);

$smarty->assign('pbSubmit',createCssPlainButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save'),array('onclick'=>'submitform()')));
$smarty->assign('pbCancel','<a href="'.care2x_h($breakfile).'" >'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),'').'</a>');

$patientno = $patientno ?? '';
$smarty->assign('sHiddenInputs','<input type="hidden" name="patientno" value="'.care2x_h($patientno).'">
							      <input type="hidden" name="totalbill" value="'.care2x_h($totalbill).'">
							      <input type="hidden" name="discount" value="'.care2x_h($discount).'">
							      <input type="hidden" name="paidamt" value="'.care2x_h($paidamt).'">
							      <input type="hidden" name="amtdue" value="'.care2x_h($amtdue).'">
							      <input type="hidden" name="final_bill_no" value="'.care2x_h($final_bill_no).'">
							      <input type="hidden" name="lang" value="'.care2x_h($lang).'">
							      <input type="hidden" name="sid" value="'.care2x_h($sid).'">');

/**
* show Template
*/
$smarty->assign('sMainBlockIncludeFile','ecombill/bill_payment_header.tpl');

$smarty->display('common/mainframe.tpl');
?>