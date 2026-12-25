<?php

require('./gui_bridge/default/gui_std_tags.php');

function createTR($input_name, $ld_text, $input_val, $colspan = 2, $input_size = 55)
{
	global $root_path;

?>

<tr>
<td background="<?php echo createBgSkin($root_path,'tableHeaderbg3.gif'); ?>"><FONT SIZE=-1  FACE="Arial,verdana,sans serif"><?php echo $ld_text ?>:
</td>
<td colspan=<?php echo (int)$colspan; ?> bgcolor="#eeeeee"><input name="<?php echo care2x_h($input_name); ?>" type="text" size="<?php echo (int)$input_size; ?>" value="<?php if(isset($input_val)) echo care2x_h($input_val); ?>">
</td>
</tr>

<?php
}

echo StdHeader();
echo setCharSet();
?>
 <TITLE><?php echo $LDPatientRegister ?></TITLE>


<script  language="javascript">
<!--

</script><script language="javascript" src="<?php echo $root_path; ?>js/care2x-search-modal.js?v=<?php echo @filemtime($root_path.'js/care2x-search-modal.js'); ?>"></script><script language="javascript"><!--
function popSearchWin(target,obj_val,obj_name) {
	urlholder="<?php echo $root_path; ?>modules/registration_admission/data_search.php<?php echo URL_REDIRECT_APPEND; ?>&modal=1&target="+encodeURIComponent(target)+"&obj_val="+encodeURIComponent(obj_val)+"&obj_name="+encodeURIComponent(obj_name);
	care2xOpenSearchModal(urlholder);
}

<?php require($root_path.'include/core/inc_checkdate_lang.php'); ?>

-->
</script>
<?php
require($root_path.'include/core/inc_js_gethelp.php');
require($root_path.'include/core/inc_css_a_hilitebu.php');
?>

</HEAD>


<BODY bgcolor="<?php echo care2x_h($cfg['bot_bgcolor'] ?? '');?>" topmargin=0 leftmargin=0 marginwidth=0 marginheight=0 onLoad="if (window.focus) window.focus();"
<?php if (empty($cfg['dhtml'])){ echo 'link='.care2x_h($cfg['body_txtcolor'] ?? '').' alink='.care2x_h($cfg['body_alink'] ?? '').' vlink='.care2x_h($cfg['body_txtcolor'] ?? ''); } ?>>


<table width=100% border=0 cellspacing="0" cellpadding=0>

<tr>
<td bgcolor="<?php echo care2x_h($cfg['top_bgcolor'] ?? ''); ?>">
<FONT  COLOR="<?php echo $cfg['top_txtcolor']; ?>"  SIZE=+2  FACE="Arial"><STRONG> &nbsp;<?php echo $LDPatientRegister.' - '.$LDArchive ?></STRONG></FONT>
</td>

<td bgcolor="<?php echo care2x_h($cfg['top_bgcolor'] ?? ''); ?>" align="right">
<a href="javascript:gethelp('admission_how2new.php')"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDHelp','Help'),'',array('class'=>'care2x-btn-titlebar')); ?></a><a href="<?php
if(function_exists('care2x_session_authenticated') && care2x_session_authenticated()) echo care2x_h($root_path.'main/landing.php'.URL_APPEND);
	else echo care2x_h(($breakfile ?? 'medocs_pass.php').URL_APPEND.'&target=entry'); ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>
</td>
</tr>

<?php
/* Create the tabs */
$tab_bot_line='#66ee66';
require('./gui_bridge/default/gui_tabs_medocs.php');
?>

<tr>
<td colspan=3   bgcolor="<?php echo care2x_h($cfg['body_bgcolor'] ?? ''); ?>">

<ul>

<FONT    SIZE=-1  FACE="Arial">

<?php

 if(isset($mode) && $mode=='search')
 {
   echo '<FONT  SIZE=2 FACE="verdana,Arial">'.$LDSearchKeyword.': '.care2x_h($search_desc ?? '');
?>

<table border=0>
  <tr>
    <td><img <?php echo createMascot($root_path,'mascot1_r.gif','0','bottom') ?> align="absmiddle"></td>
    <td><FONT  SIZE=3 FACE="verdana,Arial" color=#800000>
<b><?php if(!empty($rows)) echo str_replace("~nr~",(int)$rows,$LDFoundData); else echo str_replace("~nr~",(int)($rows ?? 0),$LDSearchFoundAdmit); ?></b></font></td>
  </tr>
</table>

<?php
}
?>

