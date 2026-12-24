<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
require_once($root_path.'include/core/inc_serial_json.php'); # Stage 6: JSON instead of serialize()
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System version deployment 1.1 (mysql) 2004-01-11
* GNU General Public License
* Copyright 2002,2003,2004,2005 Elpidio Latorilla
* , elpidio@care2x.org
*
* See the file "copy_notice.txt" for the licence notice
*/
///$db->debug=1;

define('SHOW_DOC_2',1);  # Define to 1 to  show the 2nd doctor-on-duty
if (!defined('DOC_CHANGE_TIME')) {
	define('DOC_CHANGE_TIME','7.30'); # Define the time when the doc-on-duty will change in 24 hours H.M format (eg. 3 PM = 15.00, 12 PM = 0.00)
}
$lang_tables[]='prompt.php';
define('LANG_FILE','nursing.php');
//define('NO_2LEVEL_CHK',1);
$local_user='ck_pflege_user';
require($root_path.'include/core/inc_front_chain_lang.php');
# Stage 5 nursing: state-changing mode(s) are POST-only
# (legitimate forms are method="post" + Stage 4 CSRF token).
care2x_require_post_for_modes($mode ?? '',array('copylast'));

if(empty($_COOKIE[$local_user.$sid])){
    $edit=0;
	include($root_path."language/".$lang."/lang_".$lang."_".LANG_FILE);
}


# Set default values if not available from url
if (!isset($station)||empty($station)) { $station=($_SESSION['sess_nursing_station'] ?? '');} # Default station must be set here !!
if(!isset($pday)||empty($pday)) $pday=date('d');
if(!isset($pmonth)||empty($pmonth)) $pmonth=date('m');
if(!isset($pyear)||empty($pyear)) $pyear=date('Y');
$s_date=$pyear.'-'.$pmonth.'-'.$pday;
if($s_date==date('Y-m-d')) $is_today=true;
	else $is_today=false;

if(!isset($mode)) $mode='';

$breakfile='nursing.php'.URL_APPEND; # Set default breakfile
$thisfile=basename(__FILE__);

if(isset($retpath)){
	switch($retpath)
	{
		case 'quick': $breakfile='nursing-fastview.php'.URL_APPEND;
							break;
		case 'ward_mng': $breakfile='nursing-station-info.php'.URL_APPEND.'&ward_nr='.$ward_nr.'&mode=show';
							break;
		case 'search_patient': $breakfile='nursing-patient-such-start.php'.URL_APPEND;
	}
}

# Create ward object
require_once($root_path.'include/care_api_classes/class_ward.php');
$ward_obj= new Ward;
$aufnahme_user = isset($aufnahme_user) ? $aufnahme_user : '';

# Load date formatter
require_once($root_path.'include/core/inc_date_format_functions.php');
require_once($root_path.'global_conf/inc_remoteservers_conf.php');

if(($mode=='')||($mode=='fresh')){
	if($ward_info=$ward_obj->getWardInfo($ward_nr)){
		$room_obj=$ward_obj->getRoomInfo($ward_nr,$ward_info['room_nr_start'],$ward_info['room_nr_end']);
		if(is_object($room_obj)) {
			$room_ok=true;
		}else{
			$room_ok=false;
		}
		# Get the number of beds
		$nr_beds=$ward_obj->countBeds($ward_nr);
		# Get ward patients
		if($is_today) $patients_obj=$ward_obj->getDayWardOccupants($ward_nr);
			else $patients_obj=$ward_obj->getDayWardOccupants($ward_nr,$s_date);

		//echo $LDDbNoSave;
		//echo $ward_obj->LastRecordCount();

		if(is_object($patients_obj)){
			# Prepare patients data into array matrix
			while($buf=$patients_obj->FetchRow()){
				$patient[$buf['room_nr']][$buf['bed_nr']]=$buf;
			}
			$patients_ok=true;
			$occup='ja';
		}else{
			$patients_ok=false;
			$occup='no';
		}

		$ward_ok=true;

		# Create the waiting inpatients' list
		$wnr=(isset($w_waitlist) && $w_waitlist) ? 0 : $ward_nr;
		$waitlist=$ward_obj->createWaitingInpatientList($wnr);
		$waitlist_count=$ward_obj->LastRecordCount();

		# Get the doctor's on duty information
		#### Start of routine to fetch doctors on duty
		$elem='duty_1_pnr';
		if(SHOW_DOC_2) $elem.=',duty_2_pnr';

		# Create personnel object
		include_once($root_path.'include/care_api_classes/class_personell.php');
		$pers_obj=new Personell;

		if($result=$pers_obj->getDOCDutyplan($ward_info['dept_nr'],$pyear,$pmonth,$elem)){
			$duty1=care2x_serial_decode(is_array($result) ? ($result['duty_1_pnr'] ?? '') : '',array());
			if(SHOW_DOC_2) $duty2=care2x_serial_decode(is_array($result) ? ($result['duty_2_pnr'] ?? '') : '',array());
					//echo $sql."<br>";
		}
		//echo $sql;
		# Adjust the day index
		$offset_day=$pday-1;
		# Consider the early morning hours to belong to the past day
		if(date('H.i')<DOC_CHANGE_TIME) $offset_day--;
		if(isset($duty1['ha'.$offset_day]) and $pnr1=$duty1['ha'.$offset_day]){
			$person1=$pers_obj->getPersonellInfo($pnr1);
		}
		if(isset($duty2['hr'.$offset_day]) and SHOW_DOC_2 && ($pnr2=$duty2['hr'.$offset_day])){
			$person2=$pers_obj->getPersonellInfo($pnr2);
		}
		#### End of routine to fetch doctors on duty
	}else{
		$ward_ok=false;
	}
}elseif($mode=='newdata'){
	# Stage 5: bed admit/lock/unlock via GET navigation requires CSRF token.
	care2x_require_csrf_token();

	if(($pn=='lock')||($pn=='unlock')){
		//$db->debug=true;
		if($pn=='lock') $ward_obj->closeBed($ward_nr,$rm,$bd);
			else $ward_obj->openBed($ward_nr,$rm,$bd);

		//header("location:nursing-station.php".URL_REDIRECT_APPEND."&edit=1&mode=&pday=$pday&pmonth=$pmonth&pyear=$pyear&station=$station&ward_nr=$ward_nr");
		//exit;
	}else{
		if($ward_obj->AdmitInWard($pn,$ward_nr,$rm,$bd)){
			//echo "ok";
			$ward_obj->setAdmittedInWard($pn,$ward_nr,$rm,$bd);
		}
		//header("location:nursing-station.php".URL_REDIRECT_APPEND."&edit=1&mode=&pday=$pday&pmonth=$pmonth&pyear=$pyear&station=$station&ward_nr=$ward_nr");
		//exit;
	}
	header("location:nursing-station.php".URL_REDIRECT_APPEND."&edit=1&mode=fresh&pday=$pday&pmonth=$pmonth&pyear=$pyear&station=$station&ward_nr=$ward_nr");
	exit;
}

