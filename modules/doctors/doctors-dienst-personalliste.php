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

# Default value for the maximum nr of rows per block displayed, define this to the value you wish
# In normal cases this value is derived from the db table "care_config_global" using the "pagin_insurance_list_max_block_rows" element.
define('MAX_BLOCK_ROWS',30);

$lang_tables[]='search.php';
$lang_tables[]='departments.php';
define('LANG_FILE','doctors.php');
if(($_SESSION['sess_user_origin'] ?? '')=='personell_admin'){
	$local_user='aufnahme_user';
	$bShowSearchEntry = FALSE;
	if(!isset($saved)||!$saved){
		$mode='search';
		$searchkey=$nr;
	}
	$breakfile=$root_path.'modules/personell_admin/personell_register_show.php'.URL_APPEND.'&target=personell_reg&personell_nr='.$nr;
}else{
	$local_user='ck_doctors_dienstplan_user';
	$breakfile='doctors.php'.URL_APPEND;
	$bShowSearchEntry = TRUE;
}
require_once($root_path.'include/core/inc_front_chain_lang.php');
$nr=(int)($nr ?? 0);
$retpath=(string)($retpath ?? '');
$toggle=0;
$full_en=(string)($full_en ?? '');
$assigned_pnrs=array();
# Stage 5: Add is gated on the server-side session (Stage 3 auth),
# not the legacy $local_user cookie which entry paths that skip the
# module passcheck never set.
$can_add=function_exists('care2x_session_authenticated')
	? care2x_session_authenticated()
	: !empty($_SESSION['sess_login_userid']);

# Check for the department nr., else show department selector
if(!isset($dept_nr)||!$dept_nr){
	if($cfg['thispc_dept_nr']){
		$dept_nr=$cfg['thispc_dept_nr'];
	}else{
		header('Location:doctors-select-dept.php'.URL_REDIRECT_APPEND.'&target=plist&retpath='.rawurlencode($retpath));
		exit;
	}
}

$ipath = $ipath ?? '';
$retpath = $retpath ?? '';
$thisfile=basename(__FILE__);

# Load the department list with oncall doctors
require_once($root_path.'include/care_api_classes/class_department.php');
$dept_obj=new Department;
$dept_obj->preloadDept($dept_nr);
$dept_nr=(int)$dept_nr;
$dept_list=$dept_obj->getAllMedical();
if(!is_array($dept_list)) $dept_list=array();
# Load the dept doctors
require_once($root_path.'include/care_api_classes/class_personell.php');
$pers_obj=new Personell;
$doctors=$pers_obj->getDoctorsOfDept($dept_nr);
# Load global values
$GLOBAL_CONFIG=array();
require_once($root_path.'include/care_api_classes/class_globalconfig.php');
$glob_obj=new GlobalConfig($GLOBAL_CONFIG);
$glob_obj->getConfig('personell_%');

# Set color values for the search mask
$searchmask_bgcolor='#f3f3f3';
$searchprompt=$LDEntryPrompt;
$entry_block_bgcolor='#fff3f3';
$entry_border_bgcolor='#6666ee';
$entry_body_bgcolor='#ffffff';

if(!isset($searchkey)) $searchkey='';
if(!isset($mode)) $mode='';

if(!empty($ipath)){
	switch($ipath)
	{
		case 'menu': $breakfile="doctors.php".URL_APPEND; break;
		case 'qview': $breakfile="doctors.php".URL_APPEND; break;
		case 'plan': $breakfile="doctors.php".URL_APPEND; break;
		default: $breakfile="doctors.php".URL_APPEND;
	}
}

$append='&retpath='.rawurlencode($retpath).'&ipath='.rawurlencode((string)$ipath);

# Initialize page�s control variables
if($mode=='paginate'){
	$searchkey=($_SESSION['sess_searchkey'] ?? '');
	//$searchkey='USE_SESSION_SEARCHKEY';
	//$mode='search';
}else{
	# Reset paginator variables
	$pgx=0;
	$totalcount=0;
	$odir='ASC';
	$oitem='name_last';
}
# Stage 5: sort item/direction reach the Personell search SQL;
# allowlist them here (class_personell is outside this sweep).
if(!isset($oitem)||!in_array($oitem,array('nr','sex','name_last','name_first','date_birth','job_function_title'),true)) $oitem='name_last';
if(!isset($odir)||!in_array(strtoupper((string)$odir),array('ASC','DESC'),true)) $odir='ASC';
	else $odir=strtoupper((string)$odir);
$pgx=isset($pgx)?max(0,(int)$pgx):0;
$totalcount=isset($totalcount)?(int)$totalcount:0;
# Paginator object
require_once($root_path.'include/care_api_classes/class_paginator.php');
$pagen=new Paginator($pgx,$thisfile,($_SESSION['sess_searchkey'] ?? ''),$root_path);


# Get the max nr of rows from global config
$glob_obj->getConfig('pagin_personell_search_max_block_rows');
if(empty($GLOBAL_CONFIG['pagin_personell_search_max_block_rows'])) $pagen->setMaxCount(MAX_BLOCK_ROWS); # Last resort, use the default defined at the start of this page
	else $pagen->setMaxCount($GLOBAL_CONFIG['pagin_personell_search_max_block_rows']);


# Load date formatter
require_once($root_path.'include/core/inc_date_format_functions.php');
# Check mode
if($mode=='search'||$mode=='paginate'){
	# Convert other wildcards
	$searchkey=strtr((string)$searchkey,'*?','%_');
	# Save the search keyword for eventual pagination routines
	if($mode=='search') $_SESSION['sess_searchkey']=$searchkey;

	$search_result=$pers_obj->searchLimitPersonellBasicInfo($searchkey,$pagen->MaxCount(),$pgx,$oitem,$odir);
	//echo $pers_obj->getLastQuery();
	# Get the resulting record count
	$linecount=$pers_obj->LastRecordCount();
	//$linecount=$address_obj->LastRecordCount();
	$pagen->setTotalBlockCount($linecount);
	# Count total available data
	if(isset($totalcount) && $totalcount){
		$pagen->setTotalDataCount($totalcount);
	}else{
		@$pers_obj->searchPersonellBasicInfo($searchkey,''); # The second param is empty to prevent sorting
		$totalcount=$pers_obj->LastRecordCount();
		$pagen->setTotalDataCount($totalcount);
	}
	$pagen->setSortItem($oitem);
	$pagen->setSortDirection($odir);
}

# Load the common icons
$img_options_contact=createComIcon($root_path,'violet_phone.gif','0');
$img_options_delete=createComIcon($root_path,'delete2.gif','0');

# Prepare page title
 $sTitle = "$LDDocsList :: ";
 $LDvar=$dept_obj->LDvar();
 if($LDvar!=='' && isset(${$LDvar}) && ${$LDvar}) $sTitle = $sTitle.${$LDvar};
   else $sTitle = $sTitle.care2x_h($dept_obj->FormalName());

# Start Smarty templating here
 /**
 * LOAD Smarty
 */

 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('common');

# Title in toolbar
 $smarty->assign('sToolbarTitle',$sTitle);

 # href for return button
 $smarty->assign('pbBack',$breakfile);

 # href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('docs_personallist_edit.php')");

 # href for close button
 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('sWindowTitle',$sTitle);

  # Body onLoad javascript
 $smarty->assign('sOnLoadJs','onLoad="document.searchform.searchkey.focus()"');

 # Collect extra javascript

 ob_start();

?>

<script language="javascript">
<!--
  var urlholder;
function popinfo(l,d){
	urlholder="doctors-dienstplan-popinfo.php<?php echo URL_REDIRECT_APPEND ?>&nr="+encodeURIComponent(l)+"&dept_nr="+encodeURIComponent(d);
	infowin=window.open(urlholder,"dienstinfo","width=400,height=300,menubar=no,resizable=yes,scrollbars=yes");
}
function deleteItem(nr){
	if(confirm(<?php echo json_encode((string)($LDSureToDeleteEntry ?? ''),JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_TAG|JSON_HEX_AMP); ?>)){
		document.getElementById('doctors_delete_item_nr').value=nr;
		document.getElementById('doctors_delete_form').submit();
	}
}
}
-->
</script>

<script language="javascript">
<?php require($root_path.'include/core/inc_checkdate_lang.php'); ?>
</script>

<?php

 $sTemp=ob_get_contents();
 ob_end_clean();
 $smarty->append('JavaScript',$sTemp);

 # Buffer form

 ob_start();

