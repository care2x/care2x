<?php
if($parent_admit) $bgimg='tableHeaderbg3.gif';
	else $bgimg='tableHeader_gr.gif';
$tbg= 'background=\"'.care2x_h($root_path.'gui/img/common/'.$theme_com_icon.'/'.$bgimg).'\"';

# Prepare the encounter classes into an array
if(is_object($encounter_classes)){
	while($ec_row=$encounter_classes->FetchRow()) $enc_class[$ec_row['class_nr']]=$ec_row;
}

?>
<script language="javascript">
<!-- Script Begin
function cancelAppointment(nr) {
	if(confirm(<?php echo json_encode($LDSureCancelAppt ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>)){
		if(reason=prompt(<?php echo json_encode($LDEnterCancelReason ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>,'')){
			var f=document.createElement('form');f.method='post';f.action='<?php echo $thisfile.URL_REDIRECT_APPEND; ?>';
			var fields={mode:'appt_cancel',nr:nr,reason:reason,pid:'<?php echo (int)($_SESSION['sess_pid'] ?? 0); ?>',target:'<?php echo care2x_h((string)($target ?? '')); ?>',currYear:'<?php echo care2x_h((string)($currYear ?? '')); ?>',currMonth:'<?php echo care2x_h((string)($currMonth ?? '')); ?>',currDay:'<?php echo care2x_h((string)($currDay ?? '')); ?>',care2x_csrf_token:'<?php echo care2x_csrf_token(); ?>'};
			for(var k in fields){var i=document.createElement('input');i.type='hidden';i.name=k;i.value=fields[k];f.appendChild(i);}
			document.body.appendChild(f);f.submit();
		}
	}
}
function checkApptDate(d){
	/* Confirm only; Admit form POSTs row pid/class/appt_nr.
	   See appointment_scheduler copy of this file. */
	if(d=="<?php echo care2x_h(date('Y-m-d')); ?>") return true;
	return confirm(<?php echo json_encode(($LDAppointNotToday ?? '')."\n".($LDSureAdmitAppoint ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
}
//  Script End -->
</script>

<table border=0 cellpadding=3 cellspacing=1 width=100% class="frame">
  <tr class="reg_list_titlebar">
    <td><?php echo "$LDDate/$LDTime/$LDDetails"; ?></td>
    <td><?php echo $LDAppointments; ?></td>
    <td colspan=2><?php echo $LDStatus; ?></td>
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
		else $tc='#000000';
?>

  <tr   class="<?php echo care2x_h($bgc); ?>" >
    <td><FONT SIZE=-1  FACE="Arial" color="<?php echo care2x_h($tc); ?>"><?php echo care2x_h(@formatDate2Local($row['date'],$date_format)); ?></td>
    <td rowspan=4 valign="top"><FONT SIZE=-1  FACE="Arial" color="<?php echo care2x_h($tc); ?>">
	<?php
		echo nl2br(care2x_h($row['purpose']));
		if($row['appt_status']=='cancelled'){
			echo '<br>______________________<br>'.$LDCancelReason.'<br>'.nl2br(care2x_h($row['cancel_reason']));
		}
	?>
	</td>
    <td><FONT SIZE=1  FACE="Arial" color="<?php echo care2x_h($tc); ?>">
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
			echo '<a href="'.$root_path.'modules/registration_admission/aufnahme_daten_zeigen.php'.URL_APPEND.'&encounter_nr='.(int)($row['encounter_nr']).'&origin=appt&target='.care2x_h(rawurlencode((string)($target ?? ''))).'">'.(int)($row['encounter_nr']).'</a>';
		}
	}else{
		echo '&nbsp;';
	}
	?>
	</td>
    <td rowspan=4>
		<?php
		if($row['appt_status']=='pending'){
			if(!$death_date||$death_date==$dbf_nodate){
	?>
	<?php echo createCssButton($LDUpdate,$thisfile.URL_APPEND.'&pid='.((int)($_SESSION['sess_pid'] ?? '')).'&target='.rawurlencode((string)$target).'&mode=select&nr='.(int)$row['nr'],array('title'=>$LDUpdate)); ?> <br>
	<form method="post" action="<?php echo $root_path.'modules/registration_admission/aufnahme_start.php'.URL_APPEND; ?>" onsubmit="return checkApptDate(<?php echo json_encode((string)($row['date'] ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>)" style="display:inline">
	<input type="hidden" name="pid" value="<?php echo (int)($row['pid'] ?? 0) ?>">
	<input type="hidden" name="origin" value="patreg_reg">
	<input type="hidden" name="encounter_class_nr" value="<?php echo (int)$row['encounter_class_nr'] ?>">
	<input type="hidden" name="current_dept_nr" value="<?php echo (int)($row['to_dept_nr'] ?? 0) ?>">
	<input type="hidden" name="appt_nr" value="<?php echo (int)$row['nr'] ?>">
	<?php echo createCssSubmitButton($LDAdmit,'','',array('title'=>$LDAdmit)); ?>
	</form> <br>
	<?php
			}
	?>
	<?php echo createCssButton($LDCancel,'javascript:cancelAppointment('.(int)$row['nr'].')',array('title'=>$LDCancel)); ?>
	<?php
		}else{
			echo '&nbsp;';
		}
	?>
	</td>
  </tr>

  <tr   class="<?php echo care2x_h($bgc); ?>" >
    <td><FONT SIZE=-1  FACE="Arial" color="<?php echo care2x_h($tc); ?>"><?php echo care2x_h($row['time']); ?></td>
    <td><FONT SIZE=-1  FACE="Arial" color="<?php echo care2x_h($tc); ?>">
		<?php
			$buffer='LD'.$row['appt_status'];
			if(isset(${$buffer})&&!empty(${$buffer})) echo ${$buffer}; else echo care2x_h($row['appt_status']);
		?>
	</td>
  </tr>
  <tr  class="<?php echo care2x_h($bgc); ?>" >
    <td><FONT SIZE=-1  FACE="Arial" color="<?php echo care2x_h($tc); ?>">
	<?php
		if(isset(${$dept['LD_var']})&&!empty(${$dept['LD_var']})) echo ${$dept['LD_var']};
			else echo care2x_h($dept['name_formal']);
	?></td>
    <td><FONT SIZE=-1  FACE="Arial" color="<?php echo care2x_h($tc); ?>">
	<?php
		if($row['remind']&&$row['appt_status']=='pending'){
			if($row['remind_email']) echo '<img '.createComIcon($root_path,'email.gif','0','',TRUE).'> ';
			if($row['remind_mail']) echo '<img '.createComIcon($root_path,'print.gif','0','',TRUE).'> ';
			if($row['remind_phone']) echo '<img '.createComIcon($root_path,'violet_phone_2.gif','0','',TRUE).'> ';
		}
		 ?></td>
  </tr>
  <tr  class="<?php echo care2x_h($bgc); ?>" >
    <td><FONT SIZE=-1  FACE="Arial" color="<?php echo care2x_h($tc); ?>"><?php echo care2x_h($row['to_staff_name']); ?></td>
    <td><FONT SIZE=-1  FACE="Arial" color="<?php echo care2x_h($tc); ?>">
	<?php
	if (isset($enc_class[$row['encounter_class_nr']]['LD_var'])) {
		$buf=$enc_class[$row['encounter_class_nr']]['LD_var'];
		 if (isset(${$buf})&&!empty(${$buf})) echo ${$buf};
    		else echo  care2x_h($enc_class[$row['encounter_class_nr']]['name']);
    }
	?>

	&nbsp;
	</td>
  </tr>

<?php
}
?>
</table>
<?php

if(!$death_date||$death_date == DBF_NODATE){
?>
<?php echo createCssButton($LDScheduleNewAppointment,$thisfile.URL_APPEND.'&pid='.((int)($_SESSION['sess_pid'] ?? '')).'&target='.rawurlencode((string)($target ?? '')).'&mode=new',array('class'=>'care2x-option-ajax-link')); ?>
<?php
}
?>
