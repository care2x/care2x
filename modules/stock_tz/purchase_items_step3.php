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


if($todo=="proceed")
{
	while(list($x,$v)=each($_POST))
	{
		if(strstr($x,'amount_'))
			$_SESSION['items'][substr($x,7)] = $v;
	}
	header("location: purchase_items_step4.php");
}
else
{
	if(is_array($item_no))
	{
		while(list($x,$v) = each($item_no))
	 		$_SESSION['items'][$v] = 1;
	 	reset($item_no);	
	}
	if(is_array($order_no))
	{
		while(list($x,$v) = each($order_no))
	 		$_SESSION['orders'][$v] = 1;
	 	reset($order_no);	
	}	
}
$stock_obj = new Stock_tz();

$debug = FALSE;
($debug) ? $db->debug=TRUE : $db->debug=FALSE;
  		
  require ("gui/gui_purchase_items_step3.php");

?>