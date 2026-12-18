<?php
require_once($root_path.'include/care_api_classes/class_tz_pharmacy.php');
if (!defined('CURRENT_STOCK_ID')) define('CURRENT_STOCK_ID', 1); // Main Stock place id


/**
*  Stock methods for tanzania (the product-module is completely rewritten by Alexander Irro)
*
* Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance
* @author Alexander Irro (Version 1.0.0) - alexander.irro@merotech.de
* @copyright 2006 Robert Meggle (MEROTECH info@merotech.de)
* @package care_api from Elpidio Latirilla
*
* Stage 5 sweep (2026-12-17): every value is bound with ? placeholders
* (identifiers such as the temp-table name stay internal constants),
* write methods return the Execute() result instead of unconditional
* true, and receiving claims a pending transfer exactly once.
* Column names are the ones the existing code/GUIs already used; the
* care_tz_* tables are not in the installer dump, so no schema is
* invented here.
*/



class Stock_tz extends Product {

  var $test;
  var $arr_nice_factor=array();
  var $arr_keywords=array();
  var $arr_tbl_col_content=array();
  var $avg_levensthein=0;
  var $arr_levenshtein=array();
  var $nice_factor=0;
  var $nice=0;
  var $EXACT_MATCH=FALSE;
  var $rs_tbl=null;
  var $row_elem=null;
  var $rs=null;
  var $elem=null;

  // Upper bound for one transfer's Amount when receiving: receiving
  // inserts one care_tz_stock_item_amount row per unit (the stock
  // count is a row count, see get_all_stock_amounts), so an unbounded
  // Amount would insert rows indefinitely.
  var $max_transfer_amount=1000;

  // Constructor (PHP 4 style, kept for compatibility; property
  // defaults above carry the state on PHP 8)
  function Stock_tz() {
    return TRUE;
  }

  //------------------------------------------------------------------------------
  // Methods:


