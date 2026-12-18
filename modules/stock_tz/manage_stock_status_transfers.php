<?php
//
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
if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET')==='POST' && (($_POST['task'] ?? '')==="update")) {
	$failures=array();
	foreach($_POST as $x=>$v)
	{
		if(strpos($x,"trigger_")===0)
		{
			$itemid = (int)substr($x,8);
			if($itemid<=0) continue;
			if($v==='update')
			{
				if(!$stock_obj->transfer_update($itemid, $_POST['newdrugid_'.$itemid] ?? '', $_POST['amount_'.$itemid] ?? ''))
					$failures[]='transfer '.$itemid.' could not be updated (check drug ID and amount)';
			}
			elseif($v==='delete')
			{
				if(!$stock_obj->transfer_cancel($itemid))
					$failures[]='transfer '.$itemid.' could not be cancelled (already finished/cancelled, or database error)';
			}
		}
	}
	if($failures)
	{
		$stock_error='Not saved: '.implode('; ', $failures)
			.($db->ErrorMsg() ? ' ['.$db->ErrorMsg().']' : '');
	}
	else
	{
		header('Location: stock_tz_pass.php');
		exit;
	}
}

$debug = FALSE;
($debug) ? $db->debug=TRUE : $db->debug=FALSE;
  		
  require ("gui/gui_manage_stock_status_transfers.php");

?>