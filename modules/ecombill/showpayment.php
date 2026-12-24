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
define('NO_CHAIN',1);
define('LANG_FILE','billing.php');
require_once($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'include/core/inc_date_format_functions.php');
require($root_path.'include/care_api_classes/class_ecombill.php');
require($root_path.'include/care_api_classes/class_encounter.php');
$eComBill = new eComBill;
$Encounter = new Encounter;

$patientno = $patientno ?? '';
$Encounter->loadEncounterData($patientno);

$receiptid = $receiptid ?? '';
$paymentresult = $eComBill->listCurrentPaymentsByRecipeNr($receiptid);
$payment = is_object($paymentresult) ? ($paymentresult->FetchRow() ?: array()) : array();

$breakfile='patient_payment_links.php'.URL_APPEND.'&patientno='.rawurlencode((string)$patientno).'&full_en='.rawurlencode((string)($full_en ?? ''));
$returnfile='patient_payment_links.php'.URL_APPEND.'&patientno='.rawurlencode((string)$patientno).'&full_en='.rawurlencode((string)($full_en ?? ''));

# Start Smarty templating here
 /**
 * LOAD Smarty
 */

 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('common');

# Toolbar title

 $smarty->assign('sToolbarTitle',$LDBilling . ' - ' . $LDPaymentReceipt);

 # href for the return button
 $smarty->assign('pbBack',$returnfile);

# href for the  button
 $smarty->assign('pbHelp',"javascript:gethelp('billing.php','payments')");

 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('title',$LDBilling . ' - ' . $LDPaymentReceipt);

 # Collect extra javascrit code

 ob_start();
?>
<SCRIPT language="JavaScript">
<!--
	function submitform() {
		document.confirmpayment.action = "postpayment.php";
		document.confirmpayment.submit();
	}
//-->
</SCRIPT>
<?php
$sTemp = ob_get_contents();
ob_end_clean();

$smarty->append('JavaScript',$sTemp);

$smarty->assign('FormTitle',$LDPatientNumber . ' - ' . care2x_h($full_en ?? ''));

$smarty->assign('sFormTag','<form name="confirmpayment" method="POST">');

$smarty->assign('LDGeneralInfo',$LDGeneralInfo);
$smarty->assign('LDPatientName',$LDPatientName);
$smarty->assign('LDPatientNameData',care2x_h($Encounter->encounter['title'] ?? '') . ' - ' . care2x_h($Encounter->encounter['name_first'] ?? '').' '.care2x_h($Encounter->encounter['name_last'] ?? ''));
$smarty->assign('LDReceiptNumber',$LDReceiptNumber);
$smarty->assign('LDReceiptNumberData',$receiptid);
$smarty->assign('LDPatientAddress',$LDPatientAddress);
$smarty->assign('LDPatientAddressData',care2x_h($Encounter->encounter['addr_str'] ?? '').' '.care2x_h($Encounter->encounter['addr_str_nr'] ?? '').'<br>'.care2x_h($Encounter->encounter['addr_zip'] ?? '').' '.care2x_h($Encounter->encounter['addr_citytown_nr'] ?? ''));
$smarty->assign('LDPaymentDate', $LDPaymentDate);
$smarty->assign('LDPaymentDateData', formatDate2Local(($payment['payment_date'] ?? ''),$date_format,1));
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
$smarty->assign('LDPaymentInformation', $LDPaymentInformation);
$smarty->assign('LDModeofPayment', $LDModeofPayment);
$smarty->assign('LDAmount', $LDAmount);
$smarty->assign('LDPaymentList', TRUE);

if(($payment['payment_cash_amount'] ?? '')!=0)  {
	$smarty->assign('LDModeofPaymentData', $LDCash);
	$smarty->assign('LDAmountData', ($payment['payment_cash_amount'] ?? ''));
} else if(($payment['payment_creditcard_amount'] ?? '') !=0) {
	$smarty->assign('LDModeofPaymentData', $LDCreditCard);
	$card_label = trim(($payment['payment_card_brand'] ?? '') . ' ' . (!empty($payment['payment_card_last4']) ? '•••• ' . $payment['payment_card_last4'] : ''));
	$smarty->assign('LDAmountData', ($card_label !== '' ? care2x_h($card_label) . '<br>' : '') . care2x_h($payment['payment_creditcard_amount'] ?? ''));
} else if(($payment['payment_cheque_amount'] ?? '') !=0) {
	$smarty->assign('LDModeofPaymentData', $LDCheck . ' / ' . $LDCheckNumber);
	$smarty->assign('LDAmountData', care2x_h($payment['payment_cheque_no'] ?? '') . '<br>' . care2x_h($payment['payment_cheque_amount'] ?? ''));
}



$smarty->assign('pbCancel','<a href="'.care2x_h($breakfile).'" >'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),'').'</a>');

/**
* show Template
*/
$patientno = $patientno ?? '';
$smarty->assign('sHiddenInputs','<input type="hidden" name="patientno" value="'.care2x_h($patientno).'">
								<input type="hidden" name="hidden" value="C6#C7#C8#">
								<input type="hidden" name="lang" value="'.care2x_h($lang).'">
								<input type="hidden" name="sid" value="'.care2x_h($sid).'">
								<input type="hidden" name="full_en" value="'.care2x_h($full_en).'">');

$smarty->assign('sMainBlockIncludeFile','ecombill/bill_payment_header.tpl');

$smarty->display('common/mainframe.tpl');
?>