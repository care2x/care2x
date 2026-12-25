<?php
/*
 * Created on 25.06.2007
 *
 * To change the template for this generated file go to
 * Window - Preferences - PHPeclipse - PHP - Code Templates
 */

require('./roots.php');

require($root_path.'include/core/inc_environment_global.php');
require($root_path.'include/care_api_classes/class_tz_pharmacy.php');


/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2005 Robert Meggle based on the development of Elpidio Latorilla (2002,2003,2004,2005)
* elpidio@care2x.org, meggle@merotech.de
* Updated by: Alexander Irro - alexander.irro@merotech.de
* See the file "copy_notice.txt" for the licence notice
*/
$lang_tables[]='pharmacy.php';
define('NO_2LEVEL_CHK',1);
require($root_path.'include/core/inc_front_chain_lang.php');



$debug=FALSE;
// Endable db-debugging if variable debug is true
($debug) ? $db->debug=TRUE : $db->debug=FALSE;

$product_obj = new Product();
$product_obj->usePriceDescriptionTable();


if (($_POST['submit'] ?? '')=='submit') {
	// post button is pressed, store the data (POST + central CSRF token)
	if ($debug) echo "current mode is submit!<br>";

	  $timestamp = time();
	  $user = $_SESSION['sess_user_name'] ?? '';

	  for ($price_row=1; $price_row<=7; $price_row++) {
	    $short_val = $_POST['short_'.$price_row] ?? '';
	    $long_val = $_POST['long_'.$price_row] ?? '';
	    $is_insurance_val = (($_POST['is_insurance'] ?? '')==$price_row) ? 1 : 0;
	    ${'short_'.$price_row} = $short_val;
	    ${'long_'.$price_row} = $long_val;
	    ${'is_insured_'.$price_row} = $is_insurance_val;
	    $db->Execute("Update care_tz_drugsandservices_description set ShowDescription=?, FullDescription=?, is_insurance_price=? where ID=?",
	      array($short_val,$long_val,$is_insurance_val,$price_row));
	  }

} else {
	// first call of this page, just show what we have stored at the database
	if ($debug) echo "current mode is default/first call of this page!<br>";

	$allItems=$product_obj->getAllDataObject();

	$index=0;
	while($allItems && $row=$allItems->FetchRow()){
		$short[$index] = $row['ShowDescription'];
		$long[$index] = $row['FullDescription'];
		$is_insurance[$index] = $row['is_insurance_price'];
		$timestamp=$row['last_change'];
		$user=$row['UID'];
		$index ++;

	}
	// quite navie, but's working:
	$short_1=($short[0] ?? ''); $long_1=($long[0] ?? ''); $is_insured_1 = ($is_insurance[0] ?? '');
	$short_2=($short[1] ?? ''); $long_2=($long[1] ?? ''); $is_insured_2 = ($is_insurance[1] ?? '');
	$short_3=($short[2] ?? ''); $long_3=($long[2] ?? ''); $is_insured_3 = ($is_insurance[2] ?? '');
	$short_4=($short[3] ?? ''); $long_4=($long[3] ?? ''); $is_insured_4 = ($is_insurance[3] ?? '');

	$short_5=($short[4] ?? ''); $long_5=($long[4] ?? ''); $is_insured_5 = ($is_insurance[4] ?? '');
	$short_6=($short[5] ?? ''); $long_6=($long[5] ?? ''); $is_insured_6 = ($is_insurance[5] ?? '');
	$short_7=($short[6] ?? ''); $long_7=($long[6] ?? ''); $is_insured_7 = ($is_insurance[6] ?? '');


} // end of if ($_POST['submit']=='submit')


 require ('gui/gui_edit_pricesettings.php');
?>
