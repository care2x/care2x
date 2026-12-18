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
require($root_path.'include/care_api_classes/class_ecombill.php');
$eComBill = new eComBill;

define('NO_CHAIN',1);
define('LANG_FILE','billing.php');

$local_user='aufnahme_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');

$no='';
foreach($_POST as $cle=>$val) {
	if (substr($cle,0,7) == "nounits") {
		$no =$no."#".$val;
	}
}
$no = $no ?? '';
$no=explode("#",$no);

$patientno = $patientno ?? '';
$service = $service ?? '';
$breakfile='select_services.php'.URL_APPEND.'&patientno='.rawurlencode((string)$patientno).'&full_en='.rawurlencode((string)($full_en ?? '')).'&service='.rawurlencode((string)$service);
$returnfile='select_services.php'.URL_APPEND.'&patientno='.rawurlencode((string)$patientno).'&full_en='.rawurlencode((string)($full_en ?? '')).'&service='.rawurlencode((string)$service);

# Start Smarty templating here
 /**
 * LOAD Smarty
 */

 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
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
<script language="javascript">
<!--
	function confirmlabtest() {
		document.confirmlab.action="postconfirmlab.php";
		document.confirmlab.submit();
	}
//-->
</script>
<?php
$sTemp = ob_get_contents();
ob_end_clean();
$smarty->append('JavaScript',$sTemp);
if($service=='LT') { $smarty->assign('FormTitle', $LDConfirmLaboratoryTests); }
if($service=='HS') { $smarty->assign('FormTitle', $LDConfirmHospitalServices);}

$smarty->assign('sFormTag','<form name="confirmlab" id="selectlab" method="POST" action="" onSubmit="return confirmlabtest(this)">');
$smarty->assign('LDTestName',$LDTestName);
$smarty->assign('LDTestCode',$LDTestCode);
$smarty->assign('LDCostperunit',$LDCostperunit);
$smarty->assign('LDNumberofUnits',$LDNumberofUnits);

$smarty->assign('pbSubmit',''.createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save')).'');
$smarty->assign('pbCancel','<a href="'.care2x_h($breakfile).'" >'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel'),'',array('title'=>($LDCancel ?? ''))).'</a>');


/**
* show Template
*/

$qrystr=(string)getenv('QUERY_STRING');
$sListRows=''; $labcode=''; $noOfunits=''; $item=array();
$qrystr="&".$qrystr;
while(strlen($qrystr)!=1) {
	// to find out the no with the word 'itemcode' like for itemcode4 it is 4,
	// so that we can get the value for the combobox(noofunits)
	$selectunit=substr($qrystr,9,1);
	$qrystr = strstr($qrystr,'=');
	$itmcd = substr($qrystr,1,strpos($qrystr,"&"));
	$qrystr1=$qrystr;
	$qrystr=substr($qrystr,strpos($qrystr,"&"));

	$itmcd = substr($qrystr1,1,strlen($itmcd)-1);
	$resultlbqry = $eComBill->listServiceItemsByCode($itmcd);

	$item=array();
	if(is_object($resultlbqry)) $item=$resultlbqry->FetchRow() ?: array();

	$smarty->assign('itemName',$item['item_description'] ?? '');
	$smarty->assign('itemCode',$item['item_code'] ?? '');
	$smarty->assign('itemPrice',$item['item_unit_cost'] ?? '');
	$smarty->assign('quantity',care2x_h($no[$selectunit] ?? '')); // plain data; template quantity is raw (select_services fragment)

	$noOfunits=$noOfunits.($no[$selectunit] ?? '')."#";
	$labcode=$labcode."#".($item['item_code'] ?? '');

	ob_start();
	$smarty->display('ecombill/bill_items_line.tpl');
	$sListRows = $sListRows.ob_get_contents();
	ob_end_clean();
}

$smarty->assign('ItemLine',$sListRows);

$smarty->assign('sHiddenInputs','<input type="hidden" name="labcod" value="'.care2x_h($labcode).'">
							    <input type="hidden" name="noOfunits" value="'.care2x_h($noOfunits).'">
							    <input type="hidden" name="patientno" value="'.care2x_h($patientno).'">
							    <input type="hidden" name="lang" value="'.care2x_h($lang).'">
							    <input type="hidden" name="sid" value="'.care2x_h($sid).'">
							    <input type="hidden" name="full_en" value="'.care2x_h($full_en).'">');

$smarty->assign('sMainBlockIncludeFile','ecombill/bill_items.tpl');

$smarty->display('common/mainframe.tpl');
?>