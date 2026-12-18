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
$local_user='aufnahme_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'include/core/inc_date_format_functions.php');
require($root_path.'include/care_api_classes/class_ecombill.php');
require($root_path.'include/care_api_classes/class_encounter.php');
$eComBill = new eComBill;
$Encounter = new Encounter;

$patientno = $patientno ?? '';
$Encounter->loadEncounterData($patientno);

$breakfile='patientbill.php'.URL_APPEND.'&patientno='.rawurlencode((string)$patientno).'&full_en='.rawurlencode((string)($full_en ?? ''));
$returnfile='patientbill.php'.URL_APPEND.'&patientno='.rawurlencode((string)$patientno).'&full_en='.rawurlencode((string)($full_en ?? ''));

$presdate=date("Y-m-d");

//-----------------------------------------------------------
$chkpendbillres = $eComBill->listBillsByEncounter($patientno);
if(is_object($chkpendbillres))
	$chkcnt=$chkpendbillres->RecordCount();

$chkcnt = $chkcnt ?? '';
if($chkcnt>0)    {
	html_rtl($lang);
	echo "<table border=0 width=101% bgcolor=#99ccff>";
	echo "<tr>";
	echo "<td width=101%><font color=#330066 size=+3 face=Arial><strong>" . $LDBilling . "</strong></font></td>";
	echo "</tr>";
	echo "</table>";
	echo "<center><h4>". $LDBillPending . "</center></h4>";
	echo "<center><h4>".$LDSavePartial."</center></h4>";
	echo "<form>";
	echo '<center>'.createCssPlainButton(care2xLangLabel($root_path,$lang,'actions','LDBack','Back'),array('name'=>'back','value'=>'Back','onclick'=>'javascript:history.back(1)')).'</center>';
	echo "</form>";
	echo "</HTML>";
	exit;
}

    //-----------------------------------------------------------

//$sql="SELECT final_bill_no FROM care_billing_final ORDER BY final_bill_no DESC LIMIT 1";
$ergebnis = $eComBill->listFinalBills();
//if($ergebnis=$db->Execute($sql))
if(is_object($ergebnis))
	$cntergebnis=$ergebnis->RecordCount();

$actMil=2000;
$ybf=date('Y')-$actMil;

//check for empty set

$cntergebnis = $cntergebnis ?? '';
if($cntergebnis){
	$result=$ergebnis->FetchRow();
	$final_bill_no=$result['final_bill_no'];

	// add one to receipt number for new bill
	$final_bill_no+=1;
}else{
	//generate new final bill number

	$ybf="7".$ybf."000000";
	$final_bill_no=(int)$ybf;
}


if($final_bill_no==10000000000) $final_bill_no="7".$ybf."000000";
// limit to 10 digit, reset variables


/*$finalqry="SELECT SUM(bill_amount) AS total_amount, SUM(bill_outstanding) AS total_outstanding FROM care_billing_bill WHERE bill_encounter_nr=$patientno";
$resultfinalqry=$db->Execute($finalqry);*/
$resultfinalqry = $eComBill->billAmountByEncounter($patientno);
if(is_object($resultfinalqry)){
	$buffer=$resultfinalqry->FetchRow();
	$totalbill=$buffer['total_amount'];
}else{
	$totalbill=0;
}

/*$totalpaymentamtqry="SELECT SUM(payment_amount_total) AS total_payment_amount FROM care_billing_payment WHERE payment_encounter_nr=$patientno";
$totalpaymentresult=$db->Execute($totalpaymentamtqry);*/
$totalpaymentresult = $eComBill->billAmountPaymentbyEncounter($patientno);
if(is_object($totalpaymentresult)){
	$buffer=$totalpaymentresult->FetchRow();
	$totpayment=$buffer['total_payment_amount'];
}else{
	$totpayment=0;
}

# Start Smarty templating here
 /**
 * LOAD Smarty
 */

 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('common');

# Toolbar title

 $smarty->assign('sToolbarTitle',$LDBilling . ' - ' . $LDFinalBill);

 # href for the return button
 $smarty->assign('pbBack',$returnfile);

# href for the  button
 $smarty->assign('pbHelp',"javascript:gethelp('billing.php','final-bill')");

 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('title',$LDBilling . ' - ' . $LDFinalBill);

 # Collect extra javascrit code

 ob_start();
?>
<SCRIPT language="JavaScript">
<!--
	function submitform() {
		document.frmfinal.action = "confirmfinalbill.php";
		document.frmfinal.submit();
	}
//-->
</SCRIPT>
<?php
$sTemp = ob_get_contents();
ob_end_clean();

$smarty->append('JavaScript',$sTemp);

$smarty->assign('FormTitle',$LDFinalBill . ' - ' . care2x_h($full_en ?? ''));

$smarty->assign('sFormTag','<form name="frmfinal" method="POST">');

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

$smarty->assign('LDFinalBillShow', TRUE);

$smarty->assign('LDTotal', $LDTotal);
$smarty->assign('totalbill', $totalbill);
$smarty->assign('LDDiscountonTotalAmount', $LDDiscountonTotalAmount);
$smarty->assign('LDAmountAfterDiscount', $LDAmountAfterDiscount);
$smarty->assign('totpayment', $totpayment);

$smarty->assign('pbSubmit',createCssPlainButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save'),array('onclick'=>'submitform()')));
$smarty->assign('pbCancel','<a href="'.care2x_h($breakfile).'" >'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),'').'</a>');

$outstding = $outstding ?? '';
$smarty->assign('sHiddenInputs','<input type="hidden" name="totalbill" value="'.care2x_h($totalbill).'">
								<input type="hidden" name="outstding" value="'.care2x_h($outstding).'">
								<input type="hidden" name="paidamt" value="'.care2x_h($totpayment).'">
								<input type="hidden" name="patientno" value="'.care2x_h($patientno).'">
								<input type="hidden" name="final_bill_no" value="'.care2x_h($final_bill_no).'">
								<input type="hidden" name="lang" value="'.care2x_h($lang).'">
								<input type="hidden" name="sid" value="'.care2x_h($sid).'">
								<input type="hidden" name="full_en" value="'.care2x_h($full_en).'">');

/**
* show Template
*/
$smarty->assign('sMainBlockIncludeFile','ecombill/bill_payment_header.tpl');

$smarty->display('common/mainframe.tpl');
?>