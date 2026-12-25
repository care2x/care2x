<?php /* Barcode labels / wristbands open in an in-page modal
   (js/care2x-barcode-modal.js), not a new window. Same URLs and
   function names as the old popup version, so every caller
   (admission data, medocs, personell) is covered. */ ?>
<script src="<?php echo $root_path; ?>js/care2x-barcode-modal.js?v=<?php echo @filemtime($root_path.'js/care2x-barcode-modal.js'); ?>"></script>
<script language="javascript">
<!--
function makeBarcodeLabel(en)
{
	var urlholder="<?php echo $root_path; ?>main/barcode-labels.php<?php echo URL_REDIRECT_APPEND."&full_en=".($_SESSION['sess_full_en'] ?? ''); ?>&en="+encodeURIComponent(en);
	care2xOpenBarcodeModal(urlholder, <?php echo json_encode($LDMakeBarcodeLabels ?? 'Barcode labels'); ?>);
}

function makeWristBands(en)
{
	var urlholder="<?php echo $root_path; ?>main/barcode-wristbands.php<?php echo URL_REDIRECT_APPEND."&full_en=".($_SESSION['sess_full_en'] ?? ''); ?>&en="+encodeURIComponent(en);
	care2xOpenBarcodeModal(urlholder, <?php echo json_encode($LDMakeWristBand ?? 'Wristbands'); ?>);
}
-->
</script>