    function get_order_array_search_results($keyword, $supplier){
 	global $db;
    $debug=false;
    ($debug) ? $db->debug=TRUE : $db->debug=FALSE;
    $keyword=(string)($keyword ?? '');
    $supplier=(int)$supplier;

    if($keyword==="*")
    {
	    $this->sql="SELECT `Supplier_item_id1`, `Supplier_item_id2`, `Supplier_item_name`, `Supplier_item_description`, `Supplier_item_packsize`, 100 as plausibility, `Supplier_item_name` FROM care_tz_stock_supplier_lists
                WHERE Supplier_id = ?";
	    return $db->Execute($this->sql, array($supplier));

  	}
  	else
  	{
    // Just after 3 letters, try to find a keyword:
    if (strlen($keyword)<=3)
      return $this->get_all_order_items($supplier);

    // Create the temporary table (name is an internal constant from
    // class_tz_pharmacy, never request data):
    $db->Execute("DROP TEMPORARY TABLE IF EXISTS ".$this->tbl_temp);
    $this->sql="CREATE TEMPORARY TABLE ".$this->tbl_temp." (
                `Supplier_item_id1` VARCHAR( 30 ) ,
                `Supplier_item_id2` VARCHAR( 30 ) ,
                `plausibility` INT UNSIGNED,
                `Supplier_item_name` VARCHAR(100),
                `Supplier_item_description` VARCHAR(255),
                `Supplier_item_packsize` VARCHAR(30)
                ) ENGINE = MEMORY ";

    $db->Execute($this->sql);

    $this->arr_nice_factor = array();
    $this->sql="SELECT `Supplier_item_id1`, `Supplier_item_id2`, `Supplier_item_name`, `Supplier_item_description`, `Supplier_item_packsize` FROM care_tz_stock_supplier_lists WHERE Supplier_id = ?";

    $this->arr_keywords = explode (" ", $keyword);

    $this->EXACT_MATCH=FALSE;
	if ($this->rs_tbl=$db->Execute($this->sql, array($supplier)))
	    while ($this->row_elem = $this->rs_tbl->FetchRow()) {
	      $this->arr_tbl_col_content = explode (" ", (string)($this->row_elem['Supplier_item_name'] ?? ''));

	      $this->avg_levensthein=0;
	      $this->arr_levenshtein=array();
	      $this->arr_nice_factor=array();
	      $this->EXACT_MATCH=FALSE;

	      foreach ($this->arr_keywords as $keyword_value) {
	        foreach ($this->arr_tbl_col_content as $content_value) {
	          // if this word has more than three letters, then cover it into our search algorithm:
	          if (strlen($content_value)>3 && strlen($keyword_value)>3 ) {
	            if (strcmp($content_value,$keyword_value)==0) {
	              $this->nice_factor=100;
	              $this->EXACT_MATCH=TRUE;
	              array_push($this->arr_nice_factor,"100");
	              continue 2;
	            } else {
	              $m1=metaphone(strtolower($keyword_value));
	              $m2=metaphone(strtolower($content_value));
	              $levenshtein=levenshtein(strtolower($keyword_value),strtolower($content_value));

	              // Step 1: Function value of levensthein comparison:
	              $this->nice = - 1/2 * $levenshtein + strlen($keyword_value);
	              // Step 2: Percent value of levensthein comparison:
	              $this->nice_factor = 100/strlen($keyword_value)*$this->nice;

	              // By more exact hits increase the nice value more higher than the exact percent match
	              if ($this->nice_factor > 90) $this->nice_factor=500;
	              if ($this->nice_factor >= 75) $this->nice_factor=200;

	              if ($this->nice_factor) {
	                array_push($this->arr_nice_factor,$this->nice_factor);
	              }
	            }
	          } // end of if (strlen($content_value)>3)
	        } // end of foreach content
	      } // end of foreach keyword

      // If there is an exact match:
      if (!$this->EXACT_MATCH) {
        $this->nice_factor=0;
        for ($i=0; $i < count($this->arr_nice_factor); $i++)
          $this->nice_factor = $this->nice_factor + $this->arr_nice_factor[$i];
        $this->nice_factor = count($this->arr_nice_factor) ? $this->nice_factor / count($this->arr_nice_factor) : 0;
      } else {
        $this->nice_factor=1000;
      }

      if ($this->nice_factor) {
        $this->sql="INSERT INTO ".$this->tbl_temp." (`Supplier_item_id1`,`Supplier_item_id2`,`plausibility`, `Supplier_item_name`, `Supplier_item_description`, `Supplier_item_packsize`) VALUES (?,?,?,?,?,?)";
        $db->Execute($this->sql, array(
          $this->row_elem['Supplier_item_id1'] ?? '',
          $this->row_elem['Supplier_item_id2'] ?? '',
          (int)round($this->nice_factor,0),
          $this->row_elem['Supplier_item_name'] ?? '',
          $this->row_elem['Supplier_item_description'] ?? '',
          $this->row_elem['Supplier_item_packsize'] ?? ''));
        $this->EXACT_MATCH=FALSE; // Reset the exact match flag
      }
      $this->arr_nice_factor=array();

    } // end of while ($this->row_elem = $this->rs_tbl->FetchRow())
      $this->sql="SELECT `Supplier_item_id1`, `Supplier_item_id2`, `Supplier_item_name`, `Supplier_item_description`, `Supplier_item_packsize` FROM ".$this->tbl_temp." ORDER BY plausibility DESC LIMIT 0,40";
      return $db->Execute($this->sql);
  }
 }




  //------------------------------------------------------------------------------

  function get_all_order_items($supplier){
    global $db;
    $debug=false;
    ($debug) ? $db->debug=TRUE : $db->debug=FALSE;
    $this->sql="SELECT `Supplier_item_id1`, `Supplier_item_id2`, `Supplier_item_name`, `Supplier_item_description`, `Supplier_item_packsize`, 'n/a' as plausibility FROM care_tz_stock_supplier_lists WHERE Supplier_id = ? ORDER BY Supplier_item_id1, Supplier_item_name";
    return $db->Execute($this->sql, array((int)$supplier));
  }

  //------------------------------------------------------------------------------

   function get_order_description($Supplier_item_id1) {
    global $db;
    $db->debug=false;
    $this->sql="SELECT Supplier_item_name, Supplier_item_packsize FROM care_tz_stock_supplier_lists WHERE Supplier_item_id1=?";
    $this->rs = $db->Execute($this->sql, array((string)($Supplier_item_id1 ?? '')));
    if ($this->rs && $this->rs->RecordCount()) {
      $this->elem = $this->rs->FetchRow();
      if (!$this->elem) return "N/A";
      return ($this->elem['Supplier_item_name'] ?? '').' ('.($this->elem['Supplier_item_packsize'] ?? '').' Pcs.)';
    }
    return "N/A";
  }

  //------------------------------------------------------------------------------

  function get_stock_suppliers(){
    global $db;
    $debug=false;
    ($debug) ? $db->debug=TRUE : $db->debug=FALSE;
    $this->sql="SELECT ID, Name FROM care_tz_stock_suppliers ORDER by Name ASC";
    $result =  $db->Execute($this->sql);
    $suppliers=array();
    while($result && $row = $result->FetchRow())
    	$suppliers[$row['ID']] = $row['Name'];
    return $suppliers;
  }

  //------------------------------------------------------------------------------

    function get_all_stock_amounts($orderby, $purchasing_class='all'){
    global $db;
    $debug=false;

    ($debug) ? $db->debug=TRUE : $db->debug=FALSE;
    // ORDER BY and the purchasing-class filter are whitelisted
    // identifiers/literals, never bound request values.
    switch($orderby)
    {
    	case 'ID':
    		$orderby="das.item_id ASC";
    		break;
    	case 'Description':
    		$orderby="item_description ASC";
    		break;
    	case 'AboveReorderlevel':
    		$orderby="item_description ASC";
    		break;
    	case 'ReorderlevelReached':
    		$orderby="item_description ASC";
    		break;
    	case 'MinimumlevelReached':
    		$orderby="item_description ASC";
    		break;

    	default:
    		$orderby="Drugamount DESC";
    		break;
    }
    $filter_params=array();
    switch($purchasing_class)
    {
    	case 'drug_list':
    	case 'supplies':
    	case 'supplies_laboratory':
    		$filter="WHERE das.purchasing_class = ?";
    		$filter_params=array($purchasing_class);
    		break;
    	case 'all':
    	default:
    		$filter="WHERE das.purchasing_class='drug_list' OR das.purchasing_class='supplies' OR das.purchasing_class='supplies_laboratory'";
    		break;
    }

    $this->sql="SELECT das.purchasing_class, das.item_id, das.item_description, sip.Maximumlevel, sip.Reorderlevel, sip.Minimumlevel, count( sia.ID ) AS Drugamount
	FROM `care_tz_drugsandservices` das
	LEFT JOIN care_tz_stock_item_amount sia ON das.item_id = sia.Drugsandservices_id
	LEFT JOIN care_tz_stock_item_properties sip ON das.item_id = sip.Drugsandservices_id
	$filter
	GROUP BY das.item_id, das.purchasing_class
	ORDER BY ".$orderby;
    $result =  $db->Execute($this->sql, $filter_params);
    $stock=array();
    while($result && $row = $result->FetchRow())
    	$stock[] = $row;
    return $stock;
  }

   //------------------------------------------------------------------------------

   function get_stock_amounts_of_drugsandservices_id($drugsandservices_id){
    global $db;
    $debug=false;
    ($debug) ? $db->debug=TRUE : $db->debug=FALSE;
    if(!is_numeric($drugsandservices_id)) return array();

    // Select every column gui_stock_inventory_details reads: Amount
    // and item_id for the amount inputs, Minimum/Reorder levels for
    // the colour logic (from care_tz_stock_item_properties, as in
    // get_all_stock_amounts), plus the timestamps already selected
    // before. Amount is the per-row amount column; the headline
    // stock count elsewhere is a row count.
    $this->sql="SELECT sim.ID, sim.Amount, sim.Timestamp, sim.Timestamp_change, das.item_id, das.item_description, sip.Maximumlevel, sip.Reorderlevel, sip.Minimumlevel"
      ." FROM care_tz_stock_item_amount sim"
      ." JOIN care_tz_drugsandservices das ON sim.Drugsandservices_id = das.item_id"
      ." LEFT JOIN care_tz_stock_item_properties sip ON das.item_id = sip.Drugsandservices_id"
      ." WHERE sim.Stock_place_id=? AND sim.Drugsandservices_id=?"
      ." ORDER BY sim.Timestamp ASC, sim.ID ASC";
    $result =  $db->Execute($this->sql, array((int)CURRENT_STOCK_ID, (int)$drugsandservices_id));
    $stock=array();
    while($result && $row = $result->FetchRow())
    	$stock[] = $row;
    return $stock;
  }

   //------------------------------------------------------------------------------

   // "Change values" on the inventory-details page: update the
   // Amount of one care_tz_stock_item_amount row by its ID.
   function stock_amount_update($id, $amount){
    global $db;
    $debug=false;
    ($debug) ? $db->debug=TRUE : $db->debug=FALSE;
    $id=(int)$id;
    if($id<=0 || !is_numeric($amount)) return false;
    $amount=(int)$amount;
    if($amount<0 || $amount>$this->max_transfer_amount) return false;
    $this->sql="UPDATE care_tz_stock_item_amount SET Amount=? WHERE ID=?";
    return $db->Execute($this->sql, array($amount, $id));
  }

   //------------------------------------------------------------------------------

    function get_pending_transfers(){
    global $db;
    $debug=false;
    ($debug) ? $db->debug=TRUE : $db->debug=FALSE;
    $this->sql="SELECT ID, Drugsandservices_id, Amount, Transfer_from, Transfer_to, Timestamp_started, Timestamp_finished"
    		." FROM care_tz_stock_transfer WHERE Timestamp_started < ? AND Timestamp_finished = 0 AND Cancel_flag = 0 ORDER by Timestamp_started DESC, Drugsandservices_id ASC";
    $result =  $db->Execute($this->sql, array(time()));
    $transfers=array();
    while($result && $row = $result->FetchRow())
    	$transfers[] = $row;
    return $transfers;
  }

   //------------------------------------------------------------------------------

    // Receive one pending transfer into stock.
    // - Amount: inserts that many stock rows (legacy purchase rows
    //   carry Amount 0/NULL for one unit each, so Amount<1 means 1);
    //   Amount above the cap is refused, not truncated.
    // - Destination: Transfer_to when set, else CURRENT_STOCK_ID.
    // - Double-receive guard: the transfer is claimed with an
    //   UPDATE that only matches a still-pending row; a resubmit
    //   matches nothing and inserts nothing.
    function transfer_insert_into_stock($id){
    global $db;
    $debug=false;
    ($debug) ? $db->debug=TRUE : $db->debug=FALSE;
    $id=(int)$id;
    if($id<=0) return false;
    $this->sql="SELECT ID, Drugsandservices_id, Amount, Transfer_from, Transfer_to, Timestamp_started, Timestamp_finished, Cancel_flag"
    		." FROM care_tz_stock_transfer WHERE ID=?";
    $result =  $db->Execute($this->sql, array($id));
    $row = $result ? $result->FetchRow() : false;
    if(!$row) return false;
    if(!empty($row['Timestamp_finished']) || !empty($row['Cancel_flag'])) return false;

    $amount=(int)($row['Amount'] ?? 0);
    if($amount<1) $amount=1;
    if($amount>$this->max_transfer_amount) return false;
    $destination=(int)($row['Transfer_to'] ?? 0);
    if($destination<=0) $destination=(int)CURRENT_STOCK_ID;
    $drug_id=(int)($row['Drugsandservices_id'] ?? 0);
    if($drug_id<=0) return false;

    $db->BeginTrans();
    $this->sql="UPDATE care_tz_stock_transfer SET Timestamp_finished=? WHERE ID=? AND Timestamp_finished=0 AND Cancel_flag=0";
    $claimed = $db->Execute($this->sql, array(time(), $id));
    if(!$claimed || $db->Affected_Rows()<1){
    	$db->RollbackTrans();
    	return false;
    }
    for($i=0; $i<$amount; $i++){
    	$this->sql="INSERT INTO care_tz_stock_item_amount SET Drugsandservices_id=?, Amount=?, Stock_place_id=?, Timestamp=?";
    	$inserted = $db->Execute($this->sql, array($drug_id, 1, $destination, time()));
    	if(!$inserted){
    		$db->RollbackTrans();
    		return false;
    	}
    }
    $db->CommitTrans();
    return true;
  }

   //------------------------------------------------------------------------------

      function transfer_update($id,$newdrugid,$amount){
	    global $db;
	    $debug=false;
	    ($debug) ? $db->debug=TRUE : $db->debug=FALSE;
	    $id=(int)$id;
	    // Legacy rows can carry an empty Amount; the transfers form
	    // posts every row back, so empty means 0, not a broken UPDATE.
	    if($amount==='' || $amount===null) $amount=0;
	    if($id<=0 || !is_numeric($newdrugid) || (int)$newdrugid<=0 || !is_numeric($amount)) return false;
	    $amount=(int)$amount;
	    if($amount<0 || $amount>$this->max_transfer_amount) return false;
	    $this->sql="UPDATE care_tz_stock_transfer SET Drugsandservices_id=?, Amount=? WHERE ID=? AND Timestamp_finished=0 AND Cancel_flag=0";
	    return $db->Execute($this->sql, array((int)$newdrugid, $amount, $id));
	}

   //------------------------------------------------------------------------------

    function transfer_cancel($id){
	    global $db;
	    $debug=false;
	    ($debug) ? $db->debug=TRUE : $db->debug=FALSE;
	    $id=(int)$id;
	    if($id<=0) return false;
	    $this->sql="UPDATE care_tz_stock_transfer SET Timestamp_finished=?, Cancel_flag=1 WHERE ID=? AND Timestamp_finished=0 AND Cancel_flag=0";
	    $result = $db->Execute($this->sql, array(time(), $id));
	    // Already finished/cancelled rows match nothing: report that
	    // instead of claiming the cancel happened now.
	    return ($result && $db->Affected_Rows()>=1) ? $result : false;
	}

   //------------------------------------------------------------------------------

  function create_new_transfer($Drugsandservices_id, $Transfer_from, $Transfer_to, $Amount=1){
    global $db;
    $debug=false;
    ($debug) ? $db->debug=TRUE : $db->debug=FALSE;
    if(!is_numeric($Drugsandservices_id) || !is_numeric($Transfer_from) || !is_numeric($Transfer_to) || !is_numeric($Amount))
    	return false;
    $Amount=(int)$Amount;
    if((int)$Drugsandservices_id<=0 || (int)$Transfer_to<=0 || $Amount<1 || $Amount>$this->max_transfer_amount)
    	return false;
    $this->sql="INSERT INTO care_tz_stock_transfer SET Drugsandservices_id=?, Amount=?, Transfer_from=?, Transfer_to=?, Timestamp_started=?";
    return $db->Execute($this->sql, array((int)$Drugsandservices_id, $Amount, (int)$Transfer_from, (int)$Transfer_to, time()));
  }

  //------------------------------------------------------------------------------

  function get_all_stocks(){
    global $db;
    $debug=false;
    ($debug) ? $db->debug=TRUE : $db->debug=FALSE;
    $this->sql="SELECT ID, Stockname, Stocktype, flag_disabled FROM care_tz_stock_place ORDER BY ID ASC";
    $result =  $db->Execute($this->sql);
    $stocks=array();
    while($result && $row = $result->FetchRow())
    	$stocks[] = $row;
    return $stocks;
  }

  //------------------------------------------------------------------------------

  function get_all_stocktypes(){
    global $db;
    $debug=false;
    ($debug) ? $db->debug=TRUE : $db->debug=FALSE;
    $this->sql="SELECT ID, Description, Stocktype FROM care_tz_stock_place_types ORDER BY ID ASC";
    $result =  $db->Execute($this->sql);
    $types=array();
    while($result && $row = $result->FetchRow())
    	$types[] = $row;
    return $types;
  }

   //------------------------------------------------------------------------------

	function stock_update($id, $description, $type, $trigger){
	    global $db;
	    $debug=false;
	    ($debug) ? $db->debug=TRUE : $db->debug=FALSE;
	    $id=(int)$id;
	    if($id<=0) return false;
	    $trigger = $trigger ? 1 : 0;
	    $this->sql="UPDATE care_tz_stock_place SET Stockname=?, Stocktype=?, flag_disabled=? WHERE ID=?";
	    return $db->Execute($this->sql, array((string)($description ?? ''), (string)($type ?? ''), $trigger, $id));
	}

}

?>
