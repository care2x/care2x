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
if (!$pn) {header("Location:".$root_path."language/".$lang."/lang_".$lang."_invalid-access-warning.php?mode=close"); exit;};

if(!isset($saveok)) $saveok=false;

define('LANG_FILE','drg.php');

require_once('drg_inc_local_user.php');

//$db->debug=true;

require_once($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'include/care_api_classes/class_drg.php');
$DRG_obj= new DRG($pn,$dept_nr);

if($saveok) {
	switch($target){
		case "drg_intern":
							$openerfile="drg-ops-intern.php";
							break;
		case "diagnosis":
							$openerfile="drg-icd10.php";
							break;
		case "procedure":
							$openerfile="drg-ops301.php";
							break;
		default:{header("Location:".$root_path."language/".$lang."/lang_".$lang."_invalid-access-warning.php?mode=close"); exit;};
	}
?>
 <script language="javascript" >
var _op=window.opener;try{if(!_op&&window.top&&window.top.__care2xDrgReturn)_op=window.top.__care2xDrgReturn;}catch(e){}
 if(_op)_op.location.href='<?php echo "$openerfile?sid=$sid&lang=$lang&pn=$pn&opnr=$opnr&edit=$edit&ln=$ln&fn=$fn&bd=$bd&group_nr=$group_nr&dept_nr=$dept_nr&oprm=$oprm&y=$y&m=$m&d=$d&display=composite&newsave=1" ?>';
 try{if(window.top&&window.top.__care2xDrgClose)window.top.__care2xDrgClose();else window.close();}catch(e){window.close();}
</script>
<?php

	exit;
}

switch($target){
	case 'drg_intern':
							$title=$LDCode;
							$rowcolor="#990000";
							$element="ops_intern_code";
							$searchfile="drg-ops-intern-search.php";
							break;
	case 'diagnosis':
							$title=$LDIcd10;
							$rowcolor="#0000aa";
							$element="icd_code";
							$searchfile="drg-icd10-search.php";
							$save_related=1;
							$element_related="related_icd";
							$hidselector='icd_px';
							break;
	case 'procedure':
							$title=$LDOps301;
							$rowcolor="#009900";
							$element="ops_code";
							$searchfile="drg-ops301-search.php";
							$save_related=1;
							$element_related="related_ops";
							$hidselector='ops_px';
							break;
	default:{header("Location:".$root_path."language/".$lang."/lang_".$lang."_invalid-access-warning.php?mode=close"); exit;};
}

$toggle=0;

$thisfile="drg-quicklist.php";

if(!isset($mode)) $mode='';
$linecount=0;
if($mode=='save')
{
	$itemselector='sel';
	include('includes/inc_drg_entry_save.php');
}else{
	if($qlist_obj=$DRG_obj->DeptQuicklist($target,$dept_nr)){
		$linecount=$DRG_obj->LastRecordCount();
	}
}
?>
<!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 3.0//EN" "html.dtd">
<?php html_rtl($lang); ?>
<HEAD>
<?php echo setCharSet(); ?>
 <TITLE><?php echo "$LDQuickList $title" ?></TITLE>
  <script language="javascript" src="../js/showhide-div.js">
</script>
  <script language="javascript">
<!--
function pruf(d)
{
	if((d.keyword.value=="")||(d.keyword.value==" ")) return false;
}
function subsearch(k)
{
	//window.location.href='drg-icd10-search.php?sid=<?php echo "sid=$sid&lang=$lang&pn=$pn&opnr=$opnr&edit=$edit&ln=$ln&fn=$fn&bd=$bd&dept=$dept&oprm=$oprm&display=$display" ?>&keyword='+k;
	document.searchdata.keyword.value=k;
	document.searchdata.submit();
}
function checkselect(d)
{
	var ret=false;
	var x=d.lastindex.value;
	for(i=0;i<x;i++)
	if(d["sel"+i].checked)
	{
		ret=true;
		break;
	}
	return ret;
}
// -->
</script>

  <?php
require($root_path.'include/core/inc_css_a_hilitebu.php');
?>

</HEAD>

<BODY class="care2x-drg-page"   onLoad="if(window.focus) window.focus();" bgcolor=<?php echo $cfg['body_bgcolor']; ?>
<?php if (!$cfg['dhtml']){ echo ' link='.$cfg['idx_txtcolor'].' alink='.$cfg['body_alink'].' vlink='.$cfg['idx_txtcolor']; } ?>>
<FONT    SIZE=3  FACE="Arial" color="#0d5c63">
<a class="care2x-modal-hide" href="javascript:window.close()"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>
<b><?php echo "$LDQuickList $title" ?></b>
<ul>

<p>

<form name="quicklist" onSubmit="return checkselect(this)" method="post">

<table border=0 cellpadding=0 cellspacing=0 width='100%'>
<tr class="care2x-drg-header">
<td width="20"></td>
<td><font face=arial size=2 color=#ffffff>&nbsp;<b><nobr><?php echo $title ?></nobr></b>&nbsp;</td>

<td><font face=arial size=2 color=#ffffff>&nbsp;&nbsp;&nbsp;<b><?php echo $LDDescription ?></b>
</td>

</tr>

<?php
function drawdata(&$data)
{
	global $toggle,$LDInclusive,$LDExclusive,$LDNotes,$LDRemarks,$LDExtraCodes,$LDAddCodes;
 	global $idx,$keyword,$showonly,$hidselector;

	echo '
	<tr class="';
	if($toggle) { echo 'wardlistrow2">';} else {echo 'wardlistrow1">'; };
	$toggle=!$toggle;
	echo '
	<td>';
	echo '<input type="checkbox" name="sel'.$idx.'" value="'.$data['nr'].'">
			<input type="hidden" name="'.$hidselector.$idx.'" value="'.$data['code_parent'].'">';
	$idx++;

	echo '
	</td>
	<td><font face=arial size=2><nobr>';
	echo $data['code'].'&nbsp;';
	echo '&nbsp;</nobr></td><td>&nbsp;';
	echo '<font face=arial size=2>';
	$parent_desc=trim((string)($data['parent_desc']??''));
	echo ($parent_desc!==''?$parent_desc.': ':'').'<b>'.$data['description'].'</b>&nbsp;';

	echo '</td>';
	echo '</tr>';
}

if ($linecount) {

	$idx=0;
	while($qlist=$qlist_obj->FetchRow()){
		drawdata($qlist);
		//$idx++;
	}
}
?>

</table>
<?php if($linecount>0) : ?>
<input type="hidden" name="lastindex" value="<?php echo $idx ?>">
<?php echo createCssSubmitButton($LDApplySelection); ?>
<input type="hidden" name="sid" value="<?php echo $sid; ?>">
<input type="hidden" name="lang" value="<?php echo $lang; ?>">
<input type="hidden" name="pn" value="<?php echo $pn; ?>">
<input type="hidden" name="opnr" value="<?php echo $opnr; ?>">
<input type="hidden" name="ln" value="<?php echo $ln; ?>">
<input type="hidden" name="fn" value="<?php echo $fn; ?>">
<input type="hidden" name="bd" value="<?php echo $bd; ?>">
<input type="hidden" name="dept_nr" value="<?php echo $dept_nr; ?>">
<input type="hidden" name="group_nr" value="<?php echo $group_nr; ?>">
<input type="hidden" name="edit" value="<?php echo $edit; ?>">
<input type="hidden" name="oprm" value="<?php echo $oprm; ?>">
<input type="hidden" name="display" value="<?php echo $display; ?>">
<input type="hidden" name="target" value="<?php echo $target; ?>">
<input type="hidden" name="mode" value="save">
<input type="hidden" name="quicklist" value="1">

</form>
<?php else : ?>
<p>
<img <?php echo createMascot($root_path,'mascot1_r.gif','0','bottom') ?> align="bottom"><?php echo $LDNoQuickList ?>
<p><font size=2><?php echo isset($LDQuickListEmptyHint)?$LDQuickListEmptyHint:'The quicklist builds itself from codes you save from search. It stays empty until the first code is saved, and search needs the ICD/OPS code catalog tables imported.'; ?></font></p>
<a href="<?php echo "$searchfile?sid=$sid&lang=$lang&pn=$pn&opnr=$opnr&edit=$edit&ln=$ln&fn=$fn&bd=$bd&dept_nr=$dept_nr&oprm=$oprm&display=$display&target=$target" ?>"><u><?php echo $LDClick2Search ?></u></a>
<p>
<a class="care2x-modal-hide" href="javascript:window.close()"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>
<?php endif ?>

</ul>
&nbsp;
</FONT>


</FONT>


</BODY>
</HTML>
