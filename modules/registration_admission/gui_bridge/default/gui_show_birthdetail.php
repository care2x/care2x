<table border=0 cellpadding=1 cellspacing=1 width=100% class="frame care2x-birthdetail-table">
<?php
if($rows){
	# Get the field names
	$fields=$obj->coreFieldNames();

	foreach($fields as $z=>$x){
		if($x=='status') break;
		if(empty($birth[$x])||stristr('nr,encounter_nr,delivery_date,pid',$x)) continue;
?>


  <tr bgcolor="#fefefe">
    <td><FONT color="#006600"><b><?php echo $LD[$x]; ?></b></td>
    <td>
	<?php
		switch($x){
				    //  header('Location:aufnahme_daten_zeigen.php'.URL_REDIRECT_APPEND.'&encounter_nr='.$encounter_nr.'&origin=admit&sem=isadmitted&target=entry');

			case 'parent_encounter_nr': echo'<a href="aufnahme_daten_zeigen.php'.URL_APPEND.'&encounter_nr='.(int)$birth[$x].'&origin=admit&target='.care2x_h(rawurlencode((string)($target ?? ''))).'">'.care2x_h($birth[$x]).'</a>'; break;
			case 'delivery_date': echo care2x_h(formatDate2Local($birth[$x],$date_format)); break;
			case 'c_s_reason': 	echo nl2br(care2x_h($birth[$x])); break;
			case 'delivery_mode':
					$buf=$obj->getDeliveryMode($birth[$x]);
					if(isset(${$buf['LD_var']}) && ${$buf['LD_var']}) echo ${$buf['LD_var']};
						else echo care2x_h($buf['name']);
					break;
			case 'feeding':
					$buf=$obj->getFeedingType($birth[$x]);
					if(isset(${$buf['LD_var']}) && ${$buf['LD_var']}) echo ${$buf['LD_var']};
						else echo care2x_h($buf['name']);
					break;
			case 'disease_category':
					$buf=$obj->getDiseaseCategory($birth[$x]);
					if(isset(${$buf['LD_var']}) && ${$buf['LD_var']}) echo ${$buf['LD_var']};
						else echo care2x_h($buf['name']);
					break;
			case 'outcome':
					$buf=$obj->getOutcome($birth[$x]);
					if(isset(${$buf['LD_var']}) && ${$buf['LD_var']}) echo ${$buf['LD_var']};
						else echo care2x_h($buf['name']);
					break;
			case 'born_before_arrival':
					if($birth[$x]) echo $LDYes;
						else echo $LDNo;
					break;
			case 'posterio_occipital_position':
					if($birth[$x]) echo $LDYes;
						else echo $LDNo;
					break;
			case 'face_presentation':
					if($birth[$x]) echo $LDYes;
						else echo $LDNo;
					break;
			case 'classification': 	echo nl2br(care2x_h($birth[$x])); break;
			default: echo care2x_h($birth[$x]);
		}
	?></td>
  </tr>

<?php
	}
}
?>
</table>
<?php
if($parent_admit&&$edit) {
?>
<p class="care2x-birthdetail-actions">
<?php echo createCssButton($rows ? $LD['update_bd'] : $LDEnterNewRecord,$thisfile.URL_APPEND.'&pid='.((int)($_SESSION['sess_pid'] ?? '')).'&target='.rawurlencode((string)($target ?? '')).'&mode=new&allow_update='.(int)$allow_update,array('class'=>'care2x-option-ajax-link')); ?>
<?php
}
?>
