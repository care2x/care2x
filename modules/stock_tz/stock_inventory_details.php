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
$item_id = isset($_REQUEST['item_id']) ? (int)$_REQUEST['item_id'] : 0;
// "Change values" used to post task=pending and just redirect,
// saving nothing. It now updates each row's Amount by row ID.
if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET')==='POST' && (($_POST['task'] ?? '')==="update_amounts")) {
	$failures=array();
	foreach($_POST as $x=>$v)
	{
		if(strpos($x,"amount_")===0)
		{
			$rowid=(int)substr($x,7);
			if($rowid<=0) continue;
			if(!$stock_obj->stock_amount_update($rowid, $v))
				$failures[]='row '.$rowid.' amount "'.(is_scalar($v)?$v:'').'" was not saved (amount must be 0-'.$stock_obj->max_transfer_amount.')';
		}
	}
	if($failures)
	{
		$stock_error='Not saved: '.implode('; ', $failures)
			.($db->ErrorMsg() ? ' ['.$db->ErrorMsg().']' : '');
	}
	else
	{
		$stock_message='Amounts saved.';
	}
}
if(!$orderby) $orderby="Drugamount";
$stockitems = $stock_obj->get_stock_amounts_of_drugsandservices_id($item_id);
$debug = FALSE;
($debug) ? $db->debug=TRUE : $db->debug=FALSE;
  		
  require ("gui/gui_stock_inventory_details.php");

?>