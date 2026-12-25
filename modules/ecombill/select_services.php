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
require($root_path.'include/care_api_classes/class_ecombill.php');
$eComBill = new eComBill;
$service = $service ?? '';
$resultqryLT = $eComBill->listServiceItemsByType($service);

if(is_object($resultqryLT)) $cntLT=$resultqryLT->RecordCount();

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
$patientno = $patientno ?? '';
$service = $service ?? '';
 $smarty = new smarty_care('common');

# Toolbar title

 $smarty->assign('sToolbarTitle',$LDBilling . ' - ' . $LDPatientNumber . ' : ' . care2x_h($full_en ?? ''));

 # href for the return button
 $smarty->assign('pbBack',$returnfile);

# href for the  button
 $smarty->assign('pbHelp',"javascript:gethelp('billing.php','select-service')");

 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('title',$LDBilling);

 # Collect extra javascrit code

 ob_start();
?>
<SCRIPT language="JavaScript">
<!--
function submitform() {
	var sel = new Array(document.selectlab.elements.length);
	var temp;
	var tempstr;
	var counter;
	str = document.selectlab.hidden.value;
	querystr = "confirmLabtests.php?";

	counter = 1;
	for (i=0;i<document.selectlab.elements.length;i++) {
		temp = str.indexOf("#");
		if(document.selectlab.elements[i].type=="checkbox") {
			tempstr = str.substring(0,temp);
			str=str.substring(temp+1,str.length);
			if(document.selectlab.elements[i].checked == true) 	querystr=querystr+"itemcode"+counter+"="+tempstr+"&";
			counter = counter + 1;
		}
	}
	document.selectlab.action = querystr;
	document.selectlab.submit();
}
//-->
</SCRIPT>
<?php
$sTemp = ob_get_contents();
ob_end_clean();

$smarty->append('JavaScript',$sTemp);
if($service=='LT') { $Title  = $LDPleaseSelectLaboratoryTestsforthePatient;}
if($service=='HS') { $Title  = $LDPleaseSelectHospitalServicesforthePatient;}
$Title = $Title ?? '';
$smarty->assign('FormTitle', $Title);

$smarty->assign('sFormTag','<form name="selectlab" id="selectlab" method="POST" action="" onSubmit="return submitform(this)">');
$smarty->assign('LDTestName',$LDTestName);
$smarty->assign('LDTestCode',$LDTestCode);
$smarty->assign('LDCostperunit',$LDCostperunit);
$smarty->assign('LDNumberofUnits',$LDNumberofUnits);

$smarty->assign('pbSubmit',''.createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save')).'');
$smarty->assign('pbCancel','<a href="'.care2x_h($breakfile).'" >'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),'').'</a>');


/**
* show Template
*/
$cntLT = $cntLT ?? '';
$sListRows=''; $itemcode1='';
if($cntLT){
	for($cnt=0;$cnt<$cntLT;$cnt++) {
		$item=$resultqryLT->FetchRow() ?: array();
		$itemcode="";
		$smarty->assign('itemName','selectitem' .$cnt);
		$smarty->assign('itemID','nounits' .$cnt);
		$smarty->assign('itemName',($item['item_description'] ?? ''));
		$smarty->assign('itemCode',($item['item_code'] ?? ''));
		$smarty->assign('itemPrice',($item['item_unit_cost'] ?? ''));
		$smarty->assign('quantity','<select size="1" name="nounits' .$cnt .'" id="nounits' .$cnt .'"><option selected>1</option><option>2</option><option>3</option><option>4</option><option>5</option></select>');

		$itemcode=($item['item_code'] ?? '');
		$itemcode1=$itemcode1.$itemcode;
		$itemcode1=$itemcode1."#";

		ob_start();
		$smarty->display('ecombill/bill_items_line.tpl');
		$sListRows = $sListRows.ob_get_contents();
		ob_end_clean();
	}
}
$itemcode1 = $itemcode1 ?? '';
$itemcode=$itemcode1;
$sListRows = $sListRows ?? '';
$smarty->assign('ItemLine',$sListRows);
$itemcd1 = $itemcd1 ?? '';
$itemcd=$itemcd1;

$smarty->assign('sHiddenInputs','<input type="hidden" name="hidden" value="'.care2x_h($itemcode).'">
								<input type="hidden" name="patientno" value="'.care2x_h($patientno).'">
								<input type="hidden" name="service" value="'.care2x_h($service).'">
								<input type="hidden" name="lang" value="'.care2x_h($lang).'">
								<input type="hidden" name="sid" value="'.care2x_h($sid).'">
								<input type="hidden" name="full_en" value="'.care2x_h($full_en).'">');

$smarty->assign('sMainBlockIncludeFile','ecombill/bill_items.tpl');

$smarty->display('common/mainframe.tpl');
?>