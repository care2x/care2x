<?php
$date_birth = $date_birth ?? '';
$name_first = $name_first ?? '';

# Resolve href for return button

if(isset($_SESSION['sess_file_return'])&&!empty($_SESSION['sess_file_return']))
	$returnfile=($_SESSION['sess_file_return'] ?? '');
	else $returnfile=$top_dir.'show_appointment.php';

# Patch 2003-11-20
if($parent_admit){
	$retbuf='&encounter_nr='.($_SESSION['sess_full_en'] ?? '');
	$sTitleNr =(($_SESSION['sess_full_en'] ?? ''));
}else{
	$retbuf='&pid='.($_SESSION['sess_pid'] ?? '');
	$sTitleNr =(($_SESSION['sess_full_pid'] ?? ''));
}

# Resolve href for close button

if(($_COOKIE["ck_login_logged".$sid] ?? '')) $breakfilen = $root_path."main/landing.php".URL_APPEND;
	else $breakfile = $breakfile.URL_APPEND."&target=entry";

# Start Smarty templating here
 /**
 * LOAD Smarty
 */
 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('common');
 require_once($root_path.'include/core/inc_default_smarty_values.php');

# Title in the toolbar
 $smarty->assign('sToolbarTitle',care2x_h($page_title)." ($sTitleNr)");
$smarty->assign('sWindowTitle',care2x_h($page_title)." ($sTitleNr)");
$smarty->assign('sTitleImage','<img '.createComIcon($root_path,'notepad.gif','0').'>');

 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('title',"$page_title ($sTitleNr)");

 # href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('notes_router.php',".care2x_h(json_encode((string)($notestype ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)).",".care2x_h(json_encode((string)($subtitle ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)).",".care2x_h(json_encode((string)($mode ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)).",".care2x_h(json_encode((string)($rows ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)).")");

  # Onload Javascript code
 $smarty->assign('sOnLoadJs','onLoad="if (window.focus) window.focus();"');

 # href for the return button
 $smarty->assign('pbBack',$returnfile.URL_APPEND.$retbuf.'&target='.care2x_h(rawurlencode((string)($target ?? ''))).'&mode=show&type_nr='.(int)($type_nr));
$smarty->assign('bShowTabs',False);

/**
* Helper function to generate rows
*/
function createTR($ld_text, $input_val, $colspan = 1)
{
    global $toggle, $root_path;
?>

<tr>
<td bgColor="#eeeeee" ><FONT SIZE=-1  FACE="Arial,verdana,sans serif"><?php echo $ld_text ?>:
</td>
<td colspan=<?php echo $colspan; ?> bgcolor="#ffffee"><FONT SIZE=-1  FACE="Arial,verdana,sans serif"><?php echo care2x_h($input_val); ?>
</td>
</tr>

<?php
$toggle=!$toggle;

}

# Collect extra javascript code

ob_start();

?>

<script language="javascript" src="<?php echo $root_path; ?>js/care2x-notes-modal.js?v=<?php echo @filemtime($root_path.'js/care2x-notes-modal.js'); ?>"></script>
<script language="javascript" src="<?php echo $root_path; ?>js/care2x-notes-ajax.js?v=<?php echo @filemtime($root_path.'js/care2x-notes-ajax.js'); ?>"></script>
<script  language="javascript">
<!--

function popRecordHistory(table,pid) {
	urlholder="./record_history.php<?php echo URL_REDIRECT_APPEND; ?>&table="+table+"&pid="+pid;
	HISTWIN<?php echo $sid ?>=window.open(urlholder,"histwin<?php echo $sid ?>","menubar=no,width=400,height=550,resizable=yes,scrollbars=yes");
}
function popNotesDetails(n,t) {
	urlholder="./show_notes_details.php<?php echo URL_REDIRECT_APPEND; ?>&nr="+n+"&title="+encodeURIComponent(t)+"&ln=<?php echo care2x_h(rawurlencode((string)($name_last ?? ''))) ?>&fn=<?php echo care2x_h(rawurlencode((string)($name_first ?? ''))) ?>&bd=<?php echo care2x_h(rawurlencode((string)($date_birth ?? ''))) ?>";
	if(window.care2xOpenNotesModal){care2xOpenNotesModal(urlholder,t);}else{HISTWIN<?php echo $sid ?>=window.open(urlholder,"histwin<?php echo $sid ?>","menubar=no,width=400,height=550,resizable=yes,scrollbars=yes");}
}


// Codice aggiunto per il foglio di anamnesi
function yellow(pn){
	urlholder="../nursing/nursing-yellow-paper.php<?php echo URL_REDIRECT_APPEND; ?>&pn="+pn+"<?php echo "&dept_nr=".(int)($ward_nr)."&location_nr=".(int)($ward_nr)."&pday=".(int)($pday)."&pmonth=".(int)($pmonth)."&pyear=".(int)($pyear)."&station=".care2x_h(rawurlencode((string)($station ?? ''))); ?>";
	patientwin=window.open(urlholder,pn,"width=1000,height=600,menubar=no,resizable=yes,scrollbars=yes");
}
//

// Codice aggiunto per il foglio di esame obiettivo
function target(pn){
	urlholder="../nursing/nursing-target-paper.php<?php echo URL_REDIRECT_APPEND; ?>&pn="+pn+"<?php echo "&dept_nr=".(int)($ward_nr)."&location_nr=".(int)($ward_nr)."&pday=".(int)($pday)."&pmonth=".(int)($pmonth)."&pyear=".(int)($pyear)."&station=".care2x_h(rawurlencode((string)($station ?? ''))); ?>";
	patientwin=window.open(urlholder,pn,"width=1000,height=600,menubar=no,resizable=yes,scrollbars=yes");
}
//


<?php require($root_path.'include/core/inc_checkdate_lang.php'); ?>

-->
</script>
<?php
	//gjergji : new calendar
	require_once ('../../js/jscalendar/calendar.php');
	$calendar = new DHTML_Calendar('../../js/jscalendar/', $lang, 'calendar-system', true);
	$calendar->load_files();
	//end : gjergji


if($parent_admit) include($root_path.'main/imgcreator/inc_js_barcode_wristband_popwin.php');

$sTemp = ob_get_contents();

ob_end_clean();

$smarty->append('JavaScript',$sTemp);

/* Load the tabs */
if($parent_admit) {
	$tab_bot_line='#66ee66';
	include('./gui_bridge/default/gui_tabs_patadmit.php');
	$smarty->assign('sTabsFile','registration_admission/admit_tabs.tpl');
	$smarty->assign('sClassItem','class="adm_item"');
	$smarty->assign('sClassInput','class="adm_input"');
}else{
	$tab_bot_line='#66ee66';
	include('./gui_bridge/default/gui_tabs_patreg.php');
	$smarty->assign('sTabsFile','registration_admission/reg_tabs.tpl');
	$smarty->assign('sClassItem','class="reg_item"');
	$smarty->assign('sClassInput','class="reg_input"');
}

# If encounter is already discharged, show warning

if($parent_admit&&$is_discharged){

	$smarty->assign('is_discharged',TRUE);
	$smarty->assign('sWarnIcon',"<img ".createComIcon($root_path,'warn.gif','0','absmiddle').">");
	if($current_encounter) $smarty->assign('sDischarged',$LDEncounterClosed);
		else $smarty->assign('sDischarged',$LDPatientIsDischarged);
} else {
	$smarty->assign('is_discharged',False);
	$smarty->assign('sWarnIcon',"");
}

if($parent_admit) $smarty->assign('LDCaseNr',$LDAdmitNr);
	else $smarty->assign('LDCaseNr',$LDRegistrationNr);

if($parent_admit) $smarty->assign('sEncNrPID',(care2x_h($_SESSION['sess_full_en'] ?? '')));
	else $smarty->assign('sEncNrPID',(care2x_h($_SESSION['sess_full_pid'] ?? '')));

$smarty->assign('img_source',"<img $img_source>");
$smarty->assign('bPhotoAbove',TRUE);

$smarty->assign('LDTitle',$LDTitle);
$title = $title ?? '';
$smarty->assign('title',$title);
$smarty->assign('LDLastName',$LDLastName);
$name_last = $name_last ?? '';
$smarty->assign('name_last',$name_last);
$smarty->assign('LDFirstName',$LDFirstName);
$smarty->assign('name_first',$name_first);

# If person is dead show a black cross and assign death date

$death_date = $death_date ?? '';
if($death_date && $death_date != DBF_NODATE){
	$smarty->assign('sCrossImg','<img '.createComIcon($root_path,'blackcross_sm.gif','0').'>');
	$smarty->assign('sDeathDate',care2x_h(@formatDate2Local($death_date,$date_format)));
} else {
	$smarty->assign('sCrossImg','');
	$smarty->assign('sDeathDate','');
}

	# Set a row span counter, initialize with 7
	$iRowSpan = 7;

	$name_2 = $name_2 ?? '';
	if($GLOBAL_CONFIG['patient_name_2_show']&&$name_2){
		$smarty->assign('LDName2',$LDName2);
		$smarty->assign('name_2',$name_2);
		$iRowSpan++;
	} else {
		$smarty->assign('LDName2','');
		$smarty->assign('name_2','');
	}

	$name_3 = $name_3 ?? '';
	if($GLOBAL_CONFIG['patient_name_3_show']&&$name_3){
		$smarty->assign('LDName3',$LDName3);
		$smarty->assign('name_3',$name_3);
		$iRowSpan++;
	} else {
		$smarty->assign('LDName3','');
		$smarty->assign('name_3','');
	}

	$name_middle = $name_middle ?? '';
	if($GLOBAL_CONFIG['patient_name_middle_show']&&$name_middle){
		$smarty->assign('LDNameMid',$LDNameMid);
		$smarty->assign('name_middle',$name_middle);
		$iRowSpan++;
	} else {
		$smarty->assign('LDNameMid','');
		$smarty->assign('name_middle','');
	}

$smarty->assign('sRowSpan',"rowspan=\"".care2x_h($iRowSpan)."\"");

$smarty->assign('LDBday',$LDBday);
$smarty->assign('sBdayDate',care2x_h(@formatDate2Local($date_birth,$date_format)));

$smarty->assign('LDSex',$LDSex);
$sex = $sex ?? '';
if($sex=='m') $smarty->assign('sSexType',$LDMale);
	elseif($sex=='f') $smarty->assign('sSexType',$LDFemale);

$smarty->assign('LDBloodGroup',$LDBloodGroup);
$blood_group = $blood_group ?? '';
if($blood_group){
	$buf='LD'.$blood_group;
	$smarty->assign('blood_group',${$buf});
}

# Assign common element names

$smarty->assign('LDDate',$LDDate);
$smarty->assign('LDBy',$LDBy);


# If mode is to show the data

