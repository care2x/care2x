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

$local_user='aufnahme_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'include/core/inc_date_format_functions.php');
require($root_path.'include/care_api_classes/class_ecombill.php');
$eComBill = new eComBill;

$patientno = $patientno ?? '';
$breakfile='patientbill.php'.URL_APPEND.'&patientno='.rawurlencode((string)$patientno).'&full_en='.rawurlencode((string)($full_en ?? ''));
$returnfile='patientbill.php'.URL_APPEND.'&patientno='.rawurlencode((string)$patientno).'&full_en='.rawurlencode((string)($full_en ?? ''));

# Check if final bill is available, if yes hide new  payment menu item
$chkfinalresult = $eComBill->checkFinalBillExist($full_en);
if(is_object($chkfinalresult)) $chkexists=$chkfinalresult->RecordCount();

# Start Smarty templating here
 /**
 * LOAD Smarty
 */

 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('common');

# Toolbar title

 $smarty->assign('sToolbarTitle',$LDBilling . ' - ' . $LDPayments);

 # href for the return button
 $smarty->assign('pbBack',$returnfile);

# href for the  button
 $smarty->assign('pbHelp',"javascript:gethelp('billing.php','payments')");

 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('title',$LDBilling . ' - ' . $LDPayments);

 # Collect extra javascrit code

 ob_start();
?>

<Script language=Javascript>
function show() {
	document.receiptlinks.action="patient_payment.php";
	document.receiptlinks.submit();
}

function showreceipt(receiptid) {
	document.receiptlinks.action="showpayment.php?receiptid="+receiptid;
	document.receiptlinks.submit();
}

</script>
<?php
$sTemp = ob_get_contents();
ob_end_clean();

$smarty->append('JavaScript',$sTemp);

$smarty->assign('FormTitle',$LDPatientNumber . ' - ' . care2x_h($full_en ?? ''));

$smarty->assign('LDReceiptNumber',$LDReceiptNumber);
$smarty->assign('LDReceiptDateTime',$LDReceiptDateTime);

$smarty->assign('pbCancel','<a href="'.care2x_h($breakfile).'" >'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),'').'</a>');

/**
* show Template
*/
$sListRows='';
if($resultreceiptquery=$eComBill->listCurrentPayments($full_en)){
    if($resultreceiptquery->RecordCount()){
    	while ($payment=$resultreceiptquery->FetchRow()){
    		$smarty->assign('itemNr',"<a href=\"javascript:showreceipt('".care2x_h(rawurlencode((string)$payment['payment_receipt_no']))."')\">".care2x_h($payment['payment_receipt_no'])."</a>" );
    		$smarty->assign('date', formatDate2Local($payment['payment_date'],$date_format));

		    ob_start();
			$smarty->display('ecombill/bill_payment_line.tpl');
			$sListRows = $sListRows.ob_get_contents();
			ob_end_clean();

    	}
	}
}

$chkexists = $chkexists ?? '';
if(!$chkexists) {
	$smarty->assign('itemNr', '<a href="javascript:show()">'. $LDMakeaNewPayment .'</a>');
	$smarty->assign('date', '');

	ob_start();
	$smarty->display('ecombill/bill_payment_line.tpl');
	$sListRows = $sListRows.ob_get_contents();
	ob_end_clean();
}

$smarty->assign('ItemLine',$sListRows);

$smarty->assign('sFormTag','<form name="receiptlinks" method="POST" action="patient_payment.php">');
$patientno = $patientno ?? '';
$smarty->assign('sHiddenInputs','<input type="hidden" name="patientno" value="'.care2x_h($patientno).'">
				<input type="hidden" name="lang" value="'.care2x_h($lang).'">
				<input type="hidden" name="sid" value="'.care2x_h($sid).'">
				<input type="hidden" name="full_en" value="'.care2x_h($full_en).'">');

$smarty->assign('sMainBlockIncludeFile','ecombill/bill_payment.tpl');

$smarty->display('common/mainframe.tpl');
?>