<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
$vars = '';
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

		if(($indatetime_time&&$verbal&&$moton&&$eyes)){

			if (($_POST['editid'] ?? '') != "") {

			    // Load the editor functions
				include_once($root_path.'modules/news/includes/inc_editor_fx.php');
			    // Load the visual signalling functions
				include_once($root_path.'include/core/inc_visual_signalling_fx.php');
				// Prepare  the date
				$indatetime_date=formatDate2STD($indatetime_date,$date_format);
				$indatetime_time=($_POST['indatetime_time'] ?? '').':00';

				// PDO update
				$updateSql = "UPDATE care_encounter_custom_noc SET indatetime = :indatetime, createid = :createid, verbal = :verbal, moton = :moton, eyes = :eyes WHERE nr = :nr";
				$stmt = Database::pdo()->prepare($updateSql);
				$stmt->execute([
					':indatetime' => $indatetime_date." ".$indatetime_time,
					':createid' => ($_SESSION['sess_login_userid'] ?? ''),
					':verbal' => $verbal,
					':moton' => $moton,
					':eyes' => $eyes,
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
				$indatetime_time=($_POST['indatetime_time'] ?? '').':00';
				// PDO insert
				$insertSql = "INSERT INTO care_encounter_custom_noc (encounter_nr, createid, indatetime, verbal, moton, eyes) VALUES (:encounter_nr, :createid, :indatetime, :verbal, :moton, :eyes)";
				$stmt = Database::pdo()->prepare($insertSql);
				$stmt->execute([
					':encounter_nr' => $pn,
					':createid' => ($_SESSION['sess_login_userid'] ?? ''),
					':indatetime' => $indatetime_date." ".$indatetime_time,
					':verbal' => $verbal,
					':moton' => $moton,
					':eyes' => $eyes
				]);
				if (Database::pdo()->lastInsertId()) { $saved = true; }

			} // insert of new record

		} else {
			$saved=false;
			echo "<p>"."$LDDbNoSave";
		}

		if($saved){
			header("location:$thisfile?sid=$sid&lang=$lang&saved=1&pn=$pn&station=$station&edit=$edit");
			exit();
		}
	}
} else {
	echo "$LDDbNoLink<br>"."<br>";
}


 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('nursing');

 $smarty->assign('sToolbarTitle',care2x_h($NOC_title)." ".care2x_h($station));

 $smarty->assign('pbBack',FALSE);

 $smarty->assign('pbHelp',"javascript:gethelp('nursing_report.php','','',".care2x_h(json_encode($station,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).",".care2x_h(json_encode($NOC_title,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).")");

 $smarty->assign('breakfile',$breakfile);

 $smarty->assign('sWindowTitle',care2x_h($NOC_title)." ".care2x_h($station));

 $sOnLoadJs ='onLoad="if (window.focus) window.focus();';

 # Body Onload JS
 $sOnLoadJs ='onLoad="if (window.focus) window.focus();';
if((($mode=='save')||($saved)) && $edit) $sOnLoadJs =$sOnLoadJs.";window.location.href='#bottom';document.berichtform.indatetime_date.focus()";
$smarty->assign('sOnLoadJs',$sOnLoadJs.'"');


# Collect javascript code

ob_start();
?>
<style type="text/css">
div.fva2_ml10 {
	font-size: 12;
	margin-left: 10;
}
div.fa2_ml10 {
	font-size: 12;
	margin-left: 10;
}
div.fva2_ml3 {
	font-size: 12;
	margin-left: 3;
}
div.fa2_ml3 {
	font-size: 12;
	margin-left: 3;
}
</style>
<script language="javascript" src="<?php echo $root_path; ?>js/care2x-charts-modal.js?v=<?php echo @filemtime($root_path.'js/care2x-charts-modal.js'); ?>"></script>
<script language="javascript">
<!--
  var urlholder;
  var focusflag=0;
  var formsaved=0;

function pruf(d){

	var verbal=0;
	var moton=0;
	var eyes=0;
	for (i=0;i<=d.verbal.length-1;i++) {
		if (d.verbal[i].checked) {verbal=1;}
	}
		for (i=0;i<=d.moton.length-1;i++) {
		if (d.moton[i].checked) {moton=1;}
	}
		for (i=0;i<=d.eyes.length-1;i++) {
		if (d.eyes[i].checked) {eyes=1;}
	}

	if(((d.indatetime_time.value)&&(d.indatetime_date.value)&&(verbal)&&(moton)&&(eyes))) return true;
	else
	{
		alert('<?php echo $LDAlertIncomplete ?>');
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

echo '<font size="7">'.care2x_h($NOC_title).' <p><font size=2>';

?>
        </div></td>
    </tr>
  </table>
  <script language=JavaScript>

		editcolor='#FFFF00';

		function Edit(id) {
			document.getElementById('editid').value=id;

			document.getElementById('indatetime_time').value=eval("document.getElementById('id_"+id+"_indatetime_time').innerHTML");
			document.getElementById('indatetime_time').style.backgroundColor=editcolor;

			document.getElementById('indatetime_date').value=eval("document.getElementById('id_"+id+"_indatetime_date').innerHTML");
			document.getElementById('indatetime_date').style.backgroundColor=editcolor;

			verbal_set=5-eval("document.getElementById('id_"+id+"_verbal').value");
			document.forms[0].verbal[verbal_set].checked=true;

			moton_set=6-eval("document.getElementById('id_"+id+"_moton').value");
			document.forms[0].moton[moton_set].checked=true;

			eyes_set=4-eval("document.getElementById('id_"+id+"_eyes').value");
			document.forms[0].eyes[eyes_set].checked=true;

		}

		</script>
  <?php

		$row_top = '';
		$row_top.="<tr bgcolor='#99ccff'><td></td><td><b>".$LDTimeScore."</b></td>";
		$time_top = '';
		$time_top.="<tr bgcolor='#99ccff'><td></td><td></td>";
		$row_verbal = '';
		$row_verbal.="<tr bgcolor='#00ccff'><td><b>".$LDVerbalResponse."</b></td><td></td>";
		$row_verbal_5 = '';
		$row_verbal_5.="<tr bgcolor='#99ccff'><td>".$LDOriented."</td><td align=center>5</td>";
		$row_verbal_4 = '';
		$row_verbal_4.="<tr bgcolor='#99ccff'><td>".$LDConfused."</td><td align=center>4</td>";
		$row_verbal_3 = '';
		$row_verbal_3.="<tr bgcolor='#99ccff'><td>".$LDappropriatewords."</td><td align=center>3</td>";
		$row_verbal_2 = '';
		$row_verbal_2.="<tr bgcolor='#99ccff'><td>".$LDcomprehensivesound."</td><td align=center>2</td>";
		$row_verbal_1 = '';
		$row_verbal_1.="<tr bgcolor='#99ccff'><td>".$LDNone."</td><td align=center>1</td>";
		$row_verbal_t = '';
		$row_verbal_t.="<tr bgcolor='#99ccff'><td><b>".$LDTotal."</b></td><td align=right><b><span id='verbal_total'></span></b></td>";
		$row_moton = '';
		$row_moton.="<tr bgcolor='#00ccff'><td><b>".$LDMotonResponse."</b></td><td></td>";
		$row_moton_6 = '';
		$row_moton_6.="<tr bgcolor='#99ccff'><td>".$LDObeycommand."</td><td align=center>6</td>";
		$row_moton_5 = '';
		$row_moton_5.="<tr bgcolor='#99ccff'><td>".$LDLocalaisePain."</td><td align=center>5</td>";
		$row_moton_4 = '';
		$row_moton_4.="<tr bgcolor='#99ccff'><td>".$LDWithdrawlPain."</td><td align=center>4</td>";
		$row_moton_3 = '';
		$row_moton_3.="<tr bgcolor='#99ccff'><td>".$LDFlexionPain."</td><td align=center>3</td>";
		$row_moton_2 = '';
		$row_moton_2.="<tr bgcolor='#99ccff'><td>".$LDExtensionPain."</td><td align=center>2</td>";
		$row_moton_1 = '';
		$row_moton_1.="<tr bgcolor='#99ccff'><td>".$LDNone."</td><td align=center>1</td>";
		$row_moton_t = '';
		$row_moton_t.="<tr bgcolor='#99ccff'><td><b>".$LDTotal."</b></td><td align=right><b><span id='moton_total'></span></b></td>";
		$row_eyes = '';
		$row_eyes.="<tr bgcolor='#22ccff'><td><b>".$LDEyesopening."</b></td><td></td>";
		$row_eyes_4 = '';
		$row_eyes_4.="<tr bgcolor='#99ccff'><td>".$LDTospontaneous."</td><td align=center>4</td>";
		$row_eyes_3 = '';
		$row_eyes_3.="<tr bgcolor='#99ccff'><td>".$LDTovoice."</td><td align=center>3</td>";
		$row_eyes_2 = '';
		$row_eyes_2.="<tr bgcolor='#99ccff'><td>".$LDTopain."</td><td align=center>2</td>";
		$row_eyes_1 = '';
		$row_eyes_1.="<tr bgcolor='#99ccff'><td>".$LDNone."</td><td align=center>1</td>";
		$row_eyes_t = '';
		$row_eyes_t.="<tr bgcolor='#99ccff'><td><b>".$LDTotal."</b></td><td align=right><b><span id='eyes_total'></span></b></td>";
		$row_eyes_st = '';
		$row_eyes_st.="<tr bgcolor='#99ccff'><td><b><u>".$LDScoreTotal."</u></b></td><td align=right><b><span id='score_total'></span></b></td>";


$res=Database::query("SELECT * FROM care_encounter_custom_noc WHERE encounter_nr = :pn",[':pn'=>$pn]);

$rows=0;

while ($iod=$res->fetch()) {
	$cols++;
		$row_top.="<td align=center><a href='#' OnClick=Edit(".care2x_h(json_encode($iod['nr'],JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).")><span style='background-color:#FFFF00'>".$LDEDIT."</span></a></td>";
		$time_top.="<td>";
		$time_top.="<span id='id_".care2x_h($iod['nr'])."_indatetime_date'>".date("d/m/Y",strtotime($iod['indatetime']))."</span><br><br>";
		$time_top.="<span id='id_".care2x_h($iod['nr'])."_indatetime_time'>".date("H:i",strtotime($iod['indatetime']))."</span>";
		$time_top.="</td>";
		$row_verbal.="<td></td>";
		$row_verbal_5.="<td align=center>".(($iod['verbal'] == 5) ? 'Yes' : '')."</td>";
		$row_verbal_4.="<td align=center>".(($iod['verbal'] == 4) ? 'Yes' : '')."</td>";
		$row_verbal_3.="<td align=center>".(($iod['verbal'] == 3) ? 'Yes' : '')."</td>";
		$row_verbal_2.="<td align=center>".(($iod['verbal'] == 2) ? 'Yes' : '')."</td>";
		$row_verbal_1.="<td align=center>".(($iod['verbal'] == 1) ? 'Yes' : '')."</td>";
		$row_verbal_t.="<td align=right><b>".care2x_h($iod['verbal'])."</b></td>";
		$row_moton.="<td></td>";
		$row_moton_6.="<td align=center>".(($iod['moton'] == 6) ? 'Yes' : '')."</td>";
		$row_moton_5.="<td align=center>".(($iod['moton'] == 5) ? 'Yes' : '')."</td>";
		$row_moton_4.="<td align=center>".(($iod['moton'] == 4) ? 'Yes' : '')."</td>";
		$row_moton_3.="<td align=center>".(($iod['moton'] == 3) ? 'Yes' : '')."</td>";
		$row_moton_2.="<td align=center>".(($iod['moton'] == 2) ? 'Yes' : '')."</td>";
		$row_moton_1.="<td align=center>".(($iod['moton'] == 1) ? 'Yes' : '')."</td>";
		$row_moton_t.="<td align=right><b>".care2x_h($iod['moton'])."</b></td>";
		$row_eyes.="<td></td>";
		$row_eyes_4.="<td align=center>".(($iod['eyes'] == 4) ? 'Yes' : '')."</td>";
		$row_eyes_3.="<td align=center>".(($iod['eyes'] == 3) ? 'Yes' : '')."</td>";
		$row_eyes_2.="<td align=center>".(($iod['eyes'] == 2) ? 'Yes' : '')."</td>";
		$row_eyes_1.="<td align=center>".(($iod['eyes'] == 1) ? 'Yes' : '')."</td>";
		$row_eyes_t.="<td align=right><b>".care2x_h($iod['eyes'])."</b></td>";
		$row_eyes_st.="<td align=right><b>".($iod['verbal']+$iod['moton']+$iod['eyes'])."/15</b></td>";
		$vars.="<input type=hidden id='id_".care2x_h($iod['nr'])."_verbal' value='".care2x_h($iod['verbal'])."'>";
		$vars.="<input type=hidden id='id_".care2x_h($iod['nr'])."_moton' value='".care2x_h($iod['moton'])."'>";
		$vars.="<input type=hidden id='id_".care2x_h($iod['nr'])."_eyes' value='".care2x_h($iod['eyes'])."'>";

}


if($edit) {

		$row_top.="<td align=center><a href='nursing-station-patientdaten-custom-noc.php".URL_REDIRECT_APPEND."&station=".care2x_h(rawurlencode((string)($station)))."&pn=".care2x_h(rawurlencode((string)($pn)))."&edit=".care2x_h(rawurlencode((string)($edit)))."'>";
		$row_top.="<span style='background-color:#FFFF00'> ".$LDCLEAR." </span> </a></td>";
		$time_top.="<td>";
		$time_top.=$LDDate.":<br><table><tr><td>";
		//gjergji : new calendar
		require_once ('../../js/jscalendar/calendar.php');
		$calendar = new DHTML_Calendar('../../js/jscalendar/', $lang, 'calendar-system', true);
		$calendar->load_files();
			$dfbuffer = $calendar->show_calendar($calendar,$date_format,'indatetime_date');
		//end : gjergji
		$time_top.="$dfbuffer";
		$time_top.="</font></td></tr></table>".
		$LDClockTime.":<br>";
		$time_top.="<input type=text size=4 maxlength=5 name=indatetime_time id=indatetime_time  value='".date('H:i')."' onKeyUp=setTime(this,'".care2x_h($lang)."') onFocus=this.select()><br></td>";
		$row_verbal.="<td></td>";
		$row_verbal_5.="<td align=center><input type=radio name=verbal id='verbal' value=5></td>";
		$row_verbal_4.="<td align=center><input type=radio name=verbal id='verbal'  value=4></td>";
		$row_verbal_3.="<td align=center><input type=radio name=verbal id='verbal'  value=3></td>";
		$row_verbal_2.="<td align=center><input type=radio name=verbal id='verbal'  value=2></td>";
		$row_verbal_1.="<td align=center><input type=radio name=verbal id='verbal'  value=1></td>";
		$row_verbal_t.="<td></td>";
		$row_moton.="<td></td>";
		$row_moton_6.="<td align=center><input type=radio name=moton id='moton' value=6></td>";
		$row_moton_5.="<td align=center><input type=radio name=moton id='moton'  value=5></td>";
		$row_moton_4.="<td align=center><input type=radio name=moton id='moton'  value=4></td>";
		$row_moton_3.="<td align=center><input type=radio name=moton id='moton'  value=3></td>";
		$row_moton_2.="<td align=center><input type=radio name=moton id='moton'  value=2></td>";
		$row_moton_1.="<td align=center><input type=radio name=moton id='moton'  value=1></td>";
		$row_moton_t.="<td align=center></td>";
		$row_eyes.="<td></td>";
		$row_eyes_4.="<td align=center><input type=radio name=eyes id='eyes' value=4></td>";
		$row_eyes_3.="<td align=center><input type=radio name=eyes id='eyes'  value=3></td>";
		$row_eyes_2.="<td align=center><input type=radio name=eyes id='eyes'  value=2></td>";
		$row_eyes_1.="<td align=center><input type=radio name=eyes id='eyes'  value=1></td>";
		$row_eyes_t.="<td></td>";
		$row_eyes_st.="<td></td>";
}
?>
  <table>
    <?php
		# Row buffers are intentional HTML; DB/request values inside were escaped individually above.
		echo $row_top."</tr>";
		echo $time_top."</tr>";
		echo $row_verbal."</tr>";
		echo $row_verbal_5."</tr>";
		echo $row_verbal_4."</tr>";
		echo $row_verbal_3."</tr>";
		echo $row_verbal_2."</tr>";
		echo $row_verbal_1."</tr>";
		echo $row_verbal_t."</tr>";
		echo $row_moton."</tr>";
		echo $row_moton_6."</tr>";
		echo $row_moton_5."</tr>";
		echo $row_moton_4."</tr>";
		echo $row_moton_3."</tr>";
		echo $row_moton_2."</tr>";
		echo $row_moton_1."</tr>";
		echo $row_moton_t."</tr>";
		echo $row_eyes."</tr>";
		echo $row_eyes_4."</tr>";
		echo $row_eyes_3."</tr>";
		echo $row_eyes_2."</tr>";
		echo $row_eyes_1."</tr>";
		echo $row_eyes_t."</tr>";
		echo $row_eyes_st."</tr>";

?>
  </table>
  <?php echo $vars?>
  <input type=hidden name=editid id=editid value="">
  <p>
  <table width="650"  cellpadding="0" cellspacing="0">
    <tr>
      <td><?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save'),'','',array('title'=>($LDSave ?? ''))); ?>
      </td>
      <td></td>
    </tr>
  </table>
  <input type="hidden" name="sid" value="<?php echo care2x_h($sid) ?>">
  <input type="hidden" name="lang" value="<?php echo care2x_h($lang) ?>">
  <input type="hidden" name="station" value="<?php echo care2x_h($station) ?>">
  <input type="hidden" name="pn" value="<?php echo care2x_h($pn) ?>">
  <input type="hidden" name="edit" value="<?php echo care2x_h($edit) ?>">
  <input type="hidden" name="mode" value="save">
</form>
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