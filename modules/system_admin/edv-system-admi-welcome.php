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

define('LANG_FILE','edp.php');
$local_user='ck_edv_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');
if(isset($ck_edv_admin_user)) setcookie('ck_edvzugang_user',$ck_edv_admin_user);
$breakfile='edv.php'.URL_APPEND;
$_SESSION['sess_file_return']=basename(__FILE__);

# Start Smarty templating here
 /**
 * LOAD Smarty
 */
 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('common');
 require_once($root_path.'include/core/inc_default_smarty_values.php');

# Title in toolbar
 $smarty->assign('sToolbarTitle',"$LDEDP $LDSystemAdmin");
 $smarty->assign('sTitleImage','<img '.createComIcon($root_path,'padlock.gif','0').'>');

 # href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('system_admin.php')");

 # href for close button
 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('sWindowTitle',"$LDEDP $LDSystemAdmin");

 # Buffer page output
 ob_start();

?>

<br><ul>
<FONT    SIZE=2  FACE="verdana,Arial">
<?php echo $LDWelcome ?> <FONT    SIZE=3 color=#800000 FACE="Arial"><b><?php echo care2x_h($_SESSION['sess_user_name'] ?? $_SESSION['sess_login_userid'] ?? '');?></b></font>. <p>
<?php echo $LDForeWord ?></font><p>

<p>
<a href="<?php echo $breakfile ?>" target="_parent"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel'),''); ?></a>
</ul>

<?php

$sTemp = ob_get_contents();
 ob_end_clean();

# Assign the data  to the main frame template

 $smarty->assign('sMainFrameBlockData',$sTemp);
 $smarty->assign('sMainBlockIncludeFile',"");
 /**
 * show Template
 */
 $smarty->display('common/mainframe.tpl');

?>
