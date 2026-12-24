<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
$custom_lang_file = $custom_lang_file ?? '';
if (file_exists($custom_lang_file)) {include "./lang_en_custom.php";}

/**
* CARE2X Integrated Hospital Information System version deployment 1.1 (mysql) 2004-01-11
* GNU General Public License
* Copyright 2002,2003,2004,2005,2006 Elpidio Latorilla
* , elpidio@care2x.org
*
* See the file "copy_notice.txt" for the licence notice
*/
$lang_tables=array('actions.php');
define('LANG_FILE','nursing.php');
$local_user='ck_pflege_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');
# Stage 5 nursing: state-changing mode(s) are POST-only
# (legitimate forms are method="post" + Stage 4 CSRF token).
care2x_require_post_for_modes($mode ?? '',array('save'));
if($edit&&!($_COOKIE[$local_user.$sid] ?? '')) {header('Location:'.$root_path.'language/'.$lang.'/lang_'.$lang.'_invalid-access-warning.php'); exit;};

$thisfile=basename(__FILE__);
$breakfile="nursing-station-patientdaten.php?sid=$sid&lang=$lang&station=$station&pn=$pn&edit=$edit";

/* Create encounter object */
require_once($root_path.'include/care_api_classes/class_encounter.php');
$enc_obj= new Encounter;
/* Create nursing notes object */
require_once($root_path.'include/care_api_classes/class_notes_nursing.php');
$report_obj= new NursingNotes;
/* Load global configs */
require_once($root_path.'include/care_api_classes/class_globalconfig.php');

/**
Load custom file - note that by default we will assume english
**/

$custom_lang_file = $root_path."language/".$lang.'/lang_'.$lang.'_custom.php';
include($custom_lang_file);

$GLOBAL_CONFIG=array();
$glob_obj=new GlobalConfig($GLOBAL_CONFIG);
$glob_obj->getConfig('patient_%');

/* Establish db connection */
if(!isset($db)||!$db) include($root_path.'include/core/inc_db_makelink.php');
if($dblink_ok)
{
	/* Load date formatter */
    include_once($root_path.'include/core/inc_date_format_functions.php');


	if($mode=='save'){

		if(($indatetime_date)){

		if (($_POST['editid'] ?? '') != "") {

		    // Load the editor functions
			include_once($root_path.'modules/news/includes/inc_editor_fx.php');
		    // Load the visual signalling functions
			include_once($root_path.'include/core/inc_visual_signalling_fx.php');
			// Prepare  the date
			$indatetime_date=formatDate2STD($indatetime_date,$date_format);
			//$indatetime_time=$_POST['indatetime_time'].':00';
			$indatetime_time="00:00:00";

			// PDO update
			$updateSql = "UPDATE care_encounter_custom_tc SET indatetime = :indatetime, `time` = :turntime, `position` = :position, createid = :createid WHERE nr = :nr";
			$stmt = Database::pdo()->prepare($updateSql);
			$stmt->execute([
				':indatetime' => $indatetime_date." ".$indatetime_time,
				':turntime' => ($_POST['turntime'] ?? ''),
				':position' => ($_POST['pos'] ?? ''),
				':createid' => ($_SESSION['sess_login_userid'] ?? ''),
				':nr' => $editid
			]);
			if ($stmt->rowCount() > 0) { $saved = true; }

		}else{

		    // Load the editor functions
			include_once($root_path.'modules/news/includes/inc_editor_fx.php');
		    // Load the visual signalling functions
			include_once($root_path.'include/core/inc_visual_signalling_fx.php');
			// Prepare  the date
			$indatetime_date=formatDate2STD($indatetime_date,$date_format);
			//$indatetime_time=$_POST['indatetime_time'].':00';
			$indatetime_time=date("h:i",strtotime(($_POST['turntime'] ?? '')));
			// first, check if this date has been added before


			// PDO insert
			$insertSql = "INSERT INTO care_encounter_custom_tc (encounter_nr, createid, indatetime, time, position) VALUES (:encounter_nr, :createid, :indatetime, :time, :position)";
			$stmt = Database::pdo()->prepare($insertSql);
			$stmt->execute([
				':encounter_nr' => $pn,
				':createid' => ($_SESSION['sess_login_userid'] ?? ''),
				':indatetime' => $indatetime_date." ".$indatetime_time,
				':time' => ($_POST['turntime'] ?? ''),
				':position' => ($_POST['pos'] ?? '')
			]);
			if (Database::pdo()->lastInsertId()) { $saved = true; }


			//echo $q;

			



		} // insert of new record

		} else {
						$saved=false;
					echo "<p>"."$LDDbNoSave";
		}







			if($saved){
					header("location:$thisfile?sid=$sid&lang=$lang&saved=1&pn=$pn&station=$station&edit=$edit");
			} else {


			}

}

}

else{
	echo "$LDDbNoLink<br>"."<br>";
}


# Start Smarty templating here
 /**
 * LOAD Smarty
 */
 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('nursing');

