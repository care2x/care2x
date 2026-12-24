<?php
//gjergji
include_once($root_path.'include/care_api_classes/class_prescription.php');
if(!isset($pres_obj)) $pres_obj=new Prescription;
$app_types=$pres_obj->getAppTypes();
$pres_types=$pres_obj->getPrescriptionTypes();
//end : gjergji

?>
<table border=0 cellpadding=4 cellspacing=1 width=100% class="frame">
  <tr bgcolor="#f6f6f6">
    <td <?php echo $tbg; ?>><FONT color="#000066"><?php echo care2x_h($LDDate ?? 'Date'); ?></td>
    <td <?php echo $tbg; ?>><FONT color="#000066"><?php echo care2x_h(($LDPrescription ?? 'Prescription').' '.($LDType ?? 'Type')); ?></td>
    <td <?php echo $tbg; ?>><FONT color="#000066"><?php echo care2x_h($LDMedicine ?? 'Medicine'); ?></td>
    <td <?php echo $tbg; ?>><FONT color="#000066"><?php echo care2x_h($LDDosage ?? 'Dosage'); ?></td>
    <td <?php echo $tbg; ?>><FONT color="#000066"><?php echo care2x_h($LDDrugClass ?? 'Drug Class'); ?></td>
    <td <?php echo $tbg; ?>><FONT color="#000066"><?php echo care2x_h($LDAppType ?? 'Application type'); ?></td>
    <td <?php echo $tbg; ?>><FONT color="#000066"><?php echo care2x_h(trim(($LDApplication ?? '').' '.($LDNotes ?? 'Notes'))); ?></td>
    <td <?php echo $tbg; ?>><FONT color="#000066"><?php echo care2x_h($LDPharmOrderNr ?? 'Pharmacy Order Number'); ?></td>
    <td <?php echo $tbg; ?>><FONT color="#000066"><?php echo care2x_h($LDPrescribedBy ?? 'Prescribed by'); ?></td>
    <td <?php echo $tbg; ?>><FONT color="#000066"><?php echo care2x_h($LDEncounterNr ?? 'Encounter Nr.'); ?></td>
  </tr>
<?php
$toggle=0;
while($row=$result->FetchRow()){
	if($toggle) $bgc='#f3f3f3';
		else $bgc='#fefefe';
	$toggle=!$toggle;

	if(($row['encounter_class_nr'] ?? '')==1) $full_en=($row['encounter_nr'] ?? 0)+$GLOBAL_CONFIG['patient_inpatient_nr_adder']; // inpatient admission
		else $full_en=($row['encounter_nr'] ?? 0)+$GLOBAL_CONFIG['patient_outpatient_nr_adder']; // outpatient admission

	/* Entry form notes are saved to prescription_sub.notes_sub;
	   pharmacy order nr. to prescription_sub.bestellnum. */
	$pres_notes = trim((string)($row['notes_sub'] ?? ''));
	if($pres_notes==='') $pres_notes = trim((string)($row['notes'] ?? ''));
	$pres_order = trim((string)($row['bestellnum'] ?? ''));
	if($pres_order==='' || $pres_order==='0') $pres_order = trim((string)($row['order_nr'] ?? ''));
	if($pres_order==='0') $pres_order='';

	$pres_type_name='';
	if(!empty($row['prescription_type_ld']) && !empty(${$row['prescription_type_ld']})) $pres_type_name=${$row['prescription_type_ld']};
	elseif(!empty($row['prescription_type_name'])) $pres_type_name=$row['prescription_type_name'];
	foreach((array)$pres_types as $v){ if($pres_type_name!=='') break;
		if(isset($v['nr']) && (string)($row['prescription_type_nr'] ?? '') === (string)$v['nr']){
			$pres_type_name = (!empty($v['LD_var']) && !empty(${$v['LD_var']})) ? ${$v['LD_var']} : ($v['name'] ?? '');
			break;
		}
	}
	$app_type_name='';
	if(!empty($row['application_type_ld']) && !empty(${$row['application_type_ld']})) $app_type_name=${$row['application_type_ld']};
	elseif(!empty($row['application_type_name'])) $app_type_name=$row['application_type_name'];
	foreach((array)$app_types as $v){ if($app_type_name!=='') break;
		if(isset($v['nr']) && (string)($row['application_type_nr'] ?? '') === (string)$v['nr']){
			$app_type_name = (!empty($v['LD_var']) && !empty(${$v['LD_var']})) ? ${$v['LD_var']} : ($v['name'] ?? '');
			break;
		}
	}
?>
  <tr bgcolor="<?php echo care2x_h($bgc); ?>" valign="top">
    <td><?php echo care2x_h(@formatDate2Local($row['prescribe_date'] ?? '',$date_format)); ?></td>
    <td><?php echo care2x_h($pres_type_name); ?></td>
    <td><?php echo care2x_h($row['article'] ?? ''); ?></td>
    <td><?php echo care2x_h($row['dosage'] ?? ''); ?></td>
    <td><?php echo care2x_h($row['drug_class'] ?? ''); ?></td>
    <td><?php echo care2x_h($app_type_name); ?></td>
    <td><?php echo nl2br(care2x_h($pres_notes)); ?></td>
    <td><?php echo care2x_h($pres_order); ?></td>
    <td><?php echo care2x_h($row['prescriber'] ?? ''); ?></td>
    <td><?php echo (int)($full_en); ?></td>
  </tr>
<?php
}
?>
</table>

<?php
if($parent_admit&&!$is_discharged) {
?>
<p>
<?php echo createCssButton($LDEnterNewRecord,$thisfile.URL_APPEND.'&pid='.((int)($_SESSION['sess_pid'] ?? '')).'&target='.rawurlencode((string)($target ?? '')).'&mode=new',array('class'=>'care2x-option-ajax-link')); ?>
<?php
}
?>
