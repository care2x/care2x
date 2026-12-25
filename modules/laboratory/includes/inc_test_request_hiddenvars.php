<?php $tracker = $tracker ?? ''; $noresize = $noresize ?? ''; ?>
<input type="hidden" name="sid" value="<?php echo care2x_h($sid) ?>">
<input type="hidden" name="lang" value="<?php echo care2x_h($lang) ?>">
<input type="hidden" name="station" value="<?php echo care2x_h($station) ?>">
<input type="hidden" name="dept" value="<?php echo care2x_h($dept) ?>">
<?php
if($target!='generic'){
?>
<input type="hidden" name="dept_nr" value="<?php echo care2x_h($dept_nr); ?>">
<?php
}
?>
<input type="hidden" name="pn" value="<?php echo care2x_h($pn) ?>">
<input type="hidden" name="batch_nr" value="<?php echo care2x_h($batch_nr) ?>">
<input type="hidden" name="edit" value="<?php echo care2x_h($edit) ?>">
<input type="hidden" name="target" value="<?php echo care2x_h($target) ?>">
<input type="hidden" name="subtarget" value="<?php echo care2x_h($subtarget) ?>">
<input type="hidden" name="tracker" value="<?php echo care2x_h($tracker) ?>">
<input type="hidden" name="noresize" value="<?php echo care2x_h($noresize) ?>">
<input type="hidden" name="user_origin" value="<?php echo care2x_h($user_origin) ?>">
<input type="hidden" name="status" value="pending">
<input type="hidden" name="mode" value="<?php if($mode=="edit") echo "update"; else echo care2x_h($mode) ?>">
<input type="hidden" name="formtitle" value="<?php echo care2x_h($formtitle); ?>">