# Title in toolbar
 $smarty->assign('sToolbarTitle',care2x_h($TC_title)." ".care2x_h($station));

 # hide return button
 $smarty->assign('pbBack',FALSE);

 # href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('nursing_report.php','','',".care2x_h(json_encode($station,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).",".care2x_h(json_encode($TC_title,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).")");

 # href for close button
 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('sWindowTitle',care2x_h($TC_title)." ".care2x_h($station));

 # Body Onload JS
 $sOnLoadJs ='onLoad="if (window.focus) window.focus();';
if((($mode=='save')||($saved)) && $edit) $sOnLoadJs =$sOnLoadJs.";window.location.href='#bottom';document.berichtform.indatetime_date.focus()";
$smarty->assign('sOnLoadJs',$sOnLoadJs.'"');


# Collect javascript code

ob_start();
?>

<style type="text/css">
div.fva2_ml10 {font-size: 12; margin-left: 10;}
div.fa2_ml10 {font-size: 12; margin-left: 10;}
div.fva2_ml3 {font-size: 12; margin-left: 3; }
div.fa2_ml3 {font-size: 12; margin-left: 3; }
</style>

<script language="javascript" src="<?php echo $root_path; ?>js/care2x-charts-modal.js?v=<?php echo @filemtime($root_path.'js/care2x-charts-modal.js'); ?>"></script>
<script language="javascript">
<!--
  var urlholder;
  var focusflag=0;
  var formsaved=0;

function pruf(d){

	if(((d.indatetime_date.value)&&(
		(document.getElementById('6am_supine').checked)||
		(document.getElementById('8am_llat').checked)||
		(document.getElementById('10am_rlat').checked)||
		(document.getElementById('12am_supine').checked)||
		(document.getElementById('2pm_llat').checked)||
		(document.getElementById('4pm_rlat').checked)||
		(document.getElementById('6pm_supine').checked)||
		(document.getElementById('8pm_llat').checked)||
		(document.getElementById('10pm_rlat').checked)||
		(document.getElementById('12pm_supine').checked)||
		(document.getElementById('2am_llat').checked)||
		(document.getElementById('4am_rlat').checked)||
		(document.getElementById('6am_supine').checked)
		))) return true;
	else
	{
		alert("<?php echo $LDAlertIncomplete ?>");
		return false;
	}
}

function submitform(){
	document.forms[0].submit();
	}

function closewindow(){
	opener.window.focus();
	window.close();
	}

function resetinput(){
	document.berichtform.reset();
	}

function select_this(formtag){
		document.berichtform.elements[formtag].select();
	}

function getinfo(patientID){
	urlholder="nursing-station.php?sid=<?php echo care2x_h($sid)."&lang=".care2x_h(rawurlencode((string)($lang))) ?>&route=validroute&patient=" + patientID + "&user=<?php echo (care2x_h($_COOKIE[$local_user.$sid] ?? '')).'"' ?>;
	if(window.care2xOpenChartsModal){care2xOpenChartsModal(urlholder,'Charts and records');}else{patientwin=window.open(urlholder,patientID,"width=600,height=400,menubar=no,resizable=yes,scrollbars=yes");}
	}
function sethilite(d){
	d.focus();
	d.value=d.value+"~";
	d.focus();
	}
function endhilite(d){
	d.focus();
	d.value=d.value+"~~";
	d.focus();
	}

<?php require($root_path.'include/core/inc_checkdate_lang.php'); ?>
-->
</script>
<?php

$sTemp = ob_get_contents();
ob_end_clean();
$smarty->append('JavaScript',$sTemp);

# Buffer page output

ob_start();

?>

<form name="berichtform" method="post" action="<?php echo $thisfile ?>" onSubmit="return pruf(this)">
<table   cellpadding="0" cellspacing=1 border="0">
<tr  valign="top">
<td colspan=4 bgcolor="#99ccff"  width="50%">
<?php
echo '<img src="'.$root_path.'main/imgcreator/barcode_label_single_large.php?sid='.care2x_h(rawurlencode((string)($sid))).'&lang='.care2x_h(rawurlencode((string)($lang))).'&fen='.care2x_h(rawurlencode((string)($full_en))).'&en='.care2x_h(rawurlencode((string)($pn))).'" width=282 height=178>';
?>
</td>
<td colspan=4 bgcolor="#99ccff"><div class=fva2_ml10>

<?php

echo '<font size="7">'.care2x_h($TC_title).' <p><font size=2>';

?>
</div></td></tr>
</table>

<script language="JavaScript">

function EditRecord(id,rec) {

	editcolor='#FFFF00';

	document.getElementById('editid').value=rec;

	// prefill date

	document.getElementById('indatetime_date').value=eval("document.getElementById('date_'+id).value");
	document.getElementById('indatetime_date').style.backgroundColor=editcolor;

	// prefill time

	document.getElementById('turntime').value=eval("document.getElementById('time_'+id).innerHTML");
	document.getElementById('turntime').style.backgroundColor=editcolor;

	// prefill turn

	thisturn=eval("document.getElementById('pos_"+id+"').innerHTML");

	for (i=0;i<document.getElementById('pos_sel').options.length;i++) {

		if (document.getElementById('pos_sel').options[i].text == thisturn) {

			document.getElementById('pos_sel').options.selectedIndex=i;
		}

	}

	document.getElementById('pos_sel').style.backgroundColor=editcolor;

}

