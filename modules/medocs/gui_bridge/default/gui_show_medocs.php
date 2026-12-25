<?php
$is_discharged = $is_discharged ?? '';
$returnfile=($_SESSION['sess_file_return'] ?? '');

# Start Smarty templating here
 /**
 * LOAD Smarty
 */
 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('common');

if($parent_admit) $sTitleNr= (($_SESSION['sess_full_en'] ?? ''));
	else $sTitleNr = (($_SESSION['sess_full_pid'] ?? ''));

# Title in the toolbar
 $smarty->assign('sToolbarTitle',$page_title.' '.care2x_h($encounter_nr ?? ''));

 # href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('submenu1.php','$LDPatientRegister')");

 $smarty->assign('breakfile',care2x_h($breakfile ?? ''));

 # Window bar title
 $smarty->assign('title',$page_title.' '.care2x_h($encounter_nr ?? ''));

 # Onload Javascript code
 $smarty->assign('sOnLoadJs',"if (window.focus) window.focus();");

 # href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('medocs_entry.php')");

  # href for return button
 $smarty->assign('pbBack',care2x_h($returnfile.URL_APPEND.'&pid='.rawurlencode((string)($_SESSION['sess_pid'] ?? '')).'&target='.rawurlencode((string)($target ?? '')).'&mode=show&type_nr='.rawurlencode((string)($type_nr ?? ''))));


# Buffer extra javascript code

ob_start();

?>

<script  language="javascript">
<!--

<?php require($root_path.'include/core/inc_checkdate_lang.php'); ?>

function popRecordHistory(table,pid) {
	urlholder="./record_history.php<?php echo URL_REDIRECT_APPEND; ?>&table="+table+"&pid="+pid;
	HISTWIN<?php echo $sid ?>=window.open(urlholder,"histwin<?php echo $sid ?>","menubar=no,width=400,height=550,resizable=yes,scrollbars=yes");
}

-->
</script>
<?php

$sTemp = ob_get_contents();
ob_end_clean();
$smarty->append('JavaScript',$sTemp);

require('./gui_bridge/default/gui_tabs_medocs.php');

if($enc_obj->Is_Discharged()){

	$smarty->assign('is_discharged',TRUE);
	$smarty->assign('sWarnIcon',"<img ".createComIcon($root_path,'warn.gif','0','absmiddle').">");
	$smarty->assign('sDischarged',$LDPatientIsDischarged);

}

# Set the table columns´ classes
$smarty->assign('sClassItem','class="adm_item"');
$smarty->assign('sClassInput','class="adm_input"');

$smarty->assign('LDCaseNr',$LDAdmitNr);

$smarty->assign('sEncNrPID',care2x_h($_SESSION['sess_en'] ?? ''));

$smarty->assign('img_source',"<img $img_source>");

$smarty->assign('LDTitle',$LDTitle);
$title = $title ?? '';
$smarty->assign('title',$title);
$smarty->assign('LDLastName',$LDLastName);
$name_last = $name_last ?? '';
$smarty->assign('name_last',$name_last);
$smarty->assign('LDFirstName',$LDFirstName);
$name_first = $name_first ?? '';
$smarty->assign('name_first',$name_first);

# If person is dead show a black cross and assign death date

$death_date = $death_date ?? '';
if($death_date && $death_date != DBF_NODATE){
	$smarty->assign('sCrossImg','<img '.createComIcon($root_path,'blackcross_sm.gif','0').'>');
	$smarty->assign('sDeathDate',care2x_h(@formatDate2Local($death_date,$date_format)));
}

	# Set a row span counter, initialize with 7
	$iRowSpan = 7;

	$name_2 = $name_2 ?? '';
	if(!empty($GLOBAL_CONFIG['patient_name_2_show'])&&$name_2){
		$smarty->assign('LDName2',$LDName2);
		$smarty->assign('name_2',$name_2);
		$iRowSpan++;
	}

	$name_3 = $name_3 ?? '';
	if(!empty($GLOBAL_CONFIG['patient_name_3_show'])&&$name_3){
		$smarty->assign('LDName3',$LDName3);
		$smarty->assign('name_3',$name_3);
		$iRowSpan++;
	}

	$name_middle = $name_middle ?? '';
	if(!empty($GLOBAL_CONFIG['patient_name_middle_show'])&&$name_middle){
		$smarty->assign('LDNameMid',$LDNameMid);
		$smarty->assign('name_middle',$name_middle);
		$iRowSpan++;
	}

