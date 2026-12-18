<script language="javascript">
<!-- Script Begin
function chkForm(d) {
	if(d.date.value==''){
		alert(<?php echo json_encode($LDPlsEnterDate ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.date.focus();
		return false;
	}
	/*
	else if(d.to_dept_nr.value==''){
		alert(<?php echo json_encode($LDPlsSelectDept ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.to_dept_nr.focus();
		return false;
	}
	*/
	else if(d.to_staff_name.value==''){
		alert(<?php echo json_encode($LDPlsEnterDoctor ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.to_staff_name.focus();
		return false;
	}else if(d.purpose.value==''){
		alert(<?php echo json_encode($LDPlsEnterPurpose ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.purpose.focus();
		return false;
	}else{
		return true;
	}
}
//  Script End -->
</script>
<?php
#
# If date was in the past, show error message
#
if($bPastDateError) echo '<font class="warnprompt">'.$LDInvalidDate.' '.$LDNoPastDate.'</font>';

?>
<form method="post" name="appt_form" onSubmit="return chkForm(this)">
 <table border=0 cellpadding=2 width=100%>
   <tr bgcolor="#f6f6f6">
     <td><font color="red"><b>*</b><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDDate; ?></td>
     <td>
		<?php
			//gjergji : new calendar
			require_once ('../../js/jscalendar/calendar.php');
			$calendar = new DHTML_Calendar('../../js/jscalendar/', $lang, 'calendar-system', true);
			$calendar->load_files();
			if (!isset($date)) {
				$date = '';
			}
			echo $calendar->show_calendar($calendar,$date_format,'date',$date);
		?>
		</td>
   </tr>
   <tr bgcolor="#f6f6f6">
     <td></font><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDTime; ?></td>
     <td><input type="text" name="time" size=10 maxlength=10 value="<?php if(!empty($time)) echo care2x_h(convertTimeToLocal($time)); ?>"></td>
   </tr>
   <tr bgcolor="#f6f6f6">
     <td><font color="red"><b>*</b><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDDepartment; ?></td>
     <td>
	    <select name="to_dept_nr">
		<option value="">Select Department</option>
		<?php
		if (!isset($to_dept_nr)) {
			$to_dept_nr = 0;
		}
		foreach($deptarray as $x=>$v){
			echo '
				<option value="'.(int)($v['nr']).'" ';
			if($v['nr']==$to_dept_nr) echo 'selected';
			echo ' >';
			if(!empty(${$v['LD_var']})) echo ${$v['LD_var']};
				else  echo care2x_h($v['name_formal']);
			echo '</option>';
		}
		if (!isset($urgency)) {
			$urgency=0;
		}
		if (!isset($remind)) {
			$remind=0;
		}
		if (!isset($remind_email)) {
			$remind_email=0;
		}
		if (!isset($remind_phone)) {
			$remind_phone=0;
		}
		if (!isset($remind_mail)) {
			$remind_mail=0;
		}
	?>
        </select>
	 </td>
   </tr>

   <tr bgcolor="#f6f6f6">
     <td><font color="red"><b>*</b><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo "$LDPhysician/$LDClinician"; ?></td>
     <td><input type="text" name="to_personell_name" size=50 maxlength=60  value="<?php if(isset($to_staff_name)) echo care2x_h($to_personell_name); ?>"></td>
   </tr>

   <tr bgcolor="#f6f6f6">
     <td><font color="red"><b>*</b><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDPurpose; ?></td>
     <td><textarea name="purpose" cols=40 rows=6 wrap="physical"><?php if(isset($purpose)) echo care2x_h($purpose); ?></textarea>
         </td>
   </tr>
   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDUrgency; ?></td>
     <td><FONT SIZE=-1  FACE="Arial" color="#000066">
	 		<input type="radio" name="urgency" value="0" <?php if($urgency==0) echo 'checked'; ?>><?php echo $LDNormal; ?>
			<input type="radio" name="urgency" value="3" <?php if($urgency==3) echo 'checked'; ?>><?php echo $LDPriority; ?>
	 		<input type="radio" name="urgency" value="5" <?php if($urgency==5) echo 'checked'; ?>><?php echo $LDUrgent; ?>
			<input type="radio" name="urgency" value="7" <?php if($urgency==7) echo 'checked'; ?>><?php echo $LDEmergency; ?>
     </td>
   </tr>
   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDRemindPatient; ?> ?</td>
     <td><FONT SIZE=-1  FACE="Arial" color="#000066">
	 		<input type="radio" name="remind" value="1"  <?php if($remind) echo 'checked'; ?>> <?php echo $LDYes; ?>	<input type="radio" name="remind" value="0"   <?php if(!$remind) echo 'checked'; ?>> <?php echo $LDNo; ?>
     </td>
   </tr>
   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDRemindBy; ?></td>
     <td><FONT SIZE=-1  FACE="Arial" color="#000066">
	 	<input type="checkbox" name="remind_email" value="1"   <?php if($remind_email) echo 'checked'; ?>><?php echo $LDEmail; ?>
	 	<input type="checkbox" name="remind_phone" value="1"  <?php if($remind_phone) echo 'checked'; ?>><?php echo $LDPhone; ?>
	 	<input type="checkbox" name="remind_mail" value="1"  <?php if($remind_mail) echo 'checked'; ?>><?php echo $LDMail; ?>
	 </td>
   </tr>
   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDPlannedEncType; ?></td>
     <td><FONT SIZE=-1  FACE="Arial" color="#000066">
<?php
if(is_object($encounter_classes)){
    while($result=$encounter_classes->FetchRow()) {
?>
		<input name="encounter_class_nr" type="radio"  value="<?php echo (int)($result['class_nr']); ?>" <?php if(isset($encounter_class_nr)&&$encounter_class_nr==$result['class_nr']) echo 'checked'; ?>>
<?php
        $LD=$result['LD_var'];
        if(isset(${$LD})&&!empty(${$LD})) echo ${$LD}; else echo care2x_h($result['name']);
        echo '&nbsp;';
	}
}
?>
     </td>
   </tr>

 </table>
<input type="hidden" name="encounter_nr" value="<?php echo ((int)($_SESSION['sess_en'] ?? '')); ?>">
<input type="hidden" name="pid" value="<?php echo ((int)($_SESSION['sess_pid'] ?? '')); ?>">
<?php
if($mode=='select'){
?>
<input type="hidden" name="nr" value="<?php echo (int)($nr); ?>">
<?php
}
?>

<input type="hidden" name="mode" value="<?php if($mode=='select') echo 'update'; else echo 'create';?>">
<input type="hidden" name="target" value="<?php echo care2x_h($target); ?>">
<?php echo createCssSubmitButton($LDSave,'','',array('title'=>$LDSaveData)); ?>

</form>
