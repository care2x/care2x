<script language="javascript" src="<?php echo $root_path; ?>js/care2x-charts-modal.js?v=<?php echo @filemtime($root_path.'js/care2x-charts-modal.js'); ?>"></script>
<script language="javascript" >
<!--
function openDRGComposite(){
<?php if($cfg['dhtml'])
	echo '
			w=window.parent.screen.width;
			h=window.parent.screen.height;';
	else
	echo '
			w=800;
			h=650;';
?>
	
	drgurl="<?php echo $root_path ?>modules/drg/drg-composite-start.php<?php echo URL_REDIRECT_APPEND."&display=composite&pn=".(care2x_h($_SESSION['sess_full_en'] ?? ''))."&edit=".care2x_h(rawurlencode((string)($edit ?? '')))."&is_discharged=$is_discharged&ln=".care2x_h(rawurlencode((string)($name_last ?? '')))."&fn=".care2x_h(rawurlencode((string)($name_first ?? '')))."&bd=".care2x_h(rawurlencode((string)($date_birth ?? '')))."&dept_nr=".(int)($dept_nr)."&oprm=$saal"; ?>";
	if(window.care2xOpenChartsModal){care2xOpenChartsModal(drgurl,'DRG (composite)');}
	else{window.open(drgurl,"drgcomp","menubar=no,resizable=yes,scrollbars=yes,width="+(w-15)+",height="+(h-60));}
} 