$smarty->assign('sRowSpan',"rowspan=\"$iRowSpan\"");

$smarty->assign('LDBday',$LDBday);
$smarty->assign('sBdayDate',care2x_h(@formatDate2Local(($date_birth ?? ''),$date_format)));

$smarty->assign('LDSex',$LDSex);
$sex = $sex ?? '';
if($sex=='m') $smarty->assign('sSexType',$LDMale);
	elseif($sex=='f') $smarty->assign('sSexType',$LDFemale);

$LDBloodGroup = $LDBloodGroup ?? '';
$smarty->assign('LDBloodGroup',$LDBloodGroup);
$blood_group = $blood_group ?? '';
if($blood_group){
	$buf='LD'.$blood_group;
	if(isset(${$buf})) $smarty->assign('blood_group',${$buf});
}

$smarty->assign('LDDate',$LDDate);
$LDDiagnosisMedocs = $LDDiagnosisMedocs ?? '';
$smarty->assign('LDDiagnosis',$LDDiagnosisMedocs);
$smarty->assign('LDTherapy',$LDTherapy);
$smarty->assign('LDDetails',$LDDetails);
$smarty->assign('LDBy',$LDBy);

$smarty->assign('LDExtraInfo',$LDExtraInfo);
$smarty->assign('LDInsurance',$LDInsurance);
$smarty->assign('LDGotMedAdvice',$LDGotMedAdvice);
$smarty->assign('LDYes',$LDYes);
$smarty->assign('LDNo',$LDNo);

