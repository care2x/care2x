<?php
$root_path = '../../../';
require($root_path.'/include/core/inc_environment_global.php');
care2x_require_area($root_path, 'wards', array('mode'=>'403')); // Stage 3 guard (AJAX endpoint)
global $db;

$dbtable='care_pharma_products_main';
$dbtablejoin='care_pharma_products_main_sub';	
# Only maxelements is read as a bare variable here (search and the
# b<N> fields are read from $_POST below). Take it explicitly
# instead of extract($_POST), which let POST overwrite $dbtable /
# $dbtablejoin before the SQL below (security Stage 2).
if(isset($_POST['maxelements'])) $maxelements=$_POST['maxelements'];
$tmpBestellNum = array();
$maxelements = $maxelements ?? '';
for($i=0;$i<=$maxelements;$i++){
	if(($_POST['b'.$i] ?? ''))
		$tmpBestellNum[] = ($_POST['b'.$i] ?? '');
}
# Stage 5: keyword bound as parameter, LIKE wildcards escaped so
# typed %/_ match literally (apostrophes/unicode preserved).
$keyword=trim(($_POST['search'] ?? ''));
$like='%'.care2x_like_escape($keyword).'%';
///$db->debug=true;

# Note: bestellnum was compared with = '%keyword%' (literal %),
# which could never match a substring; LIKE as for the other
# fields is the evident intent.
$sql="SELECT DISTINCT $dbtable.* FROM $dbtable RIGHT JOIN $dbtablejoin ON $dbtable.bestellnum = $dbtablejoin.bestellnum
		WHERE $dbtablejoin.pcs > 0 AND ( $dbtable.bestellnum LIKE ?
		OR $dbtable.artikelnum LIKE ?
		OR $dbtable.industrynum LIKE ?
		OR $dbtable.artikelname LIKE ?
		OR $dbtable.generic LIKE ?
		OR $dbtable.description LIKE ?)";
$sql_params=array($like,$like,$like,$like,$like,$like);
if(!empty($tmpBestellNum)){
	$sql .= " AND  $dbtable.bestellnum NOT IN (".implode(',',array_fill(0,count($tmpBestellNum),'?')).")";
	$sql_params=array_merge($sql_params,$tmpBestellNum);
}
$ergebnis=$db->Execute($sql,$sql_params);
	
if (!$ergebnis) {
	echo "<li>Could not successfully run query.</li>";
	exit;
}	

?>

<ul>
<?php while($zeile=$ergebnis->FetchRow()) { ?>
	<li id="<?php echo care2x_h(stripslashes($zeile["bestellnum"]));?>">
<div class="sx"><?php echo care2x_h(stripslashes($zeile["artikelname"]));echo " - ";echo care2x_h(stripslashes($zeile["generic"])); ?></div><span > / <?php echo care2x_h(stripslashes($zeile["packing"]));echo " - ";echo care2x_h(stripslashes($zeile["dose"]));?></span></li>
				<?php } ?>
</ul>