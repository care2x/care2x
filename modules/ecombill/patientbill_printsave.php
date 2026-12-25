<?php

require('./roots.php');
define('NO_CHAIN',1);
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
define('LANG_FILE','billing.php');
$local_user='aufnahme_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');
care2x_require_post_for_modes('save',array('save')); // Stage 5: POST-only write handler (CSRF token enforced centrally)
require_once($root_path.'include/care_api_classes/class_core.php');
$core= new Core;
//$db->debug=true;
$presdate=date("Y-m-d");

$billno = $billno ?? '';
$patientno = $patientno ?? '';
$savebillquery="UPDATE care_billing_bill_item SET bill_item_status='1',bill_item_bill_no=? where bill_item_encounter_nr=? and bill_item_status='0'";

$core->Transact($savebillquery,array($billno,$patientno));

$outstanding = $outstanding ?? '';
$total = $total ?? '';
$billquery="INSERT INTO care_billing_bill (bill_bill_no, bill_encounter_nr, bill_date_time, bill_amount, bill_outstanding) VALUES (?,?,?,?,?)";

$core->Transact($billquery,array($billno,$patientno,$presdate,$total,$outstanding));

$patmenu="patient_bill_links.php".URL_REDIRECT_APPEND."&patientno=".rawurlencode((string)$patientno)."&full_en=".rawurlencode((string)($full_en ?? ''));

header('Location:'.care2x_safe_redirect($patmenu,'billingmenu.php'.URL_REDIRECT_APPEND));
exit;

?>
