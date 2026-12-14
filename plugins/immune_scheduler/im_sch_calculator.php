<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
define('LANG_FILE','immscheduler.php');
define('NO_2LEVEL_CHK',1);
if(isset($_GET['lang']) && $_GET['lang']!='') $lang=$_GET['lang'];
require_once($root_path.'include/core/inc_front_chain_lang.php');
// English fallbacks if a language table lacks a key
if(empty($LDImmSchVaccine) || empty($LDImmSchNote) || empty($LDImmSchScheduleLabel)){
	include($root_path.'language/en/lang_en_immscheduler.php');
}
function im_sch_txt($arr,$key){ return $arr[$key] ?? $key; }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
<meta name="AUTHOR" content="Dr. S. B. Bhattacharyya">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title><?php echo $LDImmSchTitle; ?></title>
<STYLE TYPE="text/css">
	A:link  {text-decoration: none; color: #000066;}
	A:hover {text-decoration: underline; color: #cc0033;}
	A:active {text-decoration: none; color: #cc0000;}
	A:visited {text-decoration: none; color: #000066;}
	A:visited:active {text-decoration: none; color: #cc0000;}
	A:visited:hover {text-decoration: underline; color: #cc0033;}
</STYLE>
</HEAD>
<?php

	// Capture the entered data!
	$do = ($_POST["do"] ?? '');
	$theDay = ($_POST["TheDay"] ?? '');
	$theMonth = ($_POST["TheMonth"] ?? '');
	$theYear = ($_POST["TheYear"] ?? '');
	$theSex = ($_POST["TheSex"] ?? '');
	$schedule = ($_POST["TheSchedule"] ?? 'iap2025');

	include("im_sch.inc");
	include("im_sch_schedules.inc");
	if(!isset($im_sch_schedules[$schedule])) $schedule='iap2025';

switch ($do)
{
	case "calculate":

		if ( checkdate((int)$theMonth, (int)$theDay, (int)$theYear) == FALSE )
		{
			exitIt($LDImmSchInvalidDate);
		}

		$dobdate = mktime (0, 0, 0, (int)$theMonth, (int)$theDay, (int)$theYear);
		$today = time();

		if ($today < $dobdate)
		{
			exitIt($LDImmSchWrongBirthDate);
		}

		if ($theSex == 1)
		{
			$term=$LDImmSchHe;
			$termS = "His";
			$sexKey='male';
		}
		else
		{
			$term=$LDImmSchShe;
			$termS = "Her";
			$sexKey='female';
		}

		$sched = $im_sch_schedules[$schedule];

		// Age of the child
		$childAgeInDays = DateDiff("d", $dobdate, $today);
		$childAgeInYears = floor($childAgeInDays/365.25);
		$childAgeInMs = floor(($childAgeInDays - $childAgeInYears*365.25)/30.44);
		$childAgeInDs = $childAgeInDays - floor($childAgeInDays/30.44)*30;

		$dobFormatted = date("l, dS \\o\\f F, Y", $dobdate);
?>
		<BODY>
		<DIV ALIGN="CENTER">
		<h3><font face="Verdana" size="2"><?php echo $LDImmSchRecommended; ?></font></h3>
		<p><font face="Verdana" size="2">
<?php
		echo $LDImmSchScheduleIs." <b>".htmlspecialchars(im_sch_txt($LDImmSchScheduleLabel,$schedule))."</b><br />";
		echo $LDImmSchDobIs." <b>$dobFormatted</b><br />";
		if ($childAgeInYears >= 1)
			echo "$term $LDImmSchIsNow <b>$childAgeInYears</b> $LDImmSchYearsAndMonths <b>$childAgeInMs</b> $LDImmSchMonthsOld<br />";
		else
			echo "$term $LDImmSchIsNow <b>$childAgeInMs</b> $LDImmSchMonthsOld<br />";
?>
		</font></p>
		</div>
		<div align="center">
		<table border='2' cellspacing='5' style='border-collapse: collapse' bordercolor='#FFFFFF' bordercolorlight='#C0C0C0' bordercolordark='#808080' bgcolor='#FFFFFF' cellpadding='2'>
		  <tr>
			<td ALIGN="CENTER"><font face="verdana" size="2"><?php echo $LDImmSchVaccineName; ?></font></td>
			<td ALIGN="CENTER"><font face="verdana" size="2"><?php echo $LDImmSchFirstDose; ?></font></td>
			<td ALIGN="CENTER"><font face="verdana" size="2"><?php echo $LDImmSchSecondDose; ?></font></td>
			<td ALIGN="CENTER"><font face="verdana" size="2"><?php echo $LDImmSchThirdDose; ?></font></td>
			<td ALIGN="CENTER"><font face="verdana" size="2"><?php echo $LDImmSchFourthDose; ?></font></td>
			<td ALIGN="CENTER"><font face="verdana" size="2"><?php echo $LDImmSchFifthDose; ?></font></td>
		  </tr>
<?php
		foreach($sched['vaccines'] as $vaccine)
		{
			if(isset($vaccine['sex']) && $vaccine['sex'] != $sexKey) continue;
			echo "  <tr>\n";
			echo '    <td ALIGN="LEFT"><font face="verdana" size="2">'.htmlspecialchars(im_sch_txt($LDImmSchVaccine,$vaccine[0]))."</font></td>\n";
			$doses = $vaccine[1];
			for($i=0;$i<5;$i++)
			{
				echo '    <td ALIGN="LEFT"><font face="verdana" size="2">';
				if(isset($doses[$i]))
				{
					$dose = $doses[$i];
					if(is_string($dose))
					{
						echo htmlspecialchars(im_sch_txt($LDImmSchNote,$dose));
					}
					else
					{
						$unitMap = array('d'=>'d','w'=>'ww','m'=>'m','y'=>'yyyy');
						$due = DateAdd($unitMap[$dose[1]], $dose[0], $dobdate);
						$dueStr = date("l, dS \\o\\f F, Y", $due);
						if($today > $due) $dueStr = "<font color=#FF0000>$dueStr</font>";
						echo $dueStr;
						if(!empty($dose[2])) echo '<br><font size="1">'.htmlspecialchars(im_sch_txt($LDImmSchNote,$dose[2])).'</font>';
					}
				}
				else
				{
					echo '---';
				}
				echo "</font></td>\n";
			}
			echo "  </tr>\n";
		}
?>
		</table>
		</div>

		<p align="center"><small><font face="verdana" size="2"><?php echo $LDImmSchMissed; ?> <br />
		<U><?php echo $LDImmSchRedDates; ?></U><br />
		<?php echo $LDImmSchDoctorFinal; ?><br />
		<b><font face="verdana" size="2" color=#FF0033><?php echo $LDImmSchControversial; ?></font></b></small><br />
		<font face="verdana" size="2"><?php echo $LDImmSchPrint; ?></font></p>
		<div align="center">
		<FORM METHOD=POST ACTION="">
			<center><INPUT TYPE="submit" NAME="doagain" VALUE="<?php echo $LDImmSchRepeat; ?>"></center>
		</FORM>
		</div>
<?php
		break;

	default:
	include("imsch_form.inc");
}
?>

<div align="center" style="margin:24px auto;max-width:520px;border:1px solid #99ccff;border-radius:8px;background:#f4f9ff;padding:14px 18px;font-family:verdana,arial,sans-serif;">
<font size="2"><b><?php echo $LDImmSchCreditTitle; ?></b></font><br>
<font size="1"><?php echo $LDImmSchWrittenBy; ?><br>
<?php echo $LDImmSchCopyright; ?><br>
<?php echo $LDImmSchContributed; ?></font>
</div>
</BODY>
</HTML>
