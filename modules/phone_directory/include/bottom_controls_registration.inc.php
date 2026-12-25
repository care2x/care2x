<a href="patient_register.php<?php echo URL_APPEND ?>&pid=<?php echo $pid ?>&update=1"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDUpdateData','Update data'),''); ?></a>
<a href="<?php echo $admissionfile ?>&pid=<?php echo $pid ?>&origin=patreg_reg&encounter_class_nr=1"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDAdmit','Admit').': '.care2xLangLabel($root_path,$lang,'aufnahme','LDStationary','Inpatient'),''); ?></a>
<a href="<?php echo $admissionfile ?>&pid=<?php echo $pid ?>&origin=patreg_reg&encounter_class_nr=2"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDAdmit','Admit').': '.care2xLangLabel($root_path,$lang,'aufnahme','LDAmbulant','Outpatient'),''); ?></a>
<form action="patient_register.php" method=post>
<input type=submit value="<?php echo $LDNewForm ?>">
<input type=hidden name="sid" value=<?php echo $sid; ?>>
<input type=hidden name="lang" value="<?php echo $lang; ?>">
</form>
