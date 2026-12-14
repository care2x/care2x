<?php

require('./roots.php');

require($root_path.'include/core/inc_environment_global.php');
/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2005 Robert Meggle based on the development of Elpidio Latorilla (2002,2003,2004,2005)
* elpidio@care2x.org, meggle@merotech.de
*
* See the file "copy_notice.txt" for the licence notice
*
* Manage Dealers: insert/edit/delete rows in care_tz_stock_suppliers.
* This page was linked from the stock main menu but never built upstream;
* added 2026-12-12 following the existing stock_tz page pattern.
*/

$local_user='aufnahme_user';
require($root_path.'include/core/inc_front_chain_lang.php');

$message = '';
$error = '';
$edit_dealer = null;
$confirm_delete = null;

$task = $_POST['task'] ?? '';
$dealer_id = isset($_REQUEST['dealer_id']) ? (int)$_REQUEST['dealer_id'] : 0;
$dealer_name = isset($_POST['dealer_name']) ? trim($_POST['dealer_name']) : '';

if ($task === 'insert' || $task === 'update') {
	if ($dealer_name === '') {
		$error = 'Please enter a dealer name.';
		if ($task === 'update' && $dealer_id > 0) {
			$edit_dealer = array('ID' => $dealer_id, 'Name' => '');
		}
	} elseif ($task === 'insert') {
		$res = $db->Execute("INSERT INTO care_tz_stock_suppliers (Name) VALUES (?)", array($dealer_name));
		if ($res) {
			$message = 'Dealer "'.htmlspecialchars($dealer_name, ENT_QUOTES, 'UTF-8').'" added.';
		} else {
			$error = 'Could not add dealer: '.$db->ErrorMsg();
		}
	} else {
		if ($dealer_id <= 0) {
			$error = 'No dealer selected for editing.';
		} else {
			$res = $db->Execute("UPDATE care_tz_stock_suppliers SET Name=? WHERE ID=?", array($dealer_name, $dealer_id));
			if ($res) {
				$message = 'Dealer "'.htmlspecialchars($dealer_name, ENT_QUOTES, 'UTF-8').'" saved.';
			} else {
				$error = 'Could not save dealer: '.$db->ErrorMsg();
				$edit_dealer = array('ID' => $dealer_id, 'Name' => $dealer_name);
			}
		}
	}
} elseif ($task === 'delete') {
	if ($dealer_id <= 0) {
		$error = 'No dealer selected for deletion.';
	} else {
		// Block deletion while supplier-list items still reference this dealer,
		// otherwise purchase ordering would point at a missing supplier.
		$res = $db->Execute("SELECT COUNT(*) AS cnt FROM care_tz_stock_supplier_lists WHERE Supplier_id=?", array($dealer_id));
		$row = $res ? $res->FetchRow() : null;
		$refcount = $row ? (int)$row['cnt'] : 0;
		if ($refcount > 0) {
			$error = 'This dealer still has '.$refcount.' item(s) in its supplier list and cannot be deleted. Remove those items first.';
		} else {
			$res = $db->Execute("DELETE FROM care_tz_stock_suppliers WHERE ID=?", array($dealer_id));
			if ($res) {
				$message = 'Dealer deleted.';
			} else {
				$error = 'Could not delete dealer: '.$db->ErrorMsg();
			}
		}
	}
} elseif (isset($_GET['edit']) && $dealer_id > 0) {
	$res = $db->Execute("SELECT ID, Name FROM care_tz_stock_suppliers WHERE ID=?", array($dealer_id));
	$edit_dealer = $res ? $res->FetchRow() : null;
	if (!$edit_dealer) {
		$error = 'Dealer not found.';
		$edit_dealer = null;
	}
} elseif (isset($_GET['delete']) && $dealer_id > 0) {
	$res = $db->Execute("SELECT s.ID, s.Name, COUNT(l.ID) AS item_count FROM care_tz_stock_suppliers s LEFT JOIN care_tz_stock_supplier_lists l ON l.Supplier_id=s.ID WHERE s.ID=? GROUP BY s.ID, s.Name", array($dealer_id));
	$confirm_delete = $res ? $res->FetchRow() : null;
	if (!$confirm_delete) {
		$error = 'Dealer not found.';
		$confirm_delete = null;
	}
}

$dealers = array();
$res = $db->Execute("SELECT s.ID, s.Name, COUNT(l.ID) AS item_count FROM care_tz_stock_suppliers s LEFT JOIN care_tz_stock_supplier_lists l ON l.Supplier_id=s.ID GROUP BY s.ID, s.Name ORDER BY s.Name ASC");
if ($res) {
	while ($row = $res->FetchRow()) {
		$dealers[] = $row;
	}
}

require ("gui/gui_manage_dealers.php");

?>
