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
//$db->debug=true;
$local_user='aufnahme_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'include/core/inc_date_format_functions.php');
require($root_path.'include/care_api_classes/class_ecombill.php');
$eComBill = new eComBill;

$patientno = $patientno ?? '';
$breakfile='patientbill.php'.URL_APPEND.'&patientno='.rawurlencode((string)$patientno).'&full_en='.rawurlencode((string)($full_en ?? ''));
$returnfile='patientbill.php'.URL_APPEND.'&patientno='.rawurlencode((string)$patientno).'&full_en='.rawurlencode((string)($full_en ?? ''));

# Start Smarty templating here
 /**
 * LOAD Smarty
 */

 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('common');

# Toolbar title

 $smarty->assign('sToolbarTitle',$LDBilling . ' - ' . $BillList);

 # href for the return button
 $smarty->assign('pbBack',$returnfile);

# href for the  button
 $smarty->assign('pbHelp',"javascript:gethelp('billing.php','bills')");

 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('title',$LDBilling . ' - ' . $BillList);

 # Collect extra javascrit code

 ob_start();
?>
<Script language=Javascript>
function showbill(billid) {
	document.billlinks.action="patient_due_first.php?billid="+billid;
	document.billlinks.submit();
}
function showfinalbill() {
	document.billlinks.action="showfinalbill.php";
	document.billlinks.submit();
}
</script>
<?php
$sTemp = ob_get_contents();
ob_end_clean();

$smarty->append('JavaScript',$sTemp);

$smarty->assign('FormTitle',$LDPatientNumber . ' - ' . care2x_h($full_en ?? ''));

$smarty->assign('LDReceiptNumber',$LDBillNo);
$smarty->assign('LDReceiptDateTime',$LDBillDate);

$smarty->assign('pbCancel','<a href="'.care2x_h($breakfile).'" >'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),'').'</a>');

/**
* show Template
*/
$sListRows='';
$billqueryresult = $eComBill->listCurrentBills($patientno);
if(is_object($billqueryresult)) {
	while ($result=$billqueryresult->FetchRow()) {
	    $smarty->assign('itemNr',"<a href=\"javascript:showbill('".care2x_h(rawurlencode((string)$result['bill_bill_no']))."')\">".care2x_h($result['bill_bill_no'])."</a>" );
	    $smarty->assign('date', formatDate2Local($result['bill_date_time'],$date_format));

	    ob_start();
		$smarty->display('ecombill/bill_payment_line.tpl');
		$sListRows = $sListRows.ob_get_contents();
		ob_end_clean();
	}
}

//$chkfinalresult = $eComBill->checkFinalBillExist($patientno);
$chkfinalresult = $eComBill->listBillsByEncounter($patientno);
$finaldate = '';
$finalno = '';
if(is_object($chkfinalresult)) {

	$chkexists = $chkfinalresult->RecordCount();
	if($chkexists == 0) {
		$result=$chkfinalresult->FetchRow();
		$finaldate=$result['final_date'];
		$finalno=$result['final_bill_no'];

		$smarty->assign('itemNr', '<a href=javascript:showfinalbill()>'. $LDFinalBill .'</a>');
		$smarty->assign('date', formatDate2Local($result['final_date'],$date_format));

	} else {
		$smarty->assign('itemNr', '<a href=javascript:showbill(\'currentbill\')>'.$LDCurrentBill.'</a>');
		$smarty->assign('date', formatDate2Local(date("Y-m-d"),$date_format));
	}

	ob_start();
	$smarty->display('ecombill/bill_payment_line.tpl');
	$sListRows = $sListRows.ob_get_contents();
	ob_end_clean();
}

$smarty->assign('ItemLine',$sListRows);

$smarty->assign('sFormTag','<form name="billlinks" method="POST">');
$patientno = $patientno ?? '';
$smarty->assign('sHiddenInputs','<input type="hidden" name="patientno" value="'.care2x_h($patientno).'">
								<input type="hidden" name="finalbilldate" value="'.care2x_h($finaldate).'">
								<input type="hidden" name="finalbillno" value="'.care2x_h($finalno).'">
								<input type="hidden" name="full_en" value="'.care2x_h($full_en).'">
								<input type="hidden" name="lang" value="'.care2x_h($lang).'">
								<input type="hidden" name="sid" value="'.care2x_h($sid).'">');

$smarty->assign('sMainBlockIncludeFile','ecombill/bill_payment.tpl');

$smarty->display('common/mainframe.tpl');
?>