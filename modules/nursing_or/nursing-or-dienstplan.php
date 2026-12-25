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
$lang_tables[]='or.php';
$lang_tables[]='departments.php';
define('LANG_FILE','doctors.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');

setcookie('username',"");
setcookie('ck_plan',"1");
if($dept=="") $dept="plast";
if($pmonth=="") $pmonth=date('n');
if($pyear=="") $pyear=date('Y');
$thisfile=basename(__FILE__);

require_once($root_path.'include/care_api_classes/class_department.php');
$dept_obj=new Department;
$dept_obj->preloadDept($dept_nr);

require_once($root_path.'include/care_api_classes/class_personell.php');
$pers_obj=new Personell;
$dutyplan=$pers_obj->getNOCDutyplan($dept_nr,$pyear,$pmonth);


$firstday=date("w",mktime(0,0,0,$pmonth,1,$pyear));

$maxdays=date("t",mktime(0,0,0,$pmonth,1,$pyear));


switch($retpath)
{
	case "menu": $rettarget=$root_path.'main/op-doku.php'.URL_APPEND; break;
	case "qview": $rettarget='nursing-or-shift-fastview.php'.URL_APPEND.'&hilitedept='.$dept_nr; break;
	default: $rettarget=$root_path.'main/op-doku.php'.URL_APPEND;
}

# Prepare page title
 $sTitle = "$LDORNOC::$LDDutyPlan::";
 $LDvar=$dept_obj->LDvar();
 if(isset(${$LDvar}) && ${$LDvar}) $sTitle = $sTitle.${$LDvar};
   else $sTitle = $sTitle.$dept_obj->FormalName();

# Start Smarty templating here
 /**
 * LOAD Smarty
 */

 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('common');

# Title in toolbar
 $smarty->assign('sToolbarTitle',$sTitle);

 # href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('op_duty.php','show',".care2x_h(json_encode($rows,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).")");

 # href for close button
 $smarty->assign('breakfile',$rettarget);

 # Window bar title
 $smarty->assign('sWindowTitle',$sTitle);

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
	urlholder="nursing-or-dienstplan-popinfo.php<?php echo URL_REDIRECT_APPEND ?>&nr="+l+"&dept_nr=<?php echo care2x_h($dept_nr) ?>&route=validroute&user=<?php echo care2x_h($aufnahme_user).'"' ?>;

	infowin<?php echo care2x_h($sid) ?>=window.open(urlholder,"infowin<?php echo care2x_h($sid) ?>","width=" + ww + ",height=" + wh +",menubar=no,resizable=yes,scrollbars=yes");
	window.infowin<?php echo care2x_h($sid) ?>.moveTo((w/2)+20,(h/2)-(wh/2));

}
</script>

<?php

 $sTemp=ob_get_contents();
 ob_end_clean();
 $smarty->append('JavaScript',$sTemp);

 $smarty->assign('LDStandbyPerson',$LDStandbyPerson);
 $smarty->assign('LDOnCall',$LDOnCall);

# Prepare the month links
# Previous month
$sBuffer = '<a href="'.$thisfile.URL_APPEND.'&retpath='.care2x_h(rawurlencode((string)($retpath))).'&dept_nr='.care2x_h(rawurlencode((string)($dept_nr))).'&pmonth=';

if ($pmonth==1) $sBuffer = $sBuffer.'12'.'&pyear='.($pyear-1).'">';
	else $sBuffer = $sBuffer.($pmonth-1).'&pyear='.$pyear.'">';
if ($pmonth==1) $sBuffer = $sBuffer.$monat[12];
	else $sBuffer = $sBuffer.$monat[$pmonth-1];
 $smarty->assign('sPrevMonth',$sBuffer.'</a>');

 # This month
$smarty->assign('sThisMonth',care2x_h(ucfirst($monat[$pmonth])).'&nbsp;&nbsp;'.care2x_h($pyear));

# Next month
$sBuffer ='<a href="'.$thisfile.URL_APPEND.'&retpath='.care2x_h(rawurlencode((string)($retpath))).'&dept_nr='.care2x_h(rawurlencode((string)($dept_nr))).'&pmonth=';
if ($pmonth==12) $sBuffer = $sBuffer.'1'.'&pyear='.($pyear+1).'">';
	else $sBuffer = $sBuffer.($pmonth+1).'&pyear='.$pyear.'">';
if ($pmonth==12) $sBuffer = $sBuffer.$monat[1];
	else $sBuffer = $sBuffer.$monat[$pmonth+1];

$smarty->assign('sNextMonth',$sBuffer.'</a>');

# Assign control links
$smarty->assign('sNewPlan',createCssButton(care2xLangLabel($root_path,$lang,'doctors','LDNewPlan','Create a new plan'),'nursing-or-main-pass.php'.URL_APPEND.'&target=dutyplan&dept_nr='.$dept_nr.'&pmonth='.$pmonth.'&pyear='.$pyear.'&retpath='.$retpath));
$smarty->assign('sCancel','<a href="'.$rettarget.'">'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),'').'</a>');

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
		default: $backcolor='class="weekday"';
	}

	$aelems=is_array($dutyplan) ? care2x_serial_decode($dutyplan['duty_1_txt'] ?? '',array()) : array();
	$relems=is_array($dutyplan) ? care2x_serial_decode($dutyplan['duty_2_txt'] ?? '',array()) : array();
	$a_pnr=is_array($dutyplan) ? care2x_serial_decode($dutyplan['duty_1_pnr'] ?? '',array()) : array();
	$r_pnr=is_array($dutyplan) ? care2x_serial_decode($dutyplan['duty_2_pnr'] ?? '',array()) : array();
	if(!is_array($aelems)) $aelems=array();
	if(!is_array($relems)) $relems=array();
	if(!is_array($a_pnr)) $a_pnr=array();
	if(!is_array($r_pnr)) $r_pnr=array();

	echo '
	<tr >
	<td  height=5 '.care2x_h($backcolor).'>'.$i.'
	</td>
	<td height=5 '.care2x_h($backcolor).'>';
	//if (!$wd) echo '<font color=red>';
	echo ($LDShortDay[$wd] ?? '').'
	</td>
	<td height=5 '.care2x_h($backcolor).'>';
	echo '&nbsp;<a href="javascript:popinfo(\''.(care2x_h($a_pnr['ha'.$n] ?? '')).'\')">'.(care2x_h($aelems['a'.$n] ?? '')).'</a>
	</td>
	<td height=5 '.care2x_h($backcolor).'>';
	echo '&nbsp;<a href="javascript:popinfo(\''.(care2x_h($r_pnr['hr'.$n] ?? '')).'\')">'.(care2x_h($relems['r'.$n] ?? '')).'</a>
	</td>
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
