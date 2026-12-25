<!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 3.0//EN" "html.dtd">
<HTML>
<HEAD>
 <TITLE>Care2x - Stock</TITLE>
 <meta name="Description" content="Hospital and Healthcare Integrated Information System - CARE2x">
 <meta name="Author" content="Robert Meggle">
 <meta name="Generator" content="various: Quanta, AceHTML 4 Freeware, NuSphere, PHP Coder">
 <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<script language="javascript" >
<!-- 
function gethelp(x,s,x1,x2,x3,x4)
{
	if (!x) x="";
	urlholder="../../main/help-router.php?sid=<?php echo care2x_h($sid ?? '')."&lang=".care2x_h($lang ?? 'en');?>&helpidx="+x+"&src="+s+"&x1="+x1+"&x2="+x2+"&x3="+x3+"&x4="+x4;
	if(window.care2xOpenHelpModal){care2xOpenHelpModal(urlholder);}else{var _hs=document.createElement('script');_hs.src=(urlholder.indexOf('main/help-router.php')>=0)?urlholder.replace(/main\/help-router\.php.*/,'js/care2x-help-modal.js'):urlholder.replace(/help-router\.php.*/,'../js/care2x-help-modal.js');_hs.onload=function(){care2xOpenHelpModal(urlholder);};_hs.onerror=function(){window.open(urlholder,"helpwin","width=790,height=540,menubar=no,resizable=yes,scrollbars=yes");};document.head.appendChild(_hs);}
}
// -->
</script> 


</script> 
<?php require($root_path.'include/core/inc_css_a_hilitebu.php'); ?>

<STYLE TYPE="text/css">
A:link  {color: #000066;}
A:hover {color: #cc0033;}
A:active {color: #cc0000;}
A:visited {color: #000066;}
A:visited:active {color: #cc0000;}
A:visited:hover {color: #cc0033;}
</style>

  	
<style type="text/css">
.lab {font-family: arial; font-size: 9; color:purple;}
.lmargin {margin-left: 5;}
.billing_topic {font-family: arial; font-size: 12; color:black;}
</style>

<script language="JavaScript" src="<?php echo $root_path;?>js/cross.js"></script>
<script language="JavaScript" src="<?php echo $root_path;?>js/tooltips.js"></script>
<div id="BallonTip" style="POSITION:absolute; VISIBILITY:hidden; LEFT:-200px; Z-INDEX: 100"></div>


 
</HEAD>
<BODY bgcolor="#ffffff" link="#000066" alink="#cc0000" vlink="#000066" >
<?php if(!empty($stock_error)) echo '<p align="center"><font color="red"><b>'.care2x_h($stock_error).'</b></font></p>'; if(!empty($stock_message)) echo '<p align="center"><font color="green"><b>'.care2x_h($stock_message).'</b></font></p>'; ?>

<table width=100% border=0 cellspacing=0 height=100%>
  <tr valign=top  class="titlebar" > 
    <td bgcolor="#99ccff" > &nbsp;&nbsp;<font color="#330066">Stock setup</font> 
    </td>
    <td bgcolor="#99ccff" align=left> <a href="javascript:gethelp('billing.php','quotation','details')"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDHelp','Help'),'',array('class'=>'care2x-btn-titlebar')); ?></a> 
      <a href="stock_main_menu.php" ><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a> 
    </td>
  </tr>
  <tr valign=top> 
    <td colspan="2">
		<table width="100%" bgcolor="#ffffff" cellspacing=0 cellpadding=5>
			   <tr>
			<td>
			<tr>
			  <td>
			  <form method="POST" action="" name="step1">
			  <center><font class="submenu_item">Available stocks</font></center>
				<table width="600" border="0" align="center">
          			<tr>
					  <td colspan=8>
					  	<table border="0" cellpadding="2" cellspacing="2" width="700">
					  		<tr bgcolor="#ffff88">
					  			<td width="100">	
					  				<div align="center">ID</div>
					  			</td>
					  			<td width="200">
					  				<div align="center">Stock Name</div>
					  			</td>
					  			<td width="250">
					  				<div align="center">Stock Type</div>
					  			</td>
					  			<td>
					  				<div align="center">
					  					Stock is disabled
					  				</div>
					  			</td>
					  		</tr>

					  	</table>
					  </td>
					</tr>
			<?php
			
			$stocks = $stock_obj->get_all_stocks();
			$types = $stock_obj->get_all_stocktypes();
			
		$color_change=FALSE;
		if(!empty($stocks))
	    foreach($stocks as $row)
	    {
	      if ($color_change) {
	        $BGCOLOR='bgcolor="#ffffdd"';
	        $color_change=FALSE;
	      } else {
	        $BGCOLOR='bgcolor="#ffffaa"';
	        $color_change=TRUE;
	      }
	      $id_array['pressum_'.(($row['nr'] ?? $row['ID'] ?? '') ?? $row['ID'] ?? '')]= true;
	      
	      echo '
          <tr>
					  <td colspan=8>
					  	<table border="0" cellpadding="2" cellspacing="2" width="700">
					  		<tr bgcolor="#ffffaa">
					  			<td width="100">
					  				<div align="center">'.(int)($row['ID'] ?? 0).'</div>
					  			</td>
					  			<td width="200">
					  				<div align="center"><input type="text" name="description_'.(int)$row['ID'].'" size="29" value="'.care2x_h($row['Stockname'] ?? '').'"></div>
					  			</td>
					  			<td width="250">
					  				<div align="center"><select name="type_'.(int)$row['ID'].'">';
					  				foreach((array)$types as $types_v)
										{
											$selected=((string)($row['Stocktype'] ?? '')===(string)($types_v['ID'] ?? '')) ? ' selected' : '';
											echo '<option'.$selected.' value="'.care2x_h($types_v['ID'] ?? '').'">'.care2x_h($types_v['Description'] ?? '').'</option>';
										} 
					  				echo '</select></div>
					  			</td>
					  			<td>
					  				<div align="center">';
										$checked = empty($row['flag_disabled']) ? '' : 'checked';
										echo 
					  					'<input type="checkbox" value="delete" name="trigger_'.(int)$row['ID'].'" '.$checked.'>	
					  				</div>
					  			</td>
					  		</tr>

					  	</table>
					  </td>
					</tr>';
}
else
{
	echo '			<tr>
						<td bgcolor=#ffffdd width="80" colspan="7" align="center">
							Nothing to do :)
						</td>
					</tr>';
}
		?>
              <tr>
					  <td bgcolor=#ffffdd width="80" colspan="4">

					  <input type="hidden" value="update" name="task">
					  </td>
					  <td bgcolor=#ffffdd colspan="4" align="right"></td>

					</tr>
				</table>

				<table width="700" border="0" align="center">
					<tr>
						<td>
							<input type="reset" value="Reset fields">
						</td>
						<td align="right">
							<input type="submit" value="I'm finished">
						</td>
					</tr>
				</table>
				</td>
			</form>
			</tr>
		</table>	
	</td>
  </tr>
</table>		

</BODY>
</HTML>