# Start Smarty templating here
 /**
 * LOAD Smarty
 */

 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('nursing');
 require_once($root_path.'include/core/inc_default_smarty_values.php');

# Title in toolbar
 $smarty->assign('sTitleImage','<img '.createComIcon($root_path,'nurse.gif','0').'>');
 $smarty->assign('sToolbarTitle', "$LDStation  ".(care2x_h($ward_info['name'] ?? ''))." $LDOccupancy (".care2x_h(formatDate2Local($s_date,$date_format,'','')).")");

  # hide back button
 $smarty->assign('pbBack',FALSE);

 # href for help button
 $occup = $occup ?? '';
 $smarty->assign('pbHelp',"javascript:gethelp('nursing_station.php',".care2x_h(json_encode($mode,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).",".care2x_h(json_encode($occup,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).",".care2x_h(json_encode($station,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).",".care2x_h(json_encode($LDStation,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).")");

 # href for close button
 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('sWindowTitle',"$LDStation  ".(care2x_h($ward_info['name'] ?? ''))." $LDOccupancy (".care2x_h(formatDate2Local($s_date,$date_format,'','')).")");

 # Collect extra javascript code

 ob_start();

?>
<script language="javascript" src="<?php echo $root_path; ?>js/care2x-charts-modal.js?v=<?php echo @filemtime($root_path.'js/care2x-charts-modal.js'); ?>"></script>
<script>
  var urlholder;

function getinfo(pn){

<?php /* if($edit)*/
	{ echo '
	urlholder="nursing-station-patientdaten.php'.URL_REDIRECT_APPEND;
	echo '&pn=" + pn + "';
	echo "&pday=".care2x_h(rawurlencode((string)($pday)))."&pmonth=".care2x_h(rawurlencode((string)($pmonth)))."&pyear=".care2x_h(rawurlencode((string)($pyear)))."&edit=".care2x_h(rawurlencode((string)($edit)))."&station=".(care2x_h($ward_info['name'] ?? ''))."&dept_nr=".(isset($ward_info['dept_nr']) ? (care2x_h($ward_info['dept_nr'] ?? '')) : 0);
	echo '";';
	echo '
	if(window.care2xOpenChartsModal){care2xOpenChartsModal(urlholder,\'Charts and records\');}else{patientwin=window.open(urlholder,pn,"width=700,height=600,menubar=no,resizable=yes,scrollbars=yes");}
	';
	}
	/*else echo '
	window.location.href=\'nursing-station-pass.php'.URL_APPEND.'&rt=pflege&edit=1&station='.$station.'\'';*/
?>

	}
function getrem(pn){
	urlholder="nursing-station-remarks.php<?php echo URL_REDIRECT_APPEND; ?>&pn="+pn+"<?php echo "&dept_nr=".care2x_h(rawurlencode((string)($ward_nr)))."&location_nr=".care2x_h(rawurlencode((string)($ward_nr)))."&pday=".care2x_h(rawurlencode((string)($pday)))."&pmonth=".care2x_h(rawurlencode((string)($pmonth)))."&pyear=".care2x_h(rawurlencode((string)($pyear)))."&station=".care2x_h(rawurlencode((string)($station))); ?>";
	if(window.care2xOpenChartsModal){care2xOpenChartsModal(urlholder,'Remarks','compact');}else{patientwin=window.open(urlholder,pn,"width=700,height=500,menubar=no,resizable=yes,scrollbars=yes");}
	}

// Codice aggiunto per il foglio di anamnesi
function yellow(pn){
	urlholder="nursing-yellow-paper.php<?php echo URL_REDIRECT_APPEND; ?>&pn="+pn+"<?php echo "&dept_nr=".care2x_h(rawurlencode((string)($ward_nr)))."&location_nr=".care2x_h(rawurlencode((string)($ward_nr)))."&pday=".care2x_h(rawurlencode((string)($pday)))."&pmonth=".care2x_h(rawurlencode((string)($pmonth)))."&pyear=".care2x_h(rawurlencode((string)($pyear)))."&station=".care2x_h(rawurlencode((string)($station))); ?>";
	if(window.care2xOpenChartsModal){care2xOpenChartsModal(urlholder,<?php echo json_encode($LDYellowPaper ?? 'Yellow paper',JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>);}else{patientwin=window.open(urlholder,pn,"width=1000,height=600,menubar=no,resizable=yes,scrollbars=yes");}
	}
//

// Codice aggiunto per il foglio di esame obiettivo
function target(pn){
	urlholder="nursing-target-paper.php<?php echo URL_REDIRECT_APPEND; ?>&pn="+pn+"<?php echo "&dept_nr=".care2x_h(rawurlencode((string)($ward_nr)))."&location_nr=".care2x_h(rawurlencode((string)($ward_nr)))."&pday=".care2x_h(rawurlencode((string)($pday)))."&pmonth=".care2x_h(rawurlencode((string)($pmonth)))."&pyear=".care2x_h(rawurlencode((string)($pyear)))."&station=".care2x_h(rawurlencode((string)($station))); ?>";
	if(window.care2xOpenChartsModal){care2xOpenChartsModal(urlholder,<?php echo json_encode($LDTarget ?? 'Target',JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>);}else{patientwin=window.open(urlholder,pn,"width=700,height=500,menubar=no,resizable=yes,scrollbars=yes");}
	}
//

window.indata = function(room,bed)
{
	urlholder="nursing-station-bettbelegen.php<?php echo URL_REDIRECT_APPEND; ?>&rm="+room+"&bd="+bed+"<?php echo "&py=".care2x_h(rawurlencode((string)($pyear)))."&pm=".care2x_h(rawurlencode((string)($pmonth)))."&pd=".care2x_h(rawurlencode((string)($pday)))."&tb=".str_replace("#","",care2x_h($cfg['top_bgcolor']))."&tt=".str_replace("#","",care2x_h($cfg['top_txtcolor']))."&bb=".str_replace("#","",care2x_h($cfg['body_bgcolor']))."&d=".care2x_h(rawurlencode((string)($cfg['dhtml']))); ?>&s=<?php echo care2x_h($station); ?>&wnr=<?php echo care2x_h($ward_nr); ?>";
	if(window.care2xOpenChartsModal){care2xOpenChartsModal(urlholder,'Bed','compact');}else{indatawin=window.open(urlholder,"bedroom","width=700,height=450,menubar=no,resizable=yes,scrollbars=yes");}
}
function release(room,bed,pid)
{
	urlholder="nursing-station-patient-release.php<?php echo URL_REDIRECT_APPEND; ?>&rm="+room+"&bd="+bed+"&pn="+pid+"<?php echo "&pyear=".care2x_h(rawurlencode((string)($pyear)))."&pmonth=".care2x_h(rawurlencode((string)($pmonth)))."&pday=".care2x_h(rawurlencode((string)($pday)))."&tb=".str_replace("#","",care2x_h($cfg['top_bgcolor']))."&tt=".str_replace("#","",care2x_h($cfg['top_txtcolor']))."&bb=".str_replace("#","",care2x_h($cfg['body_bgcolor']))."&d=".care2x_h(rawurlencode((string)($cfg['dhtml']))); ?>&station=<?php echo care2x_h($station); ?>&ward_nr=<?php echo care2x_h($ward_nr); ?>";
	//indatawin=window.open(urlholder,"bedroom","width=700,height=450,menubar=no,resizable=yes,scrollbars=yes"
	window.location.href=urlholder;
}

function unlock(b,r)
{
<?php
	echo '
	urlholder="nursing-station.php'.URL_REDIRECT_APPEND.'&mode=newdata&care2x_csrf_token='.care2x_csrf_token().'&pn=unlock&rm="+r+"&bd="+b+"&pyear='.care2x_h(rawurlencode((string)($pyear))).'&pmonth='.care2x_h(rawurlencode((string)($pmonth))).'&pday='.care2x_h(rawurlencode((string)($pday))).'&station='.care2x_h(rawurlencode((string)($station))).'&ward_nr='.care2x_h(rawurlencode((string)($ward_nr))).'";
	';
?>
	if(confirm('<?php echo $LDConfirmUnlock ?>'))
	{
		window.location.replace(urlholder);
	}
}

function popinfo(l,d)
{
	urlholder="<?php echo $root_path ?>modules/doctors/doctors-dienstplan-popinfo.php<?php echo URL_REDIRECT_APPEND ?>&nr="+l+"&dept_nr="+d+"&user=<?php echo isset($aufnahme_user) ? care2x_h($aufnahme_user) : '' ?>";
	if(window.care2xOpenChartsModal){care2xOpenChartsModal(urlholder,'Duty info','compact');}else{infowin=window.open(urlholder,"dienstinfo","width=400,height=450,menubar=no,resizable=yes,scrollbars=yes");}
}
function assignWaiting(pn,pw)
{
	urlholder="nursing-station-assignwaiting.php<?php echo URL_REDIRECT_APPEND ?>&pn="+pn+"&pat_station="+pw+"&ward_nr=<?php echo care2x_h($ward_nr) ?>&station=<?php echo care2x_h($station) ?>";
	if(window.care2xOpenChartsModal){care2xOpenChartsModal(urlholder,<?php echo json_encode($LDAssignOcc ?? 'Assign occupant',JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>,'compact');}else{asswin<?php echo care2x_h($sid) ?>=window.open(urlholder,"asswind<?php echo care2x_h($sid) ?>","width=650,height=600,menubar=no,resizable=yes,scrollbars=yes");}

}
function Transfer(pn,pw)
{
			urlholder="nursing-station-transfer-select.php<?php echo URL_REDIRECT_APPEND ?>&pn="+encodeURIComponent(pn)+"&pat_station="+encodeURIComponent(pw||<?php echo json_encode($station ?? '',JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>)+"&ward_nr=<?php echo care2x_h($ward_nr) ?>&station=<?php echo care2x_h($station) ?>";
		if(window.care2xOpenChartsModal){care2xOpenChartsModal(urlholder,<?php echo json_encode($LDTransferPatient ?? 'Transfer patient',JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>,'compact');}else{transwin<?php echo care2x_h($sid) ?>=window.open(urlholder,"transwin<?php echo care2x_h($sid) ?>","width=650,height=600,menubar=no,resizable=yes,scrollbars=yes");}
}
<?php
require($root_path.'include/core/inc_checkdate_lang.php');
?>

</script>

<style type="text/css" name="s2">
td.vn { font-family:verdana,arial; color:#000088; font-size:10}
</style>

<?php

$sTemp = ob_get_contents();

ob_end_clean();

$smarty->append('JavaScript',$sTemp);
// Ensure defaults
$w_waitlist = isset($w_waitlist) ? $w_waitlist : 0;
$smarty->assign('sOpenWardMngmt','');
// Ensure sWarningPrompt exists
$smarty->assign('sWarningPrompt','');

if(($occup=='template')&&(!$mode)&&(!isset($list)||!$list)){

	$smarty->assign('sWarningPrompt',$LDNoListYet.'<br>
			 <form action="nursing-station.php" method=post>
			<input type="hidden" name="sid" value="'.care2x_h($sid).'">
   			<input type="hidden" name="lang" value="'.care2x_h($lang).'">
   			<input type="hidden" name="pyear" value="'.care2x_h($pyear).'">
 			<input type="hidden" name="pmonth" value="'.care2x_h($pmonth).'">
  			<input type="hidden" name="pday" value="'.care2x_h($pday).'">
			<input type="hidden" name="station" value="'.care2x_h($station).'">
			<input type="hidden" name="ward_nr" value="'.care2x_h($ward_nr).'">
			<input type="hidden" name="mode" value="getlast">
			<input type="hidden" name="c" value="1">
			<input type="hidden" name="edit" value="'.care2x_h($edit).'">
   			'.createCssSubmitButton($LDShowLastList).'
 			</form>');

}elseif($mode=="getlast"){

	$sWarnBuffer = $LDLastList;
			if($c>2) $sWarnBuffer = $sWarnBuffer.'<font color=red><b>'.$LDNotToday.'</b></font><br>'.str_replace("~nr~",$c,$LDListFrom);
				else $sWarnBuffer = $sWarnBuffer.'<font color=red><b>'.$LDFromYesterday.'</b></font><br>
				';
			$sWarnBuffer = $sWarnBuffer.'
			<form action="nursing-station.php" method=post>
			<input type="hidden" name="sid" value="'.care2x_h($sid).'">
    		<input type="hidden" name="lang" value="'.care2x_h($lang).'">
  			<input type="hidden" name="pyear" value="'.care2x_h($pyear).'">
 			<input type="hidden" name="pmonth" value="'.care2x_h($pmonth).'">
  			<input type="hidden" name="pday" value="'.care2x_h($pday).'">
			<input type="hidden" name="station" value="'.care2x_h($station).'">
			<input type="hidden" name="ward_nr" value="'.care2x_h($ward_nr).'">
			<input type="hidden" name="mode" value="copylast">&nbsp;&nbsp;&nbsp;';
			if($c>2) $sWarnBuffer = $sWarnBuffer.createCssSubmitButton($LDCopyAnyway);
				else $sWarnBuffer = $sWarnBuffer.'
   					'.createCssSubmitButton($LDTakeoverList);
			$sWarnBuffer = $sWarnBuffer.'
			&nbsp;&nbsp;&nbsp;'.createCssPlainButton($LDDoNotCopy,array('onclick'=>"javascript:window.location.href='nursing-station.php?sid=".$sid."&edit=1&list=1&station=".$station."&mode=fresh'")).'
 			</form>';

	$smarty->assign('sWarningPrompt',$sWarnBuffer);
}

# If ward exists, show the occupancy list

if($ward_ok){

	if($pyear.$pmonth.$pday<date('Ymd')){
	 	$smarty->assign('sWarningPrompt','
		<img '.createComIcon($root_path,'warn.gif','0','absmiddle',TRUE).'> <font color="#ff0000"><b>'.$LDAttention.'</font> '.$LDOldList.'</b>');

		# Prevent adding new patients to the list  if list is old
		$edit=FALSE;
	}

	# Start here, create the occupancy list
	# Assign the column  names

	$smarty->assign('sOnePixel','');
	$smarty->assign('LDRoom',$LDRoom);
	$smarty->assign('LDBed',$LDPatListElements[1]);
	$smarty->assign('LDFamilyName',$LDLastName);
	$smarty->assign('LDName',$LDName);
	$smarty->assign('LDBirthDate',$LDBirthDate);
	$smarty->assign('LDPatNr',$LDPatListElements[5]);
	$smarty->assign('LDInsuranceType',$LDPatListElements[6]);
	$smarty->assign('LDOptions',$LDPatListElements[7]);

	# Initialize help flags
	$toggle=1;
	$room_info=array();
	# Set occupied bed counter
	$occ_beds=0;
	$lock_beds=0;
	$males=0;
	$females=0;
	$cflag=$ward_info['room_nr_start'];

	# Initialize list rows container string
	$sListRows='';

	# Loop trough the ward rooms

	for ($i=$ward_info['room_nr_start'];$i<=$ward_info['room_nr_end'];$i++){

		if($room_ok){
			$room_info=$room_obj->FetchRow();
		}else{
			$room_info['nr_of_beds']=1;
			$edit=false;
		}

		// Scan the patients object if the patient is assigned to the bed & room
		# Loop through room beds

		for($j=1;$j<=$room_info['nr_of_beds'];$j++){

			# Reset elements

			$smarty->assign('sMiniColorBars','');
			$smarty->assign('sRoom','');
			$smarty->assign('sBed','');
			$smarty->assign('sBedIcon','');
			$smarty->assign('cComma','');
			$smarty->assign('sFamilyName','');
			$smarty->assign('sName','');
			$smarty->assign('sTitle','');
			$smarty->assign('sBirthDate','');
			$smarty->assign('sPatNr','');
			$smarty->assign('sAdmitDataIcon','');
			$smarty->assign('sChartFolderIcon','');
			$smarty->assign('sYellowPaper','');
			$smarty->assign('sTarget','');
			$smarty->assign('sNotesIcon','');
			$smarty->assign('sTransferIcon','');
			$smarty->assign('sDischargeIcon','');

			$sAstart='';
			$sAend='';
			$sFamNameBuffer='';
			$sNameBuffer='';
			$bed = array();
			if($patients_ok){

				if(isset($patient[$i][$j])){
			 		$bed=$patient[$i][$j];
    			 	$is_patient=true;
				 	# Increase occupied bed nr
				 	$occ_beds++;
		 		}else{
		 			$is_patient=false;
					$bed=array();
				}
			}
			# set room nr change flag , toggle row color
			if($cflag!=$i){
				$toggle=!$toggle;
				$cflag=$i;
			}

			# set row color/class

			if ($toggle){
				$smarty->assign('bToggleRowClass',TRUE);
			}else{
				$smarty->assign('bToggleRowClass',FALSE);
			}

			# Check if bed is locked
			if(isset($room_info['closed_beds']) and stristr($room_info['closed_beds'],$j.'/')){
				$bed_locked=true;
				$lock_beds++;
				# Consider locked bed as occupied so increase occupied bed counter
				$occ_bed++;
			}else{
				$bed_locked=false;
			}

			# If patient and edit show small color bars
			if(!empty($is_patient) && !empty($edit) && !empty($bed['encounter_nr'])){
			 	$smarty->assign('sMiniColorBars','<a href="javascript:getinfo('.care2x_h(json_encode($bed['encounter_nr'],JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).')">
			 		<img src="'.$root_path.'main/imgcreator/imgcreate_colorbar_small.php'.URL_APPEND.'&pn='.care2x_h(rawurlencode((string)($bed['encounter_nr']))).'" alt="'.$LDSetColorRider.'" align="absmiddle" border=0 width=80 height=18>
			 		</a>');
			}

			# If bed nr  is 1, show the room number
			if($j==1){
				$smarty->assign('sRoom',care2x_h(strtoupper($ward_info['roomprefix'])).$i);
			} else{
				$smarty->assign('sRoom','');
			}

			//$smarty->assign('sBed',strtoupper(chr($j+96))); //#27
			$smarty->assign('sBed',$j);

			# If patient, show images by sex
			if(!empty($is_patient)){
				$sBuffer = '<a href="javascript:popPic('.care2x_h(json_encode($bed['pid'],JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).')">';
				switch(strtolower($bed['sex'])){
					case 'f':
						$smarty->assign('sBedIcon',$sBuffer.'<img '.createComIcon($root_path,'spf.gif','0','',TRUE).'></a>');
						$females++;
						break;
					case 'm':
						$smarty->assign('sBedIcon',$sBuffer.'<img '.createComIcon($root_path,'spm.gif','0','',TRUE).'></a>');
						$males++;
						break;
					default:
						$smarty->assign('sBedIcon',$sBuffer.'<img '.createComIcon($root_path,'bn.gif','0','',TRUE).'></a>');
				}

			}elseif($bed_locked){
				$smarty->assign('sBedIcon','<img '.createComIcon($root_path,'delete2.gif','0','',TRUE).'>');
			}
			elseif($edit){ // Else show the image link to assign bed to patient
				$smarty->assign('sBedIcon','<a href="nursing-station-bettbelegen.php'.URL_APPEND.'&rm='.$i.'&bd='.$j.'&py='.care2x_h(rawurlencode((string)($pyear))).'&pm='.care2x_h(rawurlencode((string)($pmonth))).'&pd='.care2x_h(rawurlencode((string)($pday))).'&tb='.str_replace('#','',care2x_h($cfg['top_bgcolor'])).'&tt='.str_replace('#','',care2x_h($cfg['top_txtcolor'])).'&bb='.str_replace('#','',care2x_h($cfg['body_bgcolor'])).'&d='.care2x_h(rawurlencode((string)($cfg['dhtml']))).'&s='.care2x_h(rawurlencode((string)($station))).'&wnr='.care2x_h(rawurlencode((string)($ward_nr))).'"><img '.createComIcon($root_path,'plus2.gif','0','',TRUE).' alt="'.$LDClk2Occupy.'"></a>');
			}

			# Show the patients name with link to open charts
			if($edit){

				$sAstart = '<a href="';
				if(!$bed_locked){
					$encNr = !empty($bed['encounter_nr']) ? $bed['encounter_nr'] : '';
					$sAstart = $sAstart.$root_path.'modules/registration_admission/aufnahme_pass.php'.URL_APPEND.'&target=search&fwd_nr='.care2x_h(rawurlencode((string)($encNr))).'" title="'.$LDClk2Show.'">';
				}else{
					$sAstart = $sAstart.'javascript:unlock('.care2x_h(json_encode(strtoupper($j),JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).',\''.$i.'\')" title="'.$LDInfoUnlock.'">'.$LDLocked; //$j=bed   $i=room number
				}
			}else{
				if($bed_locked){
					$smarty->assign('cComma','');
				}
			}

			if(!empty($is_patient) && !empty($bed['encounter_nr'])){

				$smarty->assign('sTitle',care2x_h(ucfirst($bed['title'])));

				if(isset($sln) && $sln) $sFamNameBuffer = str_ireplace($sln,'<span style="background:yellow">'.ucfirst($sln).'</span>',ucfirst($bed['name_last']));
					else $sFamNameBuffer = ucfirst($bed['name_last']);

				if($bed['name_last']) $smarty->assign('cComma',',');
					else $smarty->assign('cComma','');

				if(isset($sfn) && $sfn) $sNameBuffer = str_ireplace($sfn,'<span style="background:yellow">'.ucfirst($sln).'</span>',ucfirst($bed['name_first']));
					else $sNameBuffer = ucfirst($bed['name_first']);

			}else{
				$smarty->assign('sFamilyName','');
				$smarty->assign('sName','');
				$smarty->assign('cComma','');
			}

			if($edit) $sAend ='</a>';
				else $sAend='';

			# Assign the family and first names together with the <a href></a> tags

			if($bed_locked){
				$smarty->assign('sFamilyName',$sAstart.$sAend);
			}else{
				$smarty->assign('sFamilyName',$sAstart.$sFamNameBuffer.$sAend);
				$smarty->assign('sName',$sAstart.$sNameBuffer.$sAend);
			}

			if(isset($bed['date_birth'])){

				if(isset($sg) && $sg) $smarty->assign('sBirthDate',str_ireplace(care2x_h($sg),"<font color=#ff0000><b>".care2x_h(ucfirst($sg))."</b></font>",care2x_h(formatDate2Local($bed['date_birth'],$date_format))));
					else $smarty->assign('sBirthDate',care2x_h(formatDate2Local($bed['date_birth'],$date_format)));
			}

			if (isset($bed['encounter_nr'])) $smarty->assign('sPatNr',care2x_h($bed['encounter_nr']));

			$sBuffer = '';
			if(isset($bed['insurance_class_nr']) and $bed['insurance_class_nr']!=2) $sBuffer = $sBuffer.'<font color="#ff0000">';

			if (isset($bed['insurance_LDvar'])) {
				if(isset(${$bed['insurance_LDvar']})&&!empty(${$bed['insurance_LDvar']}))  $sBuffer = $sBuffer.${$bed['insurance_LDvar']};
					else  $sBuffer = $sBuffer.$bed['insurance_name'];
			} else {
				$sBuffer = '';
			}

			$smarty->assign('sInsuranceType',$sBuffer);

			if($edit){
				if(!empty($is_patient) && !empty($bed['encounter_nr'])){

					$smarty->assign('sAdmitDataIcon','<a href="'.$root_path.'modules/registration_admission/aufnahme_pass.php'.URL_APPEND.'&target=search&fwd_nr='.care2x_h(rawurlencode((string)($bed['encounter_nr']))).'" title="'.$LDAdmissionData.' : '.$LDClk2Show.'"><img '.createComIcon($root_path,'pdata.gif','0','',TRUE).' alt="'.$LDAdmissionData.' : '.$LDClk2Show.'"></a>');

					$smarty->assign('sChartFolderIcon','<a href="javascript:getinfo('.care2x_h(json_encode($bed['encounter_nr'],JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).')"><img '.createComIcon($root_path,'open.gif','0','',TRUE).' alt="'.$LDShowPatData.'"></a>');

					$sBuffer = '<a href="javascript:getrem('.care2x_h(json_encode($bed['encounter_nr'],JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).')"><img ';
					if($bed['ward_notes']) $sBuffer = $sBuffer.createComIcon($root_path,'bubble3.gif','0','',TRUE);
						else $sBuffer = $sBuffer.createComIcon($root_path,'bubble2.gif','0','',TRUE);
					$sBuffer = $sBuffer.' alt="'.$LDNoticeRW.'"></a>';

					// Aggiunta codice per il foglio di anamnesi e per l'esame obiettivo'

					$smarty->assign('sYellowPaper','<a href="javascript:yellow('.care2x_h(json_encode($bed['encounter_nr'],JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).')"><img '.createComIcon($root_path,'yellowlist.gif','0','',TRUE).' alt="'.$LDYellowPaper.'"></a>');
					$smarty->assign('sTarget','<a href="javascript:target('.care2x_h(json_encode($bed['encounter_nr'],JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).')"><img '.createComIcon($root_path,'articles.gif','0','',TRUE).' alt="'.$LDTarget.'"></a>');

					//

					$smarty->assign('sNotesIcon',$sBuffer);

					$smarty->assign('sTransferIcon','<a href="javascript:Transfer('.care2x_h(json_encode($bed['encounter_nr'],JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).')"><img '.createComIcon($root_path,'xchange.gif','0','',TRUE).' alt="'.$LDTransferPatient.'"></a>');
					$smarty->assign('sDischargeIcon','<a href="javascript:release('.care2x_h(json_encode($bed['room_nr'],JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).','.care2x_h(json_encode($bed['bed_nr'],JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).','.care2x_h(json_encode($bed['encounter_nr'],JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).')"><img '.createComIcon($root_path,'bestell.gif','0','',TRUE).' alt="'.$LDReleasePatient.'"></a>');
				}
			}

			# Create the rows using ward_occupancy_list_row.tpl template
			ob_start();
				$smarty->display('nursing/ward_occupancy_list_row.tpl');
				$sListRows = $sListRows.ob_get_contents();
			ob_end_clean();

		} // end of bed loop

		# Append the new row to the previous row in string

		$smarty->assign('sOccListRows',$sListRows);
	} // end of ward loop


	# Final occupancy list line

	# Prepare the stations quick info data
	# Occupancy in percent
	if ($nr_beds != 0) {
		$occ_percent=ceil(($occ_beds/$nr_beds)*100);
	} else {
		$occ_percent=0;
	}
	# Nr of vacant beds
	$vac_beds=$nr_beds-$occ_beds;

	# Declare template items
	$TP_DOC1_BLOCK='';
	$TP_DOC2_BLOCK='';
	$TP_ICON1='';
	$TP_ICON2='';
	$TP_Legend1_BLOCK='';

	//$buf1='<img '.createComIcon($root_path,'powdot.gif','0','absmiddle').'>';
	# Create waiting list block
	if($waitlist_count&&$edit){
		while($waitpatient=$waitlist->FetchRow()){
			$buf2='';
			//if($waitpatient['current_ward_nr']!=$ward_nr) $buf2='<nobr>'.$waitpatient['ward_id'].'::';
			if($waitpatient['current_ward_nr']!=$ward_nr) $buf2=createComIcon($root_path,'red_dot.gif','0','',TRUE);
				else  $buf2=createComIcon($root_path,'green_dot.gif','0','',TRUE);
			$TP_WLIST_BLOCK = isset($TP_WLIST_BLOCK) ? $TP_WLIST_BLOCK : '';
			$TP_WLIST_BLOCK.='<nobr><img '.$buf2.'><a href="javascript:assignWaiting('.care2x_h(json_encode($waitpatient['encounter_nr'],JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).','.care2x_h(json_encode($waitpatient['ward_id'],JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).')">';
			$TP_WLIST_BLOCK.='&nbsp;'.care2x_h($waitpatient['name_last']).', '.care2x_h($waitpatient['name_first']).' '.care2x_h(formatDate2Local($waitpatient['date_birth'],$date_format)).'</nobr></a><br>';
		}
	}else{
		$TP_WLIST_BLOCK='&nbsp;';
	}
	if($edit){
		$wlist_url=$thisfile.URL_APPEND.'&ward_nr='.$ward_nr.'&edit='.$edit.'&station='.$station;
		if($w_waitlist){
			$TP_WLIST_OPT =	'[<a href="'.$wlist_url.'&w_waitlist=0">'.$LDShowWardOnly.'</a>]';
		}else{
			$TP_WLIST_OPT=	'[<a href="'.$wlist_url.'&w_waitlist=1">'.$LDShowAll.'</a>]';
		}
	}
	# Create doctors-on-duty block
	if(isset($person1)){
		$TP_DOC1_BLOCK='<a href="javascript:popinfo('.care2x_h(json_encode($pnr1,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).','.care2x_h(json_encode($dept_nr,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).')" title="'.$LDClk4Phone.'">'.care2x_h($person1['name_last']).', '.care2x_h($person1['name_first']).'</a>';
		$TP_ICON1='<img '.createComIcon($root_path,'violet_phone.gif','0','absmiddle',TRUE).'>';
	}
	if(isset($person2)){
		$TP_DOC2_BLOCK='<a href="javascript:popinfo('.care2x_h(json_encode($pnr2,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).','.care2x_h(json_encode($dept_nr,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).')" title="'.$LDClk4Phone.'">'.care2x_h($person2['name_last']).', '.care2x_h($person2['name_first']).'</a>';
		$TP_ICON2=$TP_ICON1;
	}

	# Create the legend block
	$TP_Legend1_BLOCK.='
	&nbsp;<img '.createComIcon($root_path,'green_dot.gif','0','absmiddle',TRUE).'>&nbsp;<b>'.$LDOwnPatient.'</b><br>
	&nbsp;<img '.createComIcon($root_path,'red_dot.gif','0','absmiddle',TRUE).'> <b>'.$LDNonOwnPatient.'</b><br>
	&nbsp;<img '.createComIcon($root_path,'plus2.gif','0','absmiddle',TRUE).'> <b>'.$LDFreeOccupy.'</b><br>
	&nbsp;<img '.createComIcon($root_path,'delete2.gif','0','absmiddle',TRUE).'> <b>'.$LDLocked.'</b><br>
	';

	if($edit&&$patients_ok){
		$TP_Legend1_BLOCK.= '&nbsp;<img '.createComIcon($root_path,'pdata.gif','0','absmiddle',TRUE).'> <b>'.$LDAdmissionData.'</b><br>
		&nbsp;<img '.createComIcon($root_path,'open.gif','0','absmiddle',TRUE).'> <b>'.$LDOpenFile.'</b><br>
		&nbsp;<img '.createComIcon($root_path,'yellowlist.gif','0','absmiddle',TRUE).'> <b>'.$LDYellowPaper.'</b><br>
		&nbsp;<img '.createComIcon($root_path,'articles.gif','0','absmiddle',TRUE).'> <b>'.$LDTarget.'</b><br>
		&nbsp;<img '.createComIcon($root_path,'bubble2.gif','0','absmiddle',TRUE).'> <b>'.$LDNotesEmpty.'</b><br>
		&nbsp;<img '.createComIcon($root_path,'bubble3.gif','0','absmiddle',TRUE).'> <b>'.$LDNotes.'</b><br>
		&nbsp;<nobr><img '.createComIcon($root_path,'xchange.gif','0','absmiddle',TRUE).'> <b>'.$LDTransferPatient.'</b></nobr><br>
		&nbsp;<img '.createComIcon($root_path,'bestell.gif','0','absmiddle',TRUE).'> <b>'.$LDRelease.'</b><br>
		';

		$TP_Legend2_BLOCK= '
		&nbsp;<img '.createComIcon($root_path,'spf.gif','0','absmiddle',TRUE).'> <b>'.$LDFemale.'</b><br>
		&nbsp;<img '.createComIcon($root_path,'spm.gif','0','absmiddle',TRUE).'> <b>'.$LDMale.'</b><br>';
	}
	# Load the quick info block template
	$TP_WLIST_OPT = isset($TP_WLIST_OPT) ? $TP_WLIST_OPT : '';
	$TP_Legend2_BLOCK = isset($TP_Legend2_BLOCK) ? $TP_Legend2_BLOCK : '';
	$tp=$TP_obj->load('nursing/tp_ward_quickinfo.htm');

	# Buffer orig template output
	ob_start();
		care2x_echo_template($tp,get_defined_vars());
		$sTemp = ob_get_contents();
	ob_end_clean();
	 # Assign to page template object
	$smarty->assign('sSubMenuBlock',$sTemp);

}else{

	$smarty->assign('sNewWardLink','<ul><div class="prompt"><img '.createMascot($root_path,'mascot1_r.gif','0','absmiddle').'>
			'.str_replace("~station~",care2x_h(strtoupper($station)),$LDNoInit).'</b></font><br>
			<a href="nursing-station-new.php'.URL_APPEND.'&station='.care2x_h(rawurlencode((string)($station))).'&edit='.care2x_h(rawurlencode((string)($edit))).'">'.$LDIfInit.' <img '.createComIcon($root_path,'bul_arrowgrnlrg.gif','0','',TRUE).'></a><p>
			</div></ul>');
} // end of if ward_ok

if($pday.$pmonth.$pyear<>date('dmY'))

	$smarty->assign('sToArchiveLink','<p>
			<a href="nursing-station-archiv.php'.URL_APPEND.'">'.$LDClk2Archive.' <img '.createComIcon($root_path,'bul_arrowgrnlrg.gif','0','',TRUE).'></a>
			<p>');

$smarty->assign('pbClose','<a href="'.$breakfile.'">'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),'').'</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp');

// Ensure edit enabled to allow indata()
$edit = 1;
$smarty->assign('sOpenWardMngmt','<a href="nursing-station-pass.php'.URL_APPEND.'&edit=1&rt=pflege&ward_nr='.care2x_h(rawurlencode((string)($ward_nr))).'&station='.(care2x_h($ward_info['name'] ?? '')).'"><img '.createComIcon($root_path,'uparrowgrnlrg.gif','0','absmiddle',TRUE).'> '.$LDOpenWardManagement.'</a>');


# Assign the submenu to the mainframe center block

 $smarty->assign('sMainBlockIncludeFile','nursing/ward_occupancy.tpl');

 /**
 * show Template
 */
 $smarty->display('common/mainframe.tpl');

 ?>
