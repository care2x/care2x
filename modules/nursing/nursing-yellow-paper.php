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
require_once($root_path.'include/care_api_classes/class_yellow_paper.php');
$report_obj= new YellowPaper;
///$db->debug=true;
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
		echo "<html><body><script>javascript:window.close();</script></body></html>";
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
  if(($mode=='save')&&($occup)||$saved) $sTemp = "window.opener.location.reload();this.close();";
  	else $sTemp = '';

 $smarty->assign('sOnLoadJs','onLoad="'.$sTemp.' if (window.focus) window.focus();"');

 # Window bar title
 $smarty->assign('sWindowTitle',$LDYellowPaper.' :: '.care2x_h($station).' ('.care2x_h(formatDate2Local($s_date,$date_format)).')');

 # Collect extra javascript code

 ob_start();
 echo '<script src="../../js/SpryAssets/SpryTabbedPanels.js" type="text/javascript"></script>
<link href="../../js/SpryAssets/SpryTabbedPanels.css" rel="stylesheet" type="text/css" />';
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
td.vn {
	font-family:verdana, arial;
	color:#000088;
	font-size:10
}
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
  <div id="TabbedPanels1" class="TabbedPanels">
  <ul class="TabbedPanelsTabGroup">
    <li class="TabbedPanelsTab" tabindex="0"><b><?php echo $LDClinicalHistorySummary; ?></b></li>
    <li class="TabbedPanelsTab" tabindex="0"><b><?php echo $LDClinicalFamilyHistory; ?></b></li>
    <li class="TabbedPanelsTab" tabindex="0"><b><?php echo $LDClinicalSocialHistory; ?></b></li>
    <li class="TabbedPanelsTab" tabindex="0"><b><?php echo $LDClinicalPhysiologicalHistory; ?></b></li>
    <li class="TabbedPanelsTab" tabindex="0"><b><?php echo $LDClinicalRecentHistory; ?></b></li>
    <li class="TabbedPanelsTab" tabindex="0"><b><?php echo $LDClinicalPastHistory; ?></b></li>
  </ul>
  <div class="TabbedPanelsContentGroup">
  <div class="TabbedPanelsContent">
  <form class="care2x-clinical-form-inner" method="post" name=remform action="nursing-yellow-paper.php" onSubmit="return checkForm(this)">
    <textarea class="care2x-clinical-textarea" name="sunto_anamnestico" cols=60 rows=5 wrap="physical" onKeyup="setChg()"><?php if ($occup) echo care2x_h($row['sunto_anamnestico']) ?>
</textarea>
    <br>
    <b><?php echo $LDClinicalCurrentState; ?></b><br>
    <table>
      <tr>
        <td><i><?php echo $LDClinicalHeight; ?>:&nbsp;</i></td>
        <td><input type="text" name="altezza" size=10 maxlength=10 <?php if ($occup) echo "value='".care2x_h($row['altezza'])."'" ?>></td>
      </tr>
      <tr>
        <td><i><?php echo $LDClinicalWeight; ?>:&nbsp;</i></td>
        <td><input type="text" name="peso" size=10 maxlength=10 <?php if ($occup) echo "value='".care2x_h($row['peso'])."'" ?>></td>
      </tr>
      <tr>
        <td><i><?php echo $LDClinicalAge; ?>:&nbsp;</i></td>
        <td><input type="text" name="norm" size=10 maxlength=10 <?php if ($occup) echo "value='".care2x_h($row['norm'])."'" ?>></td>
      </tr>
    </table>
    <i><?php echo $LDClinicalSymptoms; ?></i><br>
    <textarea class="care2x-clinical-textarea" name="stato_presente" cols=60 rows=5 wrap="physical" onKeyup="setChg()"><?php if ($occup) echo care2x_h($row['stato_presente']) ?>
</textarea>
    <br>
    <b><?php echo $LDClinicalLabData; ?></b><br>
    <table>
      <tr>
        <td><i><?php echo $LDClinicalUrine; ?></i><br>
          <input type="text" class="care2x-clinical-input" name="dati_urine" value="<?php if ($occup) echo care2x_h($row['dati_urine'] ?? '') ?>" onKeyup="setChg()"></td>
        <td><i><?php echo $LDClinicalBlood; ?></i><br>
          <input type="text" class="care2x-clinical-input" name="dati_sangue" value="<?php if ($occup) echo care2x_h($row['dati_sangue'] ?? '') ?>" onKeyup="setChg()"></td>
        <td><i><?php echo $LDClinicalOther; ?></i><br>
          <input type="text" class="care2x-clinical-input" name="dati_altro" value="<?php if ($occup) echo care2x_h($row['dati_altro'] ?? '') ?>" onKeyup="setChg()"></td>
      </tr>
    </table>
    <table>
      <tr>
        <td><b><?php echo $LDClinicalDiagnosis; ?></b><br>
          <textarea class="care2x-clinical-textarea" name="diagnosi" cols=40 rows=5 wrap="physical" onKeyup="setChg()"><?php if ($occup) echo care2x_h($row['diagnosi']) ?>
