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
$lang_tables[]='prompt.php';
define('LANG_FILE','drg.php');

require_once('drg_inc_local_user.php');

require_once($root_path.'include/core/inc_front_chain_lang.php');
/* Load the date formatter */
require_once($root_path.'include/core/inc_date_format_functions.php');
require_once($root_path.'include/care_api_classes/class_drg.php');
$enc_obj = new DRG($pn);

//$db->debug=true;

if(isset($mode) && $mode=='save_group'&&isset($group_nr) && $group_nr){
	$enc_obj->groupNonGroupedItems($group_nr);
	header("location:$thisfile?sid=$sid&lang=$lang&saveok=1&pn=$pn&opnr=$opnr&group_nr=$group_nr&edit=$edit&is_discharged=$is_discharged&ln=$ln&fn=$fn&dept_nr=$dept_nr&oprm=$oprm&display=$display");
	exit;
}

$toggle=0;
$thisfile=basename(__FILE__);

if(isset($mode) && $mode=='delete'&&$item){
	$buf=$enc_obj->ungroupDiagnoses($group_nr);
	$buf2=$enc_obj->ungroupProcedures($group_nr);
	$enc_obj->deleteEncounterDRGGroup($item);
	header("location:$thisfile?sid=$sid&lang=$lang&pn=$pn&opnr=$opnr&group_nr=0&edit=$edit&is_discharged=$is_discharged&ln=$ln&fn=$fn&dept_nr=$dept_nr&oprm=$oprm&display=$display");
	exit;
}

$non_grouped=false;
$encounter=array();
$drg_rows=false;
if(!isset($group_nr)) $group_nr=0;

# Get the patient`s basic data
if($enc=$enc_obj->getBasic4Data()){

	$encounter=$enc->FetchRow();

	# Get the internal drg groups for the encounter
	$drg_rows=$enc_obj->InternDRGGroups();

	# Check for non grouped entries
	if($enc_obj->nongroupedDiagnosisExists()){
		$non_grouped=true;
	}elseif($enc_obj->nongroupedProcedureExists()){
		$non_grouped=true;
	}
}

# Preload the icon images
?>
<!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 3.0//EN" "html.dtd">
<?php html_rtl($lang); ?>
<HEAD>
<?php echo setCharSet(); ?>
 <TITLE></TITLE>

<script language="javascript" src="<?php echo $root_path; ?>js/care2x-drg-modal.js?v=<?php echo @filemtime($root_path.'js/care2x-drg-modal.js'); ?>"></script>
  <script language="javascript">
<!--
function pruf(d)
{
	if((d.keyword.value=="")||(d.keyword.value==" ")) return false;
}
function gethelp(x,s,x1,x2,x3)
{
	if (!x) x="";
	urlholder="../../main/help-router.php?lang=<?php echo $lang ?>&helpidx="+x+"&src="+s+"&x1="+x1+"&x2="+x2+"&x3="+x3;
	if(window.care2xOpenHelpModal){care2xOpenHelpModal(urlholder);}else{var _hs=document.createElement('script');_hs.src=(urlholder.indexOf('main/help-router.php')>=0)?urlholder.replace(/main\/help-router\.php.*/,'js/care2x-help-modal.js'):urlholder.replace(/help-router\.php.*/,'../js/care2x-help-modal.js');_hs.onload=function(){care2xOpenHelpModal(urlholder);};_hs.onerror=function(){window.open(urlholder,"helpwin","width=790,height=540,menubar=no,resizable=yes,scrollbars=yes");};document.head.appendChild(_hs);}
}
function openOPSsearch(c)
{
	g=document.ops_intern.group_nr.value;
	urlholder="drg-ops-intern-search.php?sid=<?php echo "$sid&lang=$lang&pn=$pn&edit=$edit&is_discharged=$is_discharged&ln=$ln&fn=$fn&bd=$bd&opnr=$opnr&dept_nr=$dept_nr&oprm=$oprm" ?>&group_nr="+g+"&current="+c;
	if(window.care2xOpenDrgModal){care2xOpenDrgModal(urlholder,'<?php echo $LDSearchCodes ?>');}
	else{window.open(urlholder,"drgwin","width=900,height=700,menubar=no,resizable=yes,scrollbars=yes");}
}
function deleteItem(i,g)
{
	/* Native confirm() is suppressed inside the modal dialog
	   (X icon read as dead): use the in-page frosted confirm.
	   The mode=delete URL keeps its place so the CSRF output
	   injector appends care2x_csrf_token after it. */
	var msg=<?php echo json_encode($LDItemsDegrouped.' '.$LDAlertSureDelete); ?>;
	var go=function(){
		window.location.href='drg-ops-intern.php?sid=<?php echo "$sid&lang=$lang&mode=delete&pn=$pn&edit=$edit&is_discharged=$is_discharged&ln=$ln&fn=$fn&bd=$bd&opnr=$opnr&dept_nr=$dept_nr&oprm=$oprm&display=$display" ?>&item='+encodeURIComponent(i)+'&group_nr='+encodeURIComponent(g);
	};
	if(window.care2xDrgConfirm){
		care2xDrgConfirm(msg,<?php echo json_encode($LDDeleteEntry); ?>,<?php echo json_encode(care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel')); ?>,go);
	}else if(confirm(msg)){go();}
}
function openQuicklist(t)
{
	urlholder="drg-quicklist.php?sid=<?php echo "$sid&lang=$lang&pn=$pn&edit=$edit&is_discharged=$is_discharged&ln=$ln&fn=$fn&bd=$bd&opnr=$opnr&dept_nr=$dept_nr&oprm=$oprm" ?>&target="+t;
	if(window.care2xOpenDrgModal){care2xOpenDrgModal(urlholder,'<?php echo $LDQuickList ?>');}
	else{window.open(urlholder,"drgwin","width=900,height=700,menubar=no,resizable=yes,scrollbars=yes");}
}
function openRelatedCodes()
{
<?php if($cfg['dhtml'])
	echo '
			w=window.parent.screen.width-75;
			h=window.parent.screen.height-50;';
	else
	echo '
			w=800;
			h=650;';
?>

	gn=document.ops_intern.group_nr.value;
	if(gn!=0){
		var relurl="drg-related-codes.php?sid=<?php echo "$sid&lang=$lang&pn=$pn&edit=$edit&is_discharged=$is_discharged&ln=$ln&fn=$fn&bd=$bd&opnr=$opnr&dept_nr=$dept_nr&oprm=$oprm" ?>&group_nr="+gn;
		if(window.care2xOpenDrgModal){care2xOpenDrgModal(relurl,'<?php echo $LDPossibleCodes ?>','max');}
		else{window.open(relurl,"relcodewin","menubar=no,resizable=yes,scrollbars=yes,width="+(w-15)+",height="+(h-60));}
	}else{
		alert("<?php echo addslashes($LDSelectGroupFirst ?? 'Please select a group first.'); ?>");
	}
}
function showItems(d,g){
	if(d.checked){
		updateDisplay(g);
/*		document.ops_intern.group_nr.value=g;
		window.parent.ICD.location.replace("drg-icd10.php<?php echo URL_REDIRECT_APPEND.'&display='.$display.'&pn='.$pn.'&group_nr='; ?>"+g);
		window.parent.OPS.location.replace("drg-ops301.php<?php echo URL_REDIRECT_APPEND.'&display='.$display.'&pn='.$pn.'&group_nr='; ?>"+g);
*/	}
}
function updateDisplay(g){
	document.ops_intern.group_nr.value=g;
	window.parent.ICD.location.replace("drg-icd10.php<?php echo URL_REDIRECT_APPEND.'&display='.$display.'&pn='.$pn.'&opnr='.$opnr.'&edit='.$edit.'&is_discharged='.$is_discharged.'&group_nr='; ?>"+g);
	window.parent.OPS.location.replace("drg-ops301.php<?php echo URL_REDIRECT_APPEND.'&display='.$display.'&pn='.$pn.'&opnr='.$opnr.'&edit='.$edit.'&is_discharged='.$is_discharged.'&group_nr='; ?>"+g);
}
function useThisGroup(g){
	document.ops_intern.mode.value="save_group";
	document.ops_intern.group_nr.value=g;
	document.ops_intern.submit();
}
function createNewGroupName()
{
	urlholder="drg-intern-create.php?sid=<?php echo "$sid&lang=$lang&pn=$pn&edit=$edit&is_discharged=$is_discharged&ln=$ln&fn=$fn&bd=$bd&opnr=$opnr&dept_nr=$dept_nr&oprm=$oprm&non_grouped=".($non_grouped?1:0) ?>";
	if(window.care2xOpenDrgModal){care2xOpenDrgModal(urlholder,'<?php echo $LDCreateInternDRGGroup ?>');}
	else{window.open(urlholder,"newgrp","width=790,height=540,menubar=no,resizable=yes,scrollbars=yes");}
}
function checkCreateNew(){
	/* No confirm() gate: it was the one step Create new had that
	   Search/Quicklist did not, and the button read as dead inside
	   the modal dialog. The create form itself is the confirmation;
	   nothing is saved until Save there. */
	createNewGroupName();
}
// -->
</script>

<?php
require($root_path.'include/core/inc_css_a_hilitebu.php');
?>
 <?php if($newsave) : ?>
 <script language="javascript" >
 //window.opener.location.href='drg-composite-start.php?sid=<?php echo "$sid&lang=$lang&pn=$pn&opnr=$opnr&edit=$edit&is_discharged=$is_discharged&ln=$ln&fn=$fn&bd=$bd&dept_nr=$dept_nr&oprm=$oprm&y=$y&m=$m&d=$d&display=composite&newsave=1" ?>';
//window.parent.opener.location.href='<?php echo "oploginput.php?sid=$sid&lang=$lang&mode=saveok&enc_nr=$pn&op_nr=$opnr&edit=$edit&is_discharged=$is_discharged&dept_nr=$dept_nr&saal=$oprm&pyear=$y&pmonth=$m&pday=$d" ?>';
</script>
<?php endif; ?>
</HEAD>

<BODY<?php if($display=="composite") echo ' class="care2x-drg-page"'; ?>
<?php if($display=="composite") echo 'topmargin=0 marginheight=0 leftmargin=0 marginwidth=0';
else  echo 'topmargin=2 marginheight=2';
?>
onLoad="if(window.focus) window.focus();<?php if(isset($saveok) && $saveok) echo 'updateDisplay(\''.$group_nr.'\');'; ?>" bgcolor="<?php echo $cfg['body_bgcolor']; ?>"
<?php if (!$cfg['dhtml']){ echo ' link='.$cfg['idx_txtcolor'].' alink='.$cfg['body_alink'].' vlink='.$cfg['idx_txtcolor']; } ?>>
<form name="ops_intern" action="drg-ops-intern.php" method="post">
<FONT    SIZE=2  FACE="verdana,Arial" >
<?php
if(isset($is_discharged) && $is_discharged){
?>
<table border=0 cellspacing=0 cellpadding=1 width="100%">
  <tr>
    <td bgcolor="red">&nbsp;<FONT    SIZE=2  FACE="verdana,Arial" color="#ffffff"><img <?php echo createComIcon($root_path,'warn.gif','0','absmiddle',TRUE); ?>> <b><?php echo $LDPatientIsDischarged; ?></b></font></td>
  </tr>
</table>
<?php
}

//echo "$ln, $fn ".formatDate2Local($bd,$date_format)." - $pn";
//if($opnr) echo" - OP# $opnr";
echo ($encounter['name_last']??'').", ".($encounter['name_first']??'')." ".(!empty($encounter['date_birth'])?formatDate2Local($encounter['date_birth'],$date_format):'')." - $pn";
if($opnr) echo" - OP# $opnr - $dept_nr OP $oprm";
?>
<?php if($display!="composite") : ?>
<a href="javascript:window.history.back()" ><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDBack','Back'),''); ?></a>

<b><?php echo $LDOps301 ?></b></font>&nbsp;
 <?php echo createCssButton($LDSearch4OPS301,"#",array('title'=>$LDSearch4OPS301,'onclick'=>"openOPSsearch('0');return false;")); ?>
 <?php echo createCssButton($LDQuickList,"#",array('title'=>$LDQuickList,'onclick'=>"openQuicklist('drg_intern');return false;")); ?>
<p>
<?php endif; ?>

<div class="care2x-drg-card">
<table border=0 width=100%>
  <tr>
    <td width=100% valign="top">
	<table border=0 cellpadding=1 cellspacing=1 width=100%>
		<tr class="care2x-drg-header">
 		<td align="center"><font size=2 color=#ffffff><b><?php echo $LDSelect ?></b></td>
 		<td width="15%"><font size=2 color=#ffffff><b><?php echo $LDOpsIntern ?></b></td>
 		<td ><font size=2 color=#ffffff><b><?php echo $LDOperation ?></b></td>
 		<td><font size=2 color=#ffffff><b><?php echo $LDOptions ?></b></td>
 		<td>&nbsp;</td>
   	</tr>

<?php
if(is_object($drg_rows)){
	$i=0;
	while($drg=$drg_rows->FetchRow()){


		echo '<tr class="';

		if($toggle) { echo 'wardlistrow2">'; $toggle=0;} else {echo 'wardlistrow1">'; $toggle=1;};

		echo '
				<td align="center"><font size=2><input type="radio" name="grp_nr" onClick="javascript:showItems(this,\''.$drg['group_nr'].'\')" ';
		if($group_nr==$drg['group_nr']) echo 'checked';

		echo '>
				</td>
				<td><font size=2>'.$drg['code'].'
				</td>
				<td><font size=2>'.$drg['description'].'
				</td>
				<td><font size=2>';
		if($non_grouped&&$edit) echo '
				<a href="javascript:useThisGroup(\''.$drg['group_nr'].'\')"><img '.createComIcon($root_path,'l_arrowgrnsm.gif','0','',TRUE).'> '.$LDUseToGroupItems.'</a>';
		echo '
				</td>
				<td>';
		if($edit){
			echo '<a href="#" class="care2x-drg-x" title="'.$LDDeleteEntry.'" aria-label="'.$LDDeleteEntry.'" onclick="deleteItem(\''.$drg['nr'].'\',\''.$drg['group_nr'].'\');return false;"><span aria-hidden="true">&times;</span></a>';
		}
		echo'</td>
				</tr>';
		$i++;
	}
}
if($non_grouped){
		echo '<tr class="hilite">';

		//if($toggle) { echo '#efefef>'; $toggle=0;} else {echo '#ffffff>'; $toggle=1;};
					echo '
					<td align="center"><font size=2><input type="radio" name="grp_nr" onClick="javascript:showItems(this,\'0\')"';
		if(!$group_nr) echo 'checked';
		echo '>
					</td>
					<td><font size=2 color="#ee0000">'.$LDQMarks.'
					</td>
					<td ><font size=2 color="#ee0000">'.$LDNonSpecifiedGroup.'</td>
					<td colspan=2>';
		if($edit) echo '<font size=2>
					<a href="javascript:openOPSsearch(\'1\')"><img '.createComIcon($root_path,'l_arrowgrnsm.gif','0','',TRUE).'> '.$LDSpecifyGroup.'</a> <a href="javascript:createNewGroupName()"><img '.createComIcon($root_path,'l_arrowgrnsm.gif','0','',TRUE).'> '.$LDCreateGroupName.'</a>';
		echo '
					</td>
					';
}


?>
	</table>
	</td>
	<?php if($display!='composite') { ?>
	 <td valign="top" class="care2x-drg-header"><font size=2 color=#ffffff>
	<a href="javascript:window.history.back()" ><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDBack','Back'),''); ?></a>
	</td>
	<?php }elseif($edit){ ?>
	 <td valign="top" class="care2x-drg-header"><font size=2 color=#ffffff>
	<div class="care2x-drg-actions">
	<?php echo createCssButton($LDSearch,"#",array('title'=>$LDSearch,'onclick'=>"openOPSsearch('0');return false;")); ?>
	<?php echo createCssButton($LDQuickList,"#",array('title'=>$LDQuickList,'onclick'=>"openQuicklist('drg_intern');return false;")); ?>
	<?php echo createCssButton($LDConvert2IcdOps,"#",array('title'=>$LDConvert2IcdOps,'onclick'=>"openRelatedCodes();return false;")); ?>
	<?php echo createCssButton($LDCreateNew,"#",array('title'=>$LDCreateNew,'onclick'=>"checkCreateNew();return false;")); ?>
	</div>
	</td>
	<?php }	 ?>
  </tr>
</table>
</div>
<input type="hidden" name="sid" value="<?php echo $sid ?>">
<input type="hidden" name="lang" value="<?php echo $lang ?>">
<input type="hidden" name="opnr" value="<?php echo $opnr ?>">
<input type="hidden" name="pn" value="<?php echo $pn ?>">
<input type="hidden" name="ln" value="<?php echo $ln ?>">
<input type="hidden" name="fn" value="<?php echo $fn ?>">
<input type="hidden" name="bd" value="<?php echo $bd ?>">
<input type="hidden" name="display" value="<?php echo $display ?>">
<input type="hidden" name="group_nr" value="<?php echo $group_nr ?>">
<input type="hidden" name="edit" value="<?php echo $edit ?>">
<input type="hidden" name="is_discharged" value="<?php echo $is_discharged ?>">
<input type="hidden" name="main_code" value="<?php echo $main_code??'' ?>">
<input type="hidden" name="mode" value="">

</form>
</FONT>
</FONT>
</BODY>
</HTML>