if($mode=='show'){
	if($rows){

		# Set the document list template file

		$smarty->assign('sDocsBlockIncludeFile','medocs/docslist_frame.tpl');

		$smarty->assign('LDDetails',$LDDetails);

		$sTemp = '';
		$toggle=0;
					while($row=$result->FetchRow()){
				# Reset per-row plain-data assigns so a previous row's
				# values never leak into an empty field of this row.
				$smarty->assign('sDiagnosis','');
				$smarty->assign('sShortNotes','');
				$smarty->assign('sTherapy','');
				$smarty->assign('sAuthor','');
			if($toggle) $smarty->assign('sRowClass','class="wardlistrow2"');
				else $smarty->assign('sRowClass','class="wardlistrow1"');
			$toggle=!$toggle;
			if(!empty($row['date'])) $smarty->assign('sDate',care2x_h(@formatDate2Local($row['date'],$date_format)));
				else $smarty->assign('sDate','?');


			if(!empty($row['diagnosis'])) $smarty->assign('sDiagnosis',care2x_h(substr($row['diagnosis'],0,(int)($GLOBAL_CONFIG['medocs_text_preview_maxlen'] ?? 100))).'<br>');
			if(!empty($row['short_notes'])) $smarty->assign('sShortNotes','[ '.care2x_h($row['short_notes']).' ]');

			if(!empty($row['therapy'])) $smarty->assign('sTherapy',care2x_h(substr($row['therapy'],0,(int)($GLOBAL_CONFIG['medocs_text_preview_maxlen'] ?? 100))));

			$smarty->assign('sDetailsIcon','<a href="'.care2x_h($thisfile.URL_APPEND.'&pid='.rawurlencode((string)($_SESSION['sess_pid'] ?? '')).'&encounter_nr='.rawurlencode((string)($_SESSION['sess_en'] ?? '')).'&target='.rawurlencode((string)($target ?? '')).'&mode=details&type_nr='.rawurlencode((string)($type_nr ?? '')).'&nr='.(int)$row['nr']).'"><img '.createComIcon($root_path,'info3.gif','0').'></a>');
			$smarty->assign('sMakePdfIcon','<a href="'.care2x_h($root_path.'modules/pdfmaker/medocs/report.php'.URL_APPEND.'&enc='.rawurlencode((string)($_SESSION['sess_en'] ?? '')).'&mnr='.(int)$row['nr'].'&target='.rawurlencode((string)($target ?? ''))).'" target=_blank><img '.createComIcon($root_path,'pdf_icon.gif','0').'></a>');
			# Author column is staff_name in the installed schema
				# (personell_name kept as fallback alias).
				$smarty->assign('sAuthor',care2x_h($row['staff_name'] ?? $row['personell_name'] ?? ''));

			ob_start();
				$smarty->display('medocs/docslist_row.tpl');
				$sTemp = $sTemp.ob_get_contents();
			ob_end_clean();
		}

		$smarty->assign('sDocsListRows',$sTemp);

	}else{

		# Show no record prompt

		$smarty->assign('bShowNoRecord',TRUE);

		$smarty->assign('sMascotImg','<img '.createMascot($root_path,'mascot1_r.gif','0','absmiddle').'>');
		$smarty->assign('norecordyet',$norecordyet);

	}
}elseif($mode=='details'){

	$row=array_merge(array('aux_notes'=>'','short_notes'=>'','diagnosis'=>'','therapy'=>'','date'=>'','staff_name'=>'','personell_name'=>''),is_array($row ?? null)?$row:array());
	# Show the record details

	# Set the include file

	$smarty->assign('sDocsBlockIncludeFile','medocs/form.tpl');

	$smarty->assign('sExtraInfo',nl2br(care2x_h($row['aux_notes'])));

	if((stristr((string)$row['short_notes'],'marre_keshille_mjekesore')||stristr((string)$row['short_notes'],'got_medical_advice'))) $smarty->assign('sYesNo',$LDYes);
		else $smarty->assign('sYesNo',$LDNo);

	$smarty->assign('sDiagnosis',nl2br(care2x_h($row['diagnosis'])));
	$smarty->assign('sTherapy',nl2br(care2x_h($row['therapy'])));
	$smarty->assign('sDate',care2x_h(@formatDate2Local($row['date'],$date_format)));
	$smarty->assign('sAuthor',care2x_h($row['staff_name'] ?? $row['personell_name'] ?? ''));

# Create a new form for data entry

}else {

	# Create a new entry form

	# Set the include file

	$smarty->assign('sDocsBlockIncludeFile','medocs/form.tpl');

	# Set form table as active form
	$smarty->assign('bSetAsForm',TRUE);

	# Collect extra javascript

	ob_start();

?>


<script language="javascript">
<!-- Script Begin
function chkForm(d) {

	if(!d.short_notes[0].checked&&!d.short_notes[1].checked){
		alert(<?php echo json_encode($LDPlsMedicalAdvice ?? '',JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>);
		d.short_notes[0].focus();
		return false;
	}else if(d.text_diagnosis.value==""||d.text_diagnosis.value==" "){
		alert(<?php echo json_encode($LDPlsEnterDiagnosis ?? '',JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>);
		d.text_diagnosis.focus();
		return false;
	}else if(d.text_therapy.value==""||d.text_therapy.value==" "){
		alert(<?php echo json_encode($LDPlsEnterTherapy ?? '',JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>);
		d.text_therapy.focus();
		return false;
	}else if(d.date.value==""){
		alert(<?php echo json_encode($LDPlsEnterDate ?? '',JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>);
		d.date.focus();
		return false;
	}else if(d.personell_name.value==""){
		alert(<?php echo json_encode($LDPlsEnterFullName ?? '',JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>);
		d.personell_name.focus();
		return false;
	}else{
		return true;
	}

}
//  Script End -->
</script>

<?php

	$sTemp = ob_get_contents();
	ob_end_clean();

	$smarty->assign('sDocsJavaScript',$sTemp);
	$smarty->assign('sYesRadio',"<input type='radio' name='short_notes' value='marre_keshille_mjekesore'>");
	$smarty->assign('sNoRadio',"<input type='radio' name='short_notes' value=''>");

	//gjergji : new calendar
	require_once ('../../js/jscalendar/calendar.php');
	$calendar = new DHTML_Calendar('../../js/jscalendar/', $lang, 'calendar-system', true);
	$calendar->load_files();
	$smarty->assign('sDateMiniCalendar',$calendar->show_calendar($calendar,$date_format,'date'));
	//end gjergji
	$smarty->assign('TP_user_name',care2x_h($_SESSION['sess_user_name'] ?? ''));

	# Collect hidden inputs

	ob_start();

?>
<input type="hidden" name="encounter_nr" value="<?php echo care2x_h($_SESSION['sess_en'] ?? ''); ?>">
<input type="hidden" name="pid" value="<?php echo care2x_h($_SESSION['sess_pid'] ?? ''); ?>">
<input type="hidden" name="modify_id" value="<?php echo care2x_h($_SESSION['sess_user_name'] ?? ''); ?>">
<input type="hidden" name="create_id" value="<?php echo care2x_h($_SESSION['sess_user_name'] ?? ''); ?>">
<input type="hidden" name="create_time" value="null">
<input type="hidden" name="mode" value="create">
<input type="hidden" name="target" value="<?php echo care2x_h($target ?? ''); ?>">
<input type="hidden" name="edit" value="<?php echo care2x_h($edit ?? ''); ?>">
<input type="hidden" name="is_discharged" value="<?php echo care2x_h($is_discharged ?? ''); ?>">
<?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save')); ?>
<?php

	$sTemp = ob_get_contents();
	ob_end_clean();

	$smarty->assign('sHiddenInputs',$sTemp);

}


if(($mode=='show'||$mode=='details')&&!$enc_obj->Is_Discharged()){

	$smarty->assign('sNewLinkIcon','<img '.createComIcon($root_path,'bul_arrowgrnlrg.gif','0','absmiddle').'>');
	$smarty->assign('sNewRecLink','<a href="'.care2x_h($thisfile.URL_APPEND.'&pid='.rawurlencode((string)($_SESSION['sess_pid'] ?? '')).'&encounter_nr='.rawurlencode((string)($_SESSION['sess_en'] ?? '')).'&target='.rawurlencode((string)($target ?? '')).'&mode=new&type_nr='.rawurlencode((string)($type_nr ?? ''))).'">'.$LDEnterNewRecord.'</a>');

	if($mode=='details'){
		$smarty->assign('sPdfLinkIcon','<img '.createComIcon($root_path,'icon_acro.gif','0','absmiddle').'>');
		$smarty->assign('sMakePdfLink','<a href="'.care2x_h($root_path.'modules/pdfmaker/medocs/report.php'.URL_APPEND.'&enc='.rawurlencode((string)($_SESSION['sess_en'] ?? '')).'&mnr='.(int)($nr ?? 0).'&target='.rawurlencode((string)($target ?? ''))).'" target=_blank>'.$LDPrintPDFDoc.'</a>');
	}
}
$nolist = $nolist ?? '';
if(($mode!='show'&&!$nolist) ||($mode=='show'&&$nolist&&$rows>1)){

	$smarty->assign('sListLinkIcon','<img '.createComIcon($root_path,'l-arrowgrnlrg.gif','0','absmiddle').'>');
	$smarty->assign('sListRecLink','<a href="'.care2x_h($thisfile.URL_APPEND.'&pid='.rawurlencode((string)($_SESSION['sess_pid'] ?? '')).'&encounter_nr='.rawurlencode((string)($_SESSION['sess_en'] ?? '')).'&target='.rawurlencode((string)($target ?? '')).'&mode=show&type_nr='.rawurlencode((string)($type_nr ?? ''))).'">'.$LDShowDocList.'</a>');

}

$smarty->assign('pbBottomClose','<a href="'.care2x_h($breakfile ?? '').'">'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel'),'',array('title'=>($LDCancelClose ?? ''))).'</a>');

$smarty->assign('sMainBlockIncludeFile','medocs/main.tpl');

$smarty->display('common/mainframe.tpl');

?>
