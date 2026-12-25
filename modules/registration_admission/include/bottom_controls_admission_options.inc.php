<?php echo createCssButton(care2xLangLabel($root_path,$lang,'nursing','LDAdmissionData',$LDAdmission),'aufnahme_daten_zeigen.php'.URL_APPEND.'&encounter_nr='.((int)($_SESSION['sess_en'] ?? '')).'&target='.rawurlencode((string)$target)); ?>
<?php
if(!$is_discharged){
?>
<?php echo createCssButton($LDMakeBarcodeLabels,"javascript:makeBarcodeLabel('".((int)($_SESSION['sess_en'] ?? ''))."')",array('title'=>$LDMakeBarcodeLabels)); ?>
<?php echo createCssButton($LDMakeWristBand,"javascript:makeWristBands('".((int)($_SESSION['sess_en'] ?? ''))."')",array('title'=>$LDMakeWristBand)); ?>
<?php
}
?>