</script>

<table bgcolor='#99ccff' cellpadding=0 cellspacing=0>
<tr>
<td valign="top">


</td>

<?php

// now, loop through all records and then show a column representing each day

$res=Database::query("SELECT * FROM care_encounter_custom_tc WHERE encounter_nr = :pn ORDER BY DATE(indatetime), time",[':pn'=>$pn]);

while ($resd=$res->fetch()) {

$thisdate=date("m/d/Y",strtotime($resd['indatetime']));

$alldates[$thisdate][]=$resd['time']."\t".$resd['position']."\t".$resd['nr'];

}

$alldates = $alldates ?? array();
foreach ($alldates as $var => $val) {

?>

<td valign="top" bgcolor="#99ccff">
<table width=215 style="font-size:9px" bgcolor="#33ccff" cellpadding=0 cellspacing=0>
<tr>
<td height=20 align=center>
<b><?php echo date("d/m/Y",strtotime($var))?></b>
</td>
</tr>
</table>

<?php

$days++;

foreach ($alldates[$var] as $var2 => $val2) {

list($time,$pos,$id)=explode("\t",$val2);

$times++;

if (stristr($LDSUPINE,$pos)) {$color="#0000AA";}
if (stristr($LDLEFTLATERAL,$pos)) {$color="#00AA00";}
if (stristr($LDRIGHTLATERAL,$pos)) {$color="#AA0000";}

$tc++;

?>

<div id="<?php echo care2x_h($id)?>">
<table height=10 width=215 bgcolor="<?php echo care2x_h($color)?>" cellpadding=5 cellspacing=0><tr><td>
<input type=hidden id="date_<?php echo care2x_h($tc)?>" value="<?php echo date("d/m/Y",strtotime($var))?>">
<span style="font-size:9px"><font color=white><b><span id="time_<?php echo care2x_h($tc)?>"><?php echo date("H:i",strtotime($time))?></span> <span><?php echo " (".date("h:i a",strtotime($time)).")"?></span></b> : <span id="pos_<?php echo care2x_h($tc)?>"><?php echo care2x_h($pos)?></span></font></font>
</td><td align=right><span style="background-color:yellow">&nbsp;<a href="javascript:EditRecord(<?php echo care2x_h(json_encode($tc,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)) ?>,<?php echo care2x_h(json_encode($id,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)) ?>)"><?php echo $LDEDIT ?></a>&nbsp;</span></td></tr></table>
</div>

<?php

}

?>

</td>

<?php

}

?>

</tr>
</table>
<br>
<table bgcolor="#99ccff">
<tr>

<td>

<?php echo $LDDate?><br>
<table><tr><td>
		<?php
			//gjergji : new calendar
			require_once ('../../js/jscalendar/calendar.php');
			$calendar = new DHTML_Calendar('../../js/jscalendar/', $lang, 'calendar-system', true);
			$calendar->load_files();
  			echo $calendar->show_calendar($calendar,$date_format,'indatetime_date');
			//end : gjergji
 		?>
</td>
</tr></table>

</td>

<td>

<?php echo $LDTime?><br>
<table><tr><td><input size=10 type=text name=turntime id=turntime maxlength=5></td><td>HH:MM (13:00)</td></tr></table>

</td>

<td>
<?php echo $LDPosition ?><br>
<table><tr><td><select name="pos" id="pos_sel">
<option><?php echo $LDSUPINE ?></option>
<option><?php echo $LDLEFTLATERAL ?></option>
<option><?php echo $LDRIGHTLATERAL ?></option>
</select>
</td></tr></table>
</td>

<td>
<a href='nursing-station-patientdaten-custom-tc.php<?php echo URL_REDIRECT_APPEND?>&station=<?php echo care2x_h($station)?>&pn=<?php echo care2x_h($pn)?>&edit=<?php echo care2x_h($edit)?>'><span style="background-color:yellow"><?php echo $LDEDIT ?></span></a>
</td>
</tr></table>


<p>

<table width="650"  cellpadding="0" cellspacing="0">
<tr>
<td>
<?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save'),'','',array('title'=>($LDSave ?? ''))); ?>
</td>

<td>



</td>
</tr>
</table>

<input type=hidden name=editid id=editid value="">

<input type="hidden" name="sid" value="<?php echo care2x_h($sid) ?>">
<input type="hidden" name="lang" value="<?php echo care2x_h($lang) ?>">
<input type="hidden" name="station" value="<?php echo care2x_h($station) ?>">
<input type="hidden" name="pn" value="<?php echo care2x_h($pn) ?>">
<input type="hidden" name="edit" value="<?php echo care2x_h($edit) ?>">
<input type="hidden" name="mode" value="save">
</form>

</ul>
<?php


$sTemp = ob_get_contents();
ob_end_clean();

# Assign page output to the mainframe template

$smarty->assign('sMainFrameBlockData',$sTemp);
 /**
 * show Template
 */
 $smarty->display('common/mainframe.tpl');

?>