if($mode=='show'){
	if($rows){
		if($parent_admit) $bgimg='tableHeaderbg3.gif';
			else $bgimg='tableHeader_gr.gif';
		$tbg= 'background=\"'.care2x_h($root_path.'gui/img/common/'.$theme_com_icon.'/'.$bgimg).'\"';

		$smarty->assign('subtitle',care2x_h($subtitle));
		$smarty->assign('LDDetails',$LDDetails);

		if(!$parent_admit){
			$smarty->assign('parent_admit',TRUE);
			$smarty->assign('LDEncounterNr',$LDEncounterNr);
		}

		# Start displaying the data in a list using the "report_row.tpl" template

		$toggle=0;
		$sRows = '';

		while($row=$result->FetchRow()){
			if($toggle){
				 $sRowClass = 'class="wardlistrow2"';
			}else{
				 $sRowClass = 'class="wardlistrow1"';
			}
			$toggle=!$toggle;

			$smarty->assign('sRowClass',$sRowClass);

			if(!empty($row['date'])) $smarty->assign('sDate',care2x_h(@formatDate2Local($row['date'],$date_format)));

			$sTemp = '';

			if(!empty($row['notes'])) $sTemp = hilite(substr($row['notes'],0,$GLOBAL_CONFIG['notes_preview_maxlen']));
			if (strlen($row['notes']) > $GLOBAL_CONFIG['notes_preview_maxlen'])  $sTemp = $sTemp.' [...]';
			 $sTemp = $sTemp.'<br>';
			if(!empty($row['short_notes']))  $sTemp = $sTemp.'[ '.hilite($row['short_notes']).' ]';
			$smarty->assign('sPreview',$sTemp);

			# Link to pdf generator
			$topdf= '<a href="'.$root_path.'modules/pdfmaker/emr_generic/report.php'.URL_APPEND.'&enc='.(int)$row['encounter_nr'].'&recnr='.(int)$row['nr'].'&type_nr='.(int)$this_type['nr'].'&LD_var='.rawurlencode((string)($this_type['LD_var'] ?? '')).'" target=_blank><img '.createComIcon($root_path,'pdf_icon.gif','0','',TRUE).'></a>';

			if (strlen($row['notes']) > $GLOBAL_CONFIG['notes_preview_maxlen']){
				$smarty->assign('sDetails','<a href="javascript:popNotesDetails('.(int)($row['nr']).','.care2x_h(json_encode((string)($subtitle ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)).','.care2x_h(json_encode((string)($this_type['LD_var'] ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)).')"><img '.createComIcon($root_path,'info3.gif','0','',TRUE).'></a>');
				//'
				$smarty->assign('sMakePdf',$topdf);
			}elseif(!empty($row['notes'])){
				$smarty->assign('sMakePdf',$topdf);
			}

			if($row['personell_name']) $smarty->assign('sAuthor',care2x_h($row['personell_name']));

			if(!$parent_admit){
				$smarty->assign('sEncNr','<a href="aufnahme_daten_zeigen.php'.URL_APPEND.'&encounter_nr='.(int)($row['encounter_nr']).'&origin=patreg_reg">'.(int)($row['encounter_nr']).'</a>');
			}
			# buffer the row and assign to array
			ob_start();
				$smarty->display('registration_admission/report_row.tpl');
				$sRows = $sRows.ob_get_contents();
			ob_end_clean();
		}
		$smarty->assign('sReportRows',$sRows);
 	}else{

		# Else prompt no data available yet.

		$smarty->assign('bShowNoRecord',TRUE);
		$smarty->assign('sMascotImg','<img '.createMascot($root_path,'mascot1_r.gif','0','absmiddle').'>');
		$smarty->assign('norecordyet',$norecordyet);
	} // end of if $rows

}else{

	# Else, mode is new data entry. Show the entry form

	$smarty->assign('bShowEntryForm',TRUE);
	$smarty->assign('bSetAsForm',TRUE);

	# collect Javascript for the form

	ob_start();

?>

<script language="JavaScript">
<!-- Script Begin
function chkform(d) {
	if(d.date.value==""){
		alert(<?php echo json_encode($LDPlsEnterDate ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.date.focus();
		return false;
	}else if(d.notes.value==""){
		alert(<?php echo json_encode($LDPlsEnterReport ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
		d.notes.focus();
		return false;
	}else if(d.personell_name.value==""){
		alert(<?php echo json_encode($LDPlsEnterFullName ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>);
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

	$smarty->assign('sFormJavaScript',$sTemp);

	//gjergji : new calendar
	$smarty->assign('sDateMiniCalendar',$calendar->show_calendar($calendar,$date_format,'date'));
	//end : gjergji

	$LDApplication = $LDApplication ?? '';
	$smarty->assign('LDNotes',$LDApplication.' '.$LDNotes);
	$smarty->assign('sNotesInput','<textarea name="notes" cols=40 rows=8 wrap="virtual"></textarea>');
	$smarty->assign('LDShortNotes',$LDShortNotes);
	$smarty->assign('sShortNotesInput','<input type="text" name="short_notes" size=50 maxlength=25>');
	$smarty->assign('LDSendCopyTo',$LDSendCopyTo);
	$smarty->assign('sSendCopyInput','<input type="text" name="send_to_name" size=50 maxlength=60>');

	$smarty->assign('sAuthorInput','<input type="text" name="staff_name" size=50 maxlength=60 value="'.(care2x_h($_SESSION['sess_user_name'] ?? '')).'" readonly>');


$sTemp = '<input type="hidden" name="encounter_nr" value="'.((int)($_SESSION['sess_en'] ?? '')).'">
<input type="hidden" name="pid" value="'.((int)($_SESSION['sess_pid'] ?? '')).'">
<input type="hidden" name="modify_id" value="'.(care2x_h($_SESSION['sess_user_name'] ?? '')).'">
<input type="hidden" name="create_id" value="'.(care2x_h($_SESSION['sess_user_name'] ?? '')).'">
<input type="hidden" name="create_time" value="null">
<input type="hidden" name="mode" value="create">
<input type="hidden" name="staff_nr">
<input type="hidden" name="send_to_pid">
<input type="hidden" name="type_nr" value="'.(int)($type_nr).'">
<input type="hidden" name="target" value="'.care2x_h($target).'">
<input type="hidden" name="history" value="Created: '.care2x_h(date('Y-m-d H:i:s')).' : '.(care2x_h($_SESSION['sess_user_name'] ?? ''))."\n".'">';

	$smarty->assign('sHiddenInputs',$sTemp);

	$smarty->assign('pbSubmit',createCssSubmitButton($LDSave,'','',array('title'=>$LDSaveData)));

}  // End of if mode

$smarty->assign('sBackIcon','<img '.createComIcon($root_path,'l-arrowgrnlrg.gif','0','absmiddle').'>');

if($parent_admit) $buf='&encounter_nr='.($_SESSION['sess_full_en'] ?? '');
	else $buf='&pid='.($_SESSION['sess_full_pid'] ?? '');

$smarty->assign('sBackLink','<a href="'.$returnfile.URL_APPEND.$buf.'&target='.care2x_h(rawurlencode((string)($target ?? ''))).'&mode=show&type_nr='.(int)($type_nr).'">'.$LDBackToOptions.'</a>');

# Type nr 3 = discharge summary/notes
# Type nr 99 = auxilliary notes

if($parent_admit&&(!$is_discharged||$type_nr==3||$type_nr==99)&&($mode??'')=='show') {

	$smarty->assign('sNewRecIcon','');
	$smarty->assign('sNewRecLink',createCssButton($LDEnterNewRecord,$thisfile.URL_APPEND.'&pid='.((int)($_SESSION['sess_pid'] ?? '')).'&target='.rawurlencode((string)($target ?? '')).'&mode=new&type_nr='.(int)($type_nr),array('class'=>'care2x-notes-ajax-link')));
} else {
	$smarty->assign('sNewRecIcon','');
	$smarty->assign('sNewRecLink','');
}

// Buffer the options table

ob_start();

?>
		<!-- Column for the options table -->
		<!-- Load the options table  -->

			<div class="care2x-options-card">
			<div class="vi_data">
				<?php if (!isset($LDTypes)) $LDTypes=''; ?>
				<?php echo "$LDNotes $LDAndSym $LDReports $LDTypes" ?>
			</div>

			<!-- Reports/Notes types table -->

			<TABLE cellSpacing=0 cellPadding=0 class="frame" border=0>
			<TBODY>
				<TR>
					<TD>
						<TABLE cellSpacing=1 cellPadding=2 border=0>
						<TBODY class="submenu" >
<?php if(!empty($LDYellowPaper)){ ?><tr><td vAlign=top><a href="javascript:yellow(<?php echo ((int)($_SESSION['sess_en'] ?? '')) ?>)"><?php echo $LDYellowPaper; ?></a></td></tr><?php } ?>
<?php if(!empty($LDTarget)){ ?><tr><td vAlign=top><a href="javascript:target(<?php echo ((int)($_SESSION['sess_en'] ?? '')) ?>)"><?php echo $LDTarget; ?></a></td></tr><?php } ?>
<?php
						foreach($types as $x=>$v){
?>
							<TR>
								<TD vAlign=top >
									<a class="care2x-notes-ajax-link<?php echo ((int)($v['nr'])===(int)($type_nr)) ? ' care2x-notes-active' : ''; ?>" data-type-nr="<?php echo (int)($v['nr']) ?>"<?php echo ((int)($v['nr'])===(int)($type_nr)) ? ' aria-current="true"' : ''; ?> href="show_notes.php<?php echo URL_APPEND ?>&pid=<?php echo (int)($pid) ?>&target=<?php echo care2x_h(rawurlencode((string)($target ?? ''))) ?>&type_nr=<?php echo (int)($v['nr']) ?>">
<?php
									if(isset(${$v['LD_var']})&&!empty(${$v['LD_var']})) echo ${$v['LD_var']}; else echo care2x_h($v['name'])
?>
									</a>
								</TD>
							</TR>
<?php
						}
						if($parent_admit){
?>
							<TR>
								<TD vAlign=top >
									<a href="<?php echo $root_path."modules/pdfmaker/emr_generic/report_all.php".URL_APPEND."&enc=".((int)($_SESSION['sess_en'] ?? '')); ?>" target=_blank>
<?php
									echo $LDPrintPDFDocAllReport;
?>
									</a>
								</TD>
							</TR>
<?php
}
?>
						</TBODY>
						</TABLE>
					</TD>
				</TR>
			</TBODY>
			</TABLE>
			</div>

<!-- End of main data block table -->

<p>

<?php

$sTemp = ob_get_contents();
ob_end_clean();

$smarty->assign('sOptionsMenu',$sTemp);

# Inner card header title = selected notes menu item name
$smarty->assign('sCardTitle',care2x_h($subtitle ?? ''));

# Now buffer the bottom controls

ob_start();

if($parent_admit) {
	include('./include/bottom_controls_admission_options.inc.php');
}else{
	include('./include/bottom_controls_registration_options.inc.php');
}

$sTemp = ob_get_contents();
ob_end_clean();
$smarty->assign('sPromptIcon','');
$smarty->assign('sPromptLink','');

$smarty->assign('pbPersonData','');
$smarty->assign('pbAdmitData','');
$smarty->assign('pbMakeBarcode','');
$smarty->assign('pbMakeWristBands','');

$smarty->assign('pbBottomClose',createCssButton($LDClose,$breakfile,array('title'=>$LDCancel)));

$smarty->assign('sBottomControls',$sTemp);

$smarty->assign('sAdmitLink','');
$smarty->assign('sSearchLink','');
$smarty->assign('sArchiveLink','');

$smarty->assign('pbCancel',createCssButton($LDCancel,$returnfile.URL_APPEND.$buf.'&target='.rawurlencode((string)$target).'&mode=show&type_nr='.(int)($type_nr),array('title'=>$LDCancelClose)));

$smarty->assign('sMainBlockIncludeFile','registration_admission/common_report.tpl');

# AJAX menu load: contents-card fragment only (session/auth already
# enforced upstream; GET only, entry form POSTs normally with CSRF field
# injected by the output filter). JS falls back to the plain link if
# this fragment is absent (e.g. session expired -> login page).
if(($_SERVER['REQUEST_METHOD'] ?? 'GET')==='GET' && !empty($_GET['care2x_ajax'])){
	if(!headers_sent()) header('Content-Type: text/html; charset=UTF-8');
	echo '<div class="care2x-notes-ajax-fragment">';
	$smarty->display('registration_admission/notes_result_fragment.tpl');
	echo '</div>';
} else {
	$smarty->display('common/mainframe.tpl');
}

?>