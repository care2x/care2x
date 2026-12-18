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
if(strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET')==='POST'
   && (($_POST['todo'] ?? '')==="proceed"))
{
	// Amounts are validated here, at entry: a non-numeric or huge
	// amount must never reach the transfer-creation loop in step 4
	// (1 <= "abc" stays true in PHP 8 and looped forever upstream).
	$items=array();
	$seen_ids=array();
	foreach($_POST as $x=>$v)
	{
		if(strpos($x,'amount_')===0)
		{
			$item_id=(int)substr($x,7);
			$amount=is_scalar($v)?(int)$v:0;
			if($item_id>0) $seen_ids[]=$item_id;
			if($item_id>0 && $amount>$stock_obj->max_transfer_amount)
				$stock_error.='Item '.$item_id.': amount '.$amount.' exceeds the maximum of '.$stock_obj->max_transfer_amount.' per purchase and was skipped. ';
			elseif($item_id>0 && $amount>0)
				$items[$item_id]=$amount;
			elseif($item_id>0)
				$stock_error.='Item '.$item_id.': amount "'.(is_scalar($v)?$v:'').'" is not a positive number and was skipped. ';
		}
	}
	$_SESSION['items']=$items;
	if(!isset($_SESSION['orders']) || !is_array($_SESSION['orders']))
		$_SESSION['orders']=array();
	foreach($_POST as $x=>$v)
	{
		if(strpos($x,'ordered_')===0)
			$_SESSION['orders'][(string)substr($x,8)]=1;
	}
	$order_no=array_keys($_SESSION['orders']);
	if($stock_error==='')
	{
		header("location: purchase_items_step4.php");
		exit;
	}
	// With a skipped amount, stay here and show why; the valid
	// amounts are already in the session for step 4.
	$item_no=$seen_ids;
}
else
{
	$_SESSION['items']=array();
	$_SESSION['orders']=array();
	if(is_array($item_no))
	{
		foreach($item_no as $v)
			if((int)$v>0) $_SESSION['items'][(int)$v] = 1;
	}
	if(is_array($order_no))
	{
		foreach($order_no as $v)
			$_SESSION['orders'][(string)$v] = 1;
	}
}
$debug = FALSE;
($debug) ? $db->debug=TRUE : $db->debug=FALSE;
  		
  require ("gui/gui_purchase_items_step3.php");

?>