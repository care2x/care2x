<?php echo createCssButton($LDRegistration,'patient_register_show.php'.URL_APPEND.'&pid='.(int)($pid).'&update=1&target='.rawurlencode((string)$target),array('title'=>$LDRegistration)); ?>

<?php
if($current_encounter){
?>
<?php echo createCssButton(care2xLangLabel($root_path,$lang,'nursing','LDAdmissionData',$LDAdmission),'aufnahme_daten_zeigen.php'.URL_APPEND.'&encounter_nr='.(int)($current_encounter).'&origin=patreg_reg'); ?>
<?php
$death_date = $death_date ?? '';
}elseif(!$death_date||$death_date=='0000-00-00'){
?>
<?php echo createCssButton($LDAdmit.': '.$LDStationary,$admissionfile.'&pid='.(int)($pid).'&origin=patreg_reg&encounter_class_nr=1'); ?>
<?php echo createCssButton($LDAdmit.': '.$LDAmbulant,$admissionfile.'&pid='.(int)($pid).'&origin=patreg_reg&encounter_class_nr=2'); ?>
<?php
}
?>

<form action="patient_register.php" method=post>
<?php echo createCssSubmitButton($LDNewForm); ?>
<input type=hidden name="sid" value=<?php echo $sid; ?>>
<input type=hidden name="lang" value="<?php echo $lang; ?>">
</form>
