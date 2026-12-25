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
$LDFinalBill = $LDFinalBill ?? '';
$LDGeneralInfo = $LDGeneralInfo ?? '';
$LDPatientName = $LDPatientName ?? '';
$LDPatientAddress = $LDPatientAddress ?? '';
$LDPatientType = $LDPatientType ?? '';
$LDDateofBirth = $LDDateofBirth ?? '';
$LDSex = $LDSex ?? '';
$LDPatientNumber = $LDPatientNumber ?? '';
$LDBillNo = $LDBillNo ?? '';
$finalbillno = $finalbillno ?? '';
$LDBillDate = $LDBillDate ?? '';
$LDDateofAdmission = $LDDateofAdmission ?? '';
$LDBillingInformation = $LDBillingInformation ?? '';
$LDTotal = $LDTotal ?? '';
$LDDiscountonTotalAmount = $LDDiscountonTotalAmount ?? '';
$LDAmountAfterDiscount = $LDAmountAfterDiscount ?? '';
$LDAmountPreviouslyReceived = $LDAmountPreviouslyReceived ?? '';
$LDAmountDue = $LDAmountDue ?? '';
$LDCurrentPaidAmount = $LDCurrentPaidAmount ?? '';
$totalbill = $totalbill ?? '';
$discount = $discount ?? '';
$paidamt = $paidamt ?? '';
$amtdue = $amtdue ?? '';
$final_bill_no = $final_bill_no ?? '';
error_reporting($ErrorLevel);
$local_user='aufnahme_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'include/core/inc_date_format_functions.php');

$patientno = $patientno ?? '';
$patqry="SELECT e.*,p.* FROM care_encounter AS e, care_person AS p WHERE e.encounter_nr=? AND e.pid=p.pid";

$resultpatqry=$db->Execute($patqry,array($patientno));
if(is_object($resultpatqry)) $patient=$resultpatqry->FetchRow() ?: array();
else $patient=array();

$finalqry="SELECT bill_amount,bill_outstanding FROM care_billing_bill WHERE bill_encounter_nr=? ORDER BY bill_bill_no";
$resultfinalqry=$db->Execute($finalqry,array($patientno));
if(is_object($resultfinalqry)) $cntbill=$resultfinalqry->RecordCount();

$finshowqry="SELECT final_date,final_total_bill_amount,final_discount,final_total_receipt_amount,final_amount_due,final_amount_recieved FROM care_billing_final WHERE final_encounter_nr=?";
$finshowresult=$db->Execute($finshowqry,array($patientno));
if(is_object($finshowresult)) $final=$finshowresult->FetchRow() ?: array();


$breakfile='patient_bill_links.php'.URL_APPEND.'&patientno='.rawurlencode((string)$patientno).'&full_en='.rawurlencode((string)($full_en ?? ''));

?>
<?php html_rtl($lang); ?>
<head>
<?php echo setCharSet(); ?>
<title>Patient Name</title>
</head>
<body bgcolor="#FFFFFF" topmargin=0 leftmargin=0 marginwidth=0 marginheight=0>
<table border="0" width="101%" bgcolor=#99ccff>
	<tr>
		<td width="101%"><font color="#330066" size="+2" face="Arial"><strong><?php echo $LDFinalBill; ?></strong></font></td>
	</tr>
