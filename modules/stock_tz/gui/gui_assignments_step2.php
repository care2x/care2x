<html>
<head>
<title>Care2x - Stock</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<?php require($root_path.'include/core/inc_css_a_hilitebu.php'); ?>
<script language="JavaScript" type="text/JavaScript">
<!--
function MM_jumpMenu(targ,selObj,restore){ //v3.0
  var _w=(targ=='parent')?window.parent:(targ=='top')?window.top:(targ=='self'||targ=='')?window:(window.frames[targ]||window.parent.frames[targ]||window); _w.location=selObj.options[selObj.selectedIndex].value;
  if (restore) selObj.selectedIndex=0;
}
//-->
</script>
</head>

<body>
<?php if(!empty($stock_error)) echo '<p align="center"><font color="red"><b>'.care2x_h($stock_error).'</b></font></p>'; if(!empty($stock_message)) echo '<p align="center"><font color="green"><b>'.care2x_h($stock_message).'</b></font></p>'; ?>
<p align="center"><font color="red"><b>Assignments is not implemented yet. Searching works, but no transfer will be created or saved.</b></font></p>
<table width="100%" border="0">
 <tr valign=top>
  <td bgcolor="#99ccff" >
  <table width="100%" border="0" cellpadding="0" cellspacing="0">
	  <tr  class="titlebar" >
	  	<td>&nbsp;&nbsp;<font color="#330066">Assign to another Stock - Step 2
</font></td>
	  	<td align="right" width="213"><a href="<?php echo care2x_h($_SESSION['backpath_diag'] ?? 'stock_main_menu.php');?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDBack','Back'),''); ?></a><?php if(($_SESSION['ispopup'] ?? '')=="true")
	  		$closelink='javascript:window.close();';
	  	else
	  		$closelink='../../main/landing.php?ntid=false&lang='.(isset($lang)?$lang:'en');
	  	?><a href="<?php echo care2x_h($closelink); ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>
	  	</td>
	  </tr>
  </table>
    </td>
 </tr>
  <tr>
    <td><form name="step2" method="post" action="">
<table width="100%" border="0" bgcolor="#CAD3EC" cellpadding="1" cellspacing="1">
          <tr>
            <td width="100%" align="center">
                  <table border="0" cellpadding="0" cellspacing="0">
                  	<tr>
               		  <td>
                  			Select a destination:<br>
                  			<select name="destination" disabled>
								<option value="-1">-- please select a destination --</option>
								<?php foreach((array)($stocks ?? array()) as $stock_row) echo '<option value="'.care2x_h($stock_row['ID'] ?? '').'">'.care2x_h($stock_row['Stockname'] ?? '').'</option>'; ?>
           			    </select><input type="hidden" value="finalize" name="mode"></td>
                  	</tr>

                  </table>
                  <table width="600" border="0" bgcolor=#ffffdd>
                    <tr bgcolor=#ffffaa>
                      <td width="38">ID</td>
                      <td width="146">Name</td>
                      <td width="130">Dealer</td>
                      <td width="57">Packsize</td>
                      <td width="70">Price/pack</td>
                      <td width="53">Amount</td>
                      <td width="76">To transfer </td>
                    </tr>
                    <?php if(empty($item_no)) { ?>
                    <tr><td colspan="7">No items selected.</td></tr>
                    <?php } foreach((array)$item_no as $v) { ?>
                    <tr>
                      <td><?php echo care2x_h($v); ?></td>
                      <td colspan="5"><?php echo care2x_h($product_obj->get_description($v)); ?></td>
                      <td><input type="text" name="amount_<?php echo (int)$v; ?>" size="10" disabled></td>
                    </tr>
                    <?php } ?>
                  </table>
            <br>
            <input type="submit" name="Submit" value="Finalize transfer (not implemented)" disabled></td>
          </tr>

        </table>              
	 	</form>
	</td>
  </tr>
</table>
</body>
</html>
<script language="javascript">
if(document.icd10 && document.icd10.keyword) document.icd10.keyword.focus();
</script>