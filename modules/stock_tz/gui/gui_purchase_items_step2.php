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
<script language="javascript" src="js/stock_tz_forms.js"></script>
</head>

<body>
<?php if(!empty($stock_error)) echo '<p align="center"><font color="red"><b>'.care2x_h($stock_error).'</b></font></p>'; if(!empty($stock_message)) echo '<p align="center"><font color="green"><b>'.care2x_h($stock_message).'</b></font></p>'; ?>
<table width="100%" border="0">
 <tr valign=top>
  <td bgcolor="#99ccff" >
  <table width="100%" border="0" cellpadding="0" cellspacing="0">
	  <tr  class="titlebar" >
	  	<td>&nbsp;&nbsp;<font color="#330066">Purchase Items - Step 2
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
    <td><form name="step2" method="post" action="" onSubmit="javascript:submit_form(this,'purchase_items_step2.php','<?php echo care2x_h($sid ?? '') ?>','search'); return false;">
<table width="100%" border="0" bgcolor="#CAD3EC" cellpadding="1" cellspacing="1">
          <tr>
            <td width="100%" align="center"><table width="600" border="0">
                    <tr>
                      <td width="265" valign="top">Selected druglist Items:<br>

                        <select name="selected_item_list[]" size="24" style="width:335px;" ondblclick="javascript:document.step2.keyword.value=this.options[selectedIndex].text;">
                  <!-- dynamically managed content -->
                  <?php foreach((array)$item_no as $v)
                  			echo '<option value="'.care2x_h($v).'">'.care2x_h($stock_obj->get_description($v)).'</option>';
                  ?>
                  <!-- dynamically managed content -->
                        </select> 
                      Double click to transfer item to search field. </td>
                      <td><table border="0" cellpadding="0" cellspacing="0">
                        <tr>
                          <td colspan="2"> Search for:<br>
                              <input type="text" size="20" name="keyword" value="<?php echo care2x_h($keyword ?? ''); ?>">
                              <select name="supplier" style="width: 117px">
                              <?php
                              	$suppliers = $stock_obj->get_stock_suppliers();
                              	foreach($suppliers as $x=>$v)
                              	{
                              		$selected = ((int)$supplier===(int)$x) ? " selected " : "";
                              		echo '<option value="'.care2x_h($x).'"'.$selected.'>'.care2x_h($v).'</option>';
                              	}
                              ?>
                              </select>
                              <input name="button" type="button"  onClick="javascript:submit_form(this,'purchase_items_step2.php','<?php echo care2x_h($sid ?? '') ?>','search');" value="search">                          </td>
                        </tr>
                      </table>
                        Results:
                        <select name="itemlist[]" size="14" style="width:335px;" ondblclick="javascript:item_add();">
  				<?php 
  				if($search_results)
              while($row=$search_results->FetchRow())
              {
              	echo '<option value="'.care2x_h($row['Supplier_item_id1'] ?? '').'">'.care2x_h($row['Supplier_item_name'] ?? '').' ('.care2x_h($row['Supplier_item_packsize'] ?? '').' Pcs.)</option>';
              }
              ?>
                        </select>
                        <table border="0" cellpadding="0" cellspacing="0" align="center" width="335">
                          <tr>
                            <td width="33%"><a href="#" onClick="javascript:item_add();"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'products','LDAddItem','Add item'),''); ?></a></td>
                            <td width="34%" align="center"><a href="#" onClick="javascript:submit_form(this,'purchase_items_step3.php','<?php echo care2x_h($sid ?? '') ?>','done')"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'products','LDImFinished',"I'm finished"),''); ?></a></td>
                            <td width="33%" align="right"><a href="#" onClick="javascript:item_delete();"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'products','LDDeleteItem','Delete item'),''); ?></a></td>
                          </tr>
                        </table>
                        <br>
                        Order list:
                        <select name="selected_order_list[]" size="5" style="width:335px;" ondblclick="javascript:item_delete();">
                  <!-- dynamically managed content -->
                  <?php foreach((array)$order_no as $v)
                  			echo '<option value="'.care2x_h($v).'">'.care2x_h($stock_obj->get_order_description($v)).'</option>';
                  ?>
                  <!-- dynamically managed content -->
                        </select></td>
                    </tr>
                  </table>
            <br></td>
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