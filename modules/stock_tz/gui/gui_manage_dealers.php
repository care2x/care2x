<?php
// GUI for manage_dealers.php - variables prepared there:
// $dealers, $edit_dealer, $confirm_delete, $message, $error
$dealers = $dealers ?? array();
$edit_dealer = $edit_dealer ?? null;
$confirm_delete = $confirm_delete ?? null;
$message = $message ?? '';
$error = $error ?? '';
?>
<!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 3.0//EN" "html.dtd">
<HTML>
<HEAD>
 <TITLE>Manage Dealers</TITLE>
 <meta name="Description" content="Hospital and Healthcare Integrated Information System - CARE2x">
 <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="../../css/themes/default/default.css" type="text/css">
<script language="javascript" src="../../js/hilitebu.js"></script>
<STYLE TYPE="text/css">
A:link  {color: #000066;}
A:hover {color: #cc0033;}
A:active {color: #cc0000;}
A:visited {color: #000066;}
A:visited:active {color: #cc0000;}
A:visited:hover {color: #cc0033;}
</style>
</HEAD>
<BODY bgcolor=#ffffff link=#000066 alink=#cc0000 vlink=#000066  >
<table width=100% border=0 cellspacing=0 height=100%>
<tbody class="main">
	<tr>
		<td  valign="top" align="middle" height="35">
		 <table cellspacing="0"  class="titlebar" border=0>
 <tr valign=top  class="titlebar" >
  <td bgcolor="#99ccff" >
    &nbsp;&nbsp;<font color="#330066">Manage Dealers</font>
       </td>
  <td bgcolor="#99ccff" align=right>
   <a href="stock_main_menu.php<?php echo URL_APPEND; ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDBack','Back'),''); ?></a>
   <a href="stock_main_menu.php<?php echo URL_APPEND; ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>  </td>
 </tr>
 </table>		</td>
	</tr>

	<tr>
		<td bgcolor=#ffffff valign=top>
			<blockquote>
<?php if ($message !== '') { ?>
			<p><font color="#006600"><b><?php echo $message; ?></b></font></p>
<?php } ?>
<?php if ($error !== '') { ?>
			<p><font color="#cc0000"><b><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></b></font></p>
<?php } ?>

<?php if ($confirm_delete) { ?>
			<TABLE cellSpacing=1 cellPadding=3 width=600 class="submenu_frame">
			<TBODY class="submenu">
			<TR>
				<TD>
				<p>Delete dealer <b><?php echo htmlspecialchars($confirm_delete['Name'], ENT_QUOTES, 'UTF-8'); ?></b>?</p>
<?php if ((int)$confirm_delete['item_count'] > 0) { ?>
				<p><font color="#cc0000">This dealer still has <?php echo (int)$confirm_delete['item_count']; ?> item(s) in its supplier list and cannot be deleted until those items are removed.</font></p>
				<p><a href="manage_dealers.php<?php echo URL_APPEND; ?>">Back to dealer list</a></p>
<?php } else { ?>
				<form method="post" action="manage_dealers.php<?php echo URL_APPEND; ?>">
				<input type="hidden" name="task" value="delete">
				<input type="hidden" name="dealer_id" value="<?php echo (int)$confirm_delete['ID']; ?>">
				<input type="submit" value="Yes, delete">
				&nbsp;<a href="manage_dealers.php<?php echo URL_APPEND; ?>">Cancel</a>
				</form>
<?php } ?>
				</TD>
			</TR>
			</TBODY>
			</TABLE>
			<p>
<?php } ?>

			<TABLE cellSpacing=1 cellPadding=3 width=600 class="submenu_frame">
			<TBODY class="submenu">
			<TR>
				<TD><b><?php echo $edit_dealer ? 'Edit dealer' : 'Add new dealer'; ?></b></TD>
			</TR>
			<TR>
				<TD>
				<form method="post" action="manage_dealers.php<?php echo URL_APPEND; ?>">
				<input type="hidden" name="task" value="<?php echo $edit_dealer ? 'update' : 'insert'; ?>">
<?php if ($edit_dealer) { ?>
				<input type="hidden" name="dealer_id" value="<?php echo (int)$edit_dealer['ID']; ?>">
<?php } ?>
				Dealer name: <input type="text" name="dealer_name" size="40" maxlength="255" value="<?php echo $edit_dealer ? htmlspecialchars($edit_dealer['Name'], ENT_QUOTES, 'UTF-8') : ''; ?>">
				<input type="submit" value="<?php echo $edit_dealer ? 'Save' : 'Add dealer'; ?>">
<?php if ($edit_dealer) { ?>
				&nbsp;<a href="manage_dealers.php<?php echo URL_APPEND; ?>">Cancel edit</a>
<?php } ?>
				</form>
				</TD>
			</TR>
			</TBODY>
			</TABLE>

			<p>

			<TABLE cellSpacing=1 cellPadding=3 width=600 class="submenu_frame">
			<TBODY class="submenu">
			<TR>
				<TD><b>Dealer</b></TD>
				<TD><b>Items in supplier list</b></TD>
				<TD colspan="2"><b>Action</b></TD>
			</TR>
<?php if (empty($dealers)) { ?>
			<TR>
				<TD colspan="4">No dealers yet. Add the first one above.</TD>
			</TR>
<?php } ?>
<?php foreach ($dealers as $dealer) { ?>
			<TR>
				<TD><?php echo htmlspecialchars($dealer['Name'], ENT_QUOTES, 'UTF-8'); ?></TD>
				<TD align="center"><?php echo (int)$dealer['item_count']; ?></TD>
				<TD><a href="manage_dealers.php<?php echo URL_APPEND; ?>&amp;edit=1&amp;dealer_id=<?php echo (int)$dealer['ID']; ?>">Edit</a></TD>
				<TD><a href="manage_dealers.php<?php echo URL_APPEND; ?>&amp;delete=1&amp;dealer_id=<?php echo (int)$dealer['ID']; ?>">Delete</a></TD>
			</TR>
<?php } ?>
			</TBODY>
			</TABLE>

			<p>
			<a href="stock_main_menu.php<?php echo URL_APPEND; ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>
			</blockquote>
		</td>
	</tr>
</tbody>
</table>
</BODY>
</HTML>