<?php
// if(isset($rows) && $rows>1)
 if(!empty($rows))
{
 ?>

<table border=0 cellpadding=0 cellspacing=0>
  <tr bgcolor=#0000aa background="<?php echo $root_path; ?>gui/img/common/default/tableHeaderbg.gif">

      <td>&nbsp;</td>
      <td><FONT  SIZE=-1  FACE="Arial" color="#ffffff"><b>&nbsp;&nbsp;<?php echo $LDLastName; ?></b></td>
      <td><FONT  SIZE=-1  FACE="Arial" color="#ffffff"><b>&nbsp;&nbsp;<?php echo $LDFirstName; ?></b></td>
      <td><FONT  SIZE=-1  FACE="Arial" color="#ffffff"><b>&nbsp;&nbsp;<?php echo $LDBirthDate; ?></b></td>
      <td><FONT  SIZE=-1  FACE="Arial" color="#ffffff"><b>&nbsp;&nbsp;<?php echo $LDAdmitNumber; ?></b></td>
      <td><FONT  SIZE=-1  FACE="Arial" color="#ffffff"><b>&nbsp;&nbsp;<?php echo $LDAdmitDate; ?></b></td>

  <?php
/*for($j=0;$j<sizeof($LDElements);$j++)
		echo '
			<td><FONT  SIZE=-1  FACE="Arial" color="#ffffff"><b>&nbsp;&nbsp;'.$LDElements[$j].'</b></td>';
*/	?>
  </tr>
 <?php
 /* Load common icons*/
 $img_arrow=createCssButton(care2xLangLabel($root_path,$lang,'actions','LDYesThisOne','Yes, this one'),'',array('title'=>($LDClk2Show ?? '')));

 $toggle=0;
 $adder=0;
 while($ergebnis && ($result=$ergebnis->FetchRow()))
 {
 	echo'
  <tr ';
  if($toggle){ echo "bgcolor=#efefef"; $toggle=0;} else {echo "bgcolor=#ffffff"; $toggle=1;}
  $buf=$root_path.'modules/registration_admission/aufnahme_daten_zeigen.php'.URL_APPEND.'&origin=archive&encounter_nr='.(int)$result['encounter_nr'].'&target=archiv';
  echo '>
    <td><FONT  SIZE=-1  FACE="Arial">&nbsp; &nbsp;<a href="'.care2x_h($buf).'" title="'.care2x_h($LDClk2Show ?? '').'">'.$img_arrow.'</a></td>
    <td><FONT  SIZE=-1  FACE="Arial">&nbsp; <a href="'.care2x_h($buf).'" title="'.care2x_h($LDClk2Show ?? '').'">'.care2x_h($result['name_last']).'</a></td>
    <td><FONT  SIZE=-1  FACE="Arial">&nbsp; &nbsp;<a href="'.care2x_h($buf).'" title="'.care2x_h($LDClk2Show ?? '').'">'.care2x_h($result['name_first']).'</a></td>
    <td><FONT  SIZE=-1  FACE="Arial">&nbsp; &nbsp;'.care2x_h(@formatDate2Local($result['date_birth'],$date_format)).'</td>';
	$adder=0;
	if($result['encounter_class_nr']==1) $adder=(int)($GLOBAL_CONFIG['patient_inpatient_nr_adder'] ?? 0);
	if($result['encounter_class_nr']==2) $adder=(int)($GLOBAL_CONFIG['patient_outpatient_nr_adder'] ?? 0);
	echo '
    <td align=right><FONT  SIZE=-1  FACE="Arial">&nbsp; &nbsp;'.((int)$result['encounter_nr']+$adder).'</td>
    <td align=right><FONT  SIZE=-1  FACE="Arial">&nbsp; &nbsp;<a href="'.care2x_h($buf).'" title="'.care2x_h($LDClk2Show ?? '').'">'.care2x_h(@formatDate2Local($result['encounter_date'],$date_format)).'</a></td>
  </tr>
  <tr bgcolor=#0000ff>
  <td colspan=8 height=1><img src="'.$root_path.'gui/img/common/default/pixel.gif" border=0 width=1 height=1 align="absmiddle"></td>
  </tr>';
  }
 ?>
</table>
<p>

<form method="post"  action="<?php echo care2x_h($thisfile); ?>" >
<input type="hidden" name="sid" value="<?php echo care2x_h($sid ?? ''); ?>">
<input type="hidden" name="lang" value="<?php echo care2x_h($lang ?? ''); ?>">
<?php echo createCssSubmitButton($LDNewArchive); ?>
                             </form>

<?php
}
else
{
?>

<form method="post" action="<?php echo care2x_h($thisfile); ?>" name="aufnahmeform">

<table border=0 cellspacing=1 cellpadding=0>

<?php
if(!isset($pid)) $pid='';
createTR('encounter_nr', $LDAdmitNr,$encounter_nr);
?>

<tr>
<td background="<?php echo createBgSkin($root_path,'tableHeaderbg3.gif'); ?>"><FONT SIZE=-1  FACE="Arial"><?php echo $LDAdmitDate ?>:
</td>
<td bgcolor="#eeeeee"><FONT SIZE=-1  FACE="Arial">
<input name="date_start" type="text" size=10 maxlength=10    onBlur="IsValidDate(this,'<?php echo care2x_h($date_format) ?>')" onKeyUp="setDate(this,'<?php echo care2x_h($date_format) ?>','<?php echo care2x_h($lang ?? '') ?>')">
[ <?php
 $dfbuffer="LD_".strtr($date_format,".-/","phs");
  echo ${$dfbuffer} ?? '';
 ?> ]
</td>
<td bgcolor="#eeeeee"><nobr><FONT SIZE=-1  FACE="Arial"><?php echo $LDTo ?>: <input name="date_end" type="text" size=10 maxlength=10   onBlur="IsValidDate(this,'<?php echo care2x_h($date_format) ?>')" onKeyUp="setDate(this,'<?php echo care2x_h($date_format) ?>','<?php echo care2x_h($lang ?? '') ?>')">
[ <?php
 $dfbuffer="LD_".strtr($date_format,".-/","phs");
  echo ${$dfbuffer} ?? '';
 ?> ]
</nobr></td>
</tr>


<?php
if(!isset($name_last)) $name_last='';
if(!isset($name_first)) $name_first='';
createTR('name_last', $LDLastName,$name_last);
createTR( 'name_first', $LDFirstName,$name_first);

if (!empty($GLOBAL_CONFIG['patient_name_2_show']))
{
if(!isset($name_2)) $name_2='';
createTR('name_2', $LDName2,$name_2);
}

if (!empty($GLOBAL_CONFIG['patient_name_3_show']))
{
if(!isset($name_3)) $name_3='';
createTR('name_3', $LDName3,$name_3);
}
if (!empty($GLOBAL_CONFIG['patient_name_middle_show']))
{
if(!isset($name_middle)) $name_middle='';
createTR('name_middle', ($LDNameMid ?? 'Middle name'),$name_middle);
}




if(!isset($date_birth)) $date_birth='';
if(!isset($addr_str)) $addr_str='';
if(!isset($addr_str_nr)) $addr_str_nr='';
if(!isset($addr_zip)) $addr_zip='';
if(!isset($addr_city_town)) $addr_city_town='';
?>

<tr>
<td background="<?php echo createBgSkin($root_path,'tableHeaderbg3.gif'); ?>"><FONT SIZE=-1  FACE="Arial"><?php echo $LDBday ?>:
</td>
<td bgcolor="#eeeeee" colspan=2><FONT SIZE=-1  FACE="Arial">
<input name="date_birth" type="text" size="15" maxlength=10 value="<?php echo care2x_h($date_birth ?? ''); ?>"
 onFocus="this.select();"  onBlur="IsValidDate(this,'<?php echo care2x_h($date_format) ?>')" onKeyUp="setDate(this,'<?php echo care2x_h($date_format) ?>','<?php echo care2x_h($lang ?? '') ?>')">
 [ <?php
 $dfbuffer="LD_".strtr($date_format,".-/","phs");
  echo ${$dfbuffer} ?? '';
 ?> ]
</td>
</tr>

<tr>
<td background="<?php echo createBgSkin($root_path,'tableHeaderbg3.gif'); ?>"><FONT SIZE=-1  FACE="Arial"><?php echo $LDSex ?>:
</td>

<td colspan=2 bgcolor="#eeeeee"><FONT SIZE=-1  FACE="Arial"><?php echo $LDSex ?>: <input name="sex" type="radio" value="m" <?php if (($sex ?? '')=='m') echo 'checked' ?>><?php echo $LDMale ?>&nbsp;&nbsp;
<input name="sex" type="radio" value="f" <?php if (($sex ?? '')=='f') echo 'checked' ?>><?php echo $LDFemale ?>
</td>
</tr>

<tr bgcolor="white">
<td background="<?php echo createBgSkin($root_path,'tableHeaderbg3.gif'); ?>"><FONT SIZE=-1  FACE="Arial">&nbsp;<?php echo $LDAdmitClass ?>:
</td>
<td colspan=2 bgcolor="#eeeeee" ><FONT SIZE=-1  FACE="Arial">
<?php

while(!empty($encounter_classes) && ($result=$encounter_classes->FetchRow())) {
?>
<input name="encounter_class_nr" type="radio"  value="<?php echo care2x_h($result['class_nr']); ?>"  <?php if(($encounter_class_nr ?? '')==$result['class_nr']) echo 'checked'; ?>>
<?php
        $LD=$result['LD_var'];
        if(isset(${$LD})&&!empty(${$LD})) echo ${$LD}; else echo care2x_h($result['name']);
        echo '&nbsp;';
	}
?>
</td>
</tr>

<tr bgcolor="white">
<td background="<?php echo createBgSkin($root_path,'tableHeaderbg3.gif'); ?>"><FONT SIZE=-1  FACE="Arial">&nbsp;<?php echo $LDWard ?>:
</td>
<td colspan=2 bgcolor="#eeeeee">
<select name="current_ward_nr">
	<option value="">_______________________________________________</option>
<?php
if(!empty($ward_info) && $ward_info->RecordCount()){
    while($station=$ward_info->FetchRow()){
	    echo '
	    <option value="'.care2x_h($station['nr']).'" ';
	    if(isset($current_ward_nr)&&($current_ward_nr==$station['nr'])) echo 'selected';
		echo '>'.care2x_h($station['name']).'</option>';
    }
}
?>
</select>

</td>
</tr>

<?php
createTR( 'referrer_diagnosis', $LDDiagnosis,$referrer_diagnosis ?? '');
createTR( 'referrer_dr', $LDRecBy,$referrer_dr ?? '');
createTR( 'referrer_recom_therapy', $LDTherapy,$referrer_recom_therapy ?? '');
createTR( 'referrer_notes', $LDSpecials,$referrer_notes ?? '');
?>


<tr bgcolor="white">
<td background="<?php echo createBgSkin($root_path,'tableHeaderbg3.gif'); ?>"><FONT SIZE=-1  FACE="Arial">&nbsp;<?php if (!empty($errorkassetype)) echo "<font color=red>"; ?><?php echo $LDBillType ?>:
</td>
<td colspan=2 bgcolor="#eeeeee"><FONT SIZE=-1  FACE="Arial">
<?php
if($insurance_classes){
    while($result=$insurance_classes->FetchRow()) {
?>
<input name="insurance_class_nr" type="radio"  value="<?php echo care2x_h($result['class_nr']); ?>" <?php if(($insurance_class_nr ?? '')==$result['class_nr']) echo 'checked'; ?>>
<?php
        $LD=$result['LD_var'];
        if(isset(${$LD})&&!empty(${$LD})) echo ${$LD}; else echo care2x_h($result['name']);
        echo '&nbsp;';
	}
}
?>
</td>
</tr>

<?php
createTR( 'insurance_nr', $LDInsuranceNr,$insurance_nr ?? '');
createTR( 'insurance_firm_name', $LDInsuranceCo,$insurance_firm_name ?? '');
?>

<?php

//if (!$GLOBAL_CONFIG['patient_care_service_hide'] && $care_ok)
if (empty($GLOBAL_CONFIG['patient_service_care_hide']))
{
?>
<tr>
<td background="<?php echo createBgSkin($root_path,'tableHeaderbg3.gif'); ?>"><FONT SIZE=-1  FACE="Arial"><?php echo $LDCareServiceClass ?>:
</td>
<td colspan=2 bgcolor="#eeeeee"><FONT SIZE=-1  FACE="Arial"><nobr>
<select name="sc_care_class_nr" onFocus="hidecat()">
<option value=""> </option>

<?php
while(!empty($care_service) && ($buffer=$care_service->FetchRow()))
{
   echo '
	<option value="'.care2x_h($buffer['class_nr']).'">';
	if(empty(${$buffer['LD_var']})) echo care2x_h($buffer['name']); else echo ${$buffer['LD_var']};
	echo '</option>';
	}
?>
</select>
</td>
</tr>
<?php
}

//if (!$GLOBAL_CONFIG['patient_service_room_hide'] && $room_ok)
if (empty($GLOBAL_CONFIG['patient_service_room_hide']))
{
?>
<tr>
<td background="<?php echo createBgSkin($root_path,'tableHeaderbg3.gif'); ?>"><FONT SIZE=-1  FACE="Arial"><?php echo $LDRoomServiceClass ?>:
</td>
<td colspan=2 bgcolor="#eeeeee"><FONT SIZE=-1  FACE="Arial">
<select name="sc_room_class_nr" onFocus="hidecat()">
<option value="" > </option>
<?php
while(!empty($room_service) && ($buffer=$room_service->FetchRow()))
{
   echo '
	<option value="'.care2x_h($buffer['class_nr']).'">';
	if(empty(${$buffer['LD_var']})) echo care2x_h($buffer['name']); else echo ${$buffer['LD_var']};
	echo '</option>';
	}
?>
</select>
</td>
</tr>
<?php
}

//if (!$GLOBAL_CONFIG['patient_service_att_dr_hide'] && $att_dr_ok)
if (empty($GLOBAL_CONFIG['patient_service_att_dr_hide']))
{
?>
<tr>
<td background="<?php echo createBgSkin($root_path,'tableHeaderbg3.gif'); ?>"><FONT SIZE=-1  FACE="Arial"><?php echo $LDAttDrServiceClass ?>:
</td>
<td colspan=2 bgcolor="#eeeeee"><FONT SIZE=-1  FACE="Arial">
<select name="sc_att_dr_class_nr" onFocus="hidecat()">
<option value="" > </option>

<?php
while(!empty($att_dr_service) && ($buffer=$att_dr_service->FetchRow()))
{
   echo '
	<option value="'.care2x_h($buffer['class_nr']).'">';
	if(empty(${$buffer['LD_var']})) echo care2x_h($buffer['name']); else echo ${$buffer['LD_var']};
	echo '</option>';

}
?>
</select>
</td>
</tr>
<?php
}

?>


</table>
<p>
<input type=hidden name="sid" value="<?php echo care2x_h($sid ?? ''); ?>">
<input type=hidden name="lang" value="<?php echo care2x_h($lang ?? ''); ?>">
<input type="hidden" name="mode" value="search">
<input type="hidden" name="addr_citytown_nr">

<?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSearch','Search')); ?>

</form>

<?php
}
?>






<p>
</ul>

</FONT>
<p>
</td>
</tr>
</table>
<p>
<ul>
<FONT    SIZE=2  FACE="Arial">
<!-- <img <?php echo createComIcon($root_path,'varrow.gif','0') ?>> <a href="patient_register.php<?php echo URL_APPEND; ?>&newdata=1&from=entry"><?php echo $LDPatientRegister ?></a><br>
<img <?php echo createComIcon($root_path,'varrow.gif','0') ?>> <a href="patient_register_search.php<?php echo URL_APPEND; ?>"><?php echo $LDPatientSearch ?></a><br>

 --><p>
<a href="
<?php if(function_exists('care2x_session_authenticated') && care2x_session_authenticated()) echo care2x_h($root_path.'main/landing.php'.URL_APPEND);
	else echo care2x_h('medocs_pass.php'.URL_APPEND);
?>
"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel'),'',array('title'=>($LDCancelClose ?? ''))); ?></a>
</ul>
<p>
<hr>
<?php
StdCopyright();
?>
</FONT>
<?php
StdFooter();
?>
