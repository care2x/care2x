<?php echo createCssButton($LDUpdateData,'patient_register.php'.URL_APPEND.'&pid='.(int)($pid).'&update=1',array('title'=>$LDUpdateData)); ?>
<?php echo createCssButton($LDAdmit.': '.$LDStationary,$admissionfile.'&pid='.(int)($pid).'&origin=patreg_reg&encounter_class_nr=1'); ?>
<?php echo createCssButton($LDAdmit.': '.$LDAmbulant,$admissionfile.'&pid='.(int)($pid).'&origin=patreg_reg&encounter_class_nr=2'); ?>
<form action="patient_register.php" method=post>
<?php echo createCssSubmitButton($LDNewForm); ?>
<input type=hidden name="sid" value=<?php echo $sid; ?>>
<input type=hidden name="lang" value="<?php echo $lang; ?>">
</form>
