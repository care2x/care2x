<table border=0 cellpadding=4 cellspacing=1 width="100%">
<?php
while($row=$result->FetchRow()){

/*	if($row['encounter_class_nr']==1) $full_en=$row['encounter_nr']+$GLOBAL_CONFIG['patient_inpatient_nr_adder']; // inpatient admission
		else $full_en=$row['encounter_nr']+$GLOBAL_CONFIG['patient_outpatient_nr_adder']; // outpatient admission
*/
	$full_en=$row['encounter_nr'];
	# Prepare the category value
	if(isset(${$row['cat_LD_var']})&&!empty(${$row['cat_LD_var']}))  $cat_name=${$row['cat_LD_var']};
		else $cat_name=$row['cat_name'];

	# Prepare the localization value
	if(isset(${$row['loc_LD_var']})&&!empty(${$row['loc_LD_var']}))  $loc_name=${$row['loc_LD_var']};
		else $loc_name=$row['loc_name'];


?>

  <tr bgcolor="#fefefe">
    <td><FONT SIZE=-1  FACE="Arial"><?php echo (int)($full_en); ?></td>
    <td><FONT SIZE=-1  FACE="Arial" color="#006600"><b><?php echo care2x_h($row['code']); ?></b></td>
    <td rowspan=2 valign="top"><FONT SIZE=-1  FACE="Arial"><?php echo '<i>'.care2x_h($row['parent_desc']).'</i><br>';echo care2x_h($row['description']); ?></td>
    <td><FONT SIZE=-1  FACE="Arial"><?php echo care2x_h($cat_name); ?></td>
  </tr>
  <tr bgcolor="#fefefe">
    <td><FONT SIZE=-1  FACE="Arial"><?php echo care2x_h(@formatDate2Local($row['date'],$date_format)); ?></td>
    <td><FONT SIZE=-1  FACE="Arial"><?php echo care2x_h($row['code_version']); ?></td>
    <td><FONT SIZE=-1  FACE="Arial"><?php echo care2x_h($loc_name); ?></td>
  </tr>
<!--   <tr bgcolor="#fefefe">
    <td><FONT SIZE=-1  FACE="Arial"><?php echo care2x_h($row['diagnosing_dept_nr']); ?></td>
    <td><FONT SIZE=-1  FACE="Arial"><?php echo care2x_h($row['localcode']); ?></td>
    <td><FONT SIZE=1  FACE="Arial"><?php echo care2x_h($row['diagnosing_clinician']); ?></td>
  </tr> -->

<?php
}
?>
</table>
