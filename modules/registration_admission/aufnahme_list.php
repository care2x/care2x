<?php
require('../../roots.php');
$root_path='../../';
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/**
 * CARE2X Integrated Hospital Information System beta 2.0.1 - 2004-07-04
 * GNU General Public License
 * Copyright 2002,2003,2004,2005 Elpidio Latorilla
 * elpidio@care2x.org,
 *
 * See the file "copy_notice.txt" for the licence notice
 */

# Default value for the maximum nr of rows per block displayed, define this to the value you wish
# In normal cases this value is derived from the db table "care_config_global" using the "pagin_insurance_list_max_block_rows" element.
define('MAX_BLOCK_ROWS',30);
define('AUTOSHOW_ONERESULT',1); # Defining to 1 will automatically show the admission data if the search result is one, otherwise the single result will be listed

# Stage 5 LIKE policy: values bound; typed %/_ remain live
# wildcards as before (no *? translation on this page), backslash
# escaped to match literally. $item/$tab come only from the fixed
# field arrays below, never from the request.
function Cond($item,$k){
	global $where,$where_params,$tab,$_POST, $sql_LIKE;
	if(empty($_POST[$item])) return false;
	else{
		$val=str_replace('\\','\\\\',(string)($_POST[$item] ?? ''));
		if($item == 'current_ward_nr') {
			$buf=" $tab.$item $sql_LIKE ?";
			$where_params[]=$val;
		} else {
			$buf=" $tab.$item $sql_LIKE ?";
			$where_params[]=$val.'%';
		}
		if(!empty($where)) $where.=' AND '.$buf;
		else $where=$buf;
	}
}

function fCond($item,$k){
	global $orwhere,$orwhere_params,$tab,$_POST, $sql_LIKE;
	if(empty($_POST[$item])) return false;
	else{
		$buf=" f.class_nr $sql_LIKE ?";
		$orwhere_params[]=str_replace('\\','\\\\',(string)($_POST[$item] ?? '')).'%';
		if(!empty($orwhere)) $orwhere.=' OR '.$buf;
		else $orwhere=$buf;
	}
}


define('LANG_FILE','aufnahme.php');
$local_user='aufnahme_user';
require($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'include/core/inc_date_format_functions.php');

//$db->debug=1;

// Initialize page's control variables
if($mode=='paginate'){
	$searchkey=($_SESSION['sess_searchkey'] ?? '');
}else{
	# Reset paginator variables
	$pgx=0;
	$totalcount=0;
	$odir='';
	$oitem='';
}
#Load and create paginator object
require_once($root_path.'include/care_api_classes/class_paginator.php');
$thisfile=basename(__FILE__);
$pagen= new Paginator($pgx,$thisfile,($_SESSION['sess_searchkey'] ?? ''),$root_path);

$GLOBAL_CONFIG=array();
require_once($root_path.'include/care_api_classes/class_globalconfig.php');
$glob_obj=new GlobalConfig($GLOBAL_CONFIG);
# Get the max nr of rows from global config
$glob_obj->getConfig('pagin_person_search_max_block_rows');
if(empty($GLOBAL_CONFIG['pagin_person_search_max_block_rows'])) $pagen->setMaxCount(MAX_BLOCK_ROWS); # Last resort, use the default defined at the start of this page
else $pagen->setMaxCount($GLOBAL_CONFIG['pagin_person_search_max_block_rows']);

if (isset($mode) && ($mode=='search'||$mode=='paginate')){


	# ORDER BY identifiers cannot be bound: allowlist, else default.
	if(!in_array($oitem ?? '',array('sex','name_last','name_first','date_birth','addr_zip','encounter_nr','encounter_date'),true)) $oitem='';
	$odir=strtoupper((string)($odir ?? ''));
	if(!in_array($odir,array('ASC','DESC'),true)) $odir='';
	if(empty($oitem)) $oitem='name_last';
	if(empty($odir)) $odir='ASC'; # default, ascending alphabetic
	# Set the sort parameters
	$pagen->setSortItem($oitem);
	$pagen->setSortDirection($odir);

	if($mode=='paginate'){
		# Session-stored SQL is only reused with its own bound params
		# and owner; any mismatch invalidates it (no query runs).
		$sql_params=(($_SESSION['sess_searchkey_owner'] ?? '')==='aufnahme_list.php'
			&& is_array($_SESSION['sess_searchkey_params'] ?? null))
			? $_SESSION['sess_searchkey_params'] : null;
		$sql=($sql_params!==null) ? ($_SESSION['sess_searchkey'] ?? '') : '';
		if($sql==='' || substr_count($sql,'?')!==count($sql_params)){
			$sql=''; $sql_params=array(); $where='';
		}else{
			$where='x'; # Dummy to force the sql query to be executed
		}
	}else{


		$select="SELECT p.name_last,p.name_first,p.date_birth,p.addr_zip, p.sex,e.encounter_nr,e.encounter_class_nr,e.is_discharged,e.encounter_date FROM ";

		$where=''; 		# ANDed where condition
		$where_params=array();
		$orwhere='';	# ORed where condition
		$orwhere_params=array();
		$datecond='';	# date condition
		$date_params=array();
		$dept_params=array();

		# Walk the arrays in the function to preprocess the search condition data
		$parray=array('name_last','name_first','sex');
		$tab='p';
		array_walk($parray,'Cond');
		$earray=array('encounter_nr','encounter_class_nr','current_ward_nr','referrer_diagnosis','referrer_dr','referrer_recom_therapy','referrer_notes','insurance_class_nr');
		$tab='e';
		array_walk($earray,'Cond');
		$farray=array('sc_care_class_nr','sc_room_class_nr','sc_att_dr_class_nr');
		array_walk($farray,'fCond');

		# Process the dates
		if(isset($date_start)&&!empty($date_start)) $date_start=@formatDate2STD($date_start,$date_format ?? 'yyyy-mm-dd');
		if(isset($date_end)&&!empty($date_end)) $date_end=@formatDate2STD($date_end,$date_format ?? 'yyyy-mm-dd');
		if(isset($date_birth)&&!empty($date_birth)) $date_birth=@formatDate2STD($date_birth,$date_format ?? 'yyyy-mm-dd');

		$like_esc=function($v){ return str_replace('\\','\\\\',(string)$v); };
		if($date_start){
			if($date_end){
				$datecond="(e.encounter_date $sql_LIKE ? OR e.encounter_date>?) AND (e.encounter_date<? OR e.encounter_date $sql_LIKE ?)";
				$date_params=array($like_esc($date_start).'%',$date_start,$date_end,$like_esc($date_end).'%');
			}else{
				$datecond="e.encounter_date $sql_LIKE ?";
				$date_params=array($like_esc($date_start).'%');
			}
		}elseif($date_end){
			$datecond="(e.encounter_date< ? OR e.encounter_date $sql_LIKE ?)";
			$date_params=array($date_end,$like_esc($date_end).'%');
		}

		if($date_birth){
			# Legacy quirk preserved: birth date replaces any
			# encounter-date condition (and its params).
			$datecond="(p.date_birth $sql_LIKE ?)";
			$date_params=array($like_esc($date_birth).'%');
		}

		if(!empty($datecond)){
			if(empty($where)) $where=$datecond;
			else $where.=' AND '.$datecond;
		}

		if(!empty($orwhere)) {
			if(empty($where)) $where='('.$orwhere.')';
			else $where.=' AND ('.$orwhere.') ';
		}

		if($name_last||$name_first||$date_birth||$sex){
			if($encounter_nr||$encounter_class_nr||$current_ward_nr||$referrer_diagnosis||$referrer_dr||$referrer_recom_therapy||$referrer_notes||$insurance_class_nr){
				if($sc_care_class_nr||$sc_room_class_nr||$sc_att_dr_class_nr){
					$from=" care_person AS p, care_encounter AS e, care_encounter_financial_class AS f ";
					$where.=" AND e.encounter_nr=f.encounter_nr AND e.pid=p.pid ";
				}else{
					$from=" care_person AS p, care_encounter AS e";
					$where.=" AND p.pid=e.pid";
				}
			}else{
				$from=" care_person AS p, care_encounter AS e";
				$where.=" AND p.pid=e.pid";
			}

		}else{
			if($date_start||$date_end||$encounter_nr||$encounter_class_nr||$current_ward_nr||$referrer_diagnosis||$referrer_dr||$referrer_recom_therapy||$referrer_notes||$insurance_class_nr){
				if($sc_care_class_nr||$sc_room_class_nr||$sc_att_dr_class_nr){
					$from=" care_person AS p, care_encounter AS e, care_encounter_financial_class AS f";
					$where.=" AND p.pid=e.pid AND e.encounter_nr=f.encounter_nr";
				}else{
					$from="  care_person AS p, care_encounter AS e";
					$where.=" AND p.pid=e.pid";
				}
			}else{
				if($sc_care_class_nr||$sc_room_class_nr||$sc_att_dr_class_nr){
					$from="  care_person AS p, care_encounter AS e, care_encounter_financial_class as f";
					$where.=" AND p.pid=e.pid AND f.encounter_nr=e.encounter_nr";
				}
			}
		}

		//gjergji - hide patient info of other departements
		// Only add the department condition when the session actually
		// carries department numbers. index.php seeds department_nr as
		// an empty array, and an empty list must not emit "AND ( )".
		$cond='';
		if(!empty($_SESSION['department_nr']) && is_array($_SESSION['department_nr'])) {
			$dept_conds=array();
			foreach($_SESSION['department_nr'] as $val) {
				if((int)$val>0){ $dept_conds[]="e.current_dept_nr = ?"; $dept_params[]=(int)$val; }
			}
			if(!empty($dept_conds)) $cond=" AND ( ".implode(" OR ",$dept_conds)." ) ";
		}
		$where .= $cond;
		//end : gjergji

		$sql="$select$from WHERE $where AND (e.encounter_status <> 'cancelled' OR e.encounter_status IS NULL) AND (e.status NOT IN ('void','inactive','hidden','deleted') OR e.status IS NULL) ORDER by ";
		# Param order follows final SQL order: field conds, date
		# cond, ORed financial-class conds, department cond.
		$sql_params=array_merge($where_params,$date_params,$orwhere_params,$dept_params);
		$_SESSION['sess_searchkey']=$sql;
		$_SESSION['sess_searchkey_params']=$sql_params;
		$_SESSION['sess_searchkey_owner']='aufnahme_list.php';

	}

	if(!empty($where)) {
		# Filter the encounter nr:
		if($oitem=='encounter_nr'||$oitem=='encounter_date') $tab='e';
		else $tab='p';
		//echo "$sql $tab.$oitem $odir";
		if($ergebnis=$db->SelectLimit("$sql $tab.$oitem $odir",$pagen->MaxCount(),$pagen->BlockStartIndex(),$sql_params)){
			$rows=$ergebnis->RecordCount();

			if(AUTOSHOW_ONERESULT){
				if($rows==1){
					# If result is single item, display the data immediately
					$result=$ergebnis->FetchRow();
					header("Location:aufnahme_daten_zeigen.php".URL_REDIRECT_APPEND."&target=archiv&origin=archiv&encounter_nr=".$result['encounter_nr']);
					exit;
				}
			}

			$pagen->setTotalBlockCount($rows);

			# If more than one count all available
			if(isset($totalcount) && $totalcount){
				$pagen->setTotalDataCount($totalcount);
			}else{
				# Count total available data
				$sql="$sql $tab.$oitem $odir";

				if($result=$db->Execute($sql,$sql_params)){
					$totalcount=$result->RecordCount();
				}
				$pagen->setTotalDataCount($totalcount);
			}
			# Set the sort parameters
			$pagen->setSortItem($oitem);
			$pagen->setSortDirection($odir);


		}else{
			echo "$LDDbNoRead";
			$rows=0;
		}
	}
}
require_once($root_path.'include/care_api_classes/class_globalconfig.php');

