<?php
$noresize = $noresize ?? '';
$aux1 = $aux1 ?? '';
if(!isset($searchform_count) || !$searchform_count){
?>

	<script language="javascript">
	<!--
		function chkSearch(d){
			if((d.searchkey.value=="") || (d.searchkey.value==" ")){
				d.searchkey.focus();
				return false;
			}else	{
				return true;
			}
		}
	// -->
	</script>

<?php
}
?>

	<table border=0 cellspacing=5 cellpadding=5>
		<tr bgcolor="<?php if($searchmask_bgcolor)  echo care2x_h($searchmask_bgcolor); else echo "#ffffff"; ?>">
			<td>

			<form	method="post" name="searchform<?php if($searchform_count) echo "_".$searchform_count; ?>" onSubmit="return chkSearch(this)"
				<?php if(isset($search_script) && $search_script!='') echo 'action="'.care2x_h($search_script).'"'; ?>
			>
				&nbsp;
				<br>
				<?php echo $searchprompt ?>:
				<br>
				<input type="text" name="searchkey" size=40 maxlength=80><p>
<?php
				if(defined('SHOW_FIRSTNAME_CONTROLLER')&&SHOW_FIRSTNAME_CONTROLLER){
?>
				<input type="checkbox" name="firstname_too" <?php if(isset($firstname_too) && $firstname_too) echo 'checked'; ?>> <?php echo $LDIncludeFirstName; ?><p>
<?php
}
?>
				<?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSearch','Search')); ?>
				<input type="hidden" name="sid" value="<?php echo care2x_h($sid ?? ''); ?>">
				<input type="hidden" name="lang" value="<?php echo care2x_h($lang ?? ''); ?>">
				<input type="hidden" name="noresize" value="<?php echo care2x_h($noresize ?? ''); ?>">
				<input type="hidden" name="target" value="<?php echo care2x_h($target ?? ''); ?>">
				<input type="hidden" name="user_origin" value="<?php echo care2x_h($user_origin ?? ''); ?>">
				<input type="hidden" name="retpath" value="<?php echo care2x_h($retpath ?? ''); ?>">
				<input type="hidden" name="aux1" value="<?php echo care2x_h($aux1 ?? ''); ?>">
				<input type="hidden" name="ipath" value="<?php echo care2x_h($ipath ?? ''); ?>">
				<input type="hidden" name="mode" value="search">
			</form>

			</td>
		</tr>
	</table>
