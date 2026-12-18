<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2002,2003,2004,2005 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/
$lang_tables[]='startframe.php';
define('LANG_FILE','edp.php');
$local_user='ck_edv_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');

$breakfile='edv-system-admi-welcome.php'.URL_APPEND;
$thisfile=basename(__FILE__);

$GLOBAL_CONFIG=array();
require_once($root_path.'include/care_api_classes/class_globalconfig.php');
# Create object linking our global config array to the object
$glob_obj=new GlobalConfig($GLOBAL_CONFIG);

# Save data if save mode
care2x_require_post_for_modes($mode ?? '',array('save')); // Stage 5: POST-only save (form is method=post; CSRF enforced centrally)
if(isset($mode) && $mode=='save'){

	$filter='main_info_'; # The index filter
	$numeric=FALSE; # Values are not strictly numeric
	$addslash=FALSE; # Bound parameters store values verbatim (no addslashes)

	# Save the configuration
	$glob_obj->saveConfigArray($_POST,$filter,$numeric,'',$addslash);

	# Loop back to self to get the newly stored values
	header("location:$thisfile".URL_REDIRECT_APPEND."&save_ok=1");
	exit;

# Else get current global data
}else{
	$glob_obj->getConfig('main_info%');
}

# Start Smarty templating here
 /**
 * LOAD Smarty
 */
 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('system_admin');

# Title in toolbar
 $smarty->assign('sToolbarTitle',$LDQuickInformer);

 # href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('quickinfo.php')");

 # href for close button
 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('sWindowTitle',$LDQuickInformer);

 # Assign prompt if saved
 if(isset($save_ok) && $save_ok){
	$smarty->assign('sMascotImg','<img '.createMascot($root_path,'mascot1_r.gif','0','absmiddle').'>');
	$smarty->assign('LDDataSaved',$LDDataSaved);
  }

 # Assign prompt
$smarty->assign('LDEnterInfo',$LDEnterInfo);

 # Assign form elements
$smarty->assign('LDPhonePolice',$LDPhonePolice);
$smarty->assign('LDPhoneFire',$LDPhoneFire);
$smarty->assign('LDAmbulance',$LDAmbulance);
$smarty->assign('LDPhone',$LDPhone);
$smarty->assign('LDFax',$LDFax);
$smarty->assign('LDAddress',$LDAddress);
$smarty->assign('LDEmail',$LDEmail);

# Assign input values
$smarty->assign('main_info_police_nr',care2x_h($GLOBAL_CONFIG['main_info_police_nr'] ?? ''));
$smarty->assign('main_info_fire_dept_nr',care2x_h($GLOBAL_CONFIG['main_info_fire_dept_nr'] ?? ''));
$smarty->assign('main_info_emgcy_nr',care2x_h($GLOBAL_CONFIG['main_info_emgcy_nr'] ?? ''));
$smarty->assign('main_info_phone',care2x_h($GLOBAL_CONFIG['main_info_phone'] ?? ''));
$smarty->assign('main_info_fax',care2x_h($GLOBAL_CONFIG['main_info_fax'] ?? ''));
$smarty->assign('main_info_address',care2x_h($GLOBAL_CONFIG['main_info_address'] ?? ''));
$smarty->assign('main_info_email',care2x_h($GLOBAL_CONFIG['main_info_email'] ?? ''));

# Create and assign save button
$smarty->assign('sSave',''.createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save')).'
	<input type="hidden" name="sid" value="'.care2x_h($sid).'">
	<input type="hidden" name="lang" value="'.care2x_h($lang).'">
	<input type="hidden" name="mode" value="save">');

# Cancel button
$smarty->assign('sCancel','<a href="'.$breakfile.'">'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel'),'').'</a>');

# Assign template as include file to the mainframe template

$smarty->assign('sMainBlockIncludeFile','system_admin/quick_informer.tpl');
 /**
 * show Template
 */
 $smarty->display('common/mainframe.tpl');

?>
