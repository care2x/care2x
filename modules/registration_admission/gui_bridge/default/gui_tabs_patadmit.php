<?php
/* Creates the tabs for the patient registration module  */
if(!isset($notabs)||!$notabs){

	$smarty->assign('bShowTabs',TRUE);

	#
	# Starting at version 2.0.2, the "new patient" button is hidden. It can be shown by defining the ADMISSION_EXT_TABS constant to TRUE
	# at the /include/inc_enviroment_global.php script
	#
	if(defined('ADMISSION_EXT_TABS') && ADMISSION_EXT_TABS){
		$pbBuffer=createCssButton($LDAdmit,'aufnahme_start.php'.URL_APPEND.'&target=entry',array('title'=>$LDAdmit,'class'=>($target=="entry"?'care2x-btn-active':'')));
		$smarty->assign('pbNew',$pbBuffer);
		#
		# User "register new person" button
		#
		$sNewPersonButton ='register_gray.gif';
	}else{
		$sNewPersonButton ='admit-gray.gif';
	}

	
	$pbBuffer=createCssButton($LDSearch,'aufnahme_daten_such.php'.URL_APPEND.'&target=search',array('title'=>$LDSearch,'class'=>($target=="search"?'care2x-btn-active':'')));
	$smarty->assign('pbSearch',$pbBuffer);

	$pbBuffer=createCssButton($LDArchive,'aufnahme_list.php'.URL_APPEND.'&target=archiv',array('title'=>$LDArchive,'class'=>($target=="archiv"?'care2x-btn-active':'')));
	$smarty->assign('pbAdvSearch',$pbBuffer);

	$smarty->assign('sHSpacer','<img src="'.$root_path.'gui/img/common/default/pixel.gif" height=1 width=25>');
	$pbBuffer=createCssButton($LDRegisterNewPerson,'patient_register.php'.URL_APPEND.'&target=entry',array('title'=>$LDRegisterNewPerson));
	$smarty->assign('pbSwitchMode',$pbBuffer);
}

#  Horizontal  line below the tabs

//if($tab_bot_line) $sDivClass = $tab_bot_line; else $sDivClass = '#333399';

if($parent_admit) $sDivClass =  'class="adm_div"'; else $sDivClass = 'class="reg_div"';

$smarty->assign('sRegDividerClass',$sDivClass);

if(!empty($subtitle)) $smarty->assign('sSubTitle',":: ".care2x_h($subtitle));

?>

