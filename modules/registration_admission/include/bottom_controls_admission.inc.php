<?php echo createCssButton($LDUpdateData,$updatefile.URL_APPEND.'&encounter_nr='.($_SESSION['sess_en'] ?? '').'&update=1&target='.$target,array('title'=>$LDUpdateData)); ?>
<?php echo createCssButton($LDMakeBarcodeLabels,"javascript:makeBarcodeLabel('".($_SESSION['sess_en'] ?? '')."')",array('title'=>$LDMakeBarcodeLabels)); ?>
<?php echo createCssButton($LDMakeWristBand,"javascript:makeWristBands('".($_SESSION['sess_en'] ?? '')."')",array('title'=>$LDMakeWristBand)); ?>
