<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
$LDCloseAlt = $LDCloseAlt ?? '';
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System Deployment 2.2 - 2006-07-10
* GNU General Public License
* Copyright 2002,2003,2004,2005,2006 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/
define('LANG_FILE','lab.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'include/core/inc_config_color.php');

$breakfile=$root_path.'main/startframe.php'.URL_APPEND;
// reset all 2nd level lock cookies
require($root_path.'include/core/inc_2level_reset.php');

?>
<!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 3.0//EN" "html.dtd">
<?php html_rtl($lang); ?>
<HEAD>
<?php echo setCharSet(); ?>

<script language="javascript" >
<!--
function closewin()
{
	location.href='startframe.php?sid=<?php echo rawurlencode((string)($sid))."&lang=".care2x_h(rawurlencode((string)($lang)));?>';
}
function gethelp(x,s,x1,x2,x3)
{
	if (!x) x="";
	urlholder="help-router.php?lang=<?php echo rawurlencode((string)($lang)) ?>&helpidx="+x+"&src="+s+"&x1="+x1+"&x2="+x2+"&x3="+x3;
	helpwin=window.open(urlholder,"helpwin","width=790,height=540,menubar=no,resizable=yes,scrollbars=yes");
	window.helpwin.moveTo(0,0);
}
// -->
</script>

<?php
require($root_path.'include/core/inc_js_gethelp.php');
require($root_path.'include/core/inc_css_a_hilitebu.php');
?><SCRIPT language="JavaScript" src="../js/sublinker-nd.js">
</SCRIPT>

</HEAD>

<BODY topmargin=0 leftmargin=0 marginwidth=0 marginheight=0
<?php if (!$cfg['dhtml']){ echo 'link='.care2x_h($cfg['body_txtcolor']).' alink='.care2x_h($cfg['body_alink']).' vlink='.care2x_h($cfg['body_txtcolor']); } ?>>

<table width=100% border=0 height=100% cellpadding="0" cellspacing="0" >
<tr valign=top>
<td bgcolor="<?php echo care2x_h($cfg['top_bgcolor']); ?>" height="10">
<FONT  COLOR="<?php echo care2x_h($cfg['top_txtcolor']); ?>"  SIZE=+2  FACE="Arial">
<STRONG> &nbsp; <?php echo $LDLab ?></STRONG></FONT></td>
<td bgcolor="<?php echo care2x_h($cfg['top_bgcolor']); ?>" height="10" align=right><a href="startframe.php?sid=<?php echo care2x_h(rawurlencode((string)($sid)))."&lang=".care2x_h(rawurlencode((string)($lang))) ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDBack','Back'),''); ?></a><a href="javascript:gethelp('submenu1.php',<?php echo care2x_h(json_encode($LDLab,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)) ?>)"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDHelp','Help'),'',array('class'=>'care2x-btn-titlebar')); ?></a><a href="<?php echo $breakfile;?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a></td>
</tr>
<tr valign=top >
<td bgcolor=<?php echo care2x_h($cfg['body_bgcolor']); ?> valign=top colspan=2><p><br>

<ul>


<a href="<?php echo $breakfile ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>

<p>
</ul>
</FONT>
<p>
</td>
</tr>

<tr>
<td bgcolor=<?php echo care2x_h($cfg['bot_bgcolor']); ?> height=70 colspan=2>
<?php
require($root_path.'include/core/inc_load_copyrite.php');?>
</td>
</tr>
</table>
&nbsp;
</FONT>
</BODY>
</HTML>
