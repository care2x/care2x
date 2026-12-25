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
define('LANG_FILE','doctors.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');

require_once($root_path.'include/core/inc_date_format_functions.php');

require_once($root_path.'include/care_api_classes/class_personell.php');
$month = max(1,min(12,(int)($month ?? date('n'))));
$year = (int)($year ?? date('Y'));
$dept_nr=(int)($dept_nr ?? 0);
$mode=(string)($mode ?? '');
$retpath=(string)($retpath ?? '');
$pers_obj=new Personell;
$doctors=$pers_obj->getDoctorsOfDept($dept_nr);

$elemid = max(0,min(30,(int)($elemid ?? 0)));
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
	var fields=window.opener.document.forms[0].elements;
	if(fields[elem]) fields[elem].value=last+','+first;
	if(fields[hid]) fields[hid].value=nr;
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
<?php if ($mode=="a") echo '<font color="#006666">'.$LDDoc1.'</font>'; else echo $LDDoc2;
echo ' '.care2x_h($LDOn).'<br>';

 echo '<font color=navy>';
/* if($month<10) echo '0'.$month; else echo $month;
*/
 echo care2x_h(formatDate2Local($year.'-'.$month.'-'.($elemid+1),$date_format));

 echo '</font> '.care2x_h($LDFullDay[$wkday] ?? '');
?>
</b>
</font>
<p>

<?php
if(is_object($doctors) && $pers_obj->record_count)
{
    echo '<ul>
	    <font face="verdana,arial" size=2>';

    while($row=$doctors->FetchRow())
    {
	    $js_args=array($mode.$elemid,'h'.$mode.$elemid,ucfirst((string)($row['name_last'] ?? '')),ucfirst((string)($row['name_first'] ?? '')),(string)($row['date_birth'] ?? ''),(string)($row['personell_nr'] ?? ''));
	    echo '
	    <a href="#" onClick="addelem('.implode(',',array_map(function($a){return json_encode((string)$a,JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_TAG|JSON_HEX_AMP);},$js_args)).')">
	    <img ';
	    if ($mode=="a") echo createComIcon($root_path,'mans-gr.gif','0') ; else echo  createComIcon($root_path,'mans-red.gif','0');
	    echo '> '.care2x_h(ucfirst((string)($row['name_last'] ?? ''))).', '.care2x_h(ucfirst((string)($row['name_first'] ?? ''))).'</a>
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
	    <input type="button" value="'.care2x_h($LDCreatePersonList).'" onClick="window.opener.location.href='.json_encode('doctors-dienst-personalliste.php?sid='.rawurlencode((string)$sid).'&lang='.rawurlencode((string)$lang).'&dept_nr='.$dept_nr.'&pmonth='.$month.'&pyear='.$year.'&retpath='.rawurlencode($retpath).'&ipath=plan',JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_TAG|JSON_HEX_AMP).';window.opener.focus();window.close();">
    </form>';
}
?>
<p><br>
<a href="javascript:closethis()"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>

</BODY>

</HTML>
