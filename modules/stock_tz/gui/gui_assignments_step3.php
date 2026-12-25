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
	  	<td>&nbsp;&nbsp;<font color="#330066">Assign to another Stock - Step 3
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
                  <p align="center">Nothing was transferred or saved. This step is a placeholder
                  until Assignments is implemented; the items and destination shown
                  here before were hardcoded examples.</p>
            <br>
            <a href="stock_tz_pass.php">Back to menu</a> </td>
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