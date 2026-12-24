<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
$location_nr = $location_nr ?? '';
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2002,2003,2004,2005 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/
$lang_tables=array('date_time.php');
define('LANG_FILE','nursing.php');
$local_user='ck_pflege_user';
//define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');
# Stage 5 nursing: state-changing mode(s) are POST-only
# (legitimate forms are method="post" + Stage 4 CSRF token).
care2x_require_post_for_modes($mode ?? '',array('save','update'));
/* Create nursing notes object */
require_once($root_path.'include/care_api_classes/class_target.php');
$report_obj= new Target;

//if ($station=='') { $station='Non-department specific';  }
if($pday=='') $pday=date('d');
if($pmonth=='') $pmonth=date('m');
if($pyear=='') $pyear=date('Y');
$s_date=$pyear.'-'.$pmonth.'-'.$pday;

$thisfile=basename(__FILE__);

require_once($root_path.'include/core/inc_date_format_functions.php');


if($mode=='save'){
	# Know where we are
	switch(($_SESSION['sess_user_origin'] ?? '')){
		case 'lab': $_POST['location_type_nr']=1; # 1 =department
						break;
		default: 	$_POST['location_type_nr']=2; # 2 = ward
						break;
	}
	$_POST['location_id']=$station;
	if($report_obj->saveDailyWardNotes($_POST)){
		//echo $LDDbNoSave;
		header("Location:$thisfile".URL_REDIRECT_APPEND."&pn=$pn&station=$station&dept_nr=$dept_nr&location_nr=$location_nr&saved=1");
		exit;
	}else{echo "<p>$LDDbNoUpdate";}
} elseif ($mode=='update') {
	# Know where we are
	switch(($_SESSION['sess_user_origin'] ?? '')){
		case 'lab': $_POST['location_type_nr']=1; # 1 =department
						break;
		default: 	$_POST['location_type_nr']=2; # 2 = ward
						break;
	}
	$_POST['location_id']=$station;
	if($report_obj->updateDailyWardNotes($_POST)){
		//echo $LDDbNoSave;
		header("Location:$thisfile".URL_REDIRECT_APPEND."&pn=$pn&station=$station&dept_nr=$dept_nr&location_nr=$location_nr&saved=1");
		exit;
	}else{echo "<p>$LDDbNoUpdate";}
}else{
	if($d_notes=$report_obj->getDailyWardNotes($pn)){
   		include_once($root_path.'modules/news/includes/inc_editor_fx.php');
		$occup=true;
	}
	# If location name is empty, fetch by location nr
	if(!isset($station)||empty($station)){
		# Know where we are
		switch(($_SESSION['sess_user_origin'] ?? '')){
			case 'amb': # Create nursing notes object
						include_once($root_path.'include/care_api_classes/class_department.php');
						$obj= new Department;
						$station=$obj->FormalName($dept_nr);
						break;
			default: # Create nursing notes object
						include_once($root_path.'include/care_api_classes/class_ward.php');
						$obj= new Ward;
						$station=$obj->WardName($location_nr);
		}
		echo $LDDbNoSave;
	}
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
 $smarty->assign('sToolbarTitle', care2x_h($station).' ('.care2x_h(formatDate2Local($s_date,$date_format)).')');

   # hide back button
 $smarty->assign('pbBack',FALSE);

 # href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('patient_remarks.php','','',".care2x_h(json_encode($station,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).",".care2x_h(json_encode($LDNotes,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).")");

 # href for close button
 $smarty->assign('breakfile','javascript:window.close()');


 # OnLoad Javascript code
  if(($mode=='save')&&($occup)||$saved) $sTemp = "window.opener.location.reload();";
  	else $sTemp = '';

 $smarty->assign('sOnLoadJs','onLoad="'.$sTemp.' if (window.focus) window.focus();"');

 # Window bar title
 $smarty->assign('sWindowTitle',$LDTarget.' :: '.care2x_h($station).' ('.care2x_h(formatDate2Local($s_date,$date_format)).')');

 # Collect extra javascript code

 ob_start();
?>

<script language="javascript">
<!--
var n=false;
function checkForm(f)
{
	if(f.notes.value==""||f.personell_name=="") return false;
	 else return true;
}
function setChg()
{
	n=true;
}
// -->
</script>

<style type="text/css" name="s2">
td.vn { font-family:verdana,arial; color:#000088; font-size:10}
</style>

<?php

$sTemp = ob_get_contents();

ob_end_clean();

$smarty->append('JavaScript',$sTemp);

ob_start();

/*
if($occup){
	$tbg= 'background="'.$root_path.'gui/img/common/'.$theme_com_icon.'/tableHeaderbg3.gif"';
?>
 <table border=0 cellpadding=4 cellspacing=1 width=100%>
  <tr class="adm_item">
    <td><FONT color="#000066"><?php echo $LDDate; ?></td>
    <td><FONT color="#000066"><?php echo $LDTime; ?></td>
    <td><FONT color="#000066"><?php echo $LDNotes; ?></td>
    <td><FONT color="#000066"><?php echo $LDCreatedBy; ?></td>
  </tr>
<?php
	$toggle=0;
	while($row=$d_notes->FetchRow()){
		if($toggle) $bgc='#efefef';
			else $bgc='#f0f0f0';
		if($toggle) $sRowClass='wardlistrow2';
			else $sRowClass='wardlistrow1';
		$toggle=!$toggle;
		if(!empty($row['short_notes'])) $bgc='yellow';

?>


  <tr  class="<?php echo $sRowClass ?>"  valign="top">
    <td><?php if(!empty($row['date'])) echo @care2x_h(formatDate2Local($row['date'],$date_format)); ?></td>
    <td><?php if($row['time']) echo care2x_h($row['time']); ?></td>
    <td><FONT color="#000033">
	<?php
		if(!empty($row['notes'])) echo nl2br(care2x_h($row['notes']));
		if(!empty($row['short_notes'])) echo '<br>[ '.care2x_h($row['short_notes']).' ]';
	?>
	</td>
    <td><?php if($row['personell_name']) echo care2x_h($row['personell_name']); ?></td>
  </tr>

<?php
	}
?>
</table>
<?php
}
*/
?>

 <div class="care2x-clinical-form">

 <?php
 	$occup = $occup ?? '';
 	if ($occup) {
 		$row = $d_notes->FetchRow();
 	}
 ?>

 <form class="care2x-clinical-form-inner" method="post" name=remform action="nursing-target-paper.php" onSubmit="return checkForm(this)">
 <table>
 <tr>
 	<td><?php echo $LDClinicalConstitution; ?></td>
 	<td><select name='tipo_costituzionale'><option value='Normotipo' <?php if (($occup)&&($row['tipo_costituzionale']=="Normotipo")) echo "selected"; ?>><?php echo $LDClinicalNormotype; ?></option><option value='Brachitipo' <?php if (($occup)&&($row['tipo_costituzionale']=="Brachitipo")) echo "selected"; ?>><?php echo $LDClinicalBrachytype; ?></option><option value='Longitipo' <?php if (($occup)&&($row['tipo_costituzionale']=="Longitipo")) echo "selected"; ?>><?php echo $LDClinicalLongitype; ?></option></select></td>
 	<td><?php echo $LDClinicalGeneralCondition; ?></td>
 	<td><select name='condizioni_generali'><option value='Buone' <?php if (($occup)&&($row['condizioni_generali']=="Buone")) echo "selected"; ?>><?php echo $LDClinicalGood; ?></option><option value='Discrete' <?php if (($occup)&&($row['condizioni_generali']=="Discrete")) echo "selected"; ?>><?php echo $LDClinicalFair; ?></option><option value='Scadute' <?php if (($occup)&&($row['condizioni_generali']=="Scadute")) echo "selected"; ?>><?php echo $LDClinicalPoor; ?></option></select></td>
 </tr>
 </table>

<table>
<tr>
<td><strong><?php echo $LDClinicalNutritionalStatus; ?></strong><br>
<input type="text" class="care2x-clinical-input" name="stato_nutrizione" value="<?php if ($occup) echo care2x_h($row['stato_nutrizione'] ?? '') ?>" onKeyup="setChg()"></td>
<td><strong><?php echo $LDClinicalDecubitus; ?></strong><br>
<input type="text" class="care2x-clinical-input" name="decubito" value="<?php if ($occup) echo care2x_h($row['decubito'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
<tr>
<td><strong><?php echo $LDClinicalPsyche; ?></strong><br>
<input type="text" class="care2x-clinical-input" name="psiche" value="<?php if ($occup) echo care2x_h($row['psiche'] ?? '') ?>" onKeyup="setChg()"></td>
<td><strong><?php echo $LDClinicalSkin; ?></strong><br>
<input type="text" class="care2x-clinical-input" name="cute" value="<?php if ($occup) echo care2x_h($row['cute'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
</table>

<table>
<tr>
<td><strong><?php echo $LDClinicalMucousMembranes; ?></strong><br>
<input type="text" class="care2x-clinical-input" name="descrizione_mucose" value="<?php if ($occup) echo care2x_h($row['descrizione_mucose'] ?? '') ?>" onKeyup="setChg()"></td>
<td><strong><?php echo $LDClinicalSkinAppendages; ?></strong><br>
<input type="text" class="care2x-clinical-input" name="annessi_cutanei" value="<?php if ($occup) echo care2x_h($row['annessi_cutanei'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
</table>
 <?php echo $LDClinicalEdemas; ?>  <select name='edemi'><option value='No'<?php if (($occup)&&($row['edemi']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option><option value='Si' <?php if (($occup)&&($row['edemi']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option></select><br>
<strong><?php echo $LDClinicalEdemaDescription; ?></strong><br><input type="text" class="care2x-clinical-input" name="sottocutaneo_descrizione" value="<?php if ($occup) echo care2x_h($row['sottocutaneo_descrizione'] ?? '') ?>" onKeyup="setChg()"><br>
<table>
 <tr>
 	<td><?php echo $LDClinicalTemperature; ?></td><td><select name='temperatura'><option value='Apiressia' <?php if (($occup)&&($row['temperatura']=="Apiressia")) echo "selected"; ?>><?php echo $LDClinicalAfebrile; ?></option><option value='Febbre' <?php if (($occup)&&($row['temperatura']=="Febbre")) echo "selected"; ?>><?php echo $LDClinicalFever; ?></option><option value='Ipotermia' <?php if (($occup)&&($row['temperatura']=="Ipotermia")) echo "selected"; ?>><?php echo $LDClinicalHypothermia; ?></option></select></td>
 	<td><?php echo $LDClinicalCentralPulse; ?></i></td><td><input type="text" name="polso_battiti" size=10 maxlength=10 <?php if ($occup) echo "value='".care2x_h($row['polso_battiti'])."'" ?>></td>
 	<td><?php echo $LDClinicalPeripheralPulse; ?></td><td><select name='polso'><option value='Regolare' <?php if (($occup)&&($row['polso']=="Regolare")) echo "selected"; ?>><?php echo $LDClinicalRegular; ?></option><option value='Piccolo' <?php if (($occup)&&($row['polso']=="Piccolo")) echo "selected"; ?>><?php echo $LDClinicalSmall; ?></option><option value='Molle' <?php if (($occup)&&($row['polso']=="Molle")) echo "selected"; ?>><?php echo $LDClinicalSoft; ?></option><option value='Teso' <?php if (($occup)&&($row['polso']=="Teso")) echo "selected"; ?>><?php echo $LDClinicalTense; ?></option><option value='Aritmico' <?php if (($occup)&&($row['polso']=="Aritmico")) echo "selected"; ?>><?php echo $LDClinicalArrhythmic; ?></option></select></td>
 </tr>
 </table>
 <table>
 <tr>
 	<td><?php echo $LDClinicalDiastolicPressure; ?></i></td><td><input type="text" name="pressione_min" size=10 maxlength=10 <?php if ($occup) echo "value='".care2x_h($row['pressione_min'])."'" ?>></td>
 	<td><?php echo $LDClinicalSystolicPressure; ?></i></td><td><input type="text" name="pressione_max" size=10 maxlength=10 <?php if ($occup) echo "value='".care2x_h($row['pressione_max'])."'" ?>></td>
 	</tr>
 </table>
 <strong><?php echo $LDClinicalLymphNodes; ?></strong><br>
 <input type="text" class="care2x-clinical-input" name="linfoghiandolare_descrizione" value="<?php if ($occup) echo care2x_h($row['linfoghiandolare_descrizione'] ?? '') ?>" onKeyup="setChg()"><br>
 <strong><?php echo $LDClinicalHead; ?></strong><br>
 <input type="text" class="care2x-clinical-input" name="capo_descrizione" value="<?php if ($occup) echo care2x_h($row['capo_descrizione'] ?? '') ?>" onKeyup="setChg()"><br><?php echo $LDClinicalEyeballs; ?><select name='globi_oculari'><option value='Normoprotrusi' <?php if (($occup)&&($row['globi_oculari']=="Normoprotrusi")) echo "selected"; ?>><?php echo $LDClinicalNormalProtrusion; ?></option><option value='Esoftalmo' <?php if (($occup)&&($row['globi_oculari']=="Esoftalmo")) echo "selected"; ?>><?php echo $LDClinicalExophthalmos; ?></option><option value='Enfotalmo' <?php if (($occup)&&($row['globi_oculari']=="Enfotalmo")) echo "selected"; ?>><?php echo $LDClinicalEnophthalmos; ?></option></select><br>
 <table>
<tr>
<td><?php echo $LDClinicalSclerae; ?><br>
<input type="text" class="care2x-clinical-input" name="sclere_descrizione" value="<?php if ($occup) echo care2x_h($row['sclere_descrizione'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalPupils; ?><br>
<input type="text" class="care2x-clinical-input" name="pupille" value="<?php if ($occup) echo care2x_h($row['pupille'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
<tr>
<td><?php echo $LDClinicalCornealReflex; ?><br>
<input type="text" class="care2x-clinical-input" name="riflesso_corneale" value="<?php if ($occup) echo care2x_h($row['riflesso_corneale'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalEars; ?><br>
<input type="text" class="care2x-clinical-input" name="orecchie" value="<?php if ($occup) echo care2x_h($row['orecchie'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
<tr>
<td><?php echo $LDClinicalNose; ?><br>
<input type="text" class="care2x-clinical-input" name="naso" value="<?php if ($occup) echo care2x_h($row['naso'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalOralCavity; ?><br>
<input type="text" class="care2x-clinical-input" name="cavo_orofaringeo" value="<?php if ($occup) echo care2x_h($row['cavo_orofaringeo'] ?? '') ?>" onKeyup="setChg()"></td
></tr>
</table>
 <?php echo $LDClinicalTongue; ?> <select name='lingua'><option value='Ben epitelizzata' <?php if (($occup)&&($row['lingua']=="Ben epitelizzata")) echo "selected"; ?>><?php echo $LDClinicalWellEpithelialised; ?></option><option value='Atrofica' <?php if (($occup)&&($row['lingua']=="Atrofica")) echo "selected"; ?>><?php echo $LDClinicalAtrophic; ?></option><option value='Patinosa' <?php if (($occup)&&($row['lingua']=="Patinosa")) echo "selected"; ?>><?php echo $LDClinicalCoated; ?></option><option value='Secca' <?php if (($occup)&&($row['lingua']=="Secca")) echo "selected"; ?>><?php echo $LDClinicalDry; ?></option></select><br>
 <table>
<tr>
<td><?php echo $LDClinicalDentition; ?><br>
<input type="text" class="care2x-clinical-input" name="dentatura" value="<?php if ($occup) echo care2x_h($row['dentatura'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalTonsils; ?><br>
<input type="text" class="care2x-clinical-input" name="tonsille" value="<?php if ($occup) echo care2x_h($row['tonsille'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
</table>
 <p><strong><?php echo $LDClinicalNeck; ?></strong></p>
 <br>
 <table>
<tr>
<td><?php echo $LDClinicalShape; ?><br>
<input type="text" class="care2x-clinical-input" name="collo_forma" value="<?php if ($occup) echo care2x_h($row['collo_forma'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalMobility; ?><br>
<input type="text" class="care2x-clinical-input" name="mobilita" value="<?php if ($occup) echo care2x_h($row['mobilita'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
<tr>
<td><?php echo $LDClinicalPosture; ?><br>
<input type="text" class="care2x-clinical-input" name="atteggiamento" value="<?php if ($occup) echo care2x_h($row['atteggiamento'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalExamination; ?><br>
<input type="text" class="care2x-clinical-input" name="collo_descrizione" value="<?php if ($occup) echo care2x_h($row['collo_descrizione'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
</table>
<table>
<tr>
<td><?php echo $LDClinicalDistendedJugulars; ?></td><td><select name='giugulari_turgide'><option value='No'<?php if (($occup)&&($row['giugulari_turgide']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option><option value='Si' <?php if (($occup)&&($row['giugulari_turgide']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option></select></td>
<td><?php echo $LDClinicalNormalThyroid; ?></td><td><select name='tiroide_normale'><option value='No'<?php if (($occup)&&($row['tiroide_normale']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option><option value='Si' <?php if (($occup)&&($row['tiroide_normale']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option></select></td>
</tr>
</table>

<p><strong><?php echo $LDClinicalChest; ?></strong></p>
<br>
 <table>
<tr>
<td><?php echo $LDClinicalShape; ?><br>
<input type="text" class="care2x-clinical-input" name="torace_forma" value="<?php if ($occup) echo care2x_h($row['torace_forma'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalBreasts; ?><br>
<input type="text" class="care2x-clinical-input" name="mammelle" value="<?php if ($occup) echo care2x_h($row['mammelle'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
</table>
 <?php echo $LDClinicalFindings; ?> <select name='reperti_torace'><option value='Si'<?php if (($occup)&&($row['reperti_torace']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option><option value='No' <?php if (($occup)&&($row['reperti_torace']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option></select><br>
<strong><?php echo $LDClinicalRespiratorySystem; ?></strong><br>
<table>
<tr>
<td><?php echo $LDClinicalInspection; ?><br>
<input type="text" class="care2x-clinical-input" name="ispezione_respiratoria" value="<?php if ($occup) echo care2x_h($row['ispezione_respiratoria'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalPalpation; ?><br>
<input type="text" class="care2x-clinical-input" name="palpazione_respiratoria" value="<?php if ($occup) echo care2x_h($row['palpazione_respiratoria'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
<tr>
<td><?php echo $LDClinicalPercussion; ?><br>
<input type="text" class="care2x-clinical-input" name="percussione_respiratoria" value="<?php if ($occup) echo care2x_h($row['percussione_respiratoria'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalAuscultation; ?><br>
<input type="text" class="care2x-clinical-input" name="ascoltazione_respiratoria" value="<?php if ($occup) echo care2x_h($row['ascoltazione_respiratoria'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
</table>
<?php echo $LDClinicalFindings; ?> <select name='reperti_respiratoria'><option value='Si'<?php if (($occup)&&($row['reperti_respiratoria']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option><option value='No' <?php if (($occup)&&($row['reperti_respiratoria']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option></select><br>
<p><strong><?php echo $LDClinicalHeart; ?></strong></p>
<br>
<table>
<tr>
<td><?php echo $LDClinicalInspection; ?><br>
<input type="text" class="care2x-clinical-input" name="ispezione_cuore" value="<?php if ($occup) echo care2x_h($row['ispezione_cuore'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalPalpation; ?><br>
<input type="text" class="care2x-clinical-input" name="palpazione_cuore" value="<?php if ($occup) echo care2x_h($row['palpazione_cuore'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
<tr>
<td><?php echo $LDClinicalPercussion; ?><br>
<input type="text" class="care2x-clinical-input" name="percussione_cuore" value="<?php if ($occup) echo care2x_h($row['percussione_cuore'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalAuscultation; ?><br>
<input type="text" class="care2x-clinical-input" name="ascoltazione_cuore" value="<?php if ($occup) echo care2x_h($row['ascoltazione_cuore'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
</table>
<?php echo $LDClinicalFindings; ?> <select name='reperti_cuore'><option value='Si'<?php if (($occup)&&($row['reperti_cuore']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option><option value='No' <?php if (($occup)&&($row['reperti_cuore']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option></select><br>
<p><strong><?php echo $LDClinicalPeripheralVessels; ?></strong></p>
<br>
 <table>
<tr>
<td><?php echo $LDClinicalDescription; ?><br>
<input type="text" class="care2x-clinical-input" name="vasi_periferici_descrizione" value="<?php if ($occup) echo care2x_h($row['vasi_periferici_descrizione'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalArteries; ?><br>
<input type="text" class="care2x-clinical-input" name="arterie" value="<?php if ($occup) echo care2x_h($row['arterie'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalVeins; ?><br>
<input type="text" class="care2x-clinical-input" name="vene" value="<?php if ($occup) echo care2x_h($row['vene'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
</table>
 <?php echo $LDClinicalFindings; ?> <select name='reperti_vasi'><option value='Si'<?php if (($occup)&&($row['reperti_vasi']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option><option value='No' <?php if (($occup)&&($row['reperti_vasi']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option></select><br>
<strong><?php echo $LDClinicalAbdomen; ?></strong><br>
<table>
<tr>
<td><?php echo $LDClinicalInspection; ?><br>
<input type="text" class="care2x-clinical-input" name="addome_ispezione" value="<?php if ($occup) echo care2x_h($row['addome_ispezione'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalPalpation; ?><br>
<input type="text" class="care2x-clinical-input" name="addome_palpazione" value="<?php if ($occup) echo care2x_h($row['addome_palpazione'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
<tr>
<td><?php echo $LDClinicalPercussion; ?><br>
<input type="text" class="care2x-clinical-input" name="addome_percussione" value="<?php if ($occup) echo care2x_h($row['addome_percussione'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalAuscultation; ?><br>
<input type="text" class="care2x-clinical-input" name="addome_ascoltazione" value="<?php if ($occup) echo care2x_h($row['addome_ascoltazione'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
<tr>
<td><?php echo $LDClinicalDescription; ?><br>
<input type="text" class="care2x-clinical-input" name="addome_descrizione" value="<?php if ($occup) echo care2x_h($row['addome_descrizione'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalRectalExamination; ?><br>
<input type="text" class="care2x-clinical-input" name="rettale" value="<?php if ($occup) echo care2x_h($row['rettale'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
</table>
 <?php echo $LDClinicalFindings; ?> <select name='reperti_addome'><option value='Si'<?php if (($occup)&&($row['reperti_addome']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option><option value='No' <?php if (($occup)&&($row['reperti_addome']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option></select><br>
<strong><?php echo $LDClinicalLiver; ?></strong><br>
<input type="text" class="care2x-clinical-input" name="fegato_descrizione" value="<?php if ($occup) echo care2x_h($row['fegato_descrizione'] ?? '') ?>" onKeyup="setChg()"><br>
<table>
<tr>
<td><?php echo $LDClinicalHepatomegaly; ?></td><td><select name='epatomegalia'><option value='No'<?php if (($occup)&&($row['epatomegalia']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option><option value='Si' <?php if (($occup)&&($row['epatomegalia']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option></select></td>
<td><?php echo $LDClinicalMurphyPositive; ?></td><td><select name='murphy'><option value='No'<?php if (($occup)&&($row['murphy']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option><option value='Si' <?php if (($occup)&&($row['murphy']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option></select></td>
</tr>
<tr>
<td colspan="2"><?php echo $LDClinicalPalpableGallbladder; ?></td><td colspan="2"><select name='colecisti_palpabile'><option value='No'<?php if (($occup)&&($row['colecisti_palpabile']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option><option value='Si' <?php if (($occup)&&($row['colecisti_palpabile']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option></select></td>
</tr>
</table>
<?php echo $LDClinicalFindings; ?> <select name='reperti_fegato'><option value='Si'<?php if (($occup)&&($row['reperti_fegato']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option><option value='No' <?php if (($occup)&&($row['reperti_fegato']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option></select><br>
<strong><?php echo $LDClinicalSpleen; ?></strong><br>
<input type="text" class="care2x-clinical-input" name="milza_descrizione" value="<?php if ($occup) echo care2x_h($row['milza_descrizione'] ?? '') ?>" onKeyup="setChg()"><br>
<?php echo $LDClinicalFindings; ?> <select name='reperti_milza'><option value='Si'<?php if (($occup)&&($row['reperti_milza']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option><option value='No' <?php if (($occup)&&($row['reperti_milza']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option></select><br>
<strong><?php echo $LDClinicalUrogenitalSystem; ?></strong><br>
 <table>
<tr>
<td><?php echo $LDClinicalMale; ?><br>
<input type="text" class="care2x-clinical-input" name="urogenitale_descrizione" value="<?php if ($occup) echo care2x_h($row['urogenitale_descrizione'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalFemale; ?><br>
<input type="text" class="care2x-clinical-input" name="esplorazione_vaginale" value="<?php if ($occup) echo care2x_h($row['esplorazione_vaginale'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
</table>
<?php echo $LDClinicalFindings; ?> <select name='reperti_genitale'><option value='Si'<?php if (($occup)&&($row['reperti_genitale']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option><option value='No' <?php if (($occup)&&($row['reperti_genitale']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option></select><br>
<strong><?php echo $LDClinicalMusculoskeletalSystem; ?></strong><br>
 <table>
<tr>
<td><?php echo $LDClinicalDescription; ?><br>
<input type="text" class="care2x-clinical-input" name="osteoarticolare_descrizione" value="<?php if ($occup) echo care2x_h($row['osteoarticolare_descrizione'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalMusculature; ?><br>
<input type="text" class="care2x-clinical-input" name="muscolare_descrizione" value="<?php if ($occup) echo care2x_h($row['muscolare_descrizione'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
</table>
<?php echo $LDClinicalFindings; ?> <select name='reperti_muscolare'><option value='Si'<?php if (($occup)&&($row['reperti_muscolare']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option><option value='No' <?php if (($occup)&&($row['reperti_muscolare']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option></select><br>
<strong><?php echo $LDClinicalNervousSystem; ?></strong><br>
 <table>
<tr>
<td><?php echo $LDClinicalDescription; ?><br>
<input type="text" class="care2x-clinical-input" name="nervoso_descrizione" value="<?php if ($occup) echo care2x_h($row['nervoso_descrizione'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalCranialNerves; ?><br>
<input type="text" class="care2x-clinical-input" name="nervi_cranici" value="<?php if ($occup) echo care2x_h($row['nervi_cranici'] ?? '') ?>" onKeyup="setChg()"></td>
<td><?php echo $LDClinicalSuperficialReflexes; ?><br>
<input type="text" class="care2x-clinical-input" name="riflessi_superficiali" value="<?php if ($occup) echo care2x_h($row['riflessi_superficiali'] ?? '') ?>" onKeyup="setChg()"></td>
</tr>
</table>
<?php echo $LDClinicalFindings; ?> <select name='reperti_nervoso'><option value='Si'<?php if (($occup)&&($row['reperti_nervoso']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option><option value='No' <?php if (($occup)&&($row['reperti_nervoso']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option></select><br>


<input type="text" name="personell_name" size=60 maxlength=60 value="<?php echo (care2x_h($_SESSION['sess_user_name'] ?? '')); ?>" readonly>
<input type="hidden" name="sid" value="<?php echo care2x_h($sid) ?>">
<input type="hidden" name="lang" value="<?php echo care2x_h($lang) ?>">
<input type="hidden" name="station" value="<?php echo care2x_h($station) ?>">
<input type="hidden" name="location_nr" value="<?php echo care2x_h($location_nr); ?>">
<?php if ($occup) { ?>
	<input type="hidden" name="mode" value="update">
		<input type="hidden" name="nr" value="<?php echo care2x_h($row['nr']) ?>">
<?php } else { ?>
	<input type="hidden" name="mode" value="save">
<?php } ?>
<input type="hidden" name="pn" value="<?php echo care2x_h($pn) ?>">
<input type="hidden" name="dept_nr" value="<?php echo care2x_h($dept_nr) ?>">
<p>
 <?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save')); ?>
</form>

<p>
<a href="javascript:window.close()"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>
</div>
<?php

$sTemp = ob_get_contents();
ob_end_clean();

# Assign the page output to the mainframe center block

 $smarty->assign('sMainFrameBlockData',$sTemp);

 /**
 * show Template
 */
 $smarty->display('common/mainframe.tpl');

?>