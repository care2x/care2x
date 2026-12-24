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
 define('USE_PIE_CHART',1); // define to 1 if pie chart is preferred as display, define to 0 if tiny person icons
 define('PIE_CHART_USED_COLOR','red'); // define the color of the used bed portion of the graph

 $lang_tables=array('date_time.php');
 define('LANG_FILE','nursing.php');
 define('NO_2LEVEL_CHK',1);
 require_once($root_path.'include/core/inc_front_chain_lang.php');

 $breakfile='nursing.php'.URL_APPEND;
 $thisfile=basename(__FILE__);

 $today = date('Y-m-d');

 // Let us make some interface for calendar class
 if(isset($from) and $from=='arch'){
	 if($pday=='') $pday=date('d');
	 if($pmonth=='') $pmonth=date('m');
	 if($pyear=='') $pyear=date('Y');
	 $currDay=$pday;
	 $currMonth=$pmonth;
	 $currYear=$pyear;
 } else {
	 if(!isset($currDay) or $currDay=='') $currDay=date('d');
	 if(!isset($currMonth) or $currMonth=='') $currMonth=date('m');
	 if(!isset($currYear) or $currYear=='') $currYear=date('Y');
	 $pday=$currDay;
	 $pmonth=$currMonth;
	 $pyear=$currYear;
 }

 $s_date=$pyear.'-'.$pmonth.'-'.$pday;

 if($s_date==date('Y-m-d')) $is_today=true;
	else $is_today=false;
///$db->debug=1;
$dbtable='care_ward';

  /* Load date formatter */
  include_once($root_path.'include/core/inc_date_format_functions.php');

	# Get the wards� info
    $sql="SELECT nr,ward_id,name,room_nr_start,room_nr_end
				FROM $dbtable
				WHERE is_temp_closed IN ('',0)
							AND status NOT IN ('hide','delete','void','inactive')
							AND date_create<=? ";
    $sql_params=array($s_date);
    //gjergji - show only info on my departement
    # Stage 5: normalize scalar/array session dept list and bind
    # it; only add the condition when non-empty (a scalar value
    # previously produced a broken "AND ( )").
	$dept_list=array();
	foreach((array)($_SESSION['department_nr'] ?? array()) as $val){
		if((int)$val>0) $dept_list[]=(int)$val;
	}
	if(!empty($dept_list)){
		$sql.=" AND dept_nr IN (".implode(',',array_fill(0,count($dept_list),'?')).")";
		$sql_params=array_merge($sql_params,$dept_list);
	}
		$sql .=	" ORDER BY nr";
	if($wards=$db->Execute($sql,$sql_params)){
		$rows=$wards->RecordCount();
	}else{echo "<br>$LDDbNoRead";}


	# Get the rooms� info
  $sql="SELECT SUM(r.nr_of_beds) AS maxbed
			FROM $dbtable AS w LEFT JOIN care_room AS r   ON r.ward_nr=w.nr
			WHERE w.is_temp_closed IN ('',0)
				AND w.status NOT IN ('hide','delete','void','inactive')
				AND w.date_create<=?
			GROUP BY w.nr
			ORDER BY w.nr";
	if($rooms=$db->Execute($sql,array($s_date))){
		$roomcount=$rooms->RecordCount();
	}else{echo "<br>$LDDbNoRead";}

	# Get the today�s occupancy
  $sql="SELECT  COUNT(l.location_nr) AS maxoccbed, w.nr AS ward_nr
          FROM $dbtable AS w
     LEFT JOIN care_encounter_location AS l ON l.group_nr=w.nr AND l.type_nr=5 ";
  $sql_params=array();
  if($is_today){
   $sql.=" AND ?>=l.date_from AND (l.date_to IS NULL OR l.date_to = ?)";
   $sql_params=array($s_date,$dbf_nodate);
  }else{
   $sql.=" AND ?>= l.date_from AND ? <='".date('Y-m-d')."' AND (?<=l.date_to OR l.date_to = ? OR l.date_to IS NULL)";
   $sql_params=array($s_date,$s_date,$s_date,$dbf_nodate);
  }
  $sql.=" WHERE  w.is_temp_closed IN('',0) AND w.status NOT IN ('hide','delete','void','inactive')   AND w.date_create<=? ";
  $sql_params[]=$s_date;
  $sql.="	GROUP BY w.nr ORDER BY w.nr";
	if($occbed=$db->Execute($sql,$sql_params)){
	 	//echo $sql;
		$bedcount=$occbed->RecordCount();
	}else{echo "<br>$LDDbNoRead";}

   /**
 * LOAD Smarty
 */

 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme
 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('nursing');
 require_once($root_path.'include/core/inc_default_smarty_values.php');

  $sTemp = $sid.'&lang='.$lang.'&pday='.$pday.'&pmonth='.$pmonth.'&pyear='.$pyear;
 $smarty->assign('SID_Parameter',$sTemp);
 if (isset($aufnahme_user)) {
	$smarty->assign('aufnahme_user',$aufnahme_user);
} else {
	$smarty->assign('aufnahme_user','');
}

 $smarty->assign('sToolbarTitle',$LDNursing );
 $smarty->assign('Subtitle',$LDQuickView ); // Nursing-Subtitle (header_toblock.tpl)
 $smarty->assign('sTitleImage','<img '.createComIcon($root_path,'nurse.gif','0').'>');
 $smarty->assign('sWindowTitle',$LDNursing.' - '.$LDQuickView);

 # Added for the common header top block
 $smarty->assign('pbHelp','javascript:gethelp(\'nursing_how2search.php\',\'\','.$rows.',\'quick\',\'\')');

 /*generate the calendar */
 include($root_path.'classes/calendar_jl/class.calendar.php');
 /** CREATE CALENDAR OBJECT **/
 $Calendar = new Calendar;
 $Calendar->deactivateFutureDay();


 /** WRITE CALENDAR **/
 ob_start();
 $Calendar -> mkCalendar ($currYear, $currMonth, $currDay);
 $sTemp = ob_get_contents();
 ob_end_clean();
 $smarty->assign('tblCalendar',$sTemp);

 $smarty->assign('gifVarrow',createComIcon($root_path,'varrow.gif','0') );

 // ECHO "DATE".date(Ymd);
 $smarty->assign('LDOld',$LDOld);
 $smarty->assign('LDTodays',$LDTodays);
 $smarty->assign('LDOccupancy',$LDOccupancy);
 $smarty->assign('formatDate2Local',@formatDate2Local($pyear.'-'.$pmonth.'-'.$pday,$date_format));

 /**
 * wards count
 */
 $img_mangr=createComIcon($root_path,'man-gr.gif','0'); // needed in column title
 if($rows) {

  /* Load the common icons */
  $img_mans_gr=createComIcon($root_path,'mans-gr.gif','0','absmiddle');
  $img_mans_red=createComIcon($root_path,'mans-red.gif','0','absmiddle');


  $randombett=0;
  $randommaxbett=0;
  $frei=0;


  $sWardrows = "";

  while ($result=$wards->FetchRow())
  {

   $maxbed=$result['room_nr_end']-$result['room_nr_start'];

   $roomrow=$rooms->FetchRow();
   $bedrow=$occbed->FetchRow();
   $freebeds=$roomrow['maxbed']-$bedrow['maxoccbed'];
   // Patch 2004-05-15
   if($roomrow['maxbed']){
		$frei=floor(($freebeds/$roomrow['maxbed'])*10);
	}else{
		$frei=0;
	}
   if (isset($toggler) and $toggler==0) {
    $bgc='ffffcc';
	$toggler=1;
	$sStatListClass='wardlistrow1';
   } else {
    $bgc='dfdfdf';
	$toggler=0;
	$sStatListClass='wardlistrow2';
   }

   /**
   * collect the hole ward block into $sWardrows
   */

   ob_start();
   echo '
     <tr class="'.$sStatListClass.'">';
   echo '
        <td align=center><a href="javascript:statbel(\'1\',\''.$result['nr'].'\',\''.$result['ward_id'].'\')"  title="'.$LDClk2Show.'">';
   echo strtoupper($result['name']).'
        </a>';
   echo '</td>
        <td align=center>
        '.$freebeds.'&nbsp;&nbsp;&nbsp;</td>
        <td align=center><font  color="'.PIE_CHART_USED_COLOR.'">
        ';
   if($bedrow['maxoccbed']) echo $bedrow['maxoccbed'];
   echo '&nbsp;&nbsp;&nbsp;</td>
        ';
   echo '
        <td align="center">';
	if($is_today){
		echo '<a href="javascript:statbel(\'1\',\''.$result['nr'].'\',\''.$result['ward_id'].'\')" title="'.str_replace("~station~",$result['name'],$LDEditStation).'" >';
	}
   if(defined('USE_PIE_CHART')&&USE_PIE_CHART){
    echo '<img src="occupancy_pie_chart.php?qouta='.($roomrow['maxbed']-$bedrow['maxoccbed']).'&used='.$bedrow['maxoccbed'].'&bgc='.$bgc.'&uc='.PIE_CHART_USED_COLOR.'" border="0">';
   }else{
    for ($n=0;$n<(10-$frei);$n++) echo '<img '.$img_mans_red.'>';
    for ($n=0;$n<$frei;$n++) echo '<img '.$img_mans_gr.'>';
   }
 	if($is_today){
		echo '</a>';
	}
	echo '
			</td><td align=center>'.$roomrow['maxbed'].'
			</td>';
	echo "\r\n";
	echo '
			</td><td align=center>';

	if($is_today){
		echo '
			<a href="javascript:statbel(\'1\',\''.$result['nr'].'\',\''.$result['ward_id'].'\')" title="'.str_replace("~station~",$result['name'],$LDEditStation).'" >
			'.createCssButton(str_replace("~station~",$result['name'],$LDEditStation),'',array('title'=>str_replace("~station~",$result['name'],$LDEditStation))).'</a>';
	}
 	if($is_today){
		echo '</a>';
	}
	echo '
			</td></tr>
	 <tr><td class="thinrow_vspacer" colspan="7"><img src="../../gui/img/common/default/pixel.gif" border=0 width=1 height=1></td></tr>
	 ';


   $sWardrows = $sWardrows . ob_get_contents();
   ob_end_clean();


  } // end While
 } // if ($rows)

 /**
 * ========= start with GUI - Block =======================
 */

 $smarty->assign('LDNrUnocc',$LDNrUnocc);
 $smarty->assign('gifImg_mangr',$img_mangr);
 $smarty->assign('LDStation',$LDStation);
 $smarty->assign('LDFreeBed',$LDFreeBed);
 $smarty->assign('PIE_CHART_USED_COLOR',PIE_CHART_USED_COLOR);
 $smarty->assign('LDOccupied',$LDOccupied);
 $smarty->assign('LDOccupancy',$LDOccupancy);
 $smarty->assign('LDBedNr',$LDBedNr);
 $smarty->assign('LDOptions',$LDOptions);

 $sWardrows = $sWardrows ?? '';
 $smarty->assign('WardRows',$sWardrows);

// $smarty->assign('maxbed',$roomrow['maxbed']);
// $smarty->assign('LINKstatbel','javascript:statbel(\'1\',\''.$result['nr'].'\',\''.$result['ward_id'].'\')' );
// $smarty->assign('altImg_statbel',str_replace("~station~",$result['name'],$LDEditStation));

 /**
 * IF ($is_today)
 */
 $smarty->assign('is_today',$is_today);
 $smarty->assign('gifBul_arrowgrnlrg',createComIcon($root_path,'bul_arrowgrnlrg.gif','0','absmiddle') );
 $smarty->assign('gifMascot1_r',createMascot($root_path,'mascot1_r.gif','0','absmiddle') );
 $smarty->assign('LDNoOcc',$LDNoOcc);
 $smarty->assign('LDClk2Archive',$LDClk2Archive);

 /**
 * IF ($from == "arch")
 */
 if (isset($from)) {
	$smarty->assign('from',$from);
} else {
	$smarty->assign('from', '');
}
 $smarty->assign('LINKArchiv','nursing-station-archiv.php'.URL_APPEND.'&pyear='.$pyear.'&pmonth='.$pmonth);
 $smarty->assign('pbBack2',createCssButton(care2xLangLabel($root_path,$lang,'actions','LDBack','Back'),'') );
 /* ELSE */
 $smarty->assign('pbClose2',createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),'') );
 $smarty->assign('breakfile',$breakfile);

 # Assign nr of wards available

 $smarty->assign('iWardCount',$rows);

 # Assign quick view template to the mainframe block

 $smarty->assign('sMainBlockIncludeFile','nursing/nursing-schnellansicht.tpl');

 /**
 * show Template
 */

 $smarty->display('common/mainframe.tpl');

?>

