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
define('LANG_FILE','or.php');
$LDStandbyPerson='Standby';
$LDOnCall=$LDOnCall ?? 'On call';
$LDFullDay=$LDFullDay ?? array('Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');

require_once($root_path.'include/core/inc_date_format_functions.php');

require_once($root_path.'include/care_api_classes/class_personell.php');
$month = $month ?? date('n');
$year = $year ?? date('Y');
$pers_obj=new Personell;
$nurses=$pers_obj->getNursesOfDept($dept_nr);

$elemid = $elemid ?? 0;
$wkday=date("w",mktime(0,0,0,$month,$elemid+1,$year));
?>

<?php html_rtl($lang); ?>
<HEAD>
<?php echo setCharSet(); ?>
<TITLE><?php echo $LDInfo4Duty ?></TITLE>

<script language="javascript">

function closethis()
{
	window.opener.focus();
	window.close();
}


function addelem(elem,hid,last,first,b,nr)
{

	eval("window.opener.document.forms[0].elements[elem].value=last+','+first;");
	eval("window.opener.document.forms[0].elements[hid].value=nr;");

}



<?php

function weekday($daynum,$mon,$yr){
		$jd=gregoriantojd($mon,$daynum,$yr);
		switch(JDDayOfWeek($jd,0))
			{
				case 0: return "<font color=red>Sonntag</font>";
				case 1: return "Montag";
				case 2: return "Dienstag";
				case 3: return "Mittwoch";
				case 4: return "Donnerstag";
				case 5: return "Freitag";
				case 6: return "Samstag";
			}
	}

?>

</script>

<STYLE type=text/css>
div.box { border: double; border-width: thin; width: 100%; border-color: black; }
</style>

</HEAD>
<BODY  LINK="navy" VLINK="navy" onLoad="if (window.focus) window.focus()" >

<font face=verdana,arial size=4 color=maroon>
<b>
<?php echo $LDDutyPlan ?><br>
<?php if ($mode=="a") echo '<font color="#006666">'.$LDStandbyPerson.'</font>'; else echo $LDOnCall;
echo ' '.$LDOn.'<br>';

 echo '<font color=navy>';
/* if($month<10) echo '0'.$month; else echo $month;
*/
 echo care2x_h(formatDate2Local($year.'-'.$month.'-'.($elemid+1),$date_format));

 echo '</font> '.$LDFullDay[$wkday];
?>
</b>
</font>
<p>

<?php
if($pers_obj->record_count){
    echo '<ul>
	    <font face="verdana,arial" size=2>';

    while($row=$nurses->FetchRow()){
	    echo '
	    <a href="#" onClick="addelem(\''.care2x_h($mode).care2x_h($elemid).'\',\'h'.care2x_h($mode).care2x_h($elemid).'\',\''.care2x_h(ucfirst($row['name_last'])).'\',\''.care2x_h(ucfirst($row['name_first'])).'\','.care2x_h(json_encode($row['date_birth'],JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).','.care2x_h(json_encode($row['personell_nr'],JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).')">
	    <img ';
	    if ($mode=="a") echo createComIcon($root_path,'mans-gr.gif','0') ; else echo  createComIcon($root_path,'mans-red.gif','0');
	    echo '> '.care2x_h(ucfirst($row['name_last'])).', '.care2x_h(ucfirst($row['name_first'])).'</a>
	    <br>';
    }
    echo '
	</font></ul>';
}
else
{
    echo '<form><font face="verdana,arial" size=2>
    <img '.createMascot($root_path,'mascot1_r.gif','0','left').'  > '.$LDNoPersonList.'
    <p>
    <input type="button" value="'.$LDCreatePersonList.'" onClick="window.opener.location.href=\'nursing-or-dienst-personalliste.php?sid='.care2x_h(rawurlencode((string)($sid))).'&lang='.care2x_h(rawurlencode((string)($lang))).'&dept_nr='.care2x_h(rawurlencode((string)($dept_nr))).'&pmonth='.care2x_h(rawurlencode((string)($month))).'&pyear='.care2x_h(rawurlencode((string)($year))).'&retpath='.care2x_h(rawurlencode((string)($retpath))).'&ipath=plan\';window.opener.focus();window.close();">
    </form>';
}
?>
<p><br>
<a href="javascript:closethis()"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>

</BODY>

</HTML>
