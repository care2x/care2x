<form method="post" >
 <table border=0 cellpadding=2 width=100%>
   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDDate; ?></td>
     <td><input type="text" name="date" size=10 maxlength=10  onBlur="IsValidDate(this,'<?php echo $date_format ?>')" onKeyUp="setDate(this,'<?php echo $date_format ?>','<?php echo $lang ?>')"></td>
   </tr>
   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDApplication.' '.$LDNotes; ?></td>
     <td><textarea name="notes" cols=40 rows=8 wrap="physical"></textarea>
         </td>
   </tr>
   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDSendCopyTo; ?></td>
     <td><input type="text" name="send_to_name" size=50 maxlength=60></td>
   </tr>
   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDBy; ?></td>
     <td><input type="text" name="staff_name" size=50 maxlength=60 value="<?php echo (care2x_h($_SESSION['sess_user_name'] ?? '')); ?>"></td>
   </tr>
 </table>
<input type="hidden" name="encounter_nr" value="<?php echo ((int)($_SESSION['sess_en'] ?? '')); ?>">
<input type="hidden" name="pid" value="<?php echo ((int)($_SESSION['sess_pid'] ?? '')); ?>">
<input type="hidden" name="modify_id" value="<?php echo (care2x_h($_SESSION['sess_user_name'] ?? '')); ?>">
<input type="hidden" name="create_id" value="<?php echo (care2x_h($_SESSION['sess_user_name'] ?? '')); ?>">
<input type="hidden" name="create_time" value="null">
<input type="hidden" name="mode" value="create">
<input type="hidden" name="staff_nr">
<input type="hidden" name="send_to_pid">
<input type="hidden" name="type_nr" value="21">
<input type="hidden" name="target" value="<?php echo care2x_h($target); ?>">
<input type="hidden" name="history" value="Created: <?php echo care2x_h(date('Y-m-d H:i:s')); ?> : <?php echo (care2x_h($_SESSION['sess_user_name'] ?? ''))."\n"; ?>">
<?php echo createCssSubmitButton($LDSave,'','',array('title'=>$LDSaveData)); ?>

</form>
