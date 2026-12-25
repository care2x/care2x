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

# If cache must be deactivated, set $force_no_cache to true
$force_no_cache=1;

$lang_tables[]='departments.php';
$lang_tables[]='prompt.php';
define('LANG_FILE','doctors.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');

require_once($root_path.'include/care_api_classes/class_core.php');
$core=new Core;

//$db->debug=1;

$retpath=(string)($retpath ?? '');
switch($retpath)
{
	case "docs": $breakfile='doctors.php'.URL_APPEND; break;
	case "op": $breakfile=$root_path.'main/op-doku.php'.URL_APPEND; break;
	default: $breakfile='doctors.php'.URL_APPEND;
}

$thisfile=basename(__FILE__);

$pday=date('j');
$pmonth=date('n');
$pyear=date('Y');
$abtarr=array();
$abtname=array();
$datum=date("d.m.Y");

if(!isset($hilitedept))
{
	if(isset($dept_nr)) {
		$hilitedept=$dept_nr;
	} else {
		$hilitedept = '';
	}
}

#
# Prepare the date. We need to consider the early morning hours or until the DOC_CHANGE_TIME value has passed
#

$plan_yesterday=date('Y-m-d',mktime(0,0,0,date('m'),date('d')-1,date('Y')));

if(date('H.i')<DOC_CHANGE_TIME){
	$plan_date=$plan_yesterday;
	$plan_day=date('d',mktime(0,0,0,date('m'),date('d')-1,date('Y')));
}else{
	$plan_date=date('Y-m-d');
	$plan_day=date('d');

	#
	# If plan date is today, attempt to delete the cached plan of yesterday
	#
	$core->deleteDBCache('DOCS_'.$plan_yesterday);
}
//echo "$plan_date $plan_day";
# Stage 5 audit fix: fetch/link/index the plan for $plan_date's own
# month/year/day, not today's (wrong person before DOC_CHANGE_TIME,
# wrong month on the 1st).
$plan_year=(int)date('Y',strtotime($plan_date));
$plan_month=(int)date('n',strtotime($plan_date));
$plan_day=(int)$plan_day;
$dept_DOC=array();
$quicklist=array();
$is_cached=false;

	# Get the cached plan

	$cached_plan='';
	if(!$is_cached=$core->getDBCache('DOCS_'.$plan_date,$cached_plan)) $force_no_cache=true;


if($force_no_cache || (!$force_no_cache && !$is_cached)){
	if(!isset($hilitedept)){
		if($dept_nr) {
			$hilitedept=$dept_nr;
		} else {
			$hilitedept = '';
		}
	}
	# Load the department list with oncall doctors
	include_once($root_path.'include/care_api_classes/class_department.php');
	$dept_obj=new Department;
	$dept_DOC=$dept_obj->getAllActiveWithDOC();
	if(!is_array($dept_DOC)) $dept_DOC=array();
	include_once($root_path.'include/care_api_classes/class_personell.php');
	$pers_obj=new Personell;
	$quicklist=$dept_DOC ? $pers_obj->getDOCQuicklist($dept_DOC,$plan_year,$plan_month) : array();
	if(!is_array($quicklist)) $quicklist=array();
}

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
 $smarty->assign('sToolbarTitle',$LDDocsOnDuty);

 # href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('docs_duty_quickview.php')");

 # href for close button
 $smarty->assign('breakfile',$breakfile);

 # Body onLoad javascript
 $smarty->assign('sOnLoadJs','onUnload="killchild()"');

 # Window bar title
 $smarty->assign('sWindowTitle',$LDDocsOnDuty);
 $smarty->assign('sTitleImage','<img '.createComIcon($root_path,'employee.gif','0').'>');

 # Collect extra javascript

 ob_start();

?>

<script language="javascript">
<!--
  var urlholder;
function popinfo(l,d)
{
	urlholder="doctors-dienstplan-popinfo.php<?php echo URL_REDIRECT_APPEND ?>&nr="+encodeURIComponent(l)+"&dept_nr="+encodeURIComponent(d);

	infowin=window.open(urlholder,"dienstinfo","width=400,height=300,menubar=no,resizable=yes,scrollbars=yes");

}

-->
</script>

