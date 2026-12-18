<?php

require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System Deployment 2.2 - 2006-07-10
* GNU General Public License
* Copyright 2002,2003,2004,2005,2006 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/
define('LANG_FILE','lab.php');
$local_user='ck_lab_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');

$thisfile=basename(__FILE__);

///$db->debug=true;

# Create lab object
require_once($root_path.'include/care_api_classes/class_lab.php');
$lab_obj=new Lab();
global $db;

# Load the date formatter */
include_once($root_path.'include/core/inc_date_format_functions.php');

care2x_require_post_for_modes(($mode ?? ''),array('save','savenew'));
if(isset($mode) && !empty($mode)) {
	if($mode=='save'){
		# Save the nr
		if(empty($_POST['status'])) $_POST['status']=' ';
		$_POST['modify_id']=($_SESSION['sess_user_name'] ?? '');
		$_POST['id'] = "_" . str_replace(" ","_",strtolower(($_POST['name'] ?? ''))) . '__' . strtolower(($_POST['group_id'] ?? ''));
		$_POST['id'] = strtolower(($_POST['id'] ?? ''));
		$_POST['history']=$lab_obj->ConcatHistory("Update ".date('Y-m-d H:i:s')." ".($_SESSION['sess_user_name'] ?? '')."\n");
		# Set to use the test params
		$lab_obj->useTestParams();
		# Point to the data array
		$lab_obj->setDataArray($_POST);

		if($lab_obj->updateDataFromInternalArray(($_POST['nr'] ?? ''))){
	?>

	<script language="JavaScript">
	<!-- Script Begin
	 window.opener.location.reload();
	 window.close();
	//  Script End -->
	</script>

	<?php
			exit;
		}
	else{
		# Was: re-executed getLastQuery() and echoed it. The query is
		# a placeholder template now; re-running it cannot succeed
		# and would double-apply. Report failure only.
		echo $LDDbNoSave;
	}
	# end of if(mode==save)
	}
	# begin mode new
	if($mode == 'savenew') {
		# Save the nr

		if(empty($_POST['status'])) $_POST['status']=' ';
		//gjergji : used to generate user proof param id's :)
		$_POST['id'] = "_" . str_replace(" ","_",strtolower(($_POST['name'] ?? ''))) . "__" . strtolower(($_POST['group_id'] ?? ''));
		$_POST['modify_id']=($_SESSION['sess_user_name'] ?? '');
		$_POST['history']=$lab_obj->ConcatHistory("Created ".date('Y-m-d H:i:s')." ".($_SESSION['sess_user_name'] ?? '')."\n");
		# Set to use the test params
		$lab_obj->useTestParams();
		# Point to the data array
		//print_r($_POST);
		$lab_obj->setDataArray($_POST);
		if($lab_obj->insertDataFromInternalArray()){

	?>

	<script language="JavaScript">
	<!-- Script Begin
	window.opener.location.reload();
	window.close();
	//  Script End -->
	</script>

	<?php
			exit;
		}
	# end of if(mode==new)
	}
}
//$pnames=array($LDParameter,$LDMsrUnit,$LDMedian,$LDUpperBound,$LDLowerBound,$LDUpperCritical,$LDLowerCritical,$LDUpperToxic,$LDLowerToxic,$LDID,$LDShow);
//$pitems=array('name','msr_unit','median','hi_bound','lo_bound','hi_critical','lo_critical','hi_toxic','lo_toxic','id','status');

# Get the test parameter values
$nr = $nr ?? '';
if($tparam=$lab_obj->getTestParam($nr)){
	$tp=$tparam->FetchRow();
	$parameters=$paralistarray[$tp['group_id']] ?? '';
}else{
	$tp=false;
}

//gjergji : i get the groups here...
$tgroups=$lab_obj->TestActiveGroups();
?>
<!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 3.0//EN" "html.dtd">
<?php html_rtl($lang); ?>
<HEAD>
<?php echo setCharSet(); ?>
 <TITLE>Konfigurimi i Parametrave</TITLE>

<script language="javascript" name="j1">
<!--
function editParam(nr)
{
	urlholder="labor_test_param_edit?sid=<?php echo rawurlencode((string)($sid))."&lang=".care2x_h(rawurlencode((string)($lang))) ?>&nr="+nr;
	editparam_<?php echo rawurlencode((string)($sid)) ?>=window.open(urlholder,"editparam_<?php echo rawurlencode((string)($sid)) ?>","width=500,height=600,menubar=no,resizable=yes,scrollbars=yes");
}
// -->
</script>

<?php
require($root_path.'include/core/inc_js_gethelp.php');
require($root_path.'include/core/inc_css_a_hilitebu.php');
?>
<style type="text/css" name="1">
.va12_n{font-family:verdana,arial; font-size:12; color:#000099}
.a10_b{font-family:arial; font-size:10; color:#000000}
.a12_b{font-family:arial; font-size:12; color:#000000}
.a10_n{font-family:arial; font-size:10; color:#000099}
</style>
<script src="../../js/SpryAssets/SpryTabbedPanels.js" type="text/javascript"></script>
<link href="../../js/SpryAssets/SpryTabbedPanels.css" rel="stylesheet" type="text/css" />
</HEAD>

<BODY topmargin=0 leftmargin=0 marginwidth=0 marginheight=0
<?php

/*if($newid) echo ' onLoad="document.datain.test_date.focus();" ';*/
 if (!$cfg['dhtml']){ echo 'link='.care2x_h($cfg['body_txtcolor']).' alink='.care2x_h($cfg['body_alink']).' vlink='.care2x_h($cfg['body_txtcolor']); }
 ?>>

<table width=100% border=0 cellspacing=0 cellpadding=0>

<tr>
<td bgcolor="<?php echo care2x_h($cfg['top_bgcolor']); ?>" >
<FONT  COLOR="<?php echo care2x_h($cfg['top_txtcolor']); ?>"  SIZE=+2  FACE="Arial"><STRONG> &nbsp;
<?php
	if(isset($parameters[($tp['id'] ?? '')])&&!empty($parameters[($tp['id'] ?? '')])) echo rawurlencode((string)($parameters))[(care2x_h($tp['id'] ?? ''))];
		else echo (care2x_h($tp['name'] ?? ''));
 ?>
 </STRONG></FONT>
</td>
<td bgcolor="<?php echo care2x_h($cfg['top_bgcolor']); ?>" height="10" align=right ><nobr><a href="javascript:gethelp('lab_param_edit.php')"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDHelp','Help'),'',array('class'=>'care2x-btn-titlebar')); ?></a><a href="javascript:window.close()" ><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a></nobr></td>
</tr>
<tr align="center">
<td  bgcolor=#dde1ec colspan=2>

<FONT    SIZE=-1  FACE="Arial">


<table border=0 bgcolor=#ffdddd cellspacing=1 cellpadding=1 width="100%">
<tr>
<td  bgcolor=#ff0000 colspan=2><FONT SIZE=2  FACE="Verdana,Arial" color="#ffffff">
<b>
<?php

	if(isset($tp['group_id']) && !empty($tp['group_id'])) {
		$paramName = $lab_obj->getGroupName( $tp['group_id']);
		//$paramName = &$paramName->FetchRow();
	}
?>
</b>
</td>
</tr>
<tr>
<td  colspan=2>

<form action="<?php echo $thisfile; ?>" method="post" name="paramedit">

<div id="TabbedPanels1" class="TabbedPanels">
  <ul class="TabbedPanelsTabGroup">
    <li class="TabbedPanelsTab" tabindex="0"><?php echo $LDParameter ?></li>
    <li class="TabbedPanelsTab" tabindex="0"><?php echo $LDMale ?></li>
    <li class="TabbedPanelsTab" tabindex="0"><?php echo $LDFemales ?></li>
    <li class="TabbedPanelsTab" tabindex="0"><?php echo $LD01Moth ?></li>
    <li class="TabbedPanelsTab" tabindex="0"><?php echo $LD112Month ?></li>
    <li class="TabbedPanelsTab" tabindex="0"><?php echo $LD114Years ?></li>
  </ul>
    <div class="TabbedPanelsContentGroup">
<?php
$toggle=0;
	echo '<div class="TabbedPanelsContent"><table border="0" cellpadding=2 cellspacing=1>
	<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDParameter.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="name" size=15 maxlength=15 value="'.(care2x_h($tp['name'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDMsrUnit.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="msr_unit" size=15 maxlength=15 value="'.(care2x_h($tp['msr_unit'] ?? '')).'">&nbsp;
			</td></tr>
			';
/*	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDID.'</td>
			<td bgcolor="'.$bgc.'"  class="a12_b"><input type="text" name="id" size=15 maxlength=50 value="'.$tp['id'].'">&nbsp;
			</td></tr>
			';	*/
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDMethod.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="method" size=15 maxlength=50 value="'.(care2x_h($tp['method'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDShowParam.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b">
			<select name="status">
			  <option value="">'.$LDShow.'</option>
			  <option value="hidden"';
				 if (($tp['status'] ?? '')=='hidden') echo "selected";
				 echo '>'.$LDHide.'</option>
			  <option value="deleted"';
				 if (($tp['status'] ?? '')=='deleted') echo "selected";
				 echo '>'.$LDDelete.'</option>';
			echo '</select>
			</td></tr>';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDGroup.'</td><td>';
	echo '<select name="group_id" size=1>';

	while($tg=$tgroups->FetchRow()){
		$sTemp = $sTemp ?? '';
		$sTemp = $sTemp.'<option value="'.care2x_h($tg['id']).'"';
		if(($tp['group_id'] ?? '')==($tg['id'] ?? '')) $sTemp = $sTemp.' selected';
		$sTemp = $sTemp.'>';
		if(isset($parametergruppe[$tg['id']])&&!empty($parametergruppe[$tg['group_id']])) $sTemp = $sTemp.care2x_h($parametergruppe[$tg['id']]);
			else $sTemp = $sTemp.care2x_h($tg['name']);
		$sTemp = $sTemp.'</option>';
		$sTemp = $sTemp."\n";
	}
	$sTemp = $sTemp.'</select>';
	echo $sTemp;
	echo '</td></tr></table></div>
			';
	//males
	echo '<div class="TabbedPanelsContent"><table border="0" cellpadding=2 cellspacing=1>
	<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDMedian.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="median" size=15 maxlength=15 value="'.(care2x_h($tp['median'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDUpperBound.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="hi_bound" size=15 maxlength=15 value="'.(care2x_h($tp['hi_bound'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDLowerBound.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="lo_bound" size=15 maxlength=15 value="'.(care2x_h($tp['lo_bound'] ?? '')).'">&nbsp;
			</td></tr>';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDUpperCritical.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="hi_critical" size=15 maxlength=15 value="'.(care2x_h($tp['hi_critical'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDLowerCritical.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="lo_critical" size=15 maxlength=15 value="'.(care2x_h($tp['lo_critical'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDUpperToxic.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="hi_toxic" size=15 maxlength=15 value="'.(care2x_h($tp['hi_toxic'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDLowerToxic.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="lo_toxic" size=15 maxlength=15 value="'.(care2x_h($tp['lo_toxic'] ?? '')).'">&nbsp;
			</td></tr></table></div>
			';
	//females
	echo '<div class="TabbedPanelsContent"><table border="0" cellpadding=2 cellspacing=1>
	<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDMedian.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="median_f" size=15 maxlength=15 value="'.(care2x_h($tp['median_f'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDUpperBound.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="hi_bound_f" size=15 maxlength=15 value="'.(care2x_h($tp['hi_bound_f'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDLowerBound.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="lo_bound_f" size=15 maxlength=15 value="'.(care2x_h($tp['lo_bound_f'] ?? '')).'">&nbsp;
			</td></tr>';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDUpperCritical.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="hi_critical_f" size=15 maxlength=15 value="'.(care2x_h($tp['hi_critical_f'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDLowerCritical.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="lo_critical_f" size=15 maxlength=15 value="'.(care2x_h($tp['lo_critical_f'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDUpperToxic.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="hi_toxic_f" size=15 maxlength=15 value="'.(care2x_h($tp['hi_toxic_f'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDLowerToxic.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="lo_toxic_f" size=15 maxlength=15 value="'.(care2x_h($tp['lo_toxic_f'] ?? '')).'">&nbsp;
			</td></tr></table></div>
			';
	//from 0 - 1 moth
	echo '<div class="TabbedPanelsContent"><table border="0" cellpadding=2 cellspacing=1>
	<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDMedian.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="median_n" size=15 maxlength=15 value="'.(care2x_h($tp['median_n'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDUpperBound.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="hi_bound_n" size=15 maxlength=15 value="'.(care2x_h($tp['hi_bound_n'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDLowerBound.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="lo_bound_n" size=15 maxlength=15 value="'.(care2x_h($tp['lo_bound_n'] ?? '')).'">&nbsp;
			</td></tr>';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDUpperCritical.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="hi_critical_n" size=15 maxlength=15 value="'.(care2x_h($tp['hi_critical_n'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDLowerCritical.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="lo_critical_n" size=15 maxlength=15 value="'.(care2x_h($tp['lo_critical_n'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDUpperToxic.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="hi_toxic_n" size=15 maxlength=15 value="'.(care2x_h($tp['hi_toxic_n'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDLowerToxic.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="lo_toxic_n" size=15 maxlength=15 value="'.(care2x_h($tp['lo_toxic_n'] ?? '')).'">&nbsp;
			</td></tr></table></div>
			';
	//from 1 - 12 month
	echo '<div class="TabbedPanelsContent"><table border="0" cellpadding=2 cellspacing=1>
	<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDMedian.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="median_y" size=15 maxlength=15 value="'.(care2x_h($tp['median_y'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDUpperBound.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="hi_bound_y" size=15 maxlength=15 value="'.(care2x_h($tp['hi_bound_y'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDLowerBound.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="lo_bound_y" size=15 maxlength=15 value="'.(care2x_h($tp['lo_bound_y'] ?? '')).'">&nbsp;
			</td></tr>';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDUpperCritical.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="hi_critical_y" size=15 maxlength=15 value="'.(care2x_h($tp['hi_critical_y'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDLowerCritical.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="lo_critical_y" size=15 maxlength=15 value="'.(care2x_h($tp['lo_critical_y'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDUpperToxic.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="hi_toxic_y" size=15 maxlength=15 value="'.(care2x_h($tp['hi_toxic_y'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDLowerToxic.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="lo_toxic_y" size=15 maxlength=15 value="'.(care2x_h($tp['lo_toxic_y'] ?? '')).'">&nbsp;
			</td></tr></table></div>
			';
	//from 1 - 14 years
	echo '<div class="TabbedPanelsContent"><table border="0" cellpadding=2 cellspacing=1>
	<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDMedian.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="median_c" size=15 maxlength=15 value="'.(care2x_h($tp['median_c'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDUpperBound.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="hi_bound_c" size=15 maxlength=15 value="'.(care2x_h($tp['hi_bound_c'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDLowerBound.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="lo_bound_c" size=15 maxlength=15 value="'.(care2x_h($tp['lo_bound_c'] ?? '')).'">&nbsp;
			</td></tr>';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDUpperCritical.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="hi_critical_c" size=15 maxlength=15 value="'.(care2x_h($tp['hi_critical_c'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDLowerCritical.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="lo_critical_c" size=15 maxlength=15 value="'.(care2x_h($tp['lo_critical_c'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDUpperToxic.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="hi_toxic_c" size=15 maxlength=15 value="'.(care2x_h($tp['hi_toxic_c'] ?? '')).'">&nbsp;
			</td></tr>
			';
	echo '<tr><td  class="a12_b" bgcolor="#fefefe">&nbsp;'.$LDLowerToxic.'</td>
			<td bgcolor="'.care2x_h($bgc).'"  class="a12_b"><input type="text" name="lo_toxic_c" size=15 maxlength=15 value="'.(care2x_h($tp['lo_toxic_c'] ?? '')).'">&nbsp;
			</td></tr></table></div>
			';
?>
</div>

<script type="text/javascript">
<?php
echo 'var TabbedPanels1 = new Spry.Widget.TabbedPanels("TabbedPanels1");'
?>
</script>

<input type=hidden name="nr" value="<?php echo care2x_h($nr); ?>">
<input type=hidden name="sid" value="<?php echo care2x_h($sid); ?>">
<input type=hidden name="lang" value="<?php echo care2x_h($lang); ?>">
<?php if($mode=='new') { ?>
<input type=hidden name="mode" value="savenew">
<?php } else { ?>
<input type=hidden name="mode" value="save">
<?php } ?>
<?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save')); ?>

</td>
</tr>

</table>

</form>

</FONT>
<p>
</td>

</tr>
</table>

</BODY>
</HTML>
