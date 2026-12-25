<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
require_once($root_path.'include/core/inc_serial_json.php'); # Stage 6: JSON instead of serialize()
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2002,2003,2004,2005 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/
$lang_tables[]='departments.php';
define('LANG_FILE','doctors.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');
///$db->debug=true;
setcookie('username',"");
setcookie('ck_plan',"1");
if(!isset($dept) or $dept=="") $dept="plast";
$dept_nr=(int)($dept_nr ?? 0);
$retpath=(string)($retpath ?? '');
$pmonth = !empty($pmonth) ? max(1,min(12,(int)$pmonth)) : (int)date('n');
$pyear = !empty($pyear) ? (int)$pyear : (int)date('Y');
$thisfile=basename(__FILE__);

require_once($root_path.'include/care_api_classes/class_department.php');
$dept_obj=new Department;
$dept_obj->preloadDept($dept_nr);

require_once($root_path.'include/care_api_classes/class_personell.php');
$pers_obj=new Personell;
$dutyplan=$pers_obj->getDOCDutyplan($dept_nr,$pyear,$pmonth);


$firstday=date("w",mktime(0,0,0,$pmonth,1,$pyear));

$maxdays=date("t",mktime(0,0,0,$pmonth,1,$pyear));

switch($retpath)
{
	case "menu": $rettarget='doctors.php'.URL_APPEND; break;
	case "qview": $rettarget='doctors.php'.URL_APPEND; break;
	default: $rettarget='doctors.php'.URL_APPEND;
}

# Prepare page title
 $sTitle = "$LDDoctors::$LDDutyPlan::";
 $LDvar=$dept_obj->LDvar();
 if($LDvar!=='' && isset(${$LDvar}) && ${$LDvar}) $sTitle = $sTitle.${$LDvar};
   else $sTitle = $sTitle.care2x_h($dept_obj->FormalName());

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
 $smarty->assign('sToolbarTitle',$sTitle);

 # href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('docs_dutyplan.php','show','')");

 # href for close button
 $smarty->assign('breakfile',$rettarget);

 # Window bar title
 $smarty->assign('sWindowTitle',$sTitle);
 $smarty->assign('sTitleImage','<img '.createComIcon($root_path,'calendar.gif','0').'>');

 # Collect extra javascript

 ob_start();

?>

<script language="javascript">

  var urlholder;
  var infowinflag=0;

function popinfo(l)
{
	w=window.screen.width;
	h=window.screen.height;
	ww=400;
	wh=400;
	urlholder="doctors-dienstplan-popinfo.php<?php echo URL_REDIRECT_APPEND ?>&nr="+encodeURIComponent(l)+"&dept_nr=<?php echo (int)$dept_nr ?>&route=validroute";

	infowin=window.open(urlholder,"infowin","width=" + ww + ",height=" + wh +",menubar=no,resizable=yes,scrollbars=yes");
	window.infowin.moveTo((w/2)+20,(h/2)-(wh/2));

}
</script>

<?php

 $sTemp=ob_get_contents();
 ob_end_clean();
 $smarty->append('JavaScript',$sTemp);

 $smarty->assign('LDStandbyPerson',$LDDoc1);
 $smarty->assign('LDOnCall',$LDDoc2);

# Prepare the month links
# Previous month
$sBuffer = '<a href="'.care2x_h($thisfile.URL_APPEND.'&retpath='.rawurlencode($retpath).'&dept_nr='.$dept_nr.'&pmonth=');

if ($pmonth==1) $sBuffer = $sBuffer.'12'.'&pyear='.($pyear-1).'">';
	else $sBuffer = $sBuffer.($pmonth-1).'&pyear='.$pyear.'">';
if ($pmonth==1) $sBuffer = $sBuffer.care2x_h($monat[12] ?? '');
	else $sBuffer = $sBuffer.care2x_h($monat[$pmonth-1] ?? '');
 $smarty->assign('sPrevMonth',$sBuffer.'</a>');

 # This month
$smarty->assign('sThisMonth',care2x_h(ucfirst((string)($monat[$pmonth] ?? ''))).'&nbsp;&nbsp;'.$pyear);

# Next month
$sBuffer ='<a href="'.care2x_h($thisfile.URL_APPEND.'&retpath='.rawurlencode($retpath).'&dept_nr='.$dept_nr.'&pmonth=');
if ($pmonth==12) $sBuffer = $sBuffer.'1'.'&pyear='.($pyear+1).'">';
	else $sBuffer = $sBuffer.($pmonth+1).'&pyear='.$pyear.'">';
if ($pmonth==12) $sBuffer = $sBuffer.care2x_h($monat[1] ?? '');
	else $sBuffer = $sBuffer.care2x_h($monat[$pmonth+1] ?? '');

$smarty->assign('sNextMonth',$sBuffer.'</a>');

# Assign control links
$smarty->assign('sNewPlan',createCssButton(care2xLangLabel($root_path,$lang,'doctors','LDNewPlan','Create a new plan'),'doctors-main-pass.php'.URL_APPEND.'&target=dutyplan&dept_nr='.$dept_nr.'&pmonth='.$pmonth.'&pyear='.$pyear.'&retpath='.rawurlencode($retpath)));
$smarty->assign('sCancel','<a href="'.care2x_h($rettarget).'">'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),'').'</a>');

 # Buffer form

 ob_start();
for ($i=1,$n=0,$wd=$firstday;$i<=$maxdays;$i++,$n++,$wd++){
	//$wd=weekday($i,$pmonth,$pyear);
	switch ($wd){
		//case 6: $backcolor="bgcolor=#ffffcc";break;
		//case 0: $backcolor="bgcolor=#ffff00";break;
		//default: $backcolor="bgcolor=white";
		case 6: $backcolor='class="saturday"';break;
		case 0: $backcolor='class="sunday"';break;
		default: $backcolor='class="weekday"';;
	}

	$aelems = care2x_serial_decode(is_array($dutyplan) ? ($dutyplan['duty_1_txt'] ?? '') : '',array());
	$relems = care2x_serial_decode(is_array($dutyplan) ? ($dutyplan['duty_2_txt'] ?? '') : '',array());
	$a_pnr = care2x_serial_decode(is_array($dutyplan) ? ($dutyplan['duty_1_pnr'] ?? '') : '',array());
	$r_pnr = care2x_serial_decode(is_array($dutyplan) ? ($dutyplan['duty_2_pnr'] ?? '') : '',array());
	$aelems = is_array($aelems) ? $aelems : [];
	$relems = is_array($relems) ? $relems : [];
	$a_pnr = is_array($a_pnr) ? $a_pnr : [];
	$r_pnr = is_array($r_pnr) ? $r_pnr : [];

	echo '
	<tr >
	<td  height=5 '.$backcolor.'>'.$i.'
	</td>
	<td height=5 '.$backcolor.'>';
	//if (!$wd) echo '<font color=red>';
	echo care2x_h($LDShortDay[$wd] ?? '').'
	</td>
	<td height=5 '.$backcolor.'>';
	if (!empty($a_pnr['ha'.$n])) {
		echo '&nbsp;<a href="javascript:popinfo('.(int)$a_pnr['ha'.$n].')">'.care2x_h($aelems['a'.$n] ?? '').'</a>';
	} elseif (!empty($aelems['a'.$n])) {
		echo '&nbsp;'.care2x_h($aelems['a'.$n]);
	} else {
		echo '&nbsp;';
	}
	echo '</td>
	<td height=5 '.$backcolor.'>';
	if (!empty($r_pnr['hr'.$n])) {
		echo '&nbsp;<a href="javascript:popinfo('.(int)$r_pnr['hr'.$n].')">'.care2x_h($relems['r'.$n] ?? '').'</a>';
	} elseif (!empty($relems['r'.$n])) {
		echo '&nbsp;'.care2x_h($relems['r'.$n]);
	} else {
		echo '&nbsp;';
	}
	echo '</td>
	</tr>';
	if ($wd==6)  $wd=-1;
}

$sTemp = ob_get_contents();
 ob_end_clean();

# Assign the duty plan rows to sub frame template

$smarty->assign('sDutyRows',$sTemp);

 $smarty->assign('sMainBlockIncludeFile','common/duty_plan.tpl');

 /**
 * show Template
 */
 $smarty->display('common/mainframe.tpl');

?>