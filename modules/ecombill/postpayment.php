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
$local_user='aufnahme_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');
care2x_require_post_for_modes('save',array('save')); // Stage 5: POST-only write handler (CSRF token enforced centrally)
require_once($root_path.'include/care_api_classes/class_core.php');
require($root_path.'include/care_api_classes/class_ecombill.php');
$core=new Core;
$eComBill=new eComBill;

$presdatetime=date("Y-m-d G:i:s");

$amtcash = $amtcash ?? '';
if($amtcash=="") $amtcash=0;
# Stage 5: only an exact 4-digit last4 is stored; a full card
# number submitted here is discarded, never truncated or saved.
$card_last4 = (isset($card_last4) && preg_match('/^[0-9]{4}$/', (string)$card_last4)) ? (string)$card_last4 : null;
$card_brand = in_array(($R1 ?? ''), array('Mastercard','Visa','American Express'), true) ? $R1 : null;
$amtcc = $amtcc ?? '';
if($amtcc=="") $amtcc=0;
$chkno = $chkno ?? '';
if($chkno=="") $chkno=0;
$amtcheque = $amtcheque ?? '';
if($amtcheque=="") $amtcheque=0;

$totalamount=$amtcash+$amtcc+$amtcheque;
$patientno = $patientno ?? '';
$receipt_no = $receipt_no ?? '';
$eComBill->createPaymentItem($patientno,$receipt_no,$presdatetime,$amtcash,$chkno,$amtcheque,$card_last4,$amtcc,$totalamount,$card_brand);

$patmenu="patient_payment_links.php".URL_REDIRECT_APPEND."&patientno=".rawurlencode((string)$patientno)."&full_en=".rawurlencode((string)($full_en ?? ''));
header('Location:'.care2x_safe_redirect($patmenu,'billingmenu.php'.URL_REDIRECT_APPEND));
exit;
?>
