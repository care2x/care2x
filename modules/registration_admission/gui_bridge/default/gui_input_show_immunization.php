<?php
$type = $type ?? '';
include_once($root_path.'include/care_api_classes/class_immunization.php');
if(!isset($imm_obj)) $imm_obj=new Immunization;
$imm_types=$imm_obj->getAppTypes();
?>
<script language="JavaScript">
<!-- Script Begin
function chkform(d) {
	if(d.date.value==""){
		alert(<?php echo json_encode($LDPlsEnterDate ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.date.focus();
		return false;
	}else if(d.type.value==""){
		alert(<?php echo json_encode($LDPlsEnterMedType ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.type.focus();
		return false;
	}else if(d.medicine.value==""){
		alert(<?php echo json_encode($LDPlsEnterMedicine ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.medicine.focus();
		return false;
	}else if(d.dosage.value==""){
		alert(<?php echo json_encode($LDPlsEnterDosage ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.dosage.focus();
		return false;
	}else if(d.application_type_nr.value==""){
		alert(<?php echo json_encode($LDPlsSelectAppType ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.application_type_nr.focus();
		return false;
	}else if(d.application_by.value==""){
		alert(<?php echo json_encode($LDPlsEnterFullName ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.application_by.focus();
		return false;
	}else{
		return true;
	}
}

</script><script language="javascript" src="<?php echo $root_path; ?>js/care2x-search-modal.js?v=<?php echo @filemtime($root_path.'js/care2x-search-modal.js'); ?>"></script><script language="javascript"><!--
function popSearchWin(target,obj_val,obj_name){
	urlholder="./data_search.php<?php echo URL_REDIRECT_APPEND; ?>&modal=1&target="+target+"&obj_val="+obj_val+"&obj_name="+obj_name;
	care2xOpenSearchModal(urlholder);
}

//  Script End -->
</script>

<form method="post" name="reportform" onSubmit="return chkform(this)">
 <table border=0 cellpadding=2 width=100%>
   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDDate; ?></td>
     <td>
	 	 <?php
			//gjergji : new calendar
			require_once ('../../js/jscalendar/calendar.php');
			$calendar = new DHTML_Calendar('../../js/jscalendar/', $lang, 'calendar-system', true);
			$calendar->load_files();

			$date = $date ?? '';
			echo $calendar->show_calendar($calendar,$date_format,'date',$date);
		?>
	</td>
   </tr>
   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDType; ?></td>
     <td><input type="text" name="type" size=40 maxlength=60 alue="<?php echo care2x_h($type); ?>" >
	     	<a href="javascript:popSearchWin('immunization','reportform.nr','reportform.type')"><img <?php echo createComIcon($root_path,'b-write_addr.gif','0','',TRUE) ?>></a></td>
   </tr>
   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDMedicine; ?></td>
     <td><input type="text" name="medicine" size=50 maxlength=60></td>
   </tr>
   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDDosage; ?></td>
     <td><input type="text" name="dosage" size=50 maxlength=60></td>
   </tr>
   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDTiter; ?></td>
     <td><input type="text" name="titer" size=10 maxlength=10></td>
   </tr>
   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDRefreshDate; ?></td>
     <td>
	 	 <?php
			//gjergji : new calendar
			echo $calendar->show_calendar($calendar,$date_format,'refresh_date');
			//gjergji : end
		?>
	 </td>
   </tr>
   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDAppType; ?></td>
     <td><select name="application_type_nr">
         	<option value=""></option>
		<?php
			foreach($imm_types as $x=>$v){
				echo '<option value="'.(int)($v['nr']).'">';
				if(isset(${$v['LD_var']})&&!empty(${$v['LD_var']})) echo ${$v['LD_var']};
					else echo care2x_h($v['name']);
				echo '</option>
				';
			}
		?>
         </select>
         </td>
   </tr>
   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDAppBy; ?></td>
     <td><input type="text" name="application_by" size=50 maxlength=60 value="<?php echo (care2x_h($_SESSION['sess_user_name'] ?? '')); ?>" readonly></td>
   </tr>
   <tr bgcolor="#f6f6f6">
     <td><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDNotes; ?></td>
     <td><textarea name="notes" cols=40 rows=3 wrap="physical"></textarea>
         </td>
   </tr>
 </table>
<input type="hidden" name="encounter_nr" value="<?php echo ((int)($_SESSION['sess_en'] ?? '')); ?>">
<input type="hidden" name="pid" value="<?php echo ((int)($_SESSION['sess_pid'] ?? '')); ?>">
<input type="hidden" name="modify_id" value="<?php echo (care2x_h($_SESSION['sess_user_name'] ?? '')); ?>">
<input type="hidden" name="create_id" value="<?php echo (care2x_h($_SESSION['sess_user_name'] ?? '')); ?>">
<input type="hidden" name="create_time" value="null">
<input type="hidden" name="mode" value="create">
<input type="hidden" name="target" value="<?php echo care2x_h($target); ?>">
<input type="hidden" name="history" value="Created: <?php echo care2x_h(date('Y-m-d H:i:s')); ?> : <?php echo (care2x_h($_SESSION['sess_user_name'] ?? ''))."\n"; ?>">
<?php echo createCssSubmitButton($LDSave,'','',array('title'=>$LDSaveData)); ?>

</form>
