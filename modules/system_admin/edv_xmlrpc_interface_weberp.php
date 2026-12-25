<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
care2x_require_area($root_path, 'edp'); // Stage 3 guard
require_once($root_path.'include/care_api_classes/class_globalconfig.php');
$glob_obj=new GlobalConfig($GLOBAL_CONFIG);
$glob_obj->getConfig();

global $db;
$debug=false;
($debug) ? $db->debug=true : $db->debug=FALSE;

# Stage 5: POST-only save; per-key upsert via saveConfigItem
# (bound parameters, NOW() timestamps). The old all-or-nothing
# UPDATE-all/INSERT-all lost values on partial row sets and
# interpolated $_REQUEST straight into SQL (audit #5/#9).
if(isset($_REQUEST['change'])) care2x_require_post_for_modes('save',array('save'));
if(isset($_POST['change'])){
	foreach(array(
		'kwamoja_database'
	) as $cfg_key){
		$glob_obj->saveConfigItem($cfg_key,(string)($_POST[$cfg_key] ?? ''));
	}
	$glob_obj->getConfig();
}
# The KwaMoja database name is used below as a SQL identifier,
# which cannot be a bound parameter: accept only a plain identifier.
$kwamoja_db=(string)($GLOBAL_CONFIG['kwamoja_database'] ?? '');
if(!preg_match('/^[A-Za-z0-9_]+$/',$kwamoja_db)) $kwamoja_db='';
$GLOBAL_CONFIG['kwamoja_database']=$kwamoja_db;

?>

<HTML>
<HEAD>
 <TITLE>KwaMoja ERP Interface Configuration - </TITLE>
 <meta name="Description" content="Hospital and Healthcare Integrated Information System - CARE2x">
<meta name="Author" content="Elpidio Latorilla">
<meta name="Generator" content="various: Quanta, AceHTML 4 Freeware, NuSphere, PHP Coder">
 <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

  	<script language="javascript" >
<!--
function gethelp(x,s,x1,x2,x3,x4)
{
	if (!x) x="";
	urlholder="../../main/help-router.php?sid=<?php echo care2x_h($sid)."&lang=".care2x_h(rawurlencode((string)$lang));?>&helpidx="+x+"&src="+s+"&x1="+x1+"&x2="+x2+"&x3="+x3+"&x4="+x4;
	if(window.care2xOpenHelpModal){care2xOpenHelpModal(urlholder);}else{var _hs=document.createElement('script');_hs.src=(urlholder.indexOf('main/help-router.php')>=0)?urlholder.replace(/main\/help-router\.php.*/,'js/care2x-help-modal.js'):urlholder.replace(/help-router\.php.*/,'../js/care2x-help-modal.js');_hs.onload=function(){care2xOpenHelpModal(urlholder);};_hs.onerror=function(){window.open(urlholder,"helpwin","width=790,height=540,menubar=no,resizable=yes,scrollbars=yes");};document.head.appendChild(_hs);}
}
// -->

</script>
<?php require($root_path.'include/core/inc_css_a_hilitebu.php'); ?>
<script language="javascript" src="../../js/hilitebu.js"></script>

<STYLE TYPE="text/css">
A:link  {color: #000066;}
A:hover {color: #cc0033;}
A:active {color: #cc0000;}
A:visited {color: #000066;}
A:visited:active {color: #cc0000;}
A:visited:hover {color: #cc0033;}
</style>
<script language="JavaScript">
<!--
function popPic(pid,nm){

 if(pid!="") regpicwindow = window.open("../../main/pop_reg_pic.php?sid=<?php echo care2x_h($sid)."&lang=".care2x_h(rawurlencode((string)$lang));?>&pid="+pid+"&nm="+nm,"regpicwin","toolbar=no,scrollbars,width=180,height=250");

}
// -->
</script>


</HEAD>
<BODY bgcolor=#ffffff link=#000066 alink=#cc0000 vlink=#000066  >
<table width=100% border=0 cellspacing=0 height=100%>
<tbody class="main">
	<tr>

		<td  valign="top" align="middle" height="35">
			 <table cellspacing="0"  class="titlebar" border=0>
 <tr valign=top  class="titlebar" >
  <td bgcolor="#99ccff" width="100%" >
    &nbsp;&nbsp;<font color="#330066">KwaMoja ERP Interface Configuration</font>
       </td>
  <td bgcolor="#99ccff" align=right><a
   href="edv_generally_management.php?sid=<?php echo care2x_h($sid)."&lang=".care2x_h(rawurlencode((string)$lang));?>73&ntid=false"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDBack','Back'),''); ?></a><a
   href="javascript:gethelp('edp.php','access','')"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDHelp','Help'),'',array('class'=>'care2x-btn-titlebar')); ?></a><a
   href="edv-system-admi-welcome.php?sid=<?php echo care2x_h($sid)."&lang=".care2x_h(rawurlencode((string)$lang));?>&ntid=false" ><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>     </td>
 </tr>

 </table>

 <br><br>
 <?php
 $sql = "SHOW DATABASES";
 $Result=$db->Execute($sql);
 $AllDatabases=array();
 while ($Result && $Database=$Result->FetchRow()) {
	$Database=array_values($Database);
	if(!preg_match('/^[A-Za-z0-9_]+$/',(string)($Database[0] ?? ''))) continue;
	# KwaMoja-medical databases carry insuranceco; upstream webERP
	# (the sidecar) does not, but has stockmaster. Accept either,
	# otherwise the dropdown is empty and the other KwaMoja pages
	# can never be configured.
	$sql = "SHOW TABLES IN `" . $Database[0] . "` LIKE 'insuranceco'";
	$TableResult = $db->Execute($sql);
	$Tables=$TableResult ? $TableResult->FetchRow() : false;
	if(!$Tables){
		$sql = "SHOW TABLES IN `" . $Database[0] . "` LIKE 'stockmaster'";
		$TableResult = $db->Execute($sql);
		$Tables=$TableResult ? $TableResult->FetchRow() : false;
	}
	if ($Tables)
		$AllDatabases[] = $Database[0];
 }

 ?>
 <form  method="post" name="form">
<table border=0 cellspacing=1 cellpadding=5>
<tr>
	<td class="adm_item" align="left"><FONT  color="#0000cc"><b><?php echo 'Select the KwaMoja-Medical database to use'; ?></b></FONT></td>
	<td  align="left">

	<select name="kwamoja_database">
	<?php
	echo '<option name=""></option>';
	foreach ($AllDatabases as $db_name) {
		if(($GLOBAL_CONFIG['kwamoja_database'] ?? '')==$db_name) {
			echo '<option selected="selected" value="' . care2x_h($db_name) . '">' . care2x_h($db_name) . '</option>';
		} else {
			echo '<option value="' . care2x_h($db_name) . '">' . care2x_h($db_name) . '</option>';
		}
	}
	?>
	</select>
	<?php if(!$AllDatabases) echo '<br><font color="#FF0000"><b>No KwaMoja/webERP database found on this MySQL server. Install webERP first, then select its database here.</b></font>'; ?>
	</td>
	</tr>
		<td colspan="2" align="middle">
	<input type="hidden" name="change" value="true">
	<input type="submit" value="Change">
	</td>
</tr>

</table>
</form>


<ul>
</html>