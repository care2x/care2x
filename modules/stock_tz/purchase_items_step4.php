<?php

require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
$mode=$mode??''; $stock_error=''; $stock_message=''; $task=$task??''; $orderby=(isset($orderby)&&is_scalar($orderby))?(string)$orderby:''; $todo=$todo??''; $search_mode=$search_mode??''; $keyword=(isset($keyword)&&is_scalar($keyword))?(string)$keyword:''; $show=$show??''; $item_no=(isset($item_no)&&is_array($item_no))?array_values(array_filter($item_no,'is_scalar')):array(); $order_no=(isset($order_no)&&is_array($order_no))?array_values(array_filter($order_no,'is_scalar')):array(); $suppliers=(isset($suppliers)&&is_array($suppliers))?$suppliers:array(); $search_results=$search_results??null; $transfers=(isset($transfers)&&is_array($transfers))?$transfers:array(); $stockitems=(isset($stockitems)&&is_array($stockitems))?$stockitems:array(); $dummyarray=(isset($dummyarray)&&is_array($dummyarray))?$dummyarray:array();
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

$tempitems = (isset($_SESSION['items']) && is_array($_SESSION['items'])) ? $_SESSION['items'] : array();
$temporders = (isset($_SESSION['orders']) && is_array($_SESSION['orders'])) ? $_SESSION['orders'] : array();
$created_items=array();
$skipped_items=array();
$purchase_done=FALSE;

// Creating transfers is a save, so it is POST-gated: opening this
// page only shows the pending summary and a confirm button. (The
// old code created transfers on a plain GET, with a raw amount in
// the loop condition.)
if(strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET')==='POST'
   && (($_POST['task'] ?? '')==="create_transfers"))
{
	$_SESSION['current_stock'] = CURRENT_STOCK_ID;
	foreach($tempitems as $x=>$v)
	{
		$item_id=(int)$x;
		$amount=(int)$v;
		if($item_id<=0 || $amount<1)
		{
			$skipped_items[$x]=$v;
			continue;
		}
		$amount=min($amount, $stock_obj->max_transfer_amount);
		$created=0;
		for($i=1; $i<=$amount; $i++)
		{
			if($stock_obj->create_new_transfer($item_id, -1, CURRENT_STOCK_ID))
				$created++;
			else
				break;
		}
		if($created>0)
			$created_items[$item_id]=$created;
		if($created<$amount)
		{
			$skipped_items[$item_id]=($amount-$created);
			$stock_error='Could not create all transfers'
				.($db->ErrorMsg() ? ': '.$db->ErrorMsg() : '.')
				.' Items listed as skipped were not (fully) saved.';
		}
	}
	$purchase_done=TRUE;
	unset($_SESSION['items']);
	unset($_SESSION['orders']);
	$tempitems=array();
	// $temporders stays for the summary display; the session copy is cleared above.
}


$debug = FALSE;
($debug) ? $db->debug=TRUE : $db->debug=FALSE;
  		
  require ("gui/gui_purchase_items_step4.php");

?>