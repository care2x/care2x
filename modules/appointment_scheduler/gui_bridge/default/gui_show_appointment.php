<?php
$bgimg='tableHeader_gr.gif';
$tbg= 'background="'.$root_path.'gui/img/common/'.$theme_com_icon.'/'.$bgimg.'"';
?>
<script language="">
<!-- Script Begin
function cancelAppointment(nr) {
	if(confirm('<?php echo $LDSureCancelAppt; ?>')){
		if(reason=prompt('<?php echo $LDEnterCancelReason; ?>','')){
			var f=document.createElement('form');f.method='post';f.action='<?php echo $thisfile.URL_REDIRECT_APPEND; ?>';
			var fields={mode:'appt_cancel',nr:nr,reason:reason,pid:'<?php echo (int)($_SESSION['sess_pid'] ?? 0); ?>',target:'<?php echo care2x_h((string)($target ?? '')); ?>',currYear:'<?php echo care2x_h((string)($currYear ?? '')); ?>',currMonth:'<?php echo care2x_h((string)($currMonth ?? '')); ?>',currDay:'<?php echo care2x_h((string)($currDay ?? '')); ?>',care2x_csrf_token:'<?php echo care2x_csrf_token(); ?>'};
			for(var k in fields){var i=document.createElement('input');i.type='hidden';i.name=k;i.value=fields[k];f.appendChild(i);}
			document.body.appendChild(f);f.submit();
		}
	}
}
function checkApptDate(d){
	/* Confirm only; the Admit form POSTs pid/encounter_class_nr/
	   appt_nr (row values, never sess_pid). POST lets
	   aufnahme_start.php complete the appointment when the
	   patient already has an open encounter, CSRF-checked. */
	if(d=="<?php echo date('Y-m-d'); ?>") return true;
	return confirm("<?php echo $LDAppointNotToday.'\n'.$LDSureAdmitAppoint; ?>");
}

//  Script End -->
</script>

<table border=0 cellpadding=3 cellspacing=1 width=100%>
  <tr class="wardlisttitlerow">
    <td <?php echo $tbg; ?>><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo "$LDDate/$LDTime/$LDDetails"; ?></td>
    <td <?php echo $tbg; ?>><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDPatient; ?></td>
    <td <?php echo $tbg; ?>><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDAppointments; ?></td>
    <td <?php echo $tbg; ?> colspan=2><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDStatus; ?></td>
  </tr>
<?php
$toggle=0;
/* Get department info */
while($row=$result->FetchRow()){
	if(($row['urgency']==7)&&($row['appt_status']=='pending')){
		$bgc='hilite';
	}else{
		if($toggle) $bgc='wardlistrow2';
			else $bgc='wardlistrow1';
	}
	$toggle=!$toggle;
	$dept=$dept_obj->getDeptAllInfo($row['to_dept_nr']);
	if($row['appt_status']=='cancelled') $tc='#9f9f9f';
		else $tc='';
?>

  <tr   class="<?php echo $bgc; ?>" >
    <td><FONT SIZE=-1  FACE="Arial" color="<?php echo $tc; ?>"><?php echo @formatDate2Local($row['date'],$date_format); ?></td>
    <td rowspan=4 valign="top"><FONT SIZE=-1  FACE="Arial" color="<?php echo $tc; ?>"><font color="<?php if(empty($tc)) echo '#0000cc'; else echo $tc; ?>"><b>
	<a href="<?php echo $root_path.'modules/registration_admission/patient_register_show.php'.URL_APPEND.'&pid='.$row['pid']; ?>" title="<?php echo "$LDRegistration: $LDClk2Show" ?>">
	<?php
		echo ucfirst($row['name_last']).'</b></font>, '.ucfirst($row['name_first']).'<br>';
		echo @formatDate2Local($row['date_birth'],$date_format);

		if($row['death_date']&&$row['death_date']!=DBF_NODATE){
			echo '&nbsp;<img '.createComIcon($root_path,'blackcross_sm.gif','0','',TRUE).'>&nbsp;'.@formatDate2Local($row['death_date'],$date_format).'</font>';
		}

		echo '<br>';
		# Show sex icons
		switch($row['sex']){
			case 'f': echo '<img '.$img_female.'>'; break;
			case 'm': echo '<img '.$img_male.'>'; break;
			default: echo '&nbsp;'; break;
		}
	?>
	</a>
	</td>
    <td rowspan=4 valign="top"><FONT SIZE=-1  FACE="Arial" color="<?php echo $tc; ?>">
	<?php
		echo nl2br($row['purpose']);
		if($row['appt_status']=='cancelled'){
			echo '<br>______________________<br>'.$LDCancelReason.'<br>'.nl2br($row['cancel_reason']);
		}
	?>
	</td>
    <td><FONT SIZE=1  FACE="Arial" color="<?php echo $tc; ?>">
	 <?php
	if($row['appt_status']!='cancelled'){
		if($row['appt_status']=='done'){
			$urg_img='check-r.gif';
		}else{
			$urg_img='level_'.$row['urgency'].'.gif';
		}
		echo '<img '.createComIcon($root_path,$urg_img,'0','absmiddle',TRUE).'>';
	?>
<?php
		if($row['appt_status']=='done' && $row['encounter_nr']){
			echo '<a href="'.$root_path.'modules/registration_admission/aufnahme_daten_zeigen.php'.URL_APPEND.'&encounter_nr='.$row['encounter_nr'].'&origin=appt&target='.$target.'">'.$row['encounter_nr'].'</a>';
		}
	}else{
		echo '&nbsp;';
	}
	?>

	</td>
    <td rowspan=4 valign="top">
	<?php
		if($row['appt_status']=='pending'){
			if(!$row['death_date']||$row['death_date']==DBF_NODATE){
	?>
	<?php echo createCssButton(care2xLangLabel($root_path,$lang,'specials','LDEdit','Edit'),$editorfile.URL_APPEND.'&pid='.$row['pid'].'&target=&mode=select&nr='.$row['nr']); ?> <br>
<!-- 	<a href="<?php echo $root_path.'modules/registration_admission/aufnahme_start.php'.URL_APPEND; ?>&pid=<?php echo $row['pid'] ?>&origin=patreg_reg&encounter_class_nr=<?php echo $row['encounter_class_nr']; ?>&appt_nr=<?php echo $row['nr']; ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDAdmit','Admit'),''); ?></a> <br>
 -->		<form method="post" action="<?php echo $root_path.'modules/registration_admission/aufnahme_start.php'.URL_APPEND; ?>" onsubmit="return checkApptDate('<?php echo $row['date'] ?>')" style="display:inline">
		<input type="hidden" name="pid" value="<?php echo (int)$row['pid'] ?>">
		<input type="hidden" name="origin" value="patreg_reg">
		<input type="hidden" name="encounter_class_nr" value="<?php echo (int)$row['encounter_class_nr'] ?>">
		<input type="hidden" name="current_dept_nr" value="<?php echo (int)($row['to_dept_nr'] ?? 0) ?>">
		<input type="hidden" name="appt_nr" value="<?php echo (int)$row['nr'] ?>">
		<?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDAdmit','Admit')); ?>
		</form> <br>

	<?php
			}
	?>
	<?php echo createCssButton(care2xLangLabel($root_path,$lang,'aufnahme','LDCancelAppt','Cancel appt.'),'javascript:cancelAppointment('.$row['nr'].')'); ?>
	<?php
		}else{
			echo '&nbsp;';
		}
	?>
	</td>
  </tr>
  <tr   class="<?php echo $bgc; ?>" >
    <td><FONT SIZE=-1  FACE="Arial" color="<?php echo $tc; ?>"><?php echo $row['time']; ?></td>
    <td><FONT SIZE=-1  FACE="Arial" color="<?php echo $tc; ?>">
		<?php
			$buffer='LD'.$row['appt_status'];
			if(isset(${$buffer})&&!empty(${$buffer})) echo ${$buffer}; else echo $row['appt_status'];
		?>
	</td>
	</tr>
  <tr  class="<?php echo $bgc; ?>" >
    <td><FONT SIZE=-1  FACE="Arial" color="<?php echo $tc; ?>">
	<?php
		if(isset(${$dept['LD_var']})&&!empty(${$dept['LD_var']})) echo ${$dept['LD_var']};
			else echo $dept['name_formal'];
	?></td>
    <td><FONT SIZE=-1  FACE="Arial" color="<?php echo $tc; ?>">
	<?php
		if($row['remind']&&$row['appt_status']=='pending'){
			if($row['remind_email']) echo '<img '.createComIcon($root_path,'email.gif','0','',TRUE).'> ';
			if($row['remind_mail']) echo '<img '.createComIcon($root_path,'print.gif','0','',TRUE).'> ';
			if($row['remind_phone']) echo '<img '.createComIcon($root_path,'violet_phone_2.gif','0','',TRUE).'> ';
		}
		 ?></td>
  </tr>
  <tr  class="<?php echo $bgc; ?>" >
    <td><FONT SIZE=-1  FACE="Arial" color="<?php echo $tc; ?>"><?php echo $row['to_staff_name']; ?></td>
    <td><FONT SIZE=-1  FACE="Arial" color="<?php echo $tc; ?>">
	<?php
		$buf=$enc_class[$row['encounter_class_nr']]['LD_var'];
		 if (isset(${$buf})&&!empty(${$buf})) echo ${$buf};
    		else echo  $enc_class[$row['encounter_class_nr']]['name'];
	?>
	</td>
  </tr>

<?php
}
?>
</table>

