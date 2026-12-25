<?php
if(!$is_discharged){
?>

<script language="javascript">
<!-- Script Begin
function chkSickForm(f) {
	v=document.newform.dept_nr.value;
	if(v==""){
		alert(<?php echo json_encode($LDPlsSelectDept ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		return false;
	}else if(f.date_end.value==""){
		alert(<?php echo json_encode($LDPlsEnterEndDate ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		f.date_end.focus();
		return false;
	}else if(f.date_start.value==""){
		alert(<?php echo json_encode($LDPlsEnterStartDate ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		f.date_start.focus();
		return false;
	}else if(f.date_confirm.value==""){
		alert(<?php echo json_encode($LDPlsEnterConfirmDate ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		f.date_confirm.focus();
		return false;
	}else if(f.diagnosis.value==""){
		alert(<?php echo json_encode($LDPlsEnterDiagnosis ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		f.diagnosis.focus();
		return false;
	}else{
		f.dept_nr.value=v;
		return true;
	}
}
function chkNewForm(v) {
	if(v==""||v=="<?php echo (int)($dept_nr); ?>"){
		return false;
	}else{
		return true;
	}
}
//  Script End -->
</script>

<form name="sickform" onSubmit="return chkSickForm(this)" method="post">
<?php
# Prepare some values for the template
$TP_insco_1='ISKSH';
/*$TP_insco_2='BKK';
$TP_insco_3='KKH';
$TP_insco_4='TKK';
$TP_insco_5='HKH';
$TP_insco_6='BGG';*/

if($insurance){
	$TP_enc_insurance_name=care2x_h($insurance['name']);
	$TP_enc_insurance_nr=care2x_h($insurance['insurance_nr']);
	$TP_enc_insurance_subarea=care2x_h($insurance['sub_area']);
}


$TP_dept_sigstamp=nl2br(care2x_h($dept_sigstamp ?? ''));
$TP_care_logo=createLogo($root_path,'care_logo.gif','0','right');
$TP_date_birth=care2x_h(formatDate2Local($date_birth,$date_format));

//gjergji : new calendar
require_once ('../../js/jscalendar/calendar.php');
$calendar = new DHTML_Calendar('../../js/jscalendar/', $lang, 'calendar-system', true);
$calendar->load_files();

$TP_date_end= $calendar->show_calendar($calendar,$date_format,'date_end');
$TP_date_start= $calendar->show_calendar($calendar,$date_format,'date_start');
$TP_date_confirm= $calendar->show_calendar($calendar,$date_format,'date_confirm');
//gjergji : end

$TP_diagnosis='<textarea name="diagnosis" cols=40 rows=5 wrap="physical"></textarea>';

# Signature stamp of the department
# $dept is only the department record in mode=new; on the no-record
# path it may be the language $dept array or a string, so guard it.
$sick_dept=(isset($dept)&&is_array($dept)&&array_key_exists('sig_stamp',$dept))?$dept:array();
$TP_dept_sigstamp=nl2br(care2x_h($sick_dept['sig_stamp'] ?? ''));

# Logo of the department
$logobuff=$root_path.'uploads/logos_dept/dept_'.(int)($dept_nr ?? 0).'.'.($sick_dept['logo_mime_type'] ?? '');
if(file_exists($logobuff)){
	$TP_dept_logo=care2x_h($logobuff);
	# Check the logo dimensions
	$logosize=GetImageSize($logobuff);
	# If height > $logo_ht_limit, use limit
	if($logosize[1]>$logo_ht_limit) $TP_height='height='.care2x_h($logo_ht_limit);
		else $TP_height='height='.care2x_h($logosize[1]);
}else{
	$TP_dept_logo=$root_path.'gui/img/common/default/pixel.gif'; # Else output a transparent pixel
}


# Get the address of the hospital from the global config table
$glob_obj->getConfig('main_info_address');
$TP_main_address=nl2br(care2x_h($GLOBAL_CONFIG['main_info_address']));

# Load the template
$TP_sickform=$TP_obj->load('registration_admission/tp_show_sick_confirm.htm');
# Output template
# Pre-escape plain-data placeholders in the eval template (Stage 5)
$title=care2x_h($title ?? ''); $name_last=care2x_h($name_last ?? ''); $name_first=care2x_h($name_first ?? '');
care2x_echo_template($TP_sickform,get_defined_vars());
?>
<input type="hidden" name="sid" value="<?php echo $sid; ?>">
<input type="hidden" name="lang" value="<?php echo $lang; ?>">
<input type="hidden" name="dept_nr" value="<?php echo (int)($dept_nr); ?>">
<input type="hidden" name="mode" value="create">
<input type="hidden" name="target" value="<?php echo care2x_h($target); ?>">
<?php echo createCssSubmitButton($LDSave,'','',array('title'=>$LDSaveData)); ?>
</form>
<p>

<form method="post" name="newform" onSubmit="return chkNewForm(this.dept_nr.value)">
<img <?php echo createComIcon($root_path,'bul_arrowgrnlrg.gif','0','absmiddle'); ?>>
<?php echo $LDCreateNewForm; ?>
<select name="dept_nr">
	<option value=""></option>
	<?php
		foreach($dept_med as $x=>$v){
			echo '<option value="'.(int)($v['nr']).'" ';
			if($v['nr']==$dept_nr) echo 'selected';
			echo '>';
			if(isset(${$v['LD_var']}) && ${$v['LD_var']}) echo ${$v['LD_var']};
				else echo care2x_h($v['name_formal']);
			echo '</option>
			';
		}
	?></select>
<input type="hidden" name="sid" value="<?php echo $sid; ?>">
<input type="hidden" name="lang" value="<?php echo $lang; ?>">
<input type="hidden" name="encounter_nr" value="<?php echo ((int)($_SESSION['sess_en'] ?? '')); ?>">
<input type="hidden" name="pid" value="<?php echo ((int)($_SESSION['sess_pid'] ?? '')); ?>">
<input type="hidden" name="mode" value="new">
<input type="hidden" name="target" value="<?php echo care2x_h($target); ?>">
<?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'nursing','LDGo','Go')); ?>
</form>
<?php
}else{
?>
<table border=0>
  <tr>
    <td><img <?php echo createMascot($root_path,'mascot1_r.gif','0','absmiddle') ?>></td>
    <td><font color="#000099" SIZE=3  FACE="verdana,Arial"> <b>
	<?php
		echo $norecordyet;
	?></b></font>
	</td>
  </tr>
</table>
<?php
}
?>