</table>
<form name=confirmfrmfinal method="POST" action="postfinalbill.php">
	<p>&nbsp;</p>
	<div align="center">
		<center>
			<table border="1" width="585" height="233" bordercolor="#000000" style="border-style: solid">
				<tr>
					<td width="348" height="155" valign="top" bordercolor="#FFFFFF"> <b><?php echo $LDGeneralInfo; ?>:</b>
						<table border="0" width="721%" height="155" cellpadding="0">
							<tr>
								<td width="100%" height="19"><?php echo $LDPatientName; ?>: <?php echo care2x_h($patient['title'] ?? '').' '.care2x_h($patient['name_first'] ?? '').' '.care2x_h($patient['name_last'] ?? '');?></td>
							</tr>
							<tr>
								<td valign=top width="20%"> <?php echo $LDPatientAddress; ?>: <?php echo care2x_h($patient['addr_str'] ?? '').care2x_h($patient['addr_str_nr'] ?? '').'<br>'.care2x_h($patient['addr_zip'] ?? '').care2x_h($patient['addr_citytown_nr'] ?? '');?></td>
							</tr>
							<tr>
								<td width="100%" height="25"><?php echo $LDPatientType; ?>: <?php echo care2x_h($patient['encounter_class_nr'] ?? '');?></td>
							</tr>
							<tr>
								<td width="100%" height="25"><?php echo $LDDateofBirth; ?>: <?php echo care2x_h(formatDate2Local(($patient['date_birth'] ?? ''),$date_format));?></td>
							</tr>
							<tr>
								<td width="100%" height="19"><?php echo $LDSex; ?> : <?php echo care2x_h($patient['sex'] ?? '');?></td>
							</tr>
							<tr>
								<td width="100%" height="12"><?php echo $LDPatientNumber; ?>:<?php echo care2x_h($full_en ?? '');?></td>
							</tr>
						</table>
					</td>
					<td width="287" height="155" valign="top" bordercolor="#FFFFFF"> &nbsp;
						<table border="0" width="100%" height="150">
							<tr>
								<td width="100%" height="19"><?php echo $LDBillNo; ?>:<?php echo care2x_h($finalbillno); ?></td>
							</tr>
							<tr>
								<td width="100%" height="19"><?php echo $LDBillDate; ?>:<?php echo care2x_h(formatDate2Local(($final['final_date'] ?? ''),$date_format)); ?></td>
							</tr>
							<tr>
								<td width="100%" height="19"><?php echo $LDDateofAdmission; ?>: <?php echo care2x_h(formatDate2Local(($patient['encounter_date'] ?? ''),$date_format));?></td>
							</tr>
							<tr>
								<td width="100%" height="19"></td>
							</tr>
							<tr>
								<td width="100%" height="19"></td>
							</tr>
							<tr>
								<td width="100%" height="19"></td>
							</tr>
							<tr>
								<td width="100%" height="19"></td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td colspan="2" height="1" width="641" bordercolor="#FFFFFF">
						<p><b><?php echo $LDBillingInformation; ?>:</b></p>
					</td>
				</tr>
				<tr>
					<td height="107" width="414" bordercolor="#FFFFFF">
						<table border="0" width="107%" height="127">
							<tr>
								<td width="75%" valign="middle" align="left" height="18"><?php echo $LDTotal; ?></td>
								<td width="28%" valign="middle" align="right" height="18"><?php echo care2x_h($final['final_total_bill_amount'] ?? ''); ?></td>
							</tr>
							<tr>
								<td width="75%" valign="middle" align="left" height="19" bordercolor="#FFFFFF"><?php echo $LDDiscountonTotalAmount; ?></td>
								<td width="28%" valign="middle" align="right" height="19"> <?php echo care2x_h($final['final_discount'] ?? ''); ?> </td>
							</tr>
							<?php
					            $discamt=($final['final_discount'] ?? 0);
					            $tbamt=($final['final_total_bill_amount'] ?? 0);
					            $discamt=($discamt/100)*$tbamt;
					            $discamt=$tbamt-$discamt;
				            ?>
							<tr>
								<td width="75%" valign="middle" align="left" height="18"><?php echo $LDAmountAfterDiscount; ?></td>
								<td width="28%" valign="middle" align="right" height="18"><?php echo care2x_h($discamt); ?></td>
							</tr>
							<tr>
								<td width="75%" valign="middle" align="left" height="19"><?php echo $LDAmountPreviouslyReceived; ?></td>
								<td width="28%" valign="middle" align="right" height="19"><?php echo care2x_h($final['final_total_receipt_amount'] ?? ''); ?></td>
							</tr>
							<tr>
								<td width="75%" valign="middle" align="left" height="19"><?php echo $LDAmountDue; ?></td>
								<td width="28%" valign="middle" align="right" height="19"><?php echo care2x_h($final['final_amount_due'] ?? ''); ?></td>
							</tr>
							<tr>
								<td width="75%" valign="middle" align="left" height="19" bordercolor="#FFFFFF"><?php echo $LDCurrentPaidAmount;?></td>
								<td width="28%" valign="middle" align="right" height="19"> <?php echo care2x_h($final['final_amount_recieved'] ?? ''); ?> </td>
								<input type="hidden" name="cleared" value="cleared">
							</tr>
						</table>
					</td>
				</tr>
			</table>
			<input type="hidden" name="patientno" value="<?php echo care2x_h($patientno); ?>">
			<input type="hidden" name="totalbill" value="<?php echo care2x_h($totalbill); ?>">
			<input type="hidden" name="discount" value="<?php echo care2x_h($discount); ?>">
			<input type="hidden" name="paidamt" value="<?php echo care2x_h($paidamt); ?>">
			<input type="hidden" name="amtdue" value="<?php echo care2x_h($amtdue); ?>">
			<input type="hidden" name="final_bill_no" value="<?php echo care2x_h($final_bill_no); ?>">
			<p>&nbsp;</p>
			<a href="javascript:window.print();">
				<?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDPrint','Print'),''); ?>
			</a>
			<a href="<?php echo care2x_h($breakfile) ?>">
				<?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?>
			</a>
		</center>
	</div>
</form>
<?php
require($root_path.'include/core/inc_load_copyrite.php');
?>
</body>
</html>