<script  language="javascript">
function popNotes(d){
	alert(d);
}
-->
</script>
<table border=0 cellpadding=4 cellspacing=1 width=100% class="frame">
  <tr bgcolor="#f6f6f6">
    <td <?php echo $tbg; ?>><FONT color="#000066"><?php echo $LDDate; ?></td>
    <td <?php echo $tbg; ?>><FONT color="#000066"><?php echo $LDTime; ?></td>
     <td <?php echo $tbg; ?>><FONT color="#000066"><?php echo $LDWeight; ?></td>
    <td <?php echo $tbg; ?>>&nbsp;</td>
    <td  <?php echo $tbg; ?>><FONT color="#000066"><?php echo $LDHeight; ?></td>
    <td <?php echo $tbg; ?>>&nbsp;</td>
     <td  <?php echo $tbg; ?>><FONT color="#000066"><?php echo $LD['head_circumference']; ?></td>
    <td <?php echo $tbg; ?>>&nbsp;</td>
   <td  <?php echo $tbg; ?>><FONT color="#000066"><?php echo $LDEncounterNr; ?></td>
  </tr>

<?php
$toggle=0;
foreach($msr_comp as $x=>$row){
	if($toggle) $bgc='#f3f3f3';
		else $bgc='#fefefe';
	$toggle=!$toggle;
?>
  <tr bgcolor="<?php echo care2x_h($bgc); ?>">
    <td><?php echo care2x_h(@formatDate2Local($row['msr_date'],$date_format)); ?></td>
    <td><?php echo strtr($row['msr_time'],'.',':'); ?></td>
    <td>
	<?php 
    if($row[6]['notes']) {
        echo '<a href="javascript:popNotes('.care2x_h(json_encode((string)($row[6]['notes'] ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)).')" title="'.care2x_h($row[6]['notes']).'">'.care2x_h($row[6]['value']).'</a>';
    }
    else {
        echo care2x_h($row[6]['value']);
    }
	?></td>
     <td><FONT SIZE=1 ><?php echo care2x_h($unit_ids[$row[6]['unit_nr']]); ?></td>
    <td>
	<?php 
    if($row[7]['notes']){
        echo '<a href="javascript:popNotes('.care2x_h(json_encode((string)($row[7]['notes'] ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)).')" title="'.care2x_h($row[7]['notes']).'">'.care2x_h($row[7]['value']).'</a>';
    }
    else {
        echo care2x_h($row[7]['value']);
    }
	?></td>
     <td><FONT SIZE=1 ><?php echo care2x_h($unit_ids[$row[7]['unit_nr']]); ?></td>
    <td>
	<?php 
    if($row[9]['notes']) {
        echo '<a href="javascript:popNotes('.care2x_h(json_encode((string)($row[9]['notes'] ?? ''),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)).')" title="'.care2x_h($row[9]['notes']).'">'.care2x_h($row[9]['value']).'</a>';
    }
    else{
        echo care2x_h($row[9]['value']);
    }
	?></td>
     <td><FONT SIZE=1 ><?php echo care2x_h($unit_ids[$row[9]['unit_nr']]); ?></td>
   <td><?php echo (int)($row['encounter_nr']); ?></td>
  </tr>

<?php
}
?>

</table>
<?php
if($parent_admit&&!$is_discharged) {
?>
<p>
<img <?php echo createComIcon($root_path,'bul_arrowgrnlrg.gif','0','absmiddle'); ?>>
<a href="<?php echo $thisfile.URL_APPEND.'&pid='.((int)($_SESSION['sess_pid'] ?? '')).'&target='.care2x_h(rawurlencode((string)($target ?? ''))).'&mode=new'; ?>"> 
<?php echo $LDEnterNewRecord; ?>
</a>
<?php
}
?>