</textarea>
        </td>
        <td><b><?php echo $LDClinicalTherapy; ?></b><br>
          <textarea class="care2x-clinical-textarea" name="terapia" cols=60 rows=5 wrap="physical" onKeyup="setChg()"><?php if ($occup) echo care2x_h($row['terapia']) ?>
</textarea>
        </td>
      </tr>
    </table>
    </div>
    <div class="TabbedPanelsContent"> <br>
      <table>
        <tr>
          <td><i><?php echo $LDClinicalHereditaryDiseases; ?></i><br>
            <input type="text" class="care2x-clinical-input" name="malattia_ereditarie" value="<?php if ($occup) echo care2x_h($row['malattia_ereditarie'] ?? '') ?>" onKeyup="setChg()"></td>
          <td><i><?php echo $LDClinicalFather; ?></i><br>
            <input type="text" class="care2x-clinical-input" name="padre" value="<?php if ($occup) echo care2x_h($row['padre'] ?? '') ?>" onKeyup="setChg()"></td>
          <td><i><?php echo $LDClinicalMother; ?></i><br>
            <input type="text" class="care2x-clinical-input" name="madre" value="<?php if ($occup) echo care2x_h($row['madre'] ?? '') ?>" onKeyup="setChg()"></td>
        </tr>
        <tr>
          <td><i><?php echo $LDClinicalSpousePartner; ?></i><br>
            <input type="text" class="care2x-clinical-input" name="coniuge" value="<?php if ($occup) echo care2x_h($row['coniuge'] ?? '') ?>" onKeyup="setChg()"></td>
          <td><i><?php echo $LDClinicalChildren; ?></i><br>
            <input type="text" class="care2x-clinical-input" name="figli" value="<?php if ($occup) echo care2x_h($row['figli'] ?? '') ?>" onKeyup="setChg()"></td>
          <td><i><?php echo $LDClinicalSiblings; ?></i><br>
            <input type="text" class="care2x-clinical-input" name="fratelli" value="<?php if ($occup) echo care2x_h($row['fratelli'] ?? '') ?>" onKeyup="setChg()"></td>
        </tr>
      </table>
    </div>
    <div class="TabbedPanelsContent"> <br>
      <table>
        <tr>
          <td><i><?php echo $LDClinicalTravelOutsideEurope; ?></i><br>
            <input type="text" class="care2x-clinical-input" name="paesi_esteri" value="<?php if ($occup) echo care2x_h($row['paesi_esteri'] ?? '') ?>" onKeyup="setChg()"></td>
          <td><i><?php echo $LDClinicalHousing; ?></i><br>
            <input type="text" class="care2x-clinical-input" name="abitazione" value="<?php if ($occup) echo care2x_h($row['abitazione'] ?? '') ?>" onKeyup="setChg()"></td>
          <td><i><?php echo $LDClinicalPastWork; ?></i><br>
            <input type="text" class="care2x-clinical-input" name="lavoro_pregresso" value="<?php if ($occup) echo care2x_h($row['lavoro_pregresso'] ?? '') ?>" onKeyup="setChg()"></td>
        </tr>
        <tr>
          <td><i><?php echo $LDClinicalRecentWork; ?></i><br>
            <input type="text" class="care2x-clinical-input" name="lavoro_presente" value="<?php if ($occup) echo care2x_h($row['lavoro_presente'] ?? '') ?>" onKeyup="setChg()"></td>
          <td><i><?php echo $LDClinicalCurrentWork; ?></i><br>
            <input type="text" class="care2x-clinical-input" name="lavoro_attuale" value="<?php if ($occup) echo care2x_h($row['lavoro_attuale'] ?? '') ?>" onKeyup="setChg()"></td>
          <td><i><?php echo $LDClinicalWorkEnvironment; ?></i><br>
            <input type="text" class="care2x-clinical-input" name="ambiente_lavoro" value="<?php if ($occup) echo care2x_h($row['ambiente_lavoro'] ?? '') ?>" onKeyup="setChg()"></td>
        </tr>
        <tr>
          <td><i><?php echo $LDClinicalGasContact; ?></i><br>
            <input type="text" class="care2x-clinical-input" name="gas_lavoro" value="<?php if ($occup) echo care2x_h($row['gas_lavoro'] ?? '') ?>" onKeyup="setChg()"></td>
          <td><i><?php echo $LDClinicalToxicContact; ?></i><br>
            <input type="text" class="care2x-clinical-input" name="tossiche_lavoro" value="<?php if ($occup) echo care2x_h($row['tossiche_lavoro'] ?? '') ?>" onKeyup="setChg()"></td>
          <td><i><?php echo $LDClinicalOtherToxicAgents; ?></i><br>
            <input type="text" class="care2x-clinical-input" name="conviventi" value="<?php if ($occup) echo care2x_h($row['conviventi'] ?? '') ?>" onKeyup="setChg()"></td>
        </tr>
      </table>
    </div>
    <div class="TabbedPanelsContent"> <br>
      <table>
        <tr>
          <td><?php echo $LDClinicalBornPremature; ?></td>
          <td><select name='prematuro'>
              <option value='Si'<?php if (($occup)&&($row['prematuro']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option>
              <option value='No' <?php if (($occup)&&($row['prematuro']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option>
            </select></td>
          <td><?php echo $LDClinicalNormalDelivery; ?></td>
          <td><select name='eutocico'>
              <option value='Si' <?php if (($occup)&&($row['eutocico']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option>
              <option value='No' <?php if (($occup)&&($row['eutocico']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option>
            </select></td>
          <td><?php echo $LDClinicalNormalNeonatalDevelopment; ?></td>
          <td><select name='fisiologici_normali'>
              <option value='Si' <?php if (($occup)&&($row['fisiologici_normali']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option>
              <option value='No' <?php if (($occup)&&($row['fisiologici_normali']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option>
            </select></td>
          <td><?php echo $LDClinicalDelayedDevelopment; ?></td>
          <td><select name='fisiologici_tardivi'>
              <option value='Si' <?php if (($occup)&&($row['fisiologici_tardivi']=="Si")) echo "selected"; ?>><?php echo $LDClinicalYes; ?></option>
              <option value='No' <?php if (($occup)&&($row['fisiologici_tardivi']=="No")) echo "selected"; ?>><?php echo $LDClinicalNo; ?></option>
            </select></td>
        </tr>
        <tr>
          <td colspan='4'><i><?php echo $LDClinicalMenstruation; ?></i><br>
            <input type="text" class="care2x-clinical-input" name="mestruazione" value="<?php if ($occup) echo care2x_h($row['mestruazione'] ?? '') ?>" onKeyup="setChg()"></td>
          <td colspan='4'><i><?php echo $LDClinicalPregnancies; ?></i><br>
            <input type="text" class="care2x-clinical-input" name="gravidanze" value="<?php if ($occup) echo care2x_h($row['gravidanze'] ?? '') ?>" onKeyup="setChg()"></td>
        </tr>
        <tr>
          <td colspan='4'><i><?php echo $LDClinicalMilitaryService; ?></i><br>
            <input type="text" class="care2x-clinical-input" name="militare" value="<?php if ($occup) echo care2x_h($row['militare'] ?? '') ?>" onKeyup="setChg()"></td>
          <td colspan='4'><i><?php echo $LDClinicalDrugs; ?></i><br>
            <input type="text" class="care2x-clinical-input" name="droghe" value="<?php if ($occup) echo care2x_h($row['droghe'] ?? '') ?>" onKeyup="setChg()"></td>
        </tr>
        <tr>
          <td><?php echo $LDClinicalAlcohol; ?></td>
          <td><select name='alcolici'>
              <option value='Astemio' <?php if (($occup)&&($row['alcolici']=="Astemio")) echo "selected"; ?>><?php echo $LDClinicalTeetotal; ?></option>
              <option value='Medio bevitore' <?php if (($occup)&&($row['alcolici']=="Medio bevitore")) echo "selected"; ?>><?php echo $LDClinicalModerateDrinker; ?></option>
              <option value='Forte bevitore' <?php if (($occup)&&($row['alcolici']=="Forte bevitore")) echo "selected"; ?>><?php echo $LDClinicalHeavyDrinker; ?></option>
            </select></td>
          <td><?php echo $LDClinicalCoffeeTea; ?></td>
          <td><select name='caffe'>
              <option value='Non bevitore' <?php if (($occup)&&($row['caffe']=="Non bevitore")) echo "selected"; ?>><?php echo $LDClinicalNonDrinker; ?></option>
              <option value='Medio bevitore' <?php if (($occup)&&($row['caffe']=="Medio bevitore")) echo "selected"; ?>><?php echo $LDClinicalModerateDrinker; ?></option>
              <option value='Forte bevitore' <?php if (($occup)&&($row['caffe']=="Forte bevitore")) echo "selected"; ?>><?php echo $LDClinicalHeavyDrinker; ?></option>
            </select></td>
          <td><?php echo $LDClinicalSmoking; ?></td>
          <td><select name='fumo'>
              <option value='Non fumatore' <?php if (($occup)&&($row['fumo']=="Non fumatore")) echo "selected"; ?>><?php echo $LDClinicalNonSmoker; ?></option>
              <option value='Medio fumatore' <?php if (($occup)&&($row['fumo']=="Medio fumatore")) echo "selected"; ?>><?php echo $LDClinicalModerateSmoker; ?></option>
              <option value='Forte fumatore' <?php if (($occup)&&($row['fumo']=="Forte fumatore")) echo "selected"; ?>><?php echo $LDClinicalHeavySmoker; ?></option>
              <option value='Ex fumatore' <?php if (($occup)&&($row['fumo']=="Ex fumatore")) echo "selected"; ?>><?php echo $LDClinicalExSmoker; ?></option>
            </select></td>
        </tr>
        <tr>
          <td><?php echo $LDClinicalThirst; ?></td>
          <td><select name='sete'>
              <option value='Normale' <?php if (($occup)&&($row['sete']=="Normale")) echo "selected"; ?>><?php echo $LDClinicalNormal; ?></option>
              <option value='Ridotta' <?php if (($occup)&&($row['sete']=="Ridotta")) echo "selected"; ?>><?php echo $LDClinicalReduced; ?></option>
              <option value='Aumentata' <?php if (($occup)&&($row['sete']=="Aumentata")) echo "selected"; ?>><?php echo $LDClinicalIncreased; ?></option>
            </select></td>
          <td><?php echo $LDClinicalBowelHabit; ?></td>
          <td><select name='alvo'>
              <option value='Normale' <?php if (($occup)&&($row['alvo']=="Normale")) echo "selected"; ?>><?php echo $LDClinicalNormal; ?></option>
              <option value='Diarroico'<?php if (($occup)&&($row['alvo']=="Diarroico")) echo "selected"; ?>><?php echo $LDClinicalDiarrhoeal; ?></option>
              <option value='Stitico'<?php if (($occup)&&($row['alvo']=="Stitico")) echo "selected"; ?>><?php echo $LDClinicalConstipated; ?></option>
              <option value='Tenesmo' <?php if (($occup)&&($row['alvo']=="Tenesmo")) echo "selected"; ?>><?php echo $LDClinicalTenesmus; ?></option>
            </select></td>
          <td><?php echo $LDClinicalDiuresis; ?></td>
          <td><select name='diuresi'>
              <option value='Normale' <?php if (($occup)&&($row['diuresi']=="Normale")) echo "selected"; ?>><?php echo $LDClinicalNormal; ?></option>
              <option value='Scarsa' <?php if (($occup)&&($row['diuresi']=="Scarsa")) echo "selected"; ?>><?php echo $LDClinicalScanty; ?></option>
              <option value='Abbondante' <?php if (($occup)&&($row['diuresi']=="Abbondante")) echo "selected"; ?>><?php echo $LDClinicalAbundant; ?></option>
            </select></td>
        </tr>
      </table>
    </div>
    <div class="TabbedPanelsContent"> <br>
      <textarea class="care2x-clinical-textarea" name="anamnesi_remota" cols=60 rows=5 wrap="physical" onKeyup="setChg()"><?php if ($occup) echo care2x_h($row['anamnesi_remota']) ?>
</textarea>
    </div>
    <div class="TabbedPanelsContent"> <br>
      <textarea class="care2x-clinical-textarea" name="anamnesi_prossima" cols=60 rows=5 wrap="physical" onKeyup="setChg()"><?php if ($occup) echo care2x_h($row['anamnesi_prossima']) ?>
</textarea>
    </div>
    </div>
    </div>
    <script type="text/javascript">

var TabbedPanels1 = new Spry.Widget.TabbedPanels("TabbedPanels1");

</script>
    <input type="text" name="personell_name" size=60 maxlength=60 value="<?php echo (care2x_h($_SESSION['sess_user_name'] ?? '')); ?>" readonly>
    <input type="hidden" name="sid" value="<?php echo care2x_h($sid) ?>">
    <input type="hidden" name="lang" value="<?php echo care2x_h($lang) ?>">
    <input type="hidden" name="station" value="<?php echo care2x_h($station) ?>">
    <input type="hidden" name="location_nr" value="<?php echo care2x_h($location_nr); ?>">
    <?php if (isset($occup)) { ?>
    <input type="hidden" name="mode" value="update">
    <input type="hidden" name="nr" value="<?php echo (care2x_h($row['nr'] ?? '')) ?>">
    <?php } else { ?>
    <input type="hidden" name="mode" value="save">
    <?php } ?>
    <input type="hidden" name="pn" value="<?php echo care2x_h($pn) ?>">
    <input type="hidden" name="dept_nr" value="<?php echo care2x_h($dept_nr) ?>">
    <p>
      <?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save')); ?>
  </form>
  <p> <a href="javascript:window.close()"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>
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