$glob_obj=new GlobalConfig($GLOBAL_CONFIG);
$glob_obj->getConfig('patient%');
$glob_obj->getConfig('person%');

$thisfile=basename(__FILE__);
$breakfile='patient.php'.URL_APPEND;
$newdata=1;
$target='archiv';


if(!isset($rows)||!$rows) {

	include($root_path.'include/care_api_classes/class_encounter.php');
	include($root_path.'include/care_api_classes/class_ward.php');
	include_once($root_path.'include/care_api_classes/class_insurance.php');

	# Create encounter object
	$encounter_obj=new Encounter();
	# Load the wards info
	$ward_obj=new Ward;
	$items='nr,name';
	$ward_info=$ward_obj->getAllWardsItemsObject($items);
	# Get all encounter classes
	$encounter_classes=$encounter_obj->AllEncounterClassesObject();
	# Get the insurance classes */
	# Create new person�s insurance object */
	$insurance_obj=new Insurance;
	$insurance_classes=$insurance_obj->getInsuranceClassInfoObject('class_nr,LD_var,name');

	if(!$GLOBAL_CONFIG['patient_service_care_hide']){
		# Get the care service classes
		$care_service=$encounter_obj->AllCareServiceClassesObject();
	}
	if(!$GLOBAL_CONFIG['patient_service_room_hide']){
		# Get the room service classes
		$room_service=$encounter_obj->AllRoomServiceClassesObject();
	}
	if(!$GLOBAL_CONFIG['patient_service_att_dr_hide']){
		# Get the attending doctor service classes
		$att_dr_service=$encounter_obj->AllAttDrServiceClassesObject();
	}
}
# Load GUI page
require('./gui_bridge/default/gui_aufnahme_list.php');
?>
