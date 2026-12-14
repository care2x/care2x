<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
require_once($root_path.'include/core/inc_img_fx.php');
?>
<!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 3.0//EN" "html.dtd">
<?php html_rtl($lang); ?>
<HEAD>
<meta http-equiv="Content-Type" content="text/html; charset=utf8">
 <TITLE>无效访问警告</TITLE>
</HEAD>

<BODY bgcolor="#ffffff">

<table width=100% border=1>
<tr>
<td bgcolor="navy">
<FONT  COLOR="white"  SIZE=+3  FACE="Arial"><STRONG>&nbsp;未经授权的页面访问</STRONG></FONT>
</td>
</tr>
<tr>
<td ><p><br>


<center>
<FONT    SIZE=3 color=red  FACE="Arial">
<b>您没有打开此文档的访问权限！</b></font><p>
<FORM >
<INPUT type="button"  value=" OK "  onClick="<?php if ($mode=="close") print 'window.close()'; else print 'history.back()'; ?>"></FORM>
<p>
</font>
</center>
<p>
<ul>
<font size=3 face="verdana,arial">
此问题的可能原因：
</FONT><p>
<font size=2 face="verdana,arial">
<img <?php echo createComIcon('../../','achtung.gif') ?>>
您可能使用了浏览器的标准“后退”或“前进”功能。请避免使用这些按钮。<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
您可能拒绝了 cookie。本程序依赖 cookie 才能正常运行。因此请接受
cookie。
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
您的浏览器可能不接受 cookie。请将浏览器设置为自动接受 cookie。
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
您的浏览器可能无法运行 javascript，或者 javascript 已被禁用。请在浏览器中启用 javascript。
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
在极少数情况下，数据传输可能出现错误。要解决此问题，只需点击浏览器的
“重新加载”按钮。
<p>
</FONT>
<p>
</ul>
</td>
</tr>
</table>
<p>


</FONT>


</BODY>
</HTML>
