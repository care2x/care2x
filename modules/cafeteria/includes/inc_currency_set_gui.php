<?php $LDDateFormats = $LDDateFormats ?? ''; ?>
<script language="javascript">
<!--
function deleteCurrency(n,s)
{
	if(s=="main")
	{
		alert("<?php echo $LDNoMainDelete ?>");
	}
	else if (confirm("<?php echo $LDDeleteCurrency ?>"))
		{
			window.location.replace('<?php echo $thisfile.'?sid='.rawurlencode((string)($sid ?? '')).'&lang='.rawurlencode((string)($lang ?? '')) ?>&mode=delete&care2x_csrf_token=<?php echo function_exists('care2x_csrf_token') ? care2x_csrf_token() : ''; ?>&item_no=' + encodeURIComponent(n) );
		}

}
 -->
</script>


<ul>

<FONT  COLOR="<?php print $cfg['top_txtcolor']; ?>"  SIZE=+2>
<?php echo $LDSetCurrency ?> </FONT><FONT  class="prompt"><p>
<?php
if(($mode=='save') && $new_main_currency) echo '<img '.createMascot($root_path,'mascot1_r.gif','0','absmiddle').'> '.$LDNewCurrencySet.'<p>';
echo $LDPlsSelectCurrency;
?>
</font>
<p>

<form action="<?php echo $thisfile ?>" name="c_form" method="post" onSubmit="return chkForm(this)">
<table border=0 cellspacing=1 cellpadding=5>
<?php

while($ergebnis && $currency=$ergebnis->FetchRow())
{
	 if(($GLOBAL_CONFIG['kwamoja_database'] ?? '')!='') {
		 $kwdb=preg_match('/^[a-z0-9_]+$/i',(string)$GLOBAL_CONFIG['kwamoja_database']) ? $GLOBAL_CONFIG['kwamoja_database'] : '';
		 $DefaultSQL = $kwdb!=='' ? "SELECT currencydefault FROM `".$kwdb."`.companies" : "SELECT '' AS currencydefault";
		 $DefaultResult=$db->Execute($DefaultSQL);
		 $DefaultCurrencyRow=$DefaultResult ? $DefaultResult->FetchRow() : false;
		 if ($currency['item_no']==$DefaultCurrencyRow['currencydefault']) {
			 $currency['status']='main';
		 } else {
			 $currency['status']='';
		 }
	 }

  echo '<tr>
    <td bgcolor="#e9e9e9"><input type="radio" name="new_main_item" value="'.$currency['item_no'].'"';
  if($currency['status']=='main')
  {
    echo ' checked';
	$old_main_item=$currency['item_no'];
  }
  echo '></td>
	<td bgcolor="#e9e9e9"><b>'.mb_convert_encoding($currency['short_name'], 'UTF-8', 'ISO-8859-1').'</b> </FONT></td>
	<td bgcolor="#e9e9e9"><b>'.$currency['long_name'].'</b> </FONT></td>
	<td bgcolor="#f9f9f9">'.$currency['info'].'<br></td>
	<td bgcolor="#e9e9e9"><FONT ';
	if($currency['status']=='main') {
	    echo ' color="red"';
	    $ld_buffer='LD'.$currency['status'];
	    echo '>'.${$ld_buffer}.'<br>';
	}
	echo '
	</td>';
	if(defined('SET_EDIT') && SET_EDIT==1) echo '<td bgcolor="#e9e9e9">
	<a href="'.$editfile.$currency['item_no'].'"><button type="button" onClick="javascript:window.location.href=\''.$editfile.$currency['item_no'].'\'">'.$LDEditInfo.'</button></a>
	</td>';
	//echo '<td><a href="'.$thisfile.'?sid='.$sid.'&lang='.$lang.'&mode=delete&item_no='.$currency['item_no'].'"><img '.createComIcon($root_path,'delete2.gif','0').' alt="'.$LDDelete.'"></a></td>';
	if($currency['status']!='main'){
		echo '<td bgcolor="#e9e9e9"><a href="javascript:deleteCurrency('.$currency['item_no'].',\''.$currency['status'].'\')"><img '.createComIcon($root_path,'delete2.gif','0').' alt="'.$LDDelete.'"></a></td>';
	}else{
		echo '<td bgcolor="#e9e9e9">&nbsp;</td>';
	}

	echo '
	</tr>';
}
?>
</table>
<p>
<a href="<?php echo $returnfile ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDBack','Back'),''); ?></a>
<?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save')); ?>&nbsp;&nbsp;&nbsp;&nbsp;
<a href="<?php echo $returnfile ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>
<input type="hidden" name="sid" value="<?php echo $sid;?>">
<input type="hidden" name="lang" value="<?php echo $lang; ?>">
<input type="hidden" name="old_main_item" value="<?php echo $old_main_item; ?>">
<input type="hidden" name="mode" value="save">
<input type="hidden" name="validator" value="<?php for($i=0;$i<sizeof(is_array($LDDateFormats ?? null) ? $LDDateFormats : array());$i++) echo $LDDateFormats[$i]."_"; ?>">
</form>
<p><br><p>
<hr>
<a href="<?php echo $bottomlink; ?>">
 <img <?php echo createComIcon($root_path,'bul_arrowgrnsm.gif','0') ?>> <?php echo $bottomlink_txt; ?></a>
 </ul>
