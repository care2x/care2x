<html>
<head>
<title>Care2x - Stock</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../../css/themes/default/default.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript">
<!--
function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}
//-->
</script>
<script language="javascript" src="../../js/check_stock_purchase_items_form.js"></script>
</head>

<body>
<table width="100%" border="0">
 <tr valign=top>
  <td bgcolor="#99ccff" >
  <table width="100%" border="0" cellpadding="0" cellspacing="0">
	  <tr  class="titlebar" >
	  	<td>&nbsp;&nbsp;<font color="#330066">Assign to another Stock - Step 2
</font></td>
	  	<td align="right" width="213"><a href="<?php echo ($_SESSION['backpath_diag'] ?? 'stock_main_menu.php');?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDBack','Back'),''); ?></a><?php if(($_SESSION['ispopup'] ?? '')=="true")
	  		$closelink='javascript:window.close();';
	  	else
	  		$closelink='../../main/startframe.php?ntid=false&lang='.(isset($lang)?$lang:'en');
	  	?><a href="<?php echo $closelink; ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>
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
                  			<select name="destination">
								<option value="-1">-- please select a destination --</option>
								<option value="123">Selian Town Clinic</option>
								<option value="125">Dispensery #1</option>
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
                    <tr>
                      <td>4711</td>
                      <td>Aspirin</td>
                      <td>Mems</td>
                      <td>24</td>
                      <td>1000</td>
                      <td>10</td>
                      <td>
                        <input type="text" name="amount" size="10">
                      </td>
                    </tr>
                    <tr>
                      <td>4712</td>
                      <td>ASS 500</td>
                      <td>Mems</td>
                      <td>36</td>
                      <td>1000</td>
                      <td>15</td>
                      <td>
                        <input type="text" name="amount" size="10">
                      </td>
                    </tr>
                  </table>
            <br>
            <input type="submit" name="Submit" value="Finalize transfer"></td>
          </tr>

        </table>              
	 	</form>
	</td>
  </tr>
</table>
</body>
</html>
<script language="javascript">
document.icd10.keyword.focus();
</script>