<?php

 $sTemp=ob_get_contents();
 ob_end_clean();
 $smarty->append('JavaScript',$sTemp);

 # Buffer page output

 ob_start();

?>

	<table  cellpadding="2" cellspacing=0 border="0" >
	<tr class="wardlisttitlerow" align=center>
<?php

if(!isset($LDTabElements)||!is_array($LDTabElements)) $LDTabElements=array();
for($j=0;$j<sizeof($LDTabElements);$j++)
	echo '<td>&nbsp; '.care2x_h($LDTabElements[$j]).' &nbsp;&nbsp;</td>';
echo '
	</tr>';

if(!$force_no_cache&&$is_cached){

/*	echo '<tr>
	<td colspan=6><font face="verdana,arial" size=2> <img '.createComIcon($root_path,'warn.gif','0').'> <font color=red>'.$LDCachedInfo.'</font> <a href="'.$thisfile.URL_APPEND.'&force_no_cache=1&retpath='.$retpath.'">'.$LDClkNoCache.'</a>
	</td>
	</tr>';
*/
	$cached_plan=str_replace('URLAPPEND',URL_APPEND,$cached_plan);
	$cached_plan=str_replace('IMGALT',$LDShowActualPlan,$cached_plan);
	$cached_plan=str_replace('SHOWBUTTON',$LDShow,$cached_plan);
	echo str_replace('URLREDIRECTAPPEND',URL_REDIRECT_APPEND,$cached_plan);

}else{


	$toggler=0;

	# Start generating the DOC list

	$temp_out='';

	foreach($dept_DOC as $x => $v){
	$a=array(); $r=array(); $ha=array(); $hr=array(); $DOC_1=array(); $DOC_2=array();
	if(in_array($v['nr'] ?? '',$quicklist)){
		if($dutyplan=$pers_obj->getDOCDutyplan((int)($v['nr'] ?? 0),$plan_year,$plan_month)){

			$a=care2x_serial_decode(is_array($dutyplan) ? (string)($dutyplan['duty_1_txt'] ?? '') : '',array());
				if(!is_array($a)) $a=array();
			$r=care2x_serial_decode(is_array($dutyplan) ? (string)($dutyplan['duty_2_txt'] ?? '') : '',array());
				if(!is_array($r)) $r=array();
			$ha=care2x_serial_decode(is_array($dutyplan) ? (string)($dutyplan['duty_1_pnr'] ?? '') : '',array());
				if(!is_array($ha)) $ha=array();
			$hr=care2x_serial_decode(is_array($dutyplan) ? (string)($dutyplan['duty_2_pnr'] ?? '') : '',array());
				if(!is_array($hr)) $hr=array();
			if(isset($ha['ha'.($plan_day-1)])) {
				$DOC_1=$pers_obj->getPersonellInfo($ha['ha'.($plan_day-1)]);
				if(!is_array($DOC_1)) $DOC_1=array();
			} else {
				$DOC_1 = array();
			}
			if(isset($hr['hr'.($plan_day-1)])) {
				$DOC_2=$pers_obj->getPersonellInfo($hr['hr'.($plan_day-1)]);
				if(!is_array($DOC_2)) $DOC_2=array();
			} else {
				$DOC_2=array();
			}
		}

		if(!isset($a)||!is_array($a)) $a=array();
		if(!isset($r)||!is_array($r)) $r=array();
		if(!isset($ha)||!is_array($ha)) $ha=array();
		if(!isset($hr)||!is_array($hr)) $hr=array();
		if(!isset($DOC_1)||!is_array($DOC_1)) $DOC_1=array();
		if(!isset($DOC_2)||!is_array($DOC_2)) $DOC_2=array();
	}else{
		if(isset($a)) unset($a);
		if(isset($r)) unset($r);
		if(isset($ha)) unset($ha);
		if(isset($hr)) unset($hr);
		if(isset($DOC_1)) unset($DOC_1);
		if(isset($DOC_2)) unset($DOC_2);
		$a = array();
		$r = array();
	}


	$bold='';
	$boldx='';
	if($hilitedept==($v['nr'] ?? '')){
		$temp_out.='<tr class="hilite">'; $bold="<font color=\"red\" size=2><b>";$boldx="</b></font>";
	}
	elseif ($toggler==0) {
		$temp_out.='<tr class="wardlistrow1">'; $toggler=1;
	}else{
		$temp_out.='<tr class="wardlistrow2">'; $toggler=0;
	}

	$temp_out.='<td ><font size="1" >&nbsp;'.$bold;
	$buff= $v['LD_var'] ?? '';
	if($buff!=='' && isset(${$buff})&&!empty(${$buff})) $temp_out.=${$buff};
	 	else $temp_out.=care2x_h($v['name_formal'] ?? '');
	$temp_out.=$boldx.'&nbsp;</td><td >&nbsp;
	<img '.createComIcon($root_path,'mans-gr.gif','0','',TRUE).'>&nbsp;';

	//if ($aelems[l]!="") echo $aelems[l].', ';
	//echo $aelems[f].'</b></a></td>';
	if(in_array($v['nr'] ?? '',$quicklist) && isset($DOC_1['name_last']) && !empty($ha['ha'.($plan_day-1)])){$temp_out.='<a href="javascript:popinfo('.(int)$ha['ha'.($plan_day-1)].','.(int)($v['nr'] ?? 0).')" title="'.care2x_h($LDContactInfo ?? '').'"><b>'.care2x_h($DOC_1['name_last']).', '.care2x_h($DOC_1['name_first'] ?? '').'</b></a>'; }
	$temp_out.='</td>
	<td>';
	if (isset($a['a'.($plan_day-1)]))
	{
		$temp_out.=' <font color=red> '.care2x_h($DOC_1['funk1'] ?? '').'</font>';
		if(!empty($DOC_1['inphone1'])) $temp_out.=' / '.care2x_h($DOC_1['inphone1']);
	}
	$temp_out.='&nbsp;</td><td >
	<img '.createComIcon($root_path,'mans-red.gif','0','',TRUE).'>&nbsp;';

	if(in_array($v['nr'] ?? '',$quicklist) && isset($DOC_2['name_last']) && !empty($hr['hr'.($plan_day-1)])){$temp_out.='<a href="javascript:popinfo('.(int)$hr['hr'.($plan_day-1)].','.(int)($v['nr'] ?? 0).')" title="'.care2x_h($LDContactInfo ?? '').'"><b>'.care2x_h($DOC_2['name_last']).', '.care2x_h($DOC_2['name_first'] ?? '').'</b></a>';}
	$temp_out.='</td>
	<td>';
	if (isset($r['r'.($plan_day-1)]))
	{
		$temp_out.=' <font color=red> '.care2x_h($DOC_2['funk1'] ?? '').'</font>';
		if(!empty($DOC_2['inphone1'])) $temp_out.=' / '.care2x_h($DOC_2['inphone1']);
	}

	$temp_out.='&nbsp;
	</td><td >&nbsp; <a href="doctors-dienstplan.phpURLAPPEND&dept_nr='.(int)($v['nr'] ?? 0).'&retpath=qview">
	<button onClick="javascript:window.location.href=\'doctors-dienstplan.phpURLREDIRECTAPPEND&dept_nr='.(int)($v['nr'] ?? 0).'&retpath=qview\'"><img '.createComIcon($root_path,'new_address.gif','0','absmiddle',FALSE).' alt="IMGALT" ><font size=1> SHOWBUTTON </font></button></a> </td></tr>';

}
# Save in cache
if(isset($dept_obj) && (!$force_no_cache || ($force_no_cache && !$is_cached))) $dept_obj->saveDBCache('DOCS_'.$plan_date,$temp_out);
# Display list
$temp_out=str_replace('URLAPPEND',URL_APPEND,$temp_out);
$temp_out=str_replace('IMGALT',$LDShowActualPlan,$temp_out);
$temp_out=str_replace('SHOWBUTTON',$LDShow,$temp_out);
echo str_replace('URLREDIRECTAPPEND',URL_REDIRECT_APPEND,$temp_out);
}
?>
</table>
<p>
<a href="<?php echo care2x_h($breakfile) ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?>
</a>

<?php

$sTemp = ob_get_contents();
 ob_end_clean();

# Assign the buffer output  to main frame template

$smarty->assign('sMainFrameBlockData',$sTemp);

 /**
 * show Template
 */
 $smarty->display('common/mainframe.tpl');

?>
