<table width="<?php echo care2x_h($controls_table_width) ?>"  cellpadding=0 cellspacing=0>
<tr><td>
<?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSend','Send')); ?>
</td>
<td align=right>
<?php
if ($mode=="edit")
{
?>
<!-- <a href="javascript:printOut()"><img <?php echo createLDImgSrc($root_path,'printout.gif','0') ?>></a> -->
<?php
}
?>
<!--
<?php echo createCssButton(care2xLangLabel($root_path,$lang,'konsil','LDSendLater','Send later'),'javascript:sendLater()'); ?>
-->
 <a href="<?php echo $breakfile ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel'),'',array('title'=>($LDClose ?? ''))); ?></a>
</td>
</tr>
</table>

