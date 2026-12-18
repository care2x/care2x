<?php
 require('../../roots.php');
 $root_path='../../'; // Adjust root path for modules/nursing
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);

 define('LANG_FILE','nursing.php');
 define('NO_2LEVEL_CHK',1);
 require_once($root_path.'include/core/inc_front_chain_lang.php');

// reset all 2nd level lock cookies
 require($root_path.'include/core/inc_2level_reset.php');

 $toggler=0;
 $breakfile=$root_path.'main/startframe.php'.URL_APPEND;
///$db->debug=true;
 require_once($root_path.'include/care_api_classes/class_ward.php');
 // Load the wards info
 $ward_obj=new Ward;
 $items='nr,ward_id,name, dept_nr';
 $ward_info=$ward_obj->getAllWardsItemsObject($items, ($_SESSION['department_nr'] ?? '') ?? []);

 $_SESSION['sess_file_return']=$top_dir.basename(__FILE__);
 /* Set this file as the referer */
 $_SESSION['sess_path_referer']=$top_dir.basename(__FILE__);
 $_SESSION['sess_user_origin']='dept';
 $_SESSION['sess_parent_mod']='';

 /**
 * LOAD Smarty
 */

 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme
 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('nursing');

 # Create a helper smarty object without reinitializing the GUI
 $smarty2 = new smarty_care('common', FALSE);
 require_once($root_path.'include/core/inc_default_smarty_values.php');
 /**
 * available wards, create the data
 */

 if(is_object($ward_info))
 {
   $sWardInfo='';
  while($stations=$ward_info->FetchRow()) {
   $sWardInfo = $sWardInfo.'<tr><td><a href="'.care2x_h(strtr('nursing-station-pass.php'.URL_APPEND.'&rt=pflege&edit=1&station='.$stations['ward_id'].'&location_id='.$stations['ward_id'].'&ward_nr='.$stations['nr'].'&dept_nr='.$stations['dept_nr'],' ',' ')).'"><div class="wardname"><li>'.care2x_h(strtoupper($stations['ward_id'])).'&nbsp;</div></a> ';
   $sWardInfo = $sWardInfo."\n";
   $sWardInfo = $sWardInfo.'</td><td>'.care2x_h($stations['name']).'</td></tr>';
  }
  $sWardInfo = $sWardInfo.'<tr><td colspan="3" <img '.createComIcon($root_path,'redpfeil.gif','0','absmiddle').'> <a href="nursing-station-manage-pass.php'.URL_APPEND.'">'.$LDClk2CreateAnotherWard.'</a></td></tr>';
 } else {
  $sWardInfo = $LDNoWardsYet.'<br><img '.createComIcon($root_path,'redpfeil.gif','0','absmiddle').'> <a href="nursing-station-manage-pass.php'.URL_APPEND.'">'.$LDClk2CreateWard.'</a>';
 }


 # Toolbar title
 $smarty->assign('sToolbarTitle',$LDNursing );
 $smarty->assign('sWindowTitle',$LDNursing );
 $smarty->assign('sTitleImage','<img '.createComIcon($root_path,'nurse.gif','0').'>');

 # href for help button
 $smarty->assign('pbHelp','javascript:gethelp(\'nursing.php\',\''.$LDNursing.'\')');

 # Prepare the icons
 $aSubMenuIcon = array(createComIcon($root_path,'team_wksp.gif','0') ,
										createComIcon($root_path,'eye_s.gif','0') ,
										createComIcon($root_path,'findnew.gif','0'),
										createComIcon($root_path,'storage.gif','0'),
										createComIcon($root_path,'forums.gif','0'),
										createComIcon($root_path,'bubble.gif','0')
										);

# Prepare the submenu links indexed with their template tags

$aSubMenuItem = array('LDNursingStations' => $LDNursingStations." <img ".createComIcon($root_path,'dwn-arrow-grn.gif','0','absmiddle').">",
										'LDQuickView'  => "<a href=\"".$root_path."modules/nursing/nursing-fastview.php".URL_APPEND."\">$LDQuickView</a>",
										'LDSearchPatient'  => "<a href=\"".$root_path."modules/nursing/nursing-patient-such-start.php".URL_APPEND."\">$LDSearchPatient</a>",
										'LDArchive'  => "<a href=\"".$root_path."modules/nursing/nursing-station-archiv.php".URL_APPEND."\">$LDArchive</a>",
										'LDNursesList'  => "<a href=\"".$root_path."modules/nursing_or/nursing-or-main-pass.php".URL_APPEND."&target=setpersonal&retpath=menu\">$LDNursesList</a>",
										'LDNews'  => "<a href=\"".$root_path."modules/news/newscolumns.php".URL_APPEND."&dept_nr=36\">$LDNews</a>"
										);


$aSubMenuText = array('',
										$LDQuickViewTxt,
										$LDSearchPatientTxt,
										$LDArchiveTxt,
										$LDNursesListTxt,
										$LDNewsTxt
										);


# Create the submenu rows

$iRunner = 0;

foreach($aSubMenuItem as $x => $v){
	$sTemp='';
	ob_start();
		$smarty2->assign('sIconImg','<img '.$aSubMenuIcon[$iRunner].'>');
		$smarty2->assign('sSubMenuItem',$v);
		$smarty2->assign('sSubMenuText',care2x_h($aSubMenuText[$iRunner]));
		$smarty2->display('common/submenu_row.tpl');
 		$sTemp = ob_get_contents();
 	ob_end_clean();
	$iRunner++;
	$smarty->assign($x,$sTemp);
}

 /**
 * Ward Info table
 */
 $smarty->assign('tblWardInfo',$sWardInfo);

# Assign the submenu to the mainframe center block

 $smarty->assign('sMainBlockIncludeFile','nursing/nursing.tpl');

 /**
 * show Template
 */

 $smarty->display('common/mainframe.tpl');

?>
