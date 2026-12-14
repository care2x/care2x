<?php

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
require_once($root_path.'include/care_api_classes/class_tz_stock.php');
$debug=FALSE;
$diagnostic_obj = new Diagnostics;

if ($debug) echo $mode."<br>";
if ($debug) echo $keyword."<br>";
if ($debug) echo $show."<br>";
if ($debug) echo $search_mode."<br>";

$stock_obj = new Stock_tz();

$tempitems = $_SESSION['items'] ?? array();
$temporders = $_SESSION['orders'] ?? array();

$_SESSION['current_stock'] = 1;
while(list($x,$v)=each($tempitems))
	for($i=1; $i<=$v; $i++)
		$stock_obj->create_new_transfer($x, -1, CURRENT_STOCK_ID);
unset($_SESSION['items']);
unset($_SESSION['orders']);


$debug = FALSE;
($debug) ? $db->debug=TRUE : $db->debug=FALSE;
  		
  require ("gui/gui_purchase_items_step4.php");

?>