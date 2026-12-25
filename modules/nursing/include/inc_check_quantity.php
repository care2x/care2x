<?php
$root_path = '../../../';
require($root_path.'/include/core/inc_environment_global.php');
care2x_require_area($root_path, 'wards', array('mode'=>'403')); // Stage 3 guard (AJAX endpoint)
global $db;
# Only dose/times are read as bare variables here (bestellnum is
# read from $_POST below). Take them explicitly instead of
# extract($_POST), which let POST overwrite $db and other
# application variables (security Stage 2).
if(isset($_POST['dose'])) $dose=$_POST['dose'];
if(isset($_POST['times'])) $times=$_POST['times'];

# Stage 5: bound as parameter below, no addslashes.
$keyword=trim(($_POST['bestellnum'] ?? ''));
//$db->debug=true;
$dose = $dose ?? 0;
$times = $times ?? 0;
$totalQuantity = $times * $dose;

//how many of bestellnum do i have on the pharmacy ?
$sql="SELECT care_pharma_products_main.bestellnum,
       care_pharma_products_main.artikelname,
       sum(care_pharma_products_main_sub.pcs) AS pharma
    FROM care_pharma_products_main
         INNER JOIN care_pharma_products_main_sub ON (
         care_pharma_products_main.bestellnum =
          care_pharma_products_main_sub.bestellnum)
    WHERE care_pharma_products_main_sub.bestellnum = ?
    GROUP BY care_pharma_products_main.bestellnum";

$pharmaStock=$db->Execute($sql,array($keyword));
	
if (!$pharmaStock) {
	echo "<li>Could not successfully run query.</li>";
	exit;
}	
$pharmaQuantity = 0;
while($zeile=$pharmaStock->FetchRow()) { 
	$pharmaQuantity = $zeile["pharma"];
}

//how many of bestellnum do i have waiting to be ordered ?
$sql="SELECT sum(care_encounter_prescription_sub.quantity) AS presc,
          care_encounter_prescription_sub.bestellnum,
          care_encounter_prescription_sub.article
    FROM care_encounter_prescription_sub
    WHERE care_encounter_prescription_sub.`status` = 'saved'
    AND care_encounter_prescription_sub.bestellnum = ?
    GROUP BY care_encounter_prescription_sub.bestellnum,
      	care_encounter_prescription_sub.article";

$requests=$db->Execute($sql,array($keyword));
	
if (!$requests) {
	echo "<li>Could not successfully run query.</li>";
}
	
$requestQuantity = 0;
while($zeile=$requests->FetchRow()) {
	$requestQuantity = $zeile["presc"];
}

if ( ( $pharmaQuantity - $requestQuantity ) < $totalQuantity ) 
	echo "0";
else 
	echo "1";
?>
