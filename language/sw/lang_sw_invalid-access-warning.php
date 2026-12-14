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
 <TITLE>Onyo la Ufikiaji Usioruhusiwa</TITLE>
</HEAD>

<BODY bgcolor="#ffffff">

<table width=100% border=1>
<tr>
<td bgcolor="navy">
<FONT  COLOR="white"  SIZE=+3  FACE="Arial"><STRONG>&nbsp;Ufikiaji wa Ukurasa Usioruhusiwa</STRONG></FONT>
</td>
</tr>
<tr>
<td ><p><br>


<center>
<FONT    SIZE=3 color=red  FACE="Arial">
<b>Huna haki za kufungua hati hii!</b></font><p>
<FORM >
<INPUT type="button"  value=" OK "  onClick="<?php if ($mode=="close") print 'window.close()'; else print 'history.back()'; ?>"></FORM>
<p>
</font>
</center>
<p>
<ul>
<font size=3 face="verdana,arial">
Sababu zinazowezekana za tatizo hili:
</FONT><p>
<font size=2 face="verdana,arial">
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Huenda ulitumia kitendakazi cha kawaida cha "Nyuma" au "Mbele" cha kivinjari chako. Epuka kutumia vitufe hivi.<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Huenda ulikataa kidakuzi (cookie). Programu inategemea vidakuzi ili kufanya kazi ipasavyo. Kwa hiyo tafadhali kubali
vidakuzi.
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Huenda kivinjari chako hakikubali vidakuzi. Tafadhali kiweke kivinjari chako kikubali vidakuzi kiotomatiki.
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Huenda kivinjari chako hakiwezi kuendesha javascript au javascript imezimwa. Tafadhali washa javascript katika kivinjari chako.
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Katika hali nadra huenda kulikuwa na hitilafu katika uhamishaji wa taarifa. Ili kurekebisha hali hiyo bofya tu
kitufe cha "pakia upya" cha kivinjari chako.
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
