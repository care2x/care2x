<?php echo createCssButton($LDUpdateData,$updatefile.URL_APPEND.'&encounter_nr='.((int)($_SESSION['sess_en'] ?? '')).'&update=1&target='.rawurlencode((string)$target),array('title'=>$LDUpdateData)); ?>
<?php echo createCssButton($LDMakeBarcodeLabels,"javascript:makeBarcodeLabel('".((int)($_SESSION['sess_en'] ?? ''))."')",array('title'=>$LDMakeBarcodeLabels)); ?>
<?php echo createCssButton($LDMakeWristBand,"javascript:makeWristBands('".((int)($_SESSION['sess_en'] ?? ''))."')",array('title'=>$LDMakeWristBand)); ?>
