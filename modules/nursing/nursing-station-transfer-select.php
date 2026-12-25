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
$lang_tables=array('prompt.php');
define('LANG_FILE','nursing.php');
$local_user='ck_pflege_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');

require_once($root_path.'include/care_api_classes/class_ward.php');
## Load all wards info
$ward_obj=new Ward;
$items='nr,ward_id,name';
$ward_info=$ward_obj->getAllWardsItemsObject($items);
$ward_count=$ward_obj->LastRecordCount();

# Start Smarty templating here
 /**
 * LOAD Smarty
 */

 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('nursing');

# Title in toolbar
 $smarty->assign('sToolbarTitle', $LDTransferPatient);

  # hide back button
 $smarty->assign('pbBack',FALSE);

 # href for help button
 $element = $element ?? '';
 $title = $title ?? '';
 $smarty->assign('pbHelp',"javascript:gethelp('inpatient_transfer_select.php',".care2x_h(json_encode($element,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).",'','',".care2x_h(json_encode($title,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).")");

 # href for close button
 $smarty->assign('breakfile',"javascript:window.close();");

 # OnLoad Javascript code
 $smarty->assign('sOnLoadJs','onLoad="if (window.focus) window.focus();"');

 # Window bar title
 $smarty->assign('sWindowTitle',$LDTransferPatient);

 # Hide Copyright footer
 $smarty->assign('bHideCopyright',TRUE);

 # Collect extra javascript code

 ob_start();
?>

<script language="javascript">
<!--
var urlholder;

function TransferWard(wd){
<?php
echo '
urlholder="nursing-station-transfer-save.php?mode=transferward&care2x_csrf_token='.care2x_csrf_token().'&sid='.care2x_h(rawurlencode((string)($sid))).'&lang='.care2x_h(rawurlencode((string)($lang))).'&pyear='.care2x_h(rawurlencode((string)($pyear))).'&pmonth='.care2x_h(rawurlencode((string)($pmonth))).'&pday='.care2x_h(rawurlencode((string)($pday))).'&pn='.care2x_h(rawurlencode((string)($pn))).'&station='.care2x_h(rawurlencode((string)($station))).'&ward_nr='.care2x_h(rawurlencode((string)($ward_nr))).'&trwd="+wd;
';
?>
if(window.opener&&window.opener.location){window.opener.location.replace(urlholder);window.close();}else{window.location.replace(urlholder);}
}
// -->
</script>

<?php

$sTemp = ob_get_contents();

ob_end_clean();

$smarty->append('JavaScript',$sTemp);

# Buffer page output

ob_start();

?>

<table border=0>
  <tr>
    <td><img <?php 	echo createMascot($root_path,'mascot2_r.gif','0'); ?>></td>
    <td class="prompt"><?php 	echo $LDWhereToTransfer; ?></td>
  </tr>
</table>

 <table border=0 cellpadding=4 cellspacing=1 width=100%>
	<form method="post" name="transbed" action="nursing-station-assignwaiting.php">
	<tr>
    <td colspan=2 bgcolor="#f6f6f6"><?php 	echo $LDTransferToBed.' ('.care2x_h($station).')'; ?></td>
    <td bgcolor="#f6f6f6">
<?php echo createCssSubmitButton($LDShowBeds); ?>
<input type="hidden" name="sid" value="<?php echo care2x_h($sid); ?>">
<input type="hidden" name="lang" value="<?php echo care2x_h($lang); ?>">
<input type="hidden" name="pn" value="<?php echo care2x_h($pn); ?>">
<input type="hidden" name="ward_nr" value="<?php echo care2x_h($ward_nr); ?>">
<input type="hidden" name="station" value="<?php echo care2x_h($station); ?>">
<input type="hidden" name="pat_station" value="<?php echo care2x_h($station); ?>">
<input type="hidden" name="transfer" value="1">

	</td>
  </tr>
</form>
<tr>
    <td colspan=3>&nbsp;</td>
  </tr>
  <tr bgcolor="#f6f6f6">
    <td colspan=3><?php echo $LDTransferToWard; ?></td>
  </tr>

<?php

while(is_object($ward_info) && ($ward=$ward_info->FetchRow())){
	if($ward['nr']==$ward_nr) continue;
	echo '<tr bgcolor="#f6f6f6"><td>'.care2x_h($ward['ward_id']).'</td>
	 <td>'.care2x_h($ward['name']).'</td>
	 <td><a href="javascript:TransferWard('.care2x_h(json_encode($ward['nr'],JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).')">'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDTransferHere','Transfer here'),'',array('title'=>($LDClkTransfer ?? ''))).'</a></td></tr>';
}

?>

</table>

<?php

$sTemp = ob_get_contents();
ob_end_clean();

# Assign the page output to the mainframe center block

 $smarty->assign('sMainFrameBlockData',$sTemp);

 /**
 * show Template
 */
 $smarty->display('common/mainframe.tpl');

 ?>
