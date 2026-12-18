<?php
/**
* eComBill 1.0.04 for Care2002 beta 1.0.04
* (2003-04-30)
* adapted from eComBill beta 0.2
* developed by ecomscience.com http://www.ecomscience.com
* Dilip Bharatee
* Abrar Hazarika
* Prantar Deka
* GPL License
*/
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
//define('NO_CHAIN',1);
$local_user='aufnahme_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');
care2x_require_post_for_modes('save',array('save')); // Stage 5: POST-only write handler (CSRF token enforced centrally)
require_once($root_path.'include/care_api_classes/class_core.php');
require($root_path.'include/care_api_classes/class_ecombill.php');
$core=new Core;
$eComBill=new eComBill;

$Discount = $Discount ?? '';
$LabPrice = $LabPrice ?? '';
$LabTestName = $LabTestName ?? '';
$TestCode = $TestCode ?? '';
$type = $type ?? '';
$eComBill->createBillableItem($TestCode,$LabTestName,$LabPrice,$type,$Discount);

$billmenu="billingmenu.php";

header('Location:'.care2x_safe_redirect($billmenu.URL_REDIRECT_APPEND,'billingmenu.php'.URL_REDIRECT_APPEND));
exit;
?>
