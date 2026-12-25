<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
require_once($root_path.'include/core/inc_serial_json.php'); # Stage 6: JSON instead of serialize()
$LDOR = $LDOR ?? '';
$person1 = $person1 ?? '';
$person2 = $person2 ?? '';
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System beta 1.0.03 - 2002-10-26
* GNU General Public License
* Copyright 2002,2003,2004,2005 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/

$lang_tables=array('doctors.php','departments.php');
define('LANG_FILE','or.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');

require_once($root_path.'include/core/inc_date_format_functions.php');

if($pmonth=='') $pmonth=date('n');
if($pyear=='') $pyear=date('Y');
if($pday=='') $pday=date('d');
//$thisfile=basename(__FILE__);

$offset_day=$pday-1;

switch($retpath)
{
	case "menu": $rettarget=$root_path.'main/op-doku.php'.URL_APPEND; break;
	case "qview": $rettarget=$root_path.'modules/nursing_or/nursing-or-shift-fastview.php'.URL_APPEND; break;
	case "calendar_opt": $rettarget=$root_path."modules/calendar/calendar-options.php".URL_APPEND."&dept_nr=$dept_nr&forcestation=1&day=$pday&month=$pmonth&year=$pyear";break;
	default: $rettarget="javascript:window.history.back()";
}

$dbtable='care_dutyplan_oncall';

// test dept nr
//$dept_nr=4;

$sql="SELECT duty_1_pnr,duty_2_pnr FROM $dbtable
			WHERE dept_nr=?
							AND year=?
							AND month=?";

if($ergebnis=$db->Execute($sql,array($dept_nr,$pyear,(int)$pmonth))){
	if($rows=$ergebnis->RecordCount()){
		$result=$ergebnis->FetchRow();
		$duty1=care2x_serial_decode(is_array($result) ? ($result['duty_1_pnr'] ?? '') : '',array());
		$duty2=care2x_serial_decode(is_array($result) ? ($result['duty_2_pnr'] ?? '') : '',array());
					//echo $sql."<br>";
	}
}

//echo $sql;

require_once($root_path.'include/care_api_classes/class_personell.php');
$pers_obj=new Personell;

$duty1 = $duty1 ?? array();
if($pnr=$duty1['ha'.$offset_day] ?? ''){
	$person1=$pers_obj->getPersonellInfo($pnr);
}
$duty2 = $duty2 ?? array();
if($pnr=$duty2['hr'.$offset_day] ?? ''){
	$person2=$pers_obj->getPersonellInfo($pnr);
}

require_once($root_path.'include/care_api_classes/class_department.php');
$dept_obj=new Department;
$dept=$dept_obj->getPhoneInfo($dept_nr);
/* Resolve the departments name "language dependent" */
$dept_ldvar=$dept_obj->LDvar($dept_nr);
if(isset(${$dept_ldvar})&&!empty(${$dept_ldvar})) $dept_name=${$dept_ldvar};
	else $dept_name=$dept_obj->FormalName($dept_nr);

require_once($root_path.'include/care_api_classes/class_globalconfig.php');
$glob_obj=new GlobalConfig($GLOBAL_CONFIG);
$glob_obj->getConfig('person_%');
/* Check whether config foto path exists, else use default path */
$default_photo_path='uploads/photos/registration';
$photo_path = (is_dir($root_path.$GLOBAL_CONFIG['person_photo_path'])) ? $GLOBAL_CONFIG['person_photo_path'] : $default_photo_path;

?>

<!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 3.0//EN" "html.dtd">
<?php html_rtl($lang); ?>
<HEAD>
<?php echo setCharSet(); ?>
 <TITLE><?php echo "$LDOR $LDNursing $LDOnCallDuty" ?></TITLE>

<style type="text/css">
	A:link  {text-decoration: none; }
	A:hover {text-decoration: underline; color: red; }

	A:visited {text-decoration: none;}

div.a3 {font-family: arial; font-size: 14; margin-left: 3; margin-right:3; }

.infolayer {
	position:absolute;
	visibility: hide;
	left: 100;
	top: 10;

}

</style>

<script language="javascript">

  var urlholder;
  var infowinflag=0;

function popinfo(l,f,b)
{
	w=window.screen.width;
	h=window.screen.height;
	ww=400;
	wh=400;
	urlholder="op-pflege-dienstplan-popinfo.php?ln="+l+"&fn="+f+"&bd="+b+"&dept=<?php echo care2x_h($dept)."&sid=".care2x_h(rawurlencode((string)($sid)))."&lang=".care2x_h(rawurlencode((string)($lang))) ?>&route=validroute&user=<?php echo care2x_h($aufnahme_user).'"' ?>;

	infowin=window.open(urlholder,"infowin","width=" + ww + ",height=" + wh +",menubar=no,resizable=yes,scrollbars=yes");
	window.infowin.moveTo((w/2)+20,(h/2)-(wh/2));

}

</script>

</HEAD>

<BODY  bgcolor="#ffffff" alink="navy" vlink="navy"  onLoad="window.resizeTo(600,600)">
<font face="Verdana, Arial" size=2>

<b> <?php echo "$LDOnCallDuty (".care2x_h($dept_name).") $LDOn ".care2x_h(formatDate2Local("$pyear-$pmonth-$pday",$date_format)); ?></b>
<p>
<?php if($person1) {

	$photo_filename=$person1['photo_filename'];
	include($root_path.'include/core/inc_photo_filename_resolve.php');
?>

<font face=verdana,arial size=+1 color=maroon>
<b>
<?php
echo care2x_h(ucfirst($person1['name_last'])).', '.care2x_h(ucfirst($person1['name_first']));
?>
</b>
<img <?php echo $img_source; ?> align="right">
</font>
<p>

<table border=0>
<tr>
<td bgcolor=#ffffcc><img <?php echo createComIcon($root_path,'authors.gif') ?>>&nbsp;<font face=verdana,arial size=2 ><b><?php echo $LDContactInfo ?></b><br></font>
</td>
</tr>
<tr>
<td><font face=verdana,arial size=2 >&nbsp;&nbsp;<b><?php echo $LDBeeper ?>:</b><font color=red> <?php echo care2x_h($person1['funk1']); ?><br>
<font color=navy>&nbsp;&nbsp;<b><?php echo $LDPhone ?>:</b> <?php echo care2x_h($person1['inphone1']); ?></font>
</td>
</tr>
<tr>
<td bgcolor=#ffffcc><img <?php echo createComIcon($root_path,'listen-sm-legend.gif') ?>>&nbsp;<font face=verdana,arial size=2 ><b><?php echo $LDOnCallContactInfo ?></b><br></font>
</td>
</tr>
<tr>
<td><font face=verdana,arial size=2 >&nbsp;&nbsp;<b><?php echo $LDBeeper ?>:</b><font color=red> <?php echo care2x_h($dept['funk1']); ?>
<br>
<font color=navy>&nbsp;&nbsp;<b><?php echo $LDPhone ?>:</b> <?php echo care2x_h($dept['inphone1']); ?></font>
</td>
</tr>

<!-- <tr>
<td bgcolor=#ffffcc><img <?php echo createComIcon($root_path,'warn.gif') ?>>&nbsp;<font face=verdana,arial size=2 ><b><?php echo $LDMoreInfo ?></b><br></font>
</td>
</tr>
<tr>
<td><font face=verdana,arial size=2 ><?php echo care2x_h($pinfo["info"]); ?></font>
</td>
</tr>
 --></table>
<p>

<?php } ?>
<?php if($person2) {

	$photo_filename=$person2['photo_filename'];
	include($root_path.'include/core/inc_photo_filename_resolve.php');
?>
<hr>


<font face=verdana,arial size=+1 color=maroon>
<b>
<?php
echo care2x_h(ucfirst($person2['name_last'])).', '.care2x_h(ucfirst($person2['name_first']));
?>
</b>
<img <?php echo $img_source; ?> align="right">
</font>
<p>

<table border=0 >
<tr>
<td bgcolor=#ffffcc>

<img <?php echo createComIcon($root_path,'authors.gif') ?>>&nbsp;<font face=verdana,arial size=2 ><b><?php echo $LDContactInfo ?></b><br></font>
</td>
</tr>
<tr>
<td><font face=verdana,arial size=2 ><b><?php echo $LDBeeper ?>:</b><font color=red> <?php echo care2x_h($person2['funk1']); ?><br>
<font color=navy><b><?php echo $LDPhone ?>:</b> <?php echo care2x_h($person2['inphone1']); ?><br></font>
</td>
</tr>
<tr>
<td bgcolor=#ffffcc><img <?php echo createComIcon($root_path,'listen-sm-legend.gif') ?>>&nbsp;<font face=verdana,arial size=2 ><b><?php echo $LDOnCallContactInfo ?></b><br></font>
</td>
</tr>
<tr>
<td><font face=verdana,arial size=2 >&nbsp;&nbsp;<b><?php echo $LDBeeper ?>:</b><font color=red> <?php echo care2x_h($dept['funk1']); ?>
<br>
<font color=navy>&nbsp;&nbsp;<b><?php echo $LDPhone ?>:</b> <?php echo care2x_h($dept['inphone1']); ?><br></font>
</td>
</tr>

<!-- <tr>
<td bgcolor=#ffffcc><img <?php echo createComIcon($root_path,'warn.gif') ?>>&nbsp;<font face=verdana,arial size=2 ><b><?php echo $LDMoreInfo ?></b><br></font>
</td>
</tr>
<tr>
<td><font face=verdana,arial size=2 ><?php echo care2x_h($pinfo["info"]); ?></font>
</td>
</tr>
 --></table>


<p>

<?php } ?>

 <?php
 if(!($person1||$person2)){
 ?>
<table border=0>
  <tr>
    <td><img <?php echo createMascot($root_path,'mascot1_r.gif','0') ?>></td>
    <td><font face="Verdana, Arial" size=3 color="#cc0000"><b><?php echo $LDNoEntryFound ?></b></font></td>
  </tr>
</table>

<?php } ?>
<p>
<a href="<?php echo $rettarget ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDBack','Back'),''); ?></a>
</FONT>
</BODY>
</HTML>
