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
define('LANG_FILE','products.php');
define("NO_2LEVEL_CHK","1");
require_once($root_path.'include/core/inc_front_chain_lang.php');

# Set order catalog flag
$bcat=true;

# Load search routine
require('includes/inc_products_search_mod_datenbank.php');

# Start Smarty templating here
 /**
 * LOAD Smarty
 */

 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('common',TRUE,FALSE);

# Title in the title bar
 $title_art = $title_art ?? '';
 $smarty->assign('sToolbarTitle',$title_art);

 # hide back button
 $smarty->assign('pbBack',FALSE);

 # href for the help button
 $smarty->assign('pbHelp',"javascript:gethelp()");

 # href for the close button
 $smarty->assign('breakfile','javascript:window.close()');

 # Window bar title
 $smarty->assign('sWindowTitle',$title_art);

 # Assign Body Onload javascript code
 $smarty->assign('sOnLoadJs','onLoad="if (window.focus) window.focus()"');

 # Load the search result in form
 require('includes/inc_products_search_result_mod.php');

 $goback = $goback ?? '';
 if($goback) $sTemp= "javascript:window.history.back()";
 	else $sTemp= "javascript:window.close()";

 $smarty->assign('sBreakButton','<a href="'.$sTemp.'">'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),'').'</a>');

 # Assign the form template to mainframe

 $smarty->assign('sMainBlockIncludeFile','products/form.tpl');

 /**
 * show Template
 */
 $smarty->display('common/mainframe.tpl');
?>
