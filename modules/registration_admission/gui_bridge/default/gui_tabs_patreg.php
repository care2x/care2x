<?php
#  Creates the tabs for the patient registration module
if(!isset($notabs)||!$notabs){

	$smarty->assign('bShowTabs',TRUE);

	#
	# Starting at version 2.0.2, the button is named "new patient"
	# It can be reverted to "new person" by defining the ADMISSION_EXT_TABS constant to TRUE
	# at the /include/inc_enviroment_global.php script
	#
	if(defined('ADMISSION_EXT_TABS') && ADMISSION_EXT_TABS){
		#
		# User "register new person" button
		#
		$sNewPatientButton ='register_green.gif';
		$sNewPatientButtonGray ='register_gray.gif';
	}else{
		$sNewPatientButton ='new_patient_green.gif';
		$sNewPatientButtonGray ='admit-gray.gif';
	}

	$pbBuffer=createCssButton($LDRegisterNewPerson,'patient_register.php'.URL_APPEND.'&target=entry',array('title'=>$LDRegisterNewPerson,'class'=>($target=="entry"?'care2x-btn-active':'')));
	$smarty->assign('pbNew',$pbBuffer);

	$pbBuffer=createCssButton($LDSearch,'patient_register_search.php'.URL_APPEND.'&target=search',array('title'=>$LDSearch,'class'=>($target=="search"?'care2x-btn-active':'')));
	$smarty->assign('pbSearch',$pbBuffer);

	$pbBuffer=createCssButton($LDAdvancedSearch,'patient_register_archive.php'.URL_APPEND.'&target=archiv',array('title'=>$LDAdvancedSearch,'class'=>($target=="archiv"?'care2x-btn-active':'')));
	$smarty->assign('pbAdvSearch',$pbBuffer);

	$smarty->assign('sHSpacer','<img src="'.$root_path.'gui/img/common/default/pixel.gif" height=1 width=25>');

	#
	# Starting at version 2.0.2, the button is named  "admission" and links to search admission page
	#
	$pbBuffer=createCssButton($LDAdmit,'aufnahme_daten_such.php'.URL_APPEND.'&target=search',array('title'=>$LDAdmit));
	$smarty->assign('pbSwitchMode',$pbBuffer);
}

#  Horizontal  line below the tabs

//if($tab_bot_line) $sDivClass = $tab_bot_line; else $sDivClass = '#333399';

if($tab_bot_line) $sDivClass = 'class="reg_div"'; else $sDivClass =  'class="adm_div"';

$smarty->assign('sRegDividerClass',$sDivClass);

if(!empty($subtitle)) $smarty->assign('sSubTitle','<font color="#000099" SIZE=3  FACE="verdana,Arial"><b>:: '.care2x_h($subtitle).'</b></font>');

if(isset($current_encounter) && $current_encounter) $smarty->assign('sWarnText','<font size=2 FACE="verdana,Arial"> <img '.createComIcon($root_path,'warn.gif','0','absmiddle').'> '.$LDPersonIsAdmitted.'</font>');
?>
