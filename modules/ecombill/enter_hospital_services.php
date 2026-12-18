<?php
/**
* eComBill 1.0.04 for Care2002 beta 1.0.04
* (2003-04-30)
* adapted from eComBill beta 0.2
* developed by ecomscience.com http://www.ecomscience.com
* GPL License
*
*  Daniel Hinostroza: originally was: $TP_item_name=$NameLT; changed to: $TP_item_name=$NameHS;
*  Changed alert functions for language recognition
*  Almost irrelevant changes to the tables at tp_enter_hs.htm
*  Shouldn't all references to LabTest change to HospitalService in this page?
*/
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);

//define('NO_CHAIN',1);
define('LANG_FILE','billing.php');

$local_user='aufnahme_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');

$breakfile='billingmenu.php'.URL_APPEND;
$returnfile='billingmenu.php'.URL_APPEND;

# Start Smarty templating here
 /**
 * LOAD Smarty
 */

 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('common');

# Toolbar title

 $smarty->assign('sToolbarTitle',$LDBilling);

 # href for the return button
 $smarty->assign('pbBack',$returnfile);

# href for the  button
 $smarty->assign('pbHelp',"javascript:gethelp('billing.php','create-service')");

 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('title',$LDBilling);

 # Collect extra javascrit code

 ob_start();
?>

<Script language=JavaScript>

<!--
function check() {
	var LTN,TC,LP;
	LTN=document.hos.LabTestName.value;
	TC=document.hos.TestCode.value;
	LP=document.hos.LabPrice.value;
	DC=document.hos.Discount.value;
	if(LTN=="") {
		alert(<?php echo json_encode($LDalertNameHospitalService ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		return false;
	} else if(TC=="") {
		alert(<?php echo json_encode($LDalertEnterServiceCodeNo ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		return false;
	} else if(LP=="") {
		alert(<?php echo json_encode($LDalertEnterPriceperUnit ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		return false;
	} else if(DC=="") {
		alert(<?php echo json_encode($LDalertEnterDiscountallowed ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		return false;
	} else if(isNaN(LP)) {
		alert(<?php echo json_encode($LDalertEnterNumericValueforPrice ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		return false;
	} else if(isNaN(DC)) {
		alert(<?php echo json_encode($LDalertEnterNumericValueforDiscount ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		return false;
	} else {
		document.hos.action="post_service_entry.php?type=HS";
		document.hos.submit();
	}
}

//-->
</Script>
<?php
$sTemp = ob_get_contents();
ob_end_clean();

$smarty->append('JavaScript',$sTemp);

$smarty->assign('FormTitle',$LDBilling . ' - ' . $LDCreateHospitalServiceItem);

$smarty->assign('sFormTag','<form  action="" method="post" name="hos" onSubmit="return check(this)">');
$smarty->assign('LDName',$LDNameHS);
$smarty->assign('LDCode',$LDCode);
$smarty->assign('LDPriceUnit',$LDPriceUnit);
$smarty->assign('LDEnterValueDiscount',$LDEnterValueDiscount);

$smarty->assign('sHiddenInputs','<input type="hidden" name="lang" value="'.care2x_h($lang).'">
		<input type="hidden" name="sid" value="'.care2x_h($sid).'">');

$smarty->assign('pbSubmit',''.createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save')).'');
$smarty->assign('pbCancel','<a href="'.care2x_h($breakfile).'" >'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel'),'',array('title'=>($LDCancel ?? ''))).'</a>');

$smarty->assign('sMainBlockIncludeFile','ecombill/create_item.tpl');
 /**
 * show Template
 */

$smarty->display('common/mainframe.tpl');
// $smarty->display('debug.tpl');
?>