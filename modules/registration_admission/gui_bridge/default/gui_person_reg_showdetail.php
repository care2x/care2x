<?php

require('./gui_bridge/default/gui_std_tags.php');

echo StdHeader();
echo setCharSet();
?>
 <TITLE><?php echo $LDPatientRegister ?></TITLE>

<?php
require($root_path.'include/core/inc_js_gethelp.php');
require($root_path.'include/core/inc_css_a_hilitebu.php');
?>

</HEAD>

<BODY bgcolor="<?php echo care2x_h($cfg['bot_bgcolor']);?>" topmargin=0 leftmargin=0 marginwidth=0 marginheight=0 onLoad="if (window.focus) window.focus();"
<?php if (!$cfg['dhtml']){ echo 'link='.care2x_h($cfg['body_txtcolor']).' alink='.care2x_h($cfg['body_alink']).' vlink='.care2x_h($cfg['body_txtcolor']); } ?>>

<table width=100% border=0 cellspacing="0"  cellpadding=0 >
<tr>
<td bgcolor="<?php echo care2x_h($cfg['top_bgcolor']); ?>">
<FONT  COLOR="<?php echo care2x_h($cfg['top_txtcolor']); ?>"  SIZE=+2  FACE="Arial"><STRONG> &nbsp;<?php echo $LDPatientRegister ?></STRONG> <font size=+2>(<?php echo ((int)($pid)) ?>)</font></FONT>
</td>

<td bgcolor="<?php echo care2x_h($cfg['top_bgcolor']); ?>" align="right">
<?php echo createCssButton($LDHelp,"javascript:gethelp('person_details.php')",array('title'=>$LDHelp)); echo createCssButton($LDClose,'javascript:window.close()',array('title'=>$LDCloseWin)); ?>
</td>
</tr>

<tr>
<td colspan=3   bgcolor="<?php echo care2x_h($cfg['body_bgcolor']); ?>">
<ul>

<?php

	require_once($root_path.'include/care_api_classes/class_gui_person_show.php');
	$person = new GuiPersonShow;
	$person->setPID($pid);
	$person->display();

?>

</ul>

</FONT>
<p>
</td>
</tr>
</table>

<p>
<ul>

<?php echo createCssButton($LDClose,'javascript:window.close()',array('title'=>$LDCloseWin)); ?>
</ul>
<p>
<?php
require($root_path.'include/core/inc_load_copyrite.php');
?>
</FONT>
<?php
StdFooter();
?>
