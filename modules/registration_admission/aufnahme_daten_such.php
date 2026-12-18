<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System beta 2.0.1 - 2004-07-04
* GNU General Public License
* Copyright 2002,2003,2004,2005,2006 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/

# Default value for the maximum nr of rows per block displayed, define this to the value you wish
# In normal cases this value is derived from the db table "care_config_global" using the "pagin_insurance_list_max_block_rows" element.
///$db->debug=true;

define('MAX_BLOCK_ROWS',30);

define('LANG_FILE','aufnahme.php');
$local_user='aufnahme_user';
require($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'include/core/inc_date_format_functions.php');
require_once($root_path.'language/'.$lang.'/lang_'.$lang.'_aufnahme.php');

$thisfile=basename(__FILE__);
$toggle=0;

if(($_COOKIE['ck_login_logged'.$sid] ?? '')) $breakfile=$root_path.'main/startframe.php'.URL_APPEND;
	else $breakfile='aufnahme_pass.php'.URL_APPEND.'&target=entry';

# Set value for the search mask
$searchprompt=$LDEntryPrompt;

# Special case for direct access from patient listings
# If forward nr ok, use it as searchkey
if(isset($fwd_nr) && $fwd_nr&&is_numeric($fwd_nr)){
	$searchkey=$fwd_nr;
	$mode='search';
}else{
	if(!isset($searchkey)) $searchkey='';
}

if(!isset($mode)) $mode='';

// Initialize page's control variables
if($mode=='paginate'){
	# sess_searchkey is shared across search pages with different
	# meanings (raw key here, SQL elsewhere): only reuse our own.
	$searchkey=(($_SESSION['sess_searchkey_owner'] ?? '')==='aufnahme_daten_such.php')
		? ($_SESSION['sess_searchkey'] ?? '') : '';
}else{
	# Reset paginator variables
	$pgx=0;
	$totalcount=0;
	$odir='';
	$oitem='';
}
#Load and create paginator object
require_once($root_path.'include/care_api_classes/class_paginator.php');
$pagen=new Paginator($pgx,$thisfile,($_SESSION['sess_searchkey'] ?? ''),$root_path,'ASC', 'name_last');

if(isset($mode)&&($mode=='search'||$mode=='paginate')&&isset($searchkey)&&($searchkey)){

	include_once($root_path.'include/core/inc_date_format_functions.php');

	//$db->debug=true;

	if($mode!='paginate'){
		$_SESSION['sess_searchkey']=$searchkey;
		$_SESSION['sess_searchkey_owner']='aufnahme_daten_such.php';
		$_SESSION['sess_searchkey_params']=array();
	}
	# Stage 5 LIKE policy: values are bound, so quotes cannot break
	# out. The intentional user wildcards * and ? (translated to
	# % and _ below, as before) and directly typed %/_ stay live
	# wildcards, preserving search behaviour; backslash is escaped
	# so it matches literally instead of escaping the next char.
	$like_esc=function($v){ return str_replace('\\','\\\\',(string)$v); };
	$sql_params=array();
	# ORDER BY identifiers cannot be bound: allowlist, else default.
	if(!in_array($oitem ?? '',array('encounter_nr','sex','name_last','name_first','date_birth','addr_zip'),true)) $oitem='';
	$odir=strtoupper((string)($odir ?? ''));
	if(!in_array($odir,array('ASC','DESC'),true)) $odir='';
		# convert * and ? to % and &
		$searchkey=strtr($searchkey,'*?','%_');

		$GLOBAL_CONFIG=array();
		include_once($root_path.'include/care_api_classes/class_globalconfig.php');
		$glob_obj=new GlobalConfig($GLOBAL_CONFIG);

		# Get the max nr of rows from global config
		$glob_obj->getConfig('pagin_patient_search_max_block_rows');
		if(empty($GLOBAL_CONFIG['pagin_patient_search_max_block_rows'])) $pagen->setMaxCount(MAX_BLOCK_ROWS); # Last resort, use the default defined at the start of this page
			else $pagen->setMaxCount($GLOBAL_CONFIG['pagin_patient_search_max_block_rows']);

	   	$searchkey=trim($searchkey);
		$suchwort=$searchkey;

		if(is_numeric($suchwort)) {

            $suchwort=(int) $suchwort;
			$numeric=1;

			if(empty($oitem)) $oitem='encounter_nr';
			if(empty($odir)) $odir='DESC'; # default, latest pid at top

			$sql2=" WHERE ( enc.encounter_nr=?  OR enc.encounter_nr $sql_LIKE ? )";
			$sql_params=array($suchwort,'%.'.$suchwort);
	    } else {
			# Try to detect if searchkey is composite of first name + last name
			if(stristr($searchkey,',')){
				$lastnamefirst=TRUE;
			}else{
				$lastnamefirst=FALSE;
			}

			$searchkey=strtr($searchkey,',',' ');
			$cbuffer=explode(' ',$searchkey);
			$numeric=0;

			# Remove empty variables
			for($x=0;$x<sizeof($cbuffer);$x++){
				$cbuffer[$x]=trim($cbuffer[$x]);
				if($cbuffer[$x]!='') $comp[]=$cbuffer[$x];
			}

			# Arrange the values, ln= lastname, fn=first name, bd = birthday
			if($lastnamefirst){
				if (isset($comp[1])) $fn=$comp[1];
				if (isset($comp[0])) $ln=$comp[0];
				if (isset($comp[2])) $bd=$comp[2];
			}else{
				if (isset($comp[0])) $fn=$comp[0];
				if (isset($comp[1])) $ln=$comp[1];
				if (isset($comp[2])) $bd=$comp[2];
			}

			if(empty($oitem)) $oitem='name_last';

			# Check the size of the comp
			if(sizeof($comp)>1){
				$sql2=" WHERE ( reg.name_last $sql_LIKE ? AND reg.name_first $sql_LIKE ?)";
				$sql_params=array($like_esc(strtr($ln,'+',' ')).'%',$like_esc(strtr($fn,'+',' ')).'%');
				if($bd){
					$stddate=formatDate2STD($bd,$date_format);
					if(!empty($stddate)){
						$sql2.=" AND (reg.date_birth = ? OR reg.date_birth $sql_LIKE ?)";
						$sql_params[]=$stddate; $sql_params[]='%'.$like_esc($bd).'%';
					}
				}

				if(empty($odir)) $odir='DESC'; # default, latest birth at top

			}else{

				$sql2=" WHERE (reg.name_last $sql_LIKE ? OR reg.name_first $sql_LIKE ?";
				$sql_params=array($like_esc(strtr($suchwort,'+',' ')).'%',$like_esc(strtr($suchwort,'+',' ')).'%');
				$bufdate=formatDate2STD($suchwort,$date_format,array('-','.','/',':',','));
				if(!empty($bufdate)){
					$sql2.= " OR reg.date_birth $sql_LIKE ?"; $sql_params[]=$like_esc($bufdate);
				}
				$sql2.=")";
				if(empty($odir)) $odir='ASC'; # default, ascending alphabetic
			}
		}

    	//gjergji - hide patient info of other departements
/*    	if(isset($_SESSION['department_nr']) && $_SESSION['department_nr'] != '' ) {
    		$cond.=" AND ( ";
    		foreach($_SESSION['department_nr'] as $key=>$val) {
    			$tmp .= "enc.current_dept_nr = " . $val . " OR ";

    		}
    		$cond .= substr($tmp,0,-4) ;
    		$cond .= " ) "	;
    	}
		$sql2 .= $cond;*/
		//end : gjergji

			$sql2.=" AND enc.pid=reg.pid
					  AND (enc.encounter_status <> 'cancelled' OR enc.encounter_status IS NULL)
					  AND enc.is_discharged=0
					  AND enc.status NOT IN ('void','hidden','inactive','deleted')  ORDER BY ";

			# Filter if it is personnel nr
			if($oitem=='encounter_nr') $sql2.='enc.'.$oitem.' '.$odir;
				else $sql2.='reg.'.$oitem.' '.$odir;


			$dbtable='FROM care_encounter as enc,care_person as reg ';

			$sql='SELECT enc.encounter_nr, enc.encounter_class_nr, enc.is_discharged,
								reg.name_last, reg.name_first, reg.date_birth, reg.addr_zip,reg.sex '.$dbtable.$sql2;
			//echo $sql;

			if($ergebnis=$db->SelectLimit($sql,$pagen->MaxCount(),$pagen->BlockStartIndex(),$sql_params))
       		{
				if ($linecount=$ergebnis->RecordCount())
				{
					if(($linecount==1) && $numeric&&$mode=='search')
					{
						$zeile=$ergebnis->FetchRow();
						header('Location:aufnahme_daten_zeigen.php'.URL_REDIRECT_APPEND.'&from=such&encounter_nr='.$zeile['encounter_nr'].'&target=search');
						exit;
					}

					$pagen->setTotalBlockCount($linecount);

					# If more than one count all available
					if(isset($totalcount) && $totalcount){
						$pagen->setTotalDataCount($totalcount);
					}else{
						# Count total available data
						if($dbtype=='mysqli' ){
							$sql='SELECT COUNT(enc.encounter_nr) AS "count" '.$dbtable.$sql2;
						}else{
							$sql='SELECT * '.$dbtable.$sql2;
						}

						if($result=$db->Execute($sql,$sql_params)){
							if ($totalcount=$result->RecordCount()) {
								if($dbtype=='mysqli'){
									$rescount=$result->FetchRow();
    									$totalcount=$rescount['count'];
								}
    							}
						}
						$pagen->setTotalDataCount($totalcount);
					}
					# Set the sort parameters
					$pagen->setSortItem($oitem);
					$pagen->setSortDirection($odir);
				}

			}
			 else {echo "<p>$LDDbNoRead";};
}

# Start Smarty templating here
 /**
 * LOAD Smarty
 */
 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('common');
 require_once($root_path.'include/core/inc_default_smarty_values.php');

# Title in the toolbar
 //$smarty->assign('sToolbarTitle',$LDPatientSearch);
 $smarty->assign('sTitleImage','<img '.createComIcon($root_path,'search_glass.gif','0').'>');

 $smarty->assign('sPretext', '');
 $smarty->assign('sToolbarTitle',"$LDAdmission :: $LDSearch");

 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('title',$LDPatientSearch);

 # href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('admission_how2search.php',".care2x_h(json_encode((string)($from ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)).")");

  # Onload Javascript code
 $smarty->assign('sOnLoadJs','onLoad="if(window.focus) window.focus();document.searchform.searchkey.select();"');

 # Hide the return button
 $smarty->assign('pbBack',FALSE);

#
# Load the tabs
#
$target='search';
$parent_admit = TRUE;
include('./gui_bridge/default/gui_tabs_patadmit.php');

#
# Prepare the javascript validator
#
if(!isset($searchform_count) || !$searchform_count){
	$smarty->assign('sJSFormCheck','<script language="javascript">
	<!--
		function chkSearch(d){
			if((d.searchkey.value=="") || (d.searchkey.value==" ")){
				d.searchkey.focus();
				return false;
			}else	{
				return true;
			}
		}
	// -->
	</script>');
}

#
# Prepare the form params
#
$sTemp = 'method="post" name="searchform';
if(isset($searchform_count)) $sTemp = $sTemp."_".(int)$searchform_count;
$sTemp = $sTemp.'" onSubmit="return chkSearch(this)"';
if(isset($search_script) && $search_script!='') $sTemp = $sTemp.' action="'.care2x_h($search_script).'"';
$smarty->assign('sFormParams',$sTemp);
$smarty->assign('searchprompt',$searchprompt);

#
# Prepare the hidden inputs
#
if (!isset($noresize)) $noresize='';
if (!isset($user_origin)) $user_origin='';
if (!isset($origin)) $origin='';
if (!isset($retpath)) $retpath='';
if (!isset($aux1)) $aux1='';
if (!isset($ipath)) $ipath='';
$smarty->assign('sHiddenInputs',createCssSubmitButton($LDSearch).'
		<input type="hidden" name="sid" value="'.$sid.'">
		<input type="hidden" name="lang" value="'.$lang.'">
		<input type="hidden" name="noresize" value="'.care2x_h($noresize).'">
		<input type="hidden" name="target" value="'.care2x_h($target).'">
		<input type="hidden" name="user_origin" value="'.care2x_h($user_origin).'">
		<input type="hidden" name="origin" value="'.care2x_h($origin).'">
		<input type="hidden" name="retpath" value="'.care2x_h($retpath).'">
		<input type="hidden" name="aux1" value="'.care2x_h($aux1).'">
		<input type="hidden" name="ipath" value="'.care2x_h($ipath).'">
		<input type="hidden" name="mode" value="search">');

$smarty->assign('sCancelButton',createCssButton($LDCancel,'patient.php'.URL_APPEND.'&target=search',array('title'=>$LDCancelClose)));
$smarty->assign('LDIncludeFirstName',$LDIncludeFirstName);
$smarty->assign('sCheckBoxFirstName','<input type="checkbox" name="firstname_too" '.$sTemp.'>');
if($mode=='search'||$mode=='paginate'){

	if ($linecount) $smarty->assign('LDSearchFound',str_replace("~nr~",$totalcount,$LDSearchFound).' '.$LDShowing.' '.$pagen->BlockStartNr().' '.$LDTo.' '.$pagen->BlockEndNr().'.');
		else $smarty->assign('LDSearchFound',str_replace('~nr~','0',$LDSearchFound));

	if ($linecount) {

		$smarty->assign('bShowResult',TRUE);

		# Load the common icons and images
		$img_options=createCssButton(care2xLangLabel($root_path,$lang,'actions','LDYesThisOne','Yes, this one'),'',array('title'=>($LDShowData ?? '')));
		$img_male=createComIcon($root_path,'spm.gif','0');
		$img_female=createComIcon($root_path,'spf.gif','0');
		$targetappend = '';

		$smarty->assign('LDCaseNr',$pagen->makeSortLink($LDCaseNr,'encounter_nr',$oitem,$odir,$targetappend));
		$smarty->assign('LDSex',$pagen->makeSortLink($LDSex,'sex',$oitem,$odir,$targetappend));
		$smarty->assign('LDLastName',$pagen->makeSortLink($LDLastName,'name_last',$oitem,$odir,$targetappend));
		$smarty->assign('LDFirstName',$pagen->makeSortLink($LDFirstName,'name_first',$oitem,$odir,$targetappend));
		$smarty->assign('LDBday',$pagen->makeSortLink($LDBday,'date_birth',$oitem,$odir,$targetappend));
		$smarty->assign('LDZipCode',$pagen->makeSortLink($LDZipCode,'addr_zip',$oitem,$odir,$targetappend));
		$smarty->assign('LDOptions',$LDOptions);

		$sTemp = '';
		while($zeile=$ergebnis->FetchRow()){

			$full_en=$zeile['encounter_nr'];

			$smarty->assign('toggle',$toggle);
			$toggle = !$toggle;

			$smarty->assign('sCaseNr',(int)($full_en));

			if($zeile['encounter_class_nr']==2){
				$smarty->assign('sOutpatientIcon','<img '.createComIcon($root_path,'redflag.gif').'>');
				$smarty->assign('LDAmbulant',$LDAmbulant);
			}else{
				$smarty->assign('sOutpatientIcon','');
				$smarty->assign('LDAmbulant','');
			}

			switch(strtolower($zeile['sex'])){
				case 'f': $smarty->assign('sSex','<img '.$img_female.'>'); break;
				case 'm': $smarty->assign('sSex','<img '.$img_male.'>'); break;
				default: $smarty->assign('sSex','&nbsp;'); break;
			}
			$smarty->assign('sLastName',care2x_h(ucfirst($zeile['name_last'])));
			$smarty->assign('sFirstName',care2x_h(ucfirst($zeile['name_first'])));

			#
			# If person is dead show a black cross
			#
			if(isset($zeile['death_date'])&&$zeile['death_date']!=$dbf_nodate) $smarty->assign('sCrossIcon','<img '.createComIcon($root_path,'blackcross_sm.gif','0','absmiddle').'>');
				else $smarty->assign('sCrossIcon','');

			$smarty->assign('sBday',care2x_h(formatDate2Local($zeile['date_birth'],$date_format)));

			$smarty->assign('sZipCode',care2x_h($zeile['addr_zip']));

			$sTarget = "<a href=\"aufnahme_daten_zeigen.php".URL_APPEND."&from=such&encounter_nr=".(int)($full_en)."&target=search\">";
			$sTarget=$sTarget.$img_options.'</a>';
			$smarty->assign('sOptions',$sTarget);

			if(!file_exists($root_path.'cache/barcodes/en_'.$full_en.'.png')){
				$smarty->assign('sHiddenBarcode',"<img src='".$root_path."classes/barcode/image.php?code=".(int)($full_en)."&style=68&type=I25&width=180&height=50&xres=2&font=5&label=2' border=0 width=0 height=0>");
			}
			#
			# Generate the row in buffer and append as string
			#
			ob_start();
				$smarty->display('registration_admission/admit_search_list_row.tpl');
				$sTemp = $sTemp.ob_get_contents();
			ob_end_clean();
		}

		#
		# Assign the rows string to template
		#
		$smarty->assign('sResultListRows',$sTemp);

		$smarty->assign('sPreviousPage',$pagen->makePrevLink($LDPrevious));
		$smarty->assign('sNextPage',$pagen->makeNextLink($LDNext));
	}else {
		$smarty->assign('LDSearchFound','');
		$smarty->assign('bShowResult',FALSE);

	}
}else {
		$smarty->assign('LDSearchFound','');
		$smarty->assign('bShowResult',FALSE);
}
/*
$smarty->assign('sPostText','<a href="aufnahme_start.php'.URL_APPEND.'&mode=?">'.$LDAdmWantEntry.'</a><br>
	<a href="aufnahme_list.php'.URL_APPEND.'">'.$LDAdmWantArchive.'</a>');
*/
$smarty->assign('sPostText','<a href="aufnahme_list.php'.URL_APPEND.'">'.$LDAdmWantArchive.'</a>');

# Stop buffering, assign contents and display template

$smarty->assign('sMainIncludeFile','registration_admission/admit_search_main.tpl');

$smarty->assign('sMainBlockIncludeFile','registration_admission/admit_plain.tpl');

$smarty->display('common/mainframe.tpl');

?>