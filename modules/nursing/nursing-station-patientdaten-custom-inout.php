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




		if(($indatetime_date&&$indatetime_time&&$pint&&$solution&&$solutionamount) || ($indatetime_date&&$indatetime_time&&$oralfluid&&$oralfluidamount)){

		if (($_POST['editid'] ?? '') != "") {

		    // Load the editor functions
			include_once($root_path.'modules/news/includes/inc_editor_fx.php');
		    // Load the visual signalling functions
			include_once($root_path.'include/core/inc_visual_signalling_fx.php');
			// Prepare  the date
			$indatetime_date=formatDate2STD($indatetime_date,$date_format);
			$indatetime_time=($_POST['indatetime_time'] ?? '').':00';

			// PDO update
			$updateSql = "UPDATE care_encounter_custom_inout SET indatetime = :indatetime, createid = :createid, pint = :pint, solution = :solution, solutionamount = :solutionamount, initial = :initial, oralfluid = :oralfluid, oralfluidamount = :oralfluidamount, urinetime = :urinetime, urineamount = :urineamount, rta = :rta, drain = :drain WHERE nr = :nr";
			$stmt = Database::pdo()->prepare($updateSql);
			$stmt->execute([
				':indatetime' => $indatetime_date." ".$indatetime_time,
				':createid' => ($_SESSION['sess_login_userid'] ?? ''),
				':pint' => $pint,
				':solution' => $solution,
				':solutionamount' => $solutionamount,
				':initial' => $initial,
				':oralfluid' => $oralfluid,
				':oralfluidamount' => $oralfluidamount,
				':urinetime' => $urinetime,
				':urineamount' => $urineamount,
				':rta' => $rta,
				':drain' => $drain,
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
			$insertSql = "INSERT INTO care_encounter_custom_inout (encounter_nr, createid, indatetime, pint, solution, solutionamount, initial, oralfluid, oralfluidamount, urinetime, urineamount, rta, drain) VALUES (:encounter_nr, :createid, :indatetime, :pint, :solution, :solutionamount, :initial, :oralfluid, :oralfluidamount, :urinetime, :urineamount, :rta, :drain)";
			$stmt = Database::pdo()->prepare($insertSql);
			$stmt->execute([
				':encounter_nr' => $pn,
				':createid' => ($_SESSION['sess_login_userid'] ?? ''),
				':indatetime' => $indatetime_date." ".$indatetime_time,
				':pint' => $pint,
				':solution' => $solution,
				':solutionamount' => $solutionamount,
				':initial' => $initial,
				':oralfluid' => $oralfluid,
				':oralfluidamount' => $oralfluidamount,
				':urinetime' => $urinetime,
				':urineamount' => $urineamount,
				':rta' => $rta,
				':drain' => $drain
			]);
			if (Database::pdo()->lastInsertId()) { $saved = true; }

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
 $smarty->assign('sToolbarTitle',care2x_h($IO_title)." ".care2x_h($station));

 # hide return button
 $smarty->assign('pbBack',FALSE);

 # href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('nursing_report.php','','',".care2x_h(json_encode($station,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).",".care2x_h(json_encode($IO_title,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).")");

 # href for close button
 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('sWindowTitle',care2x_h($IO_title)." ".care2x_h($station));

 # Body Onload JS
 $sOnLoadJs ='onLoad="if (window.focus) window.focus();';
if((($mode=='save')||($saved)) && $edit) $sOnLoadJs =$sOnLoadJs.";window.location.href='#bottom';document.berichtform.pint.focus()";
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
	if(((d.indatetime_date.value)&&(d.indatetime_time.value)&&(d.pint.value)&&(d.solution.value)&&(d.solutionamount.value))||((d.indatetime_date.value)&&(d.oralfluid.value)&&(d.oralfluidamount.value))) return true;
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
<table   cellpadding="0" cellspacing=1 border="0" align=center>
<tr  valign="top">
<td colspan=10 bgcolor="#99ccff"  width="50%">
<?php
/*echo '<div class=fva2_ml10>
		<span style="background:yellow"><b>'.$result[patnum].'</b></span><br>
		<b>'.$result[name].', '.$result[vorname].'</b> <br>
		<font color=maroon>'.formatDate2Local($result[gebdatum],$date_format).'</font><font size=1> <p>
		'.nl2br($result[address]).'<p>
		'.$station.'&nbsp;'.$result[kasse].' '.$result[kassename].'</div>';*/

echo '<img src="'.$root_path.'main/imgcreator/barcode_label_single_large.php?sid='.care2x_h(rawurlencode((string)($sid))).'&lang='.care2x_h(rawurlencode((string)($lang))).'&fen='.care2x_h(rawurlencode((string)($full_en))).'&en='.care2x_h(rawurlencode((string)($pn))).'" width=282 height=178>';
?>
</td>
<td colspan=6 bgcolor="#99ccff"><div class=fva2_ml10>

<?php

echo '<font size="7">'.care2x_h($IO_title).' <p><font size=2>';

?>
</div></td></tr>
<?php
echo '	<tr bgcolor="#99ccff">
		<td colspan=10><div class=fva2_ml10><font color="#000099"><b>'.$LDIntake.'</b></div></td>
		<td colspan=6><div class=fva2_ml10><font color="#000099"><b>'.$LDOutput.'</b></div></td>
		</tr>';
echo '	<tr bgcolor="#99ccff">
		<td colspan=10><div class=fva2_ml10></div></td>
		<td colspan=2><div class=fva2_ml10><font color="#000000"><b>'.$LDUrine.'</b></div></td>
		<td colspan=4><div class=fva2_ml10></div></td>
		</tr>';

echo '	<tr bgcolor="#99ccff">
		<td><div class=fva2_ml3><b>'.$LDDate.'</b></div></td>
		<td><div class=fva2_ml3><b>'.$LDTime.'</b></div></td>
		<td><div class=fva2_ml3><b>'.$LDNoofPint.'</b></div></td>
		<td><div class=fva2_ml3><b>'.$LDSolution.'</b></div></td>
		<td><div class=fva2_ml3><b>'.$LDAmount.'</b></div></td>
		<td><div class=fva2_ml3><b>'.$LDTotal.'</b></div></td>
		<td><div class=fva2_ml3><b>'.$LDInitial.'</b></div></td>
		<td><div class=fva2_ml3><b>'.$LDOralFluid.'</b></div></td>
		<td><div class=fva2_ml3><b>'.$LDAmount.'</b></div></td>
		<td><div class=fva2_ml3><b>'.$LDTotal.'</b></div></td>
		<td><div class=fva2_ml3><b>'.$LDTime.'</b></div></td>
		<td><div class=fva2_ml3><b>'.$LDAmount.'</b></div></td>
		<td><div class=fva2_ml3><b>'.$LDRTA.'</b></div></td>
		<td><div class=fva2_ml3><b>'.$LDDrain.'</b></div></td>
		<td><div class=fva2_ml3><b>'.$LDTotal.'</b></div></td>
		<td></td>
		</tr>';

		?>

		<script language='JavaScript'>

		editcolor='#FFFF00';

		function Edit(id) {

			document.getElementById('editid').value=id;

			document.getElementById('indatetime_date').value=eval("document.getElementById('id_"+id+"_indatetime_date').innerHTML");
			document.getElementById('indatetime_date').style.backgroundColor=editcolor;

			document.getElementById('indatetime_time').value=eval("document.getElementById('id_"+id+"_indatetime_time').innerHTML");
			document.getElementById('indatetime_time').style.backgroundColor=editcolor;

			document.getElementById('pint').value=eval("document.getElementById('id_"+id+"_pint').innerHTML");
			document.getElementById('pint').style.backgroundColor=editcolor;

			document.getElementById('solution').value=eval("document.getElementById('id_"+id+"_solution').innerHTML");
			document.getElementById('solution').style.backgroundColor=editcolor;

			document.getElementById('solutionamount').value=eval("document.getElementById('id_"+id+"_solutionamount').innerHTML");
			document.getElementById('solutionamount').style.backgroundColor=editcolor;

			document.getElementById('initial').value=eval("document.getElementById('id_"+id+"_initial').innerHTML");
			document.getElementById('initial').style.backgroundColor=editcolor;

			document.getElementById('oralfluid').value=eval("document.getElementById('id_"+id+"_oralfluid').innerHTML");
			document.getElementById('oralfluid').style.backgroundColor=editcolor;

			document.getElementById('oralfluidamount').value=eval("document.getElementById('id_"+id+"_oralfluidamount').innerHTML");
			document.getElementById('oralfluidamount').style.backgroundColor=editcolor;

			document.getElementById('urinetime').value=eval("document.getElementById('id_"+id+"_urinetime').innerHTML");
			document.getElementById('urinetime').style.backgroundColor=editcolor;

			document.getElementById('urineamount').value=eval("document.getElementById('id_"+id+"_urineamount').innerHTML");
			document.getElementById('urineamount').style.backgroundColor=editcolor;

			document.getElementById('rta').value=eval("document.getElementById('id_"+id+"_rta').innerHTML");
			document.getElementById('rta').style.backgroundColor=editcolor;

			document.getElementById('drain').value=eval("document.getElementById('id_"+id+"_drain').innerHTML");
			document.getElementById('drain').style.backgroundColor=editcolor;

		}

		</script>


		<?php

$res=Database::query("SELECT * FROM care_encounter_custom_inout WHERE encounter_nr = :pn",[':pn'=>$pn]);

$rows=0;

while ($iod=$res->fetch()) {

	$rows++;

	$soltotal+=$iod['solutionamount'];
	$oraltotal+=$iod['oralfluidamount'];
	$urinetotal+=$iod['urineamount'];


		?>

	<tr bgcolor="#99ccff">
		<td><div class=fva2_ml3 id="id_<?php echo care2x_h($iod['nr'])?>_indatetime_date"><?php echo date("d/m/Y",strtotime($iod['indatetime']))?></div></td>
		<td><div class=fva2_ml3 id="id_<?php echo care2x_h($iod['nr'])?>_indatetime_time"><?php echo date("H:i",strtotime($iod['indatetime']))?></div></td>
		<td><div class=fva2_ml3 id="id_<?php echo care2x_h($iod['nr'])?>_pint"><?php echo care2x_h($iod['pint'])?></div></td>
		<td><div class=fva2_ml3 id="id_<?php echo care2x_h($iod['nr'])?>_solution"><?php echo care2x_h($iod['solution'])?></div></td>
		<td align=right><div class=fva2_ml3 id="id_<?php echo care2x_h($iod['nr'])?>_solutionamount"><?php echo care2x_h($iod['solutionamount'])?></div></td>
		<td align=right><div class=fva2_ml3><?php echo care2x_h($soltotal)?></div></td>
		<td><div class=fva2_ml3 id="id_<?php echo care2x_h($iod['nr'])?>_initial"><?php echo care2x_h($iod['initial'])?></div></td>
		<td><div class=fva2_ml3 id="id_<?php echo care2x_h($iod['nr'])?>_oralfluid"><?php echo care2x_h($iod['oralfluid'])?></div></td>
		<td align=right><div class=fva2_ml3 id="id_<?php echo care2x_h($iod['nr'])?>_oralfluidamount"><?php echo care2x_h($iod['oralfluidamount'])?></div></td>
		<td align=right><div class=fva2_ml3><?php echo care2x_h($oraltotal)?></div></td>
		<td><div class=fva2_ml3 id="id_<?php echo care2x_h($iod['nr'])?>_urinetime"><?php echo date("H:i",strtotime($iod['urinetime']))?></div></td>
		<td align=right><div class=fva2_ml3 id="id_<?php echo care2x_h($iod['nr'])?>_urineamount"><?php echo care2x_h($iod['urineamount'])?></div></td>
		<td><div class=fva2_ml3 id="id_<?php echo care2x_h($iod['nr'])?>_rta"><?php echo care2x_h($iod['rta'])?></div></td>
		<td><div class=fva2_ml3 id="id_<?php echo care2x_h($iod['nr'])?>_drain"><?php echo care2x_h($iod['drain'])?></div></td>
		<td align=right><div class=fva2_ml3><?php echo care2x_h($urinetotal)?></div></td>
		<td><div class=fva2_ml3><a href='#' OnClick=Edit('<?php echo care2x_h($iod['nr'])?>')><span style='background-color:#FFFF00'><?php echo $LDEDIT ?></span></a></div></td>
	</tr>

		<?php

}

if ($rows<5) {$extrarows=5;} else {$extrarows=2;}

for ($extra=1;$extra<=$extrarows;$extra++) {

			?>

	<tr bgcolor="#99ccff">
		<td><div class=fva2_ml3>&nbsp;</div></td>
		<td><div class=fva2_ml3></div></td>
		<td><div class=fva2_ml3></div></td>
		<td><div class=fva2_ml3></div></td>
		<td align=right><div class=fva2_ml3></div></td>
		<td align=right><div class=fva2_ml3></div></td>
		<td><div class=fva2_ml3></div></td>
		<td><div class=fva2_ml3></div></td>
		<td align=right><div class=fva2_ml3></div></td>
		<td align=right><div class=fva2_ml3></div></td>
		<td><div class=fva2_ml3></div></td>
		<td align=right><div class=fva2_ml3></div></td>
		<td><div class=fva2_ml3></div></td>
		<td><div class=fva2_ml3></div></td>
		<td align=right><div class=fva2_ml3></div></td>
			<td></td>
	</tr>

		<?php
}


if($edit) {
?>
		<tr>
		<td colspan=16 bgcolor="#ffffff">&nbsp;
		</td>
		</tr>

		<tr bgcolor="#99ccff">

		<input type=hidden name=editid id=editid value="">

        <td valign="top"><?php echo $LDDate ?>:<br>
		<?php
			//gjergji : new calendar
			require_once ('../../js/jscalendar/calendar.php');
			$calendar = new DHTML_Calendar('../../js/jscalendar/', $lang, 'calendar-system', true);
			$calendar->load_files();
  			echo $calendar->show_calendar($calendar,$date_format,'indatetime_date');
			//end : gjergji
 		?>

         </td>

		<td valign="top"><?php echo $LDClockTime ?>:<br>
		<input type=text size=4 maxlength=5 name="indatetime_time" id="indatetime_time"  value="<?php echo date('H:i'); ?>" onKeyUp=setTime(this,'<?php echo care2x_h($lang) ?>') onFocus=this.select()><br>
		</td>

		<td valign="top"><?php echo $LDNoofPint ?>:<br>
		<input type=text size=5 maxlength=6 name="pint"  id="pint" value="<?php if (!($saved)) echo care2x_h($_POST['pint'] ?? '')?>">
		</td>
		<td valign="top"><?php echo $LDSolution ?>:<br>
		<input type=text size=10 maxlength=32 name="solution"  id="solution" value="<?php if (!($saved)) echo care2x_h($_POST['solution'] ?? '')?>">
		</td>
		<td valign="top"><?php echo $LDAmount ?>:<br>
		<input type=text size=5 maxlength=6 name="solutionamount"  id="solutionamount" value="<?php if (!($saved)) echo care2x_h($_POST['solutionamount'] ?? '')?>">
		</td>
			<td></td>
		<td valign="top"><?php echo $LDInitial ?>:<br>
		<input type=text size=5 maxlength=6 name="initial"  id="initial" value="<?php if (!($saved)) echo care2x_h($_POST['initial'] ?? '')?>">
		</td>
		<td valign="top"><?php echo $LDOralFluid ?>:<br>
		<input type=text size=10 maxlength=32 name="oralfluid"  id="oralfluid" value="<?php if (!($saved)) echo care2x_h($_POST['oralfluid'] ?? '')?>">
		</td>
		<td valign="top"><?php echo $LDAmount ?>:<br>
		<input type=text size=5 maxlength=6 name="oralfluidamount"  id="oralfluidamount" value="<?php if (!($saved)) echo care2x_h($_POST['oralfluidamount'] ?? '')?>">
		</td>
			<td></td>
		<td valign="top"><?php echo $LDTime ?>:<br>
		<input type=text size=5 maxlength=5 name="urinetime"  id="urinetime" value="<?php if (!($saved)) echo care2x_h($_POST['urinetime'] ?? '')?>">
		</td>
		<td valign="top"><?php echo $LDAmount ?>:<br>
		<input type=text size=5 maxlength=6 name="urineamount"  id="urineamount" value="<?php if (!($saved)) echo care2x_h($_POST['urineamount'] ?? '')?>">
		</td>
		<td valign="top"><?php echo $LDRTA ?>:<br>
		<input type=text size=5 maxlength=6 name="rta"  id="rta" value="<?php if (!($saved)) echo care2x_h($_POST['rta'] ?? '')?>">
		</td>
		<td valign="top"><?php echo $LDDrain ?>:<br>
		<input type=text size=5 maxlength=6 name="drain"  id="drain" value="<?php if (!($saved)) echo care2x_h($_POST['drain'] ?? '')?>">
		</td><td colspan=2 align=center><a <?php

			echo 'href=\'nursing-station-patientdaten-custom-inout.php'.URL_REDIRECT_APPEND.'&station='.care2x_h(rawurlencode((string)($station))).'&pn='.care2x_h(rawurlencode((string)($pn))).'&edit='.care2x_h(rawurlencode((string)($edit))).'\'';

			?>> <span style="background-color:#FFFF00"> <?php echo $LDCLEAR ?> </span> </a></td>
		</tr>

<?php
}
?>
		</table>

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
