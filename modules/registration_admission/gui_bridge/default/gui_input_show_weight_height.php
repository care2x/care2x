<?php foreach(array('weight','wt_notes','height','ht_notes','head_c','hc_notes','measured_by','msr_date') as $v) if(!isset($$v)) $$v=''; ?>

<script language="JavaScript">
<!-- Script Begin
function chkform(d) {
	if(d.msr_date.value==""){
		alert(<?php echo json_encode($LDPlsEnterDate ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.msr_date.focus();
		return false;
	}else if(d.weight.value==""&&d.height.value==""&&d.head_c.value==""){
		alert(<?php echo json_encode($LDPlsEnterValue ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		return false;
	}else if(isNaN(d.weight.value)){
		d.height.focus(); // patch for Konqueror
		alert(<?php echo json_encode($LDEntryInvalidChar ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.weight.focus();
		return false;
	}else if(d.weight.value<0){
		d.height.focus(); // patch for Konqueror
		alert(<?php echo json_encode($LDNotNegValue ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.weight.focus();
		return false;
	}else if(isNaN(d.height.value)){
		d.weight.focus(); // patch for Konqueror
		alert(<?php echo json_encode($LDEntryInvalidChar ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.height.focus();
		return false;
	}else if(d.height.value<0){
		d.weight.focus(); // patch for Konqueror
		alert(<?php echo json_encode($LDNotNegValue ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.height.focus();
		return false;
	}else if(isNaN(d.head_c.value)){
		d.weight.focus(); // patch for Konqueror
		alert(<?php echo json_encode($LDEntryInvalidChar ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.head_c.focus();
		return false;
	}else if(d.head_c.value<0){
		d.weight.focus(); // patch for Konqueror
		alert(<?php echo json_encode($LDNotNegValue ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.head_c.focus();
		return false;
	}else if(d.measured_by.value==""){
		alert(<?php echo json_encode($LDPlsEnterFullName ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.measured_by.focus();
		return false;
	}else{
		return true;
	}
}
//  Script End -->
</script>

<form method="post" name="wtht_form" onSubmit="return chkform(this)">
 <table border=0 cellpadding=2 width=100%>
   <tr bgcolor="#f6f6f6">
     <td><font color=red>*</font><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDDate; ?></td>
     <td colspan=3>
	 	<?php
			//gjergji : new calendar
			require_once ('../../js/jscalendar/calendar.php');
			$calendar = new DHTML_Calendar('../../js/jscalendar/', $lang, 'calendar-system', true);
			$calendar->load_files();

			echo $calendar->show_calendar($calendar,$date_format,'msr_date');
			//gjergji : end
		?>
	 </td>
   </tr>
<!--    <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDTime; ?></td>
     <td><input type="text" name="msr_time" size=10 maxlength=5 ></td>
   </tr>
 -->
   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDType; ?></td>
     <td><font color=red>*</font><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDUnit.' '.$LDValue; ?></td>
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDUnit.' '.$LDType; ?></td>
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo "$LDNotes ($LDOptional)"; ?></td>
   </tr>

   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial"><?php echo $LDWeight; ?></td>
     <td><FONT SIZE=-1  FACE="Arial"><input type="text" name="weight" size=10 maxlength=10 value="<?php echo care2x_h($weight); ?>"></td>
     <td><FONT SIZE=-1  FACE="Arial">
	 <select name="wt_unit_nr">
		<?php
			foreach($unit_types as $x=>$v){
				echo '<option value="'.(int)($v['nr']).'"';
				if($v['nr']==$wt_unit_nr) echo 'selected';
				echo '>';
				if(isset(${$v['LD_var']})&&!empty(${$v['LD_var']})) echo ${$v['LD_var']};
					else echo care2x_h($v['name']);
				echo '</option>
				';
			}
			reset($unit_types);
		?>
        </select>
	 </td>
     <td><FONT SIZE=-1  FACE="Arial"><input type="text" name="wt_notes" size=40 maxlength=60 value="<?php echo care2x_h($wt_notes); ?>"></td>
   </tr>

   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial"><?php echo $LDHeight; ?></td>
     <td><FONT SIZE=-1  FACE="Arial"><input type="text" name="height" size=10 maxlength=10 value="<?php echo care2x_h($height); ?>"></td>
     <td><FONT SIZE=-1  FACE="Arial">
	 <select name="ht_unit_nr">
		<?php
			foreach($unit_types as $x=>$v){
				echo '<option value="'.(int)($v['nr']).'"';
				if($v['nr']==$ht_unit_nr) echo 'selected';
				echo '>';
				if(isset(${$v['LD_var']})&&!empty(${$v['LD_var']})) echo ${$v['LD_var']};
					else echo care2x_h($v['name']);
				echo '</option>
				';
			}
			reset($unit_types);
		?>
         </select>
	 </td>
     <td><FONT SIZE=-1  FACE="Arial"><input type="text" name="ht_notes" size=40 maxlength=60 value="<?php echo care2x_h($ht_notes); ?>"></td>
   </tr>

   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" ><?php echo $LD['head_circumference']; ?></td>
     <td><FONT SIZE=-1  FACE="Arial"><input type="text" name="head_c" size=10 maxlength=10 value="<?php echo care2x_h($head_c); ?>"></td>
     <td><FONT SIZE=-1  FACE="Arial">
	 	 <select name="hc_unit_nr">
		<?php
			foreach($unit_types as $x=>$v){
				echo '<option value="'.(int)($v['nr']).'"';
				if($v['nr']==$hc_unit_nr) echo 'selected';
				echo '>';
				if(isset(${$v['LD_var']})&&!empty(${$v['LD_var']})) echo ${$v['LD_var']};
					else echo care2x_h($v['name']);
				echo '</option>
				';
			}
		?>
         </select>
</td>
     <td><FONT SIZE=-1  FACE="Arial"><input type="text" name="hc_notes" size=40 maxlength=60 value="<?php echo care2x_h($hc_notes); ?>"></td>
   </tr>
<!--  wt = 6, ht= 7 -->
   <tr bgcolor="#f6f6f6">
     <td colspan=4>&nbsp;</td>
   </tr>
   <tr bgcolor="#f6f6f6">
     <td><font color=red>*</font><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDMeasuredBy; ?></td>
     <td colspan=3><input type="text" name="measured_by" size=50 maxlength=60 value="<?php echo (care2x_h($_SESSION['sess_user_name'] ?? '')); ?>"></td>
   </tr>
 </table>
<input type="hidden" name="encounter_nr" value="<?php echo ((int)($_SESSION['sess_en'] ?? '')); ?>">
<input type="hidden" name="pid" value="<?php echo ((int)($_SESSION['sess_pid'] ?? '')); ?>">
<!--<input type="hidden" name="modify_id" value="<?php echo (care2x_h($_SESSION['sess_user_name'] ?? '')); ?>">
<input type="hidden" name="create_id" value="<?php echo (care2x_h($_SESSION['sess_user_name'] ?? '')); ?>">-->
<!-- <input type="hidden" name="create_time" value="<?php echo care2x_h(date('YmdHis')); ?>">
 -->
<input type="hidden" name="mode" value="create">
<input type="hidden" name="target" value="<?php echo care2x_h($target); ?>">
<input type="hidden" name="history" value="Created: <?php echo care2x_h(date('Y-m-d H:i:s')); ?> : <?php echo (care2x_h($_SESSION['sess_user_name'] ?? ''))."\n"; ?>">
<?php echo createCssSubmitButton($LDSave,'','',array('title'=>$LDSaveData)); ?>

</form>
