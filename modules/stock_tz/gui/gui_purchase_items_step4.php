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
<table width="100%" border="0">
 <tr valign=top>
  <td bgcolor="#99ccff" >
  <table width="100%" border="0" cellpadding="0" cellspacing="0">
	  <tr  class="titlebar" >
	  	<td>&nbsp;&nbsp;<font color="#330066">Purchase Items - Final Summary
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
    <td><form name="step4" method="post" action="purchase_items_step4.php"><input type="hidden" name="task" value="create_transfers">
<table width="100%" border="0" bgcolor="#CAD3EC" cellpadding="1" cellspacing="1">
          <tr>
            <td width="100%" align="center"><table width="750" border="0">
                    <tr bgcolor="#ffffdd">
                      <td valign="top"><b><?php echo !empty($purchase_done) ? 'Following items are now in transfer (incoming):' : 'Following items will be put in transfer (incoming) when you confirm:'; ?></b></td>
					</tr>
					<tr>
					  <td valign="top">
					  	<table border="0" width="750" bgcolor="#ffffdd" cellpadding="1" cellspacing="2">
					  <?php
					  $summary_items = !empty($purchase_done) ? (array)($created_items ?? array()) : (array)$tempitems;
					  if(empty($summary_items) && empty($skipped_items))
					  	echo '<tr bgcolor="#ffffaa"><td colspan="3">Nothing pending. Go back to Purchase Items and select items first; nothing was saved here.</td></tr>';
					  foreach($summary_items as $x=>$v)
					  	echo '<tr bgcolor="#ffffaa"><td width="100">'.care2x_h($x).'</td><td>'.care2x_h($stock_obj->get_description($x)).'</td><td width="90">'.care2x_h($v).' Pcs.</td></tr>';
					  foreach((array)($skipped_items ?? array()) as $x=>$v)
					  	echo '<tr bgcolor="#ffcccc"><td width="100">'.care2x_h($x).'</td><td>'.care2x_h($stock_obj->get_description($x)).' <b>(skipped, not saved)</b></td><td width="90">'.care2x_h($v).' Pcs.</td></tr>';
					  ?> 
					  	</table>
					  	</td>
					  </tr>
                    <tr bgcolor="#ffffdd">
					  <td valign="top"><b>You should order these items from suppliers:</b></td>
					</tr>
					<tr>
					  <td valign="top">
					  	<table border="0" width="750" bgcolor="#ffffdd" cellpadding="1" cellspacing="2">
					  <?php
					  foreach((array)$temporders as $x=>$v)
					  	echo '<tr bgcolor="#ffffaa"><td width="100">'.care2x_h($x).'</td><td>'.care2x_h($stock_obj->get_order_description($x)).'</td></tr>';
					  ?> 
					  	</table>
					  	</td>
					  </tr>
                  </table>
                  
              <br>
              <?php if(empty($purchase_done) && !empty($tempitems)) { ?><input type="submit" value="Confirm: save to transfer table"><br><br><?php } ?>
              <a href="stock_tz_pass.php">Back to menu</a> </td>
          </tr>
          <tr>
            <td align="center">&nbsp;</td>
          </tr>
          <tr>
            <td>
<div align="center"><br>                
             </div>
            </td>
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