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
define('MAX_BLOCK_ROWS',30);
define('SHOW_SEARCH_QUERY',1); # Set to 1 if you want to display the query conditions, 0 to hide

define('LANG_FILE','aufnahme.php');
$local_user='aufnahme_user';
require($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'include/core/inc_date_format_functions.php');

$thisfile=basename(__FILE__);
$breakfile='patient.php'.URL_APPEND;

$newdata=1;

$dbtable='care_person';

$target='archiv';

$error=0;

# Initialize page�s control variables
$mode = ($_REQUEST['mode'] ?? '') ?? '';
if($mode=='paginate'){
	$searchkey=($_SESSION['sess_searchkey'] ?? '');
	//$searchkey='USE_SESSION_SEARCHKEY';
	//$mode='search';
}else{
	# Reset paginator variables
	$pgx=0;
	$totalcount=0;
	$odir='';
	$oitem='';
}
require_once($root_path.'include/care_api_classes/class_paginator.php');

$pagen=new Paginator($pgx,$thisfile,($_SESSION['sess_searchkey'] ?? ''),$root_path);


require_once($root_path.'include/care_api_classes/class_globalconfig.php');
$glob_obj=new GlobalConfig($GLOBAL_CONFIG);
$glob_obj->getConfig('person%');

# Get the max nr of rows from global config
$glob_obj->getConfig('pagin_person_search_max_block_rows');
if(empty($GLOBAL_CONFIG['pagin_person_search_max_block_rows'])) $pagen->setMaxCount(MAX_BLOCK_ROWS); # Last resort, use the default defined at the start of this page
	else $pagen->setMaxCount($GLOBAL_CONFIG['pagin_person_search_max_block_rows']);


