<?php
//
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
$task=$task??''; $orderby=$orderby??''; $todo=$todo??''; $search_mode=$search_mode??''; $keyword=$keyword??''; $show=$show??''; $item_no=(isset($item_no)&&is_array($item_no))?$item_no:array(); $order_no=(isset($order_no)&&is_array($order_no))?$order_no:array(); $suppliers=(isset($suppliers)&&is_array($suppliers))?$suppliers:array(); $search_results=$search_results??null; $transfers=(isset($transfers)&&is_array($transfers))?$transfers:array(); $stockitems=(isset($stockitems)&&is_array($stockitems))?$stockitems:array(); $dummyarray=(isset($dummyarray)&&is_array($dummyarray))?$dummyarray:array();
$lang_tables[]='pharmacy.php';
$local_user='aufnahme_user';
require($root_path.'include/core/inc_front_chain_lang.php');
/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2005 Robert Meggle based on the development of Elpidio Latorilla (2002,2003,2004,2005)
* elpidio@care2x.org, meggle@merotech.de
*
* See the file "copy_notice.txt" for the licence notice
*/
require_once($root_path.'include/care_api_classes/class_tz_diagnostics.php');
require_once($root_path.'include/care_api_classes/class_tz_pharmacy.php');
$debug=FALSE;
$diagnostic_obj = new Diagnostics;

if ($debug) echo $mode."<br>";
if ($debug) echo $keyword."<br>";
if ($debug) echo $show."<br>";
if ($debug) echo $search_mode."<br>";

$product_obj = new Product();
//if ($mode=="search") {
  if (!empty($keyword)) {
	  if ($keyword=="*") {
	    $search_results = $product_obj->get_all_items();
	  } else {
	    $search_results = $product_obj->get_array_search_results($keyword,'stock');
	  }
    if ($number_of_search_results=count($rs=$diagnostic_obj->get_array_search_results($keyword,'stock'))) {
      echo $diagnostic_obj->get_icd10_description_from_array($rs);
    }
  }
//}

$debug = FALSE;
($debug) ? $db->debug=TRUE : $db->debug=FALSE;
  		
  require ("gui/gui_assignments_step3.php");

?>