function getinfo(pn){
<?php /* if($edit)*/
	{ echo '
	urlholder="'.$root_path.'modules/nursing/nursing-station-patientdaten.php'.URL_REDIRECT_APPEND;
	echo '&pn=" + pn + "';
	echo "&pday=".(int)($pday)."&pmonth=".(int)($pmonth)."&pyear=".(int)($pyear)."&edit=".care2x_h(rawurlencode((string)($edit ?? '')))."&station=".care2x_h(rawurlencode((string)($station ?? ''))); 
	echo '";';
	echo '
	if(window.care2xOpenChartsModal){care2xOpenChartsModal(urlholder,\'Charts and records\');}
	else{patientwin=window.open(urlholder,pn,"width=700,height=600,menubar=no,resizable=yes,scrollbars=yes");}
	';
	}
	/*else echo '
	window.location.href=\'nursing-station-pass.php'.URL_APPEND.'&rt=pflege&edit=1&station='.$station.'\'';*/
?>
}
function cancelEnc(){
	if(confirm(<?php echo json_encode($LDSureToCancel ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>)){
		usr=prompt(<?php echo json_encode($LDPlsEnterFullName ?? '',JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>,"");
		if(usr&&usr!=""){
			pw=prompt("Please enter your password.","");
			if(pw&&pw!=""){
				window.location.href="aufnahme_cancel.php<?php echo URL_REDIRECT_APPEND ?>&mode=cancel&encounter_nr=<?php echo ((int)($_SESSION['sess_en'] ?? '')) ?>&cby="+usr+"&pw="+pw;
			}
		}
	}
}
//-->
</script>
<?php
// Let us detect if data entry is allowed

/* If caller forced admission context without loading status
   (show_prescription.php does), load it here. */
if((!isset($enc_status)||!is_array($enc_status)) && ($_SESSION['sess_en'] ?? '')){
	include_once($root_path.'include/care_api_classes/class_encounter.php');
	$care2x_enc_obj=new Encounter;
	if($care2x_stat=$care2x_enc_obj->AllStatus($_SESSION['sess_en'])){
		$enc_status=$care2x_stat->FetchRow();
		if(is_array($enc_status)) $is_discharged=!empty($enc_status['is_discharged']);
	}
}

/* data_entry: encounter is open and located. in_ward/in_dept flags
   were not set by older admission saves (only status='in_ward'/
   'in_dept' + current_ward_nr/current_dept_nr), which muted every
   option on the admission-data page; accept those signals too. */
$care2x_located=!empty($enc_status['in_ward'])||!empty($enc_status['in_dept'])
	||in_array(($enc_status['status'] ?? ''),array('in_ward','in_dept'),true)
	||!empty($enc_status['current_ward_nr'])||!empty($enc_status['current_dept_nr']);
if($is_discharged||($enc_status['encounter_status'] ?? '')==='cancelled'||!$care2x_located){
	$data_entry=false;
}else{
	$data_entry=true;
}


# Create the template object
if(!is_object($TP_obj)){
	include_once($root_path.'include/care_api_classes/class_template.php');
	$TP_obj=new Template($root_path);
}

# Assign the icons

if(isset($cfg['icons']) && $cfg['icons'] != 'no_icon'){
	$TP_iconPost = '<img '.createComIcon($root_path,'post_discussion.gif','0').'>';
	$TP_iconFolder = '<img '.createComIcon($root_path,'open.gif','0').'>';
	$TP_iconBubble = '<img '.createComIcon($root_path,'bubble.gif','0').'>';
	$TP_iconTalk = '<img '.createComIcon($root_path,'discussions.gif','0').'>';
	$TP_iconEye = '<img '.createComIcon($root_path,'eye_s.gif','0').'>';
	$TP_iconOGuy = '<img '.createComIcon($root_path,'prescription.gif','0').'>';
	$TP_iconHeads = '<img '.createComIcon($root_path,'new_group.gif','').'>';
	$TP_iconWGuy = '<img '.createComIcon($root_path,'people_search_online.gif','0').'>';
	$TP_iconWTorso = '<img '.createComIcon($root_path,'man-whi.gif','0').'>';
	$TP_iconIDCard = '<img '.createComIcon($root_path,'new_address.gif','0').'>';
	$TP_iconGTeen = '<img '.createComIcon($root_path,'bn.gif','0').'>';
	$TP_iconCrossTeen = '<img '.createComIcon($root_path,'bnplus.gif','0').'>';
	$TP_iconPDF = '<img '.createComIcon($root_path,'icon_acro.gif','0').'>';
	$TP_iconXPaper = '<img '.createComIcon($root_path,'nopmuser.gif','0').'>';
}else{
	$TP_iconPost = '';
	$TP_iconFolder = '';
	$TP_iconBubble = '';
	$TP_iconTalk = '';
	$TP_iconEye = '';
	$TP_iconOGuy = '';
	$TP_iconHeads = '';
	$TP_iconWGuy ='';
	$TP_iconWTorso = '';
	$TP_iconIDCard = '';
	$TP_iconGTeen = '';
	$TP_iconCrossTeen = '';
	$TP_iconPDF = '';
	$TP_iconXPaper = '';
}


$TP_href_1="show_sick_confirm.php".URL_APPEND ."&pid=".(int)($pid)."&target=".care2x_h(rawurlencode((string)($target ?? '')));
if($data_entry){
	$TP_SICKCONFIRM="<a class=\"care2x-option-ajax-link\" href=\"show_sick_confirm.php".URL_APPEND ."&pid=".(int)($pid)."&target=".care2x_h(rawurlencode((string)($target ?? '')))."\">$LDSickReport</a>";
}else{
	$TP_SICKCONFIRM="<font color='#333333'>$LDSickReport</font>";
}

if($data_entry){
	$TP_DIAGXRESULTS="<a class=\"care2x-option-ajax-link\" href=\"show_diagnostics_result.php".URL_APPEND."&pid=".(int)($pid)."&target=".care2x_h(rawurlencode((string)($target ?? '')))."\">$LDDiagXResults</a>";
}else{
	$TP_DIAGXRESULTS="<font color='#333333'>$LDDiagXResults</font>";
}

if($data_entry){
	$TP_DIAGNOSES="<a class=\"care2x-option-ajax-link\" href=\"show_diagnosis.php".URL_APPEND."&pid=".(int)($pid)."&target=".care2x_h(rawurlencode((string)($target ?? '')))."\">$LDDiagnoses</a>";
}else{
	$TP_DIAGNOSES="<font color='#333333'>$LDDiagnoses</font>";
}

if($data_entry){
	$TP_PROCEDURES="<a class=\"care2x-option-ajax-link\" href=\"show_procedure.php".URL_APPEND."&pid=".(int)($pid)."&target=".care2x_h(rawurlencode((string)($target ?? '')))."\">$LDProcedures</a>";
}else{
	$TP_PROCEDURES="<font color='#333333'>$LDProcedures</font>";
}

if($data_entry){
	$TP_DRG="<a href=\"javascript:openDRGComposite()\">$LDDRG</a>";
}else{
	$TP_DRG="<font color='#333333'>$LDDRG</font>";
}

if($data_entry){
	$TP_PRESCRIPTIONS="<a class=\"care2x-option-ajax-link\" href=\"show_prescription.php".URL_APPEND."&pid=".(int)($pid)."&target=".care2x_h(rawurlencode((string)($target ?? '')))."\">$LDPrescriptions</a>";
}else{
	$TP_PRESCRIPTIONS="<font color='#333333'>$LDPrescriptions</font>";
}

if($data_entry){
	$TP_NOTESREPORTS="<a href=\"show_notes.php".URL_APPEND."&pid=".(int)($pid)."&target=".care2x_h(rawurlencode((string)($target ?? '')))."\">$LDNotes $LDAndSym $LDReports</a>";
}else{
	$TP_NOTESREPORTS="<font color='#333333'>$LDNotes $LDAndSym $LDReports</font>";
}
$TP_href_11="show_immunization.php".URL_APPEND."&pid=".(int)($pid)."&target=".care2x_h(rawurlencode((string)($target ?? '')));
if($data_entry){
	$TP_IMMUNIZATION="<a class=\"care2x-option-ajax-link\" href=\"show_immunization.php".URL_APPEND."&pid=".(int)($pid)."&target=".care2x_h(rawurlencode((string)($target ?? '')))."\">$LDImmunization</a>";
}else{
	$TP_IMMUNIZATION="<font color='#333333'>$LDImmunization</font>";
}

if($data_entry){
	$TP_MSRMNTS="<a class=\"care2x-option-ajax-link\" href=\"show_weight_height.php".URL_APPEND."&pid=".(int)($pid)."&target=".care2x_h(rawurlencode((string)($target ?? '')))."\">$LDMeasurements</a>";
}else{
	$TP_MSRMNTS="<font color='#333333'>$LDMeasurements</font>";
}

# If the sex is female, show the pregnancies option link
if($data_entry&&$sex=='f') {
	$TP_preg_BLK="<a class=\"care2x-option-ajax-link\" href=\"show_pregnancy.php".URL_APPEND."&pid=".(int)($pid)."&target=".care2x_h(rawurlencode((string)($target ?? '')))."\">$LDPregnancies</a>";
}else{
	$TP_preg_BLK="<font color='#333333'>$LDPregnancies</font>";
}
				  
if($data_entry){
	$TP_BIRTHDX="<a class=\"care2x-option-ajax-link\" href=\"show_birthdetail.php".URL_APPEND."&pid=".(int)($pid)."&target=".care2x_h(rawurlencode((string)($target ?? '')))."\">$LDBirthDetails</a>";
}else{
	$TP_BIRTHDX="<font color='#333333'>$LDBirthDetails</font>";
}
$TP_HISTORY="<a href=\"javascript:popRecordHistory('care_encounter',".((int)($_SESSION['sess_en'] ?? '')).")\">$LDRecordsHistory</a>";
# Links to chart folder
$TP_href_17='javascript:getinfo(\''.((int)($_SESSION['sess_en'] ?? '')).'\')';
if($data_entry){
	$TP_CHARTSFOLDER="<a href=\"javascript:getinfo('".((int)($_SESSION['sess_en'] ?? ''))."')\">$LDChartsRecords</a>";
}else{
	$TP_CHARTSFOLDER="<font color='#333333'>$LDChartsRecords</font>";
}
# Links to patient registration data display
$TP_PATREGSHOW="<a href=\"patient_register_show.php".URL_APPEND."&pid=".((int)($_SESSION['sess_pid'] ?? ''))."&from=".care2x_h(rawurlencode((string)($from ?? '')))."&newdata=1&target=".care2x_h(rawurlencode((string)($target ?? '')))."\">$LDShow $LDPatientRegister</a>";
$TP_PATREGUPDATE="<a href=\"patient_register.php".URL_APPEND."&pid=".(int)($pid)."&update=1\">$LDUpdate $LDPatientRegister</a>";

# Links to medocs module
if($data_entry){
	$TP_MEDOCS="<a class=\"care2x-option-ajax-link\" href=\"show_medocs.php".URL_APPEND."&pid=".(int)($pid)."&target=".care2x_h(rawurlencode((string)($target ?? '')))."\">$LDMedocs</a>";
}else{
	$TP_MEDOCS="<font color='#333333'>$LDMedocs</font>";
}

# Links to pdf doc generator
if($data_entry){
	$TP_PRINT_PDFDOC="<a href=\"".$root_path."modules/pdfmaker/admission/admitdata.php".URL_APPEND."&enc=".((int)($_SESSION['sess_en'] ?? ''))."\" target=_blank>$LDPrintPDFDoc</a>";
}else{
	$TP_PRINT_PDFDOC="<font color='#333333'>$LDPrintPDFDoc</font>";
}



# If encounter_status empty or 'allow_cancel', show the cancel option link
//if(!$enc_status['is_discharged']&&!$enc_status['in_ward']&&!$enc_status['in_dept']&&(empty($enc_status['encounter_status'])||$enc_status['encounter_status']=='allow_cancel')){
if(!$data_entry&&(($enc_status['encounter_status'] ?? '')!='cancelled')&&empty($enc_status['is_discharged'])){
	$TP_xenc_BLK="<a href=\"javascript:cancelEnc('".((int)($_SESSION['sess_en'] ?? ''))."')\">$LDCancelThisAdmission</a>";
}else{
	$TP_xenc_BLK="<font color='#333333'>$LDCancelThisAdmission</font>";
}

# Load the template
foreach(array('TP_BIRTHDX','TP_CHARTSFOLDER','TP_DIAGXRESULTS','TP_DRG','TP_HISTORY','TP_IMMUNIZATION','TP_MEDOCS','TP_MSRMNTS','TP_NOTESREPORTS','TP_PATREGSHOW','TP_PATREGUPDATE','TP_PRESCRIPTIONS','TP_PRINT_PDFDOC','TP_SICKCONFIRM') as $v) if(!isset($$v)) $$v='';
$TP_options=$TP_obj->load('registration_admission/tp_pat_admit_options.htm');
care2x_echo_template($TP_options,get_defined_vars());
?>