if (isset($mode) && ($mode=='search'||$mode=='paginate')){

	# ORDER BY identifiers cannot be bound: allowlist, else none.
	if(!in_array($oitem ?? '',array('sex','name_last','name_first','date_birth','addr_zip','pid','date_reg'),true)) $oitem='';
	$odir=strtoupper((string)($odir ?? ''));
	if(!in_array($odir,array('ASC','DESC'),true)) $odir='';
	# Set the sort parameters
	$pagen->setSortItem($oitem);
	$pagen->setSortDirection($odir);

	if($mode=='paginate'){
		# Session-stored SQL is only reused with its own bound params,
		# WHERE fragment and owner; any mismatch invalidates it.
		# Stage 5 count fix: paginate previously set $s2 to the whole
		# SELECT, so the count query became "... WHERE SELECT ..." and
		# always failed (totalcount stayed wrong on paginated pages).
		# The stored WHERE fragment now feeds the count query.
		$sql_params=(($_SESSION['sess_searchkey_owner'] ?? '')==='patient_register_archive.php'
			&& is_array($_SESSION['sess_searchkey_params'] ?? null))
			? $_SESSION['sess_searchkey_params'] : null;
		$base_sql=($sql_params!==null) ? ($_SESSION['sess_searchkey'] ?? '') : '';
		$s2=($sql_params!==null) ? ($_SESSION['sess_searchkey_where'] ?? '') : '';
		if($base_sql==='' || substr_count($base_sql,'?')!==count($sql_params)){
			$base_sql=''; $s2=''; $sql_params=array();
		}
		$sql=$base_sql;
		if(!empty($oitem)) $sql.=" ORDER BY $oitem $odir";
	}else{

		# Stage 5 LIKE policy: values bound; per-field prefix /
		# contains / exact operators below are exactly as before.
		# Typed %/_ remain live wildcards; backslash escaped to
		# match literally. (The legacy *? translation applied only
		# to the unused $searchkey, never to these fields, so field
		# values keep their literal * and ? as before.)
		$like_esc=function($v){ return str_replace('\\','\\\\',(string)$v); };
		$sql="SELECT pid, date_reg, name_last, name_first, date_birth, addr_zip, sex, death_date, status FROM $dbtable WHERE ";
		$s2='';
		$sql_params=array();
		$add=function($cond,$params) use (&$s2,&$sql_params){
			if($s2) $s2.=" AND ".$cond; else $s2=" ".$cond;
			foreach($params as $param) $sql_params[]=$param;
		};

		if(isset($pid) && $pid)
		{
			if($pid < $GLOBAL_CONFIG['person_id_nr_adder'])
				$add("pid $sql_LIKE ?",array('%'.$like_esc($pid)));
			else
				$add("pid = ?",array($pid));
		}
		if(isset($name_last) && $name_last)
			$add("name_last $sql_LIKE ?",array($like_esc($name_last).'%'));

		if(!isset($date_start)) $date_start='';
		if(!isset($date_end)) $date_end='';
		if($date_start) $date_start=@formatDate2STD($date_start,$date_format);
		if($date_end) $date_end=@formatDate2STD($date_end,$date_format);

		if(($date_start)&&($date_end))
			$add("date_reg >= ? AND date_reg <= ?",array($date_start.' 00:00:00',$date_end.' 23:59:59'));
		elseif($date_start)
			$add("date_reg $sql_LIKE ?",array($like_esc($date_start).'%'));
		elseif($date_end)
			$add("(date_reg <= ?)",array($date_end));

		if(isset($user_id) && $user_id)
			$add("modify_id $sql_LIKE ?",array($like_esc($user_id).'%'));
		if(isset($name_first) && $name_first)
			$add("name_first $sql_LIKE ?",array($like_esc($name_first).'%'));
		if(isset($name_2) && $name_2)
			$add("name_2 $sql_LIKE ?",array($like_esc($name_2).'%'));
		if(isset($name_3) && $name_3)
			$add("name_3 $sql_LIKE ?",array($like_esc($name_3).'%'));
		if(isset($name_middle) && $name_middle)
			$add("name_middle $sql_LIKE ?",array($like_esc($name_middle).'%'));
		if(isset($name_maiden) && $name_maiden)
			$add("name_maiden $sql_LIKE ?",array($like_esc($name_maiden).'%'));
		if(isset($name_others) && $name_others)
			$add("name_others $sql_LIKE ?",array($like_esc($name_others).'%'));
		if(isset($date_birth) && $date_birth)
		{
			$date_birth=@formatDate2STD($date_birth,$date_format);
			$add("date_birth=?",array($date_birth));
		}
		if(isset($addr_str) && $addr_str)
			$add("addr_str $sql_LIKE ?",array('%'.$like_esc($addr_str).'%'));
		if(isset($addr_str_nr) && $addr_str_nr)
			$add("addr_str_nr $sql_LIKE ?",array('%'.$like_esc($addr_str_nr).'%'));
		if(isset($addr_citytown_nr) && $addr_citytown_nr)
			$add("addr_citytown_nr $sql_LIKE ?",array($like_esc($addr_citytown_nr)));
		if(isset($addr_zip) && $addr_zip)
			$add("addr_zip $sql_LIKE ?",array('%'.$like_esc($addr_zip).'%'));
		if(isset($sex) && $sex)
			$add("sex = ?",array($sex));
		if(isset($civil_status) && $civil_status)
			$add("civil_status = ?",array($civil_status));
		if(isset($phone_1) && $phone_1)
			$add("phone_1_nr $sql_LIKE ?",array($like_esc($phone_1).'%'));
		if(isset($phone_2) && $phone_2)
			$add("phone_2_nr $sql_LIKE ?",array($like_esc($phone_2).'%'));
		if(isset($cellphone_1) && $cellphone_1)
			$add("cellphone_1_nr $sql_LIKE ?",array($like_esc($cellphone_1).'%'));
		if(isset($cellphone_2) && $cellphone_2)
			$add("cellphone_2_nr $sql_LIKE ?",array($like_esc($cellphone_2).'%'));
		if(isset($fax) && $fax)
			$add("fax $sql_LIKE ?",array($like_esc($fax).'%'));
		if(isset($email) && $email)
			$add("email $sql_LIKE ?",array('%'.$like_esc($email).'%'));
		if(isset($sss_nr) && $sss_nr)
			$add("sss_nr $sql_LIKE ?",array($like_esc($sss_nr).'%'));
		if(isset($nat_id_nr) && $nat_id_nr)
			$add("nat_id_nr $sql_LIKE ?",array($like_esc($nat_id_nr).'%'));
		if(isset($religion) && $religion)
			$add("religion $sql_LIKE ?",array($like_esc($religion).'%'));
		if(isset($ethnic_orig) && $ethnic_orig)
			$add("ethnic_orig $sql_LIKE ?",array($like_esc($ethnic_orig).'%'));

		$_SESSION['sess_searchkey']=$sql.$s2;
		$_SESSION['sess_searchkey_params']=$sql_params;
		$_SESSION['sess_searchkey_where']=$s2;
		$_SESSION['sess_searchkey_owner']='patient_register_archive.php';

		$sql=$sql.$s2;
		if(!empty($oitem)) $sql.=" ORDER BY $oitem $odir";
	}

	if($s2!='' && $sql!=''){
		if($ergebnis=$db->SelectLimit($sql,$pagen->MaxCount(),$pagen->BlockStartIndex(),$sql_params)){

			$rows=$ergebnis->RecordCount();

			if($rows==1&&($searchkey ?? '')!='USE_SESSION_SEARCHKEY'){
				//* If result is single item, display the data immediately */
				$result=$ergebnis->FetchRow();
				header("Location:patient_register_show.php".URL_REDIRECT_APPEND."&target=archiv&origin=archiv&pid=".$result['pid']);
				exit;
			}else{

				$pagen->setTotalBlockCount($rows);

				# If more than one count all available
				if(isset($totalcount) && $totalcount){
					$pagen->setTotalDataCount($totalcount);
				}else{
					$count_sql="SELECT COUNT(pid) AS maxnr FROM $dbtable WHERE ".$s2;
			 		if($result=$db->Execute($count_sql,$sql_params)){
						@$maxres=$result->FetchRow();
						$totalcount=$maxres['maxnr'];
						$pagen->setTotalDataCount($totalcount);
					}
				}
			}
		}else{
			echo "$LDDbNoRead";
		}
	}
}

# Start Smarty templating here
 /**
 * LOAD Smarty
 */

 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('common');

# Added for the common header top block

 $smarty->assign('sToolbarTitle',$LDPatientRegister.' - '.$LDAdvancedSearch);

 # Added for the common header top block
 $smarty->assign('pbHelp',"javascript:gethelp('submenu1.php','$LDPatientRegister.' - '.$LDAdvancedSearch')");

 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('title',$LDPatientRegister.' - '.$LDAdvancedSearch);

 $smarty->assign('sOnLoadJs','onLoad="if (window.focus) window.focus();"');

 $smarty->assign('pbHelp',"javascript:gethelp('person_archive.php')");

 $smarty->assign('pbBack',FALSE);

# Load GUI page
require('./gui_bridge/default/gui_person_reg_archive.php');

?>