?>

<ul>
<form id="doctors_delete_form" method="post" action="doctors-list-add.php" style="display:none">
<input type="hidden" name="mode" value="delete">
<input type="hidden" id="doctors_delete_item_nr" name="item_nr" value="">
<input type="hidden" name="dept_nr" value="<?php echo (int)$dept_nr; ?>">
<input type="hidden" name="retpath" value="<?php echo care2x_h($retpath); ?>">
<input type="hidden" name="ipath" value="<?php echo care2x_h($ipath); ?>">
<input type="hidden" name="sid" value="<?php echo care2x_h($sid); ?>">
<input type="hidden" name="lang" value="<?php echo care2x_h($lang); ?>">
</form>
<p><br>
<font face="arial,verdana,helvetica" size=2>
<?php
if(is_object($doctors) && $doctors->RecordCount()){
	# Preload  common icon images
	$img_male=createComIcon($root_path,'spm.gif','0');
	$img_female=createComIcon($root_path,'spf.gif','0');
?>
<table border=0  bgcolor="#6f6f6f" cellspacing=0 cellpadding=0>
  <tr>
    <td>

	<table border=0  cellspacing=1>
  	<tr bgcolor="#cfcfcf" >
    <td  align=center class="v13" colspan=3><nobr>&nbsp;</nobr></td>
    <td  align=center class="v13" colspan=3><nobr>&nbsp;<?php echo $LDFamilyName; ?></nobr></td>
    <td  align=center class="v13" colspan=2><font><nobr>&nbsp;<?php echo $LDGivenName; ?></nobr></td>
<!--     <td  align=center  class="v13" colspan=2><font><nobr>&nbsp;<?php echo $LDDateOfBirth; ?></nobr></td>
 -->    <td  align=center  class="v13" colspan=2><nobr>&nbsp;<?php echo $LDFunction; ?></nobr></td>
    <td  align=center  class="v13" colspan=2><nobr>&nbsp;<?php echo $LDMoreInfo; ?></nobr></td>
    <td  align=center  class="v13" colspan=2><nobr>&nbsp;</nobr></td>
  	</tr>

	<?php
		while($row=$doctors->FetchRow()){
			$assigned_pnrs[]=(int)($row['personell_nr'] ?? 0);
	?>
  	<tr bgcolor="#ffffff">
    <td  class="v13" colspan=3><nobr>&nbsp;
	<?php
		switch($row['sex'] ?? ''){
			case 'f': echo '<img '.$img_female.'>'; break;
			case 'm': echo '<img '.$img_male.'>'; break;
			default: echo '&nbsp;'; break;
		}
	?></nobr></td>
    <td  class="v13" colspan=3><nobr>&nbsp;<?php echo care2x_h($row['name_last'] ?? ''); ?></nobr></td>
    <td  class="v13" colspan=2><nobr><font >&nbsp;<?php echo care2x_h($row['name_first'] ?? ''); ?></nobr></td>
<!--     <td  class="v13" colspan=2><font>&nbsp;<?php echo formatDate2Local($row['date_birth'],$date_format); ?></td>
 -->    <td  class="v13" colspan=2><nobr>&nbsp;<?php echo care2x_h($row['job_function_title'] ?? ''); ?></nobr></td>
    <td  class="v13" colspan=2>&nbsp;<?php echo '
						&nbsp;
							<a href="javascript:popinfo('.(int)($row['personell_nr'] ?? 0).','.(int)$dept_nr.')" title="'.care2x_h($LDContactInfo).'">
							<img '.$img_options_contact.' alt="'.care2x_h($LDShowData).'"></a>&nbsp;';	 ?></td>
	<td><a href="javascript:deleteItem(<?php echo (int)($row['nr'] ?? 0); ?>)" title="<?php echo care2x_h($LDDelete); ?>">
							<img <?php echo $img_options_delete.' alt="'.care2x_h($LDDelete).'"'; ?>></a>&nbsp</td>


	</tr>

	<?php
	}
	?>

  	</table>

  </td>
  </tr>
</table>
<?php
}else{
 echo '
 	<table border=0>
    <tr>
      <td><img '.createMascot($root_path,'mascot1_r.gif','0','left').'  ></td>
      <td><font face="verdana,arial" size=3><b>'.$LDNoPersonList.'</b></td>
    </tr>
  </table>';
}

