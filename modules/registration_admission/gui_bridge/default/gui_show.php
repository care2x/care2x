<?php

$returnfile=($_SESSION['sess_file_return'] ?? '');

$_SESSION['sess_file_return']=$thisfile;

if(($_COOKIE["ck_login_logged".$sid] ?? '')) $breakfile = $root_path."main/landing.php".URL_APPEND;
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
if (!isset($rows)) {
	$rows=0;
	$smarty->assign('bShowNoRecord',true);
} else {
	$smarty->assign('bShowNoRecord',false);
}
if($parent_admit) $sTitleNr= (($_SESSION['sess_full_en'] ?? ''));
	else $sTitleNr = (($_SESSION['sess_full_pid'] ?? ''));

# Title in the toolbar
 $smarty->assign('sWindowTitle',care2x_h($page_title)." ($sTitleNr)");
 $smarty->assign('sToolbarTitle',care2x_h($page_title)." ($sTitleNr)");
 # href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('submenu1.php','$LDPatientRegister')");
$smarty->assign('sTitleImage','<img '.createComIcon($root_path,'calendar.gif','0').'>');
 $smarty->assign('breakfile',$breakfile);
 # Window bar title
 $smarty->assign('title',"$page_title ( $sTitleNr)");

 # Onload Javascript code
 $smarty->assign('sOnLoadJs',"if (window.focus) window.focus();");

 # href for help button
 $notestype = $notestype ?? '';
 $smarty->assign('pbHelp',"javascript:gethelp('notes_router.php',".care2x_h(json_encode((string)($notestype ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)).",".care2x_h(json_encode((string)($subtitle ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)).",".care2x_h(json_encode((string)($mode ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)).",".care2x_h(json_encode((string)($rows ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)).")");

  # href for return button
 if (!isset($type_nr))
	$smarty->assign('pbBack',$returnfile.URL_APPEND.'&pid='.((int)($_SESSION['sess_pid'] ?? '')).'&target='.care2x_h(rawurlencode((string)($target ?? ''))).'&mode=show');
 else
	$smarty->assign('pbBack',$returnfile.URL_APPEND.'&pid='.((int)($_SESSION['sess_pid'] ?? '')).'&target='.care2x_h(rawurlencode((string)($target ?? ''))).'&mode=show&type_nr='.(int)($type_nr));

# Start buffering extra javascript output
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
if($parent_admit) include($root_path.'main/imgcreator/inc_js_barcode_wristband_popwin.php');

$sTemp = ob_get_contents();
ob_end_clean();
$smarty->append('JavaScript',$sTemp);

# Options AJAX, person + admission (menu clicks load contents card only)
$smarty->append('JavaScript','<script language="javascript" src="'.$root_path.'js/care2x-options-ajax.js?v='.@filemtime($root_path.'js/care2x-options-ajax.js').'"></script>');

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
	$smarty->assign('sWarnIcon',"<img ".createComIcon($root_path,'warn.gif','0','absmiddle',TRUE).">");
	if($current_encounter) $smarty->assign('sDischarged',$LDEncounterClosed);
		else $smarty->assign('sDischarged',$LDPatientIsDischarged);
}else {
	$smarty->assign('is_discharged',false);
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
$name_first = $name_first ?? '';
$smarty->assign('name_first',$name_first);
$name_2 = $name_2 ?? '';
$smarty->assign('name_2',$name_2);
$name_3 = $name_3 ?? '';
$smarty->assign('name_3',$name_3);
$name_middle = $name_middle ?? '';
$smarty->assign('name_middle',$name_middle);

# If person is dead show a black cross and assign death date

$death_date = $death_date ?? '';
if($death_date && $death_date != DBF_NODATE){
	$smarty->assign('sCrossImg','<img '.createComIcon($root_path,'blackcross_sm.gif','0','',TRUE).'>');
	$smarty->assign('sDeathDate',care2x_h(@formatDate2Local($death_date,$date_format)));
} else {
	$smarty->assign('sCrossImg','');
	$smarty->assign('sDeathDate','');
}

	# Set a row span counter, initialize with 7
	$iRowSpan = 7;
	/*
	 * TODO: Check - if patient_name_2_show is really a valid variable in this array (always...)
	if($GLOBAL_CONFIG['patient_name_2_show']&&$name_2){
		$smarty->assign('LDName2',$LDName2);
		$smarty->assign('name_2',$name_2);
		$iRowSpan++;
	}
	* */

	/*
	 * TODO: Check - if patient_name_3_show is really a valid variable in this array (always...)
	if($GLOBAL_CONFIG['patient_name_3_show']&&$name_3){
		$smarty->assign('LDName3',$LDName3);
		$smarty->assign('name_3',$name_3);
		$iRowSpan++;
	}
	*/

	/*
	 * TODO: Check - if patient_name_middle_show is really a valid variable in this array (always...)
	if($GLOBAL_CONFIG['patient_name_middle_show']&&$name_middle){
		$smarty->assign('LDNameMid',$LDNameMid);
		$smarty->assign('name_middle',$name_middle);
		$iRowSpan++;
	}
	*/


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

/* Buffer and load the options table  */

ob_start();

	if($parent_admit)  include('./gui_bridge/default/gui_patient_encounter_showdata_options.php');
		else include('./gui_bridge/default/gui_patient_reg_options.php');

	$sTemp = ob_get_contents();
ob_end_clean();

$smarty->assign('sOptionsMenu',$sTemp);

# Inner card header title = the selected menu item name ($subtitle is set
# by each show_*.php to its menu label, e.g. $LDImmunization)
$smarty->assign('sCardTitle',care2x_h($subtitle ?? ''));

# If mode = show then display data

if($mode=='show'){

	if($parent_admit) $bgimg='tableHeaderbg3.gif';
		else $bgimg='tableHeader_gr.gif';

	$tbg= 'background=\"'.care2x_h($root_path.'gui/img/common/'.$theme_com_icon.'/'.$bgimg).'\"';

	if($rows){

		# Buffer the option block
		ob_start();
			include('./gui_bridge/default/gui_'.$thisfile);
			$sTemp = ob_get_contents();
		ob_end_clean();
		$smarty->assign('sOptionBlock',$sTemp);

	}else{

		$smarty->assign('bShowNoRecord',TRUE);

		$smarty->assign('sMascotImg','<img '.createMascot($root_path,'mascot1_r.gif','0','absmiddle').'>');
		$smarty->assign('norecordyet',$norecordyet);

		if($parent_admit && !$is_discharged && $thisfile!='show_diagnostics_result.php'){
			$smarty->assign('sPromptIcon','');
			$smarty->assign('sPromptLink',createCssButton($LDEnterNewRecord,$thisfile.URL_APPEND.'&pid='.((int)($_SESSION['sess_pid'] ?? '')).'&target='.rawurlencode((string)($target ?? '')).'&mode=new',array('class'=>'care2x-option-ajax-link')));
 		}else{
			$smarty->assign('sPromptIcon','');
			$smarty->assign('sPromptLink','');
 			if(file_exists('./gui_bridge/default/gui_person_createnew_'.$thisfile)) include('./gui_bridge/default/gui_person_createnew_'.$thisfile);
		}
		$smarty->assign('sOptionBlock','');
	}
}else {
	# Buffer the option input block
	ob_start();
		if(file_exists('./gui_bridge/default/gui_input_'.$thisfile)) include('./gui_bridge/default/gui_input_'.$thisfile);
		$sTemp = ob_get_contents();
	ob_end_clean();
	$smarty->assign('sOptionBlock',$sTemp);
	$smarty->assign('bShowNoRecord',False);
}

# Buffer the bottom controls

ob_start();

	if($parent_admit) {
		include('./include/bottom_controls_admission_options.inc.php');
	}else{
		include('./include/bottom_controls_registration_options.inc.php');
	}

	# Get buffer contents and stop buffering

	$sTemp= ob_get_contents();
ob_end_clean();

$smarty->assign('sBottomControls',$sTemp);


$smarty->assign('pbBottomClose',createCssButton($LDClose,$breakfile,array('title'=>$LDCancel)));

$smarty->assign('pbPersonData','');
$smarty->assign('pbAdmitData','');
$smarty->assign('pbMakeBarcode','');
$smarty->assign('pbMakeWristBands','');

$smarty->assign('sAdmitLink','');
$smarty->assign('sSearchLink','');
$smarty->assign('sArchiveLink','');


$smarty->assign('sMainBlockIncludeFile','registration_admission/common_option.tpl');

# AJAX option load: contents-card fragment only (session/auth already
# enforced upstream; GET only, entry forms POST normally with CSRF
# field injected by the output filter). JS falls back to the plain
# link if this fragment is absent (e.g. session expired -> login).
if(($_SERVER['REQUEST_METHOD'] ?? 'GET')==='GET' && !empty($_GET['care2x_ajax'])){
	if(!headers_sent()) header('Content-Type: text/html; charset=UTF-8');
	echo '<div class="care2x-option-ajax-fragment">';
	$smarty->display('registration_admission/option_result_fragment.tpl');
	echo '</div>';
} else {
	$smarty->display('common/mainframe.tpl');
}

?>
