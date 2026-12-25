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
care2x_require_area($root_path, 'admit'); // Stage 3 guard
care2x_require_post_for_modes('save',array('save')); // Stage 5: POST-only write handler (CSRF token enforced centrally)
error_reporting($ErrorLevel);
require_once($root_path.'include/care_api_classes/class_core.php');
require($root_path.'include/care_api_classes/class_ecombill.php');
$eComBill = new eComBill;
$core= new Core;

$currentamt = $currentamt ?? '';
if($currentamt=="")
$currentamt=0;

$presdate=date("Y-m-d");
$presdatetime=date("Y-m-d H:i:s");

$ergebnis = $eComBill->listPayments();
if(is_object($ergebnis)) $cntergebnis=$ergebnis->RecordCount();

$actMil=2000;
$ybr=date('Y')-$actMil;



//check for empty set
$cntergebnis = $cntergebnis ?? '';
if($cntergebnis !=0) {
	$result=is_object($ergebnis) ? $ergebnis->FetchRow() : false;
	$receipt_no=($result['payment_receipt_no'] ?? '');

	// add one to receipt number for new bill
	$receipt_no=(int)$receipt_no+1;
} else {
	//generate new bill number
	$ybr="6".$ybr."000000";
	$receipt_no=(int)$ybr;

}


if($receipt_no==10000000000) $receipt_no="6".$ybr."000000";
// limit to 10 digit, reset variables

$patientno = $patientno ?? '';
$chkfinalresult = $eComBill->checkFinalBillExist($patientno);
if(!is_object($chkfinalresult)) {
	$amtdue = $amtdue ?? '';
	$discount = $discount ?? '';
	$final_bill_no = $final_bill_no ?? '';
	$paidamt = $paidamt ?? '';
	$totalbill = $totalbill ?? '';
	$eComBill->createFinalBill($patientno, $final_bill_no, $presdate, $totalbill,$discount, $paidamt,$amtdue,$currentamt);
}

$eComBill->createPaymentItem($patientno,$receipt_no,$presdatetime,$currentamt,'0','0',null,'0',$currentamt);

$service = $service ?? '';
$patmenu="patientbill.php".URL_REDIRECT_APPEND."&patnum=".rawurlencode((string)$patientno)."&full_en=".rawurlencode((string)($full_en ?? ''))."&service=".rawurlencode((string)$service);

header('Location:'.care2x_safe_redirect($patmenu,'billingmenu.php'.URL_REDIRECT_APPEND));
exit;
?>