if($bShowSearchEntry){

?>
<hr>
<font face="arial,verdana,helvetica" size=3 color="#990000"><b><?php echo "$LDAddDoctorToList $LDPlsSearchDoctor"; ?></b></font>
	<table border=0 cellpadding=10 bgcolor="<?php echo care2x_h($entry_border_bgcolor) ?>">
     <tr>
       <td>
	   <?php

           // include($root_path.'include/core/inc_patient_searchmask.php');
            include($root_path.'include/core/inc_searchmask.php');

	   ?>
		</td>
    </tr>
   </table>
<?php

}

if($mode=='search'||$mode=='paginate'){
	if($bShowSearchEntry){
		if ($linecount) echo str_replace("~nr~",$totalcount,$LDSearchFound).' '.$LDShowing.' '.$pagen->BlockStartNr().' '.$LDTo.' '.$pagen->BlockEndNr().'.';
			else echo str_replace('~nr~','0',$LDSearchFound);
	}

	if (is_object($pers_obj) && $linecount) {

		# Load the common icons
		//$img_options_add=createComIcon($root_path,'add.gif','0');
		$img_options_add=createLDImgSrc($root_path,'add2list_sm.gif','0');
		$img_male=createComIcon($root_path,'spm.gif','0','',TRUE);
		$img_female=createComIcon($root_path,'spf.gif','0','',TRUE);

	echo '<p>
			<table border=0 cellpadding=2 cellspacing=1>
			<tr class="wardlisttitlerow">';

?>
     <td>
	  <?php echo $pagen->makeSortLink($LDPersonellNr,'nr',$oitem,$odir,$append);  ?></td>
     <td>
	  <?php echo $pagen->makeSortLink($LDSex,'sex',$oitem,$odir,$append);  ?></td>
      <td>
	  <?php echo $pagen->makeSortLink($LDFamilyName,'name_last',$oitem,$odir,$append);  ?></td>
      <td>
	  <?php echo $pagen->makeSortLink($LDGivenName,'name_first',$oitem,$odir,$append);  ?></td>
      <td>
	  <?php echo $pagen->makeSortLink($LDDateOfBirth,'date_birth',$oitem,$odir,$append);  ?></td>
      <td>
	  <?php echo $pagen->makeSortLink($LDFunction,'job_function_title',$oitem,$odir,$append);  ?></td>

    <td  background="<?php echo createBgSkin($root_path,'tableHeaderbg.gif'); ?>"  align=center><font face=arial size=2 color="#ffffff"><b><?php echo $LDAdd; ?></td>
    <td background="<?php echo createBgSkin($root_path,'tableHeaderbg.gif'); ?>" ><font face=arial size=2 color="#ffffff"><b><?php echo $LDMoreInfo; ?></td>

<?php
					echo"</tr>";

					while(is_object($search_result) && ($row=$search_result->FetchRow()))
					{
						echo "
							<tr class=";
						if($toggle) { echo "wardlistrow2>"; $toggle=0;} else {echo "wardlistrow1>"; $toggle=1;};
						echo"<td>";
                        echo '&nbsp;'.((int)($row['nr'] ?? 0)+(int)($GLOBAL_CONFIG['personell_nr_adder'] ?? 0));
                        echo "</td><td>";

						switch($row['sex'] ?? ''){
							case 'f': echo '<img '.$img_female.'>'; break;
							case 'm': echo '<img '.$img_male.'>'; break;
							default: echo '&nbsp;'; break;
						}

						echo"</td><td>";
						echo "&nbsp;".care2x_h(ucfirst((string)($row['name_last'] ?? '')));
                        echo "</td>";
						echo"<td>";
						echo "&nbsp;".care2x_h(ucfirst((string)($row['name_first'] ?? '')));
                        echo "</td>";
						echo"<td>";
						echo "&nbsp;".care2x_h(formatDate2Local($row['date_birth'] ?? '',$date_format));
                        echo "</td>";
						echo"<td>";
						echo "&nbsp;".care2x_h(ucfirst((string)($row['job_function_title'] ?? '')));
                        echo "</td>";

					    echo '<td>&nbsp;';
					    if($can_add && !in_array((int)($row['nr'] ?? 0),$assigned_pnrs,true)) echo '
							<form method="post" action="doctors-list-add.php" style="display:inline">
							<input type="hidden" name="mode" value="save">
							<input type="hidden" name="nr" value="'.(int)($row['nr'] ?? 0).'">
							<input type="hidden" name="dept_nr" value="'.(int)$dept_nr.'">
							<input type="hidden" name="retpath" value="'.care2x_h($retpath).'">
							<input type="hidden" name="ipath" value="'.care2x_h($ipath).'">
							<input type="hidden" name="sid" value="'.care2x_h($sid).'">
							<input type="hidden" name="lang" value="'.care2x_h($lang).'">
							<button type="submit" title="'.care2x_h($LDAddDoctorToList).'" style="background:none;border:none;padding:0;cursor:pointer"><img '.$img_options_add.' alt="'.care2x_h($LDShowData).'"></button>
							</form>&nbsp;';

                       if($full_en!=='' && !file_exists($root_path.'cache/barcodes/en_'.$full_en.'.png'))
		     	       {
		               echo "<img src='".$root_path."classes/barcode/image.php?code=".rawurlencode($full_en)."&style=68&type=I25&width=180&height=50&xres=2&font=5&label=2&form_file=en' border=0 width=0 height=0>";
		               }
						echo '</td>';
						echo '
						<td align=center>&nbsp;
							<a href="javascript:popinfo('.(int)($row['nr'] ?? 0).','.(int)$dept_nr.')" title="'.care2x_h($LDContactInfo).'">
							<img '.$img_options_contact.' alt="'.care2x_h($LDShowData).'"></a>&nbsp;</td>';
						echo '</tr>';

					}
					echo '
						<tr><td colspan=7>'.$pagen->makePrevLink($LDPrevious,$append).'</td>
						<td align=right>'.$pagen->makeNextLink($LDNext,$append).'</td>
						</tr>
						</table>';
					if($linecount>$pagen->MaxCount())
					{
					    # Set the appending nr for the searchform
					    $searchform_count=2;
					?>
			<p>
		 <table border=0 cellpadding=10 bgcolor="<?php echo care2x_h($entry_border_bgcolor) ?>">
     <tr>
       <td>
	   <?php
            include($root_path.'include/core/inc_patient_searchmask.php');
	   ?>
</td>
     </tr>
   </table>
					<?php
					}
	}
}
?>
<hr>
<form action="<?php echo care2x_h($thisfile) ?>" name="deptform">
<?php echo $LDChgDept ?>
<select name="dept_nr" >
<?php
foreach($dept_list as $x => $v)
	{
		echo '
		<option value="'.(int)($v['nr'] ?? 0).'" ';
		if($dept_nr==($v['nr'] ?? '')) echo 'selected';
		echo '>';
		if(!empty($v['LD_var']) && isset(${$v['LD_var']}) && ${$v['LD_var']}) echo ${$v['LD_var']};
			else echo care2x_h($v['name_formal'] ?? '');
		echo '</option>';
	}?>
</select>
<input type="hidden" name="sid" value="<?php echo care2x_h($sid ?? '') ?>">
<input type="hidden" name="lang" value="<?php echo care2x_h($lang ?? '') ?>">
<input type="hidden" name="retpath" value="<?php echo care2x_h($retpath ?? '') ?>">
<input type="hidden" name="ipath" value="<?php echo care2x_h($ipath ?? '') ?>">
<input type="hidden" name="pmonth" value="<?php echo care2x_h($pmonth ?? '') ?>">
<input type="hidden" name="pyear" value="<?php echo care2x_h($pyear ?? '') ?>">
<input type="hidden" name="nr" value="<?php echo care2x_h($nr ?? '') ?>">
<input type="submit" value="<?php echo care2x_h($LDChange) ?>">
</form>

<p>
<a href="<?php echo care2x_h($breakfile) ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel'),''); ?></a>

</ul>

<?php

$sTemp = ob_get_contents();
 ob_end_clean();

# Assign the submenu to the mainframe center block

 $smarty->assign('sMainFrameBlockData',$sTemp);

 /**
 * show Template
 */
 $smarty->display('common/mainframe.tpl');

?>
