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
define('LANG_FILE','nursing.php');
$local_user='ck_pflege_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');
if($edit&&!($_COOKIE[$local_user.$sid] ?? '')) {header("Location:".$root_path."language/".$lang."/lang_".$lang."_invalid-access-warning.php"); exit;};
require_once($root_path.'include/core/inc_config_color.php'); // load color preferences

$thisfile='nursing-station-patientdaten-diagnosis.php';
$breakfile="nursing-station-patientdaten.php?sid=$sid&lang=$lang&station=$station&pn=$pn&edit=$edit";

$bgc1='#fefefe';

$abtname=file_exists($root_path."global_conf/$lang/konsil_tag_dept.pid") ? get_meta_tags($root_path."global_conf/$lang/konsil_tag_dept.pid") : array();

if($dept)
{
	foreach($abtname as $x=>$v)
	{
		if($dept==$x)
		{
			$deptname=$v;
			reset($abtname);
			break;
		}
	}
}
else
{
	$abt_first=reset($abtname);
	if($abt_first!==false)
	{
		$deptname=$abt_first;
		reset($abtname);
	}
	else
	{
		header($breakfile);
		exit;
	}
}

/* Establish db connection */
if(!isset($db)||!$db) include($root_path.'include/core/inc_db_makelink.php');
if($dblink_ok)
	{

		$dbtable='care_admission_patient';

		// get orig data
		$sql="SELECT * FROM $dbtable WHERE patnum=? ";
		if($ergebnis=$db->Execute($sql,array($pn)))
       		{
				$rows=0;
				if($rows=$ergebnis->RecordCount())
				{
					$result=$ergebnis->FetchRow();
				}
			}
			else
			{echo "<p>"."$LDDbNoRead";exit;}

		$dbtable='care_nursing_station_patients_diagnostics_report';

		$sql="SELECT * FROM $dbtable WHERE patnum=?";

		if($ergebnis=$db->Execute($sql,array($pn)))
       		{
				$rows=0;
				if($rows=$ergebnis->RecordCount())
					{
						$content=$ergebnis->FetchRow();
						//echo $sql;
						//echo $content[report];
					}
				}
			else{echo "<p>"."$LDDbNoRead";exit;}

       include_once($root_path.'include/core/inc_date_format_functions.php');

	}
	else
		{ echo "$LDDbNoLink<br>"."<br>"; }
?>

<!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 3.0//EN" "html.dtd">
<?php html_rtl($lang); ?>
<HEAD>
<?php echo setCharSet(); ?>
 <TITLE><?php echo $LDReports ?></TITLE>
<?php
require($root_path.'include/core/inc_js_gethelp.php');
require($root_path.'include/core/inc_css_a_hilitebu.php');

?>

<style type="text/css">
div.fva2_ml10 {font-family: verdana,arial; font-size: 12; margin-left: 10;}
div.fa2_ml10 {font-family: arial; font-size: 12; margin-left: 10;}
div.fva2_ml3 {font-family: verdana; font-size: 12; margin-left: 3; }
div.fa2_ml3 {font-family: arial; font-size: 12; margin-left: 3; }
.fva2_ml10 {font-family: verdana,arial; font-size: 12; margin-left: 10; color:#000099;}
.fva2b_ml10 {font-family: verdana,arial; font-size: 12; margin-left: 10; color:#000000;}
.fva0_ml10 {font-family: verdana,arial; font-size: 10; margin-left: 10; color:#000099;}
</style>

<script language="javascript">
<!--
  var urlholder;
  var focusflag=0;
  var formsaved=0;

function pruf(d){
	if(((d.dateput.value)&&(d.timeput.value)&&(d.berichtput.value)&&(d.author.value))||((d.dateput2.value)&&(d.berichtput2.value)&&(d.author2.value))) return true;
	else
	{
		alert("<?php echo $LDAlertIncomplete ?>");
		return false;
	}
}

function submitform(){
	document.forms[0].submit();
	}

function closewindow(){
	opener.window.focus();
	window.close();
	}

function resetinput(){
	document.berichtform.reset();
	}

function select_this(formtag){
		document.berichtform.elements[formtag].select();
	}

function getinfo(patientID){
	urlholder="nursing-station.php?<?php echo "sid=".care2x_h($sid)."&lang=".care2x_h(rawurlencode((string)($lang))) ?>&route=validroute&patient=" + patientID + "&user=<?php echo (care2x_h($_COOKIE[$local_user.$sid] ?? '')).'"' ?>;
	patientwin=window.open(urlholder,patientID,"width=600,height=400,menubar=no,resizable=yes,scrollbars=yes");
	}
function sethilite(d){
	d.focus();
	d.value=d.value+"~";
	d.focus();
	}
function endhilite(d){
	d.focus();
	d.value=d.value+"~~";
	d.focus();
	}
function gethelp(x,s,x1,x2,x3)
{
	if (!x) x="";
	urlholder="<?php echo $root_path; ?>help-router.php<?php echo URL_REDIRECT_APPEND ?>&helpidx="+x+"&src="+s+"&x1="+x1+"&x2="+x2+"&x3="+x3;
	helpwin=window.open(urlholder,"helpwin","width=790,height=540,menubar=no,resizable=yes,scrollbars=yes");
	window.helpwin.moveTo(0,0);
}
-->
</script>
<script language="javascript" src="../js/setdatetime.js">
</script>
</HEAD>

<BODY bgcolor=<?php echo care2x_h($cfg['body_bgcolor']); ?>
onLoad="if (window.focus) window.focus();
<?php if(($mode=='save')||($saved)) echo ";window.location.href='#bottom';document.berichtform.berichtput.focus()"; ?>"
topmargin=0 leftmargin=0 marginwidth=0 marginheight=0
<?php if (!$cfg['dhtml']){ echo 'link='.care2x_h($cfg['idx_txtcolor']).' alink='.care2x_h($cfg['body_alink']).' vlink='.care2x_h($cfg['idx_txtcolor']); } ?>>

<script>
window.moveTo(0,0);
	 window.resizeTo(1000,740);
</script>

<table width=100% border=0 cellpadding="5" cellspacing=0>
<tr>
<td bgcolor="<?php echo care2x_h($cfg['top_bgcolor']); ?>" >
<FONT  COLOR="<?php echo care2x_h($cfg['top_txtcolor']); ?>"  SIZE=+2  FACE="Arial"><STRONG><?php echo "$LDReports ".care2x_h($station); ?></STRONG></FONT>
</td>
<td bgcolor="<?php echo care2x_h($cfg['top_bgcolor']); ?>" height="10" align=right ><nobr><a href="javascript:gethelp('nursing_report.php',<?php echo care2x_h(json_encode($LDReports,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)) ?>,'',<?php echo care2x_h(json_encode($station,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)) ?>,<?php echo care2x_h(json_encode($LDReports,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)) ?>)"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDHelp','Help'),'',array('class'=>'care2x-btn-titlebar')); ?></a><a href="<?php echo $breakfile ?>" ><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a></nobr></td>
</tr>
<tr>
<td bgcolor=<?php echo care2x_h($cfg['body_bgcolor']); ?> colspan=2>
 <ul>



</ul>

<p>
</td>


</tr>
</table>
<p>

<?php
require($root_path.'include/core/inc_load_copyrite.php');
?>
<a name="bottom"></a>
</BODY>
</HTML>
