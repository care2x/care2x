<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
define('LANG_FILE','nursing.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');

# Start Smarty templating here
 /**
 * LOAD Smarty
 */
 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('nursing');

# Title in toolbar
 $smarty->assign('sToolbarTitle',"$LDPatDataFolder ".care2x_h($station));

 # hide return button
 $smarty->assign('pbBack',FALSE);

 # href for help button
 $nodoc = $nodoc ?? '';
 $smarty->assign('pbHelp',"javascript:gethelp('patient_folder.php',' ".care2x_h($nodoc)."','',".care2x_h(json_encode($station,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).",'Main folder')");

 # href for close button
 $smarty->assign('breakfile','javascript:document.retform.submit()');

 # Window bar title
 $smarty->assign('sWindowTitle',"$LDPatDataFolder ".care2x_h($station));

$sTemp= '<ul><p><br>
	<center><FONT class="warnprompt"><p><br>
	<img '.createMascot($root_path,'mascot1_r.gif','0','absmiddle').'> &nbsp;
	<b>'.$LDNoLabReport.'</b><p>
		<form method="post" action="'.$root_path.'modules/nursing/nursing-station-patientdaten.php" name="retform">
	<input type="hidden" name="sid" value="'.care2x_h($sid).'">
 	<input type="hidden" name="lang" value="'.care2x_h($lang).'">
<input type="hidden" name="pn" value="'.care2x_h($pn).'">
<input type="hidden" name="edit" value="'.care2x_h($edit).'">
 <input type="hidden" name="station" value="'.care2x_h($station).'">
 <input type="hidden" name="nodoc" value="">
 '.createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDOk','OK')).'
     </form>
	</center>
	<p>
</ul>';

# Assign page output to the mainframe template

$smarty->assign('sMainFrameBlockData',$sTemp);
 /**
 * show Template
 */
 $smarty->display('common/mainframe.tpl');

?>
