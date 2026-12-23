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
 <TITLE>Avertisment acces nevalid</TITLE>
</HEAD>

<BODY bgcolor="#ffffff">

<table width=100% border=1>
<tr>
<td bgcolor="navy">
<FONT  COLOR="white"  SIZE=+3  FACE="Arial"><STRONG>&nbsp;Acces neautorizat la pagină</STRONG></FONT>
</td>
</tr>
<tr>
<td ><p><br>


<center>
<FONT    SIZE=3 color=red  FACE="Arial">
<b>Nu aveți drepturi de acces pentru a deschide acest document!</b></font><p>
<FORM >
<INPUT type="button"  value=" OK "  onClick="<?php if ($mode=="close") print 'window.close()'; else print 'history.back()'; ?>"></FORM>
<p>
</font>
</center>
<p>
<ul>
<font size=3 face="verdana,arial">
Cauze probabile ale acestei probleme:
</FONT><p>
<font size=2 face="verdana,arial">
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Este posibil să fi folosit funcția standard „Înapoi” sau „Înainte” a browserului. Evitați folosirea acestor butoane.<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Este posibil să fi respins un cookie. Programul depinde de cookie-uri pentru a funcționa corect. Vă rugăm să acceptați
cookie-urile.
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Este posibil ca browserul dvs. să nu accepte cookie-uri. Vă rugăm să configurați browserul pentru a accepta cookie-uri automat.
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Este posibil ca browserul dvs. să nu poată rula JavaScript sau JavaScript să fie dezactivat. Vă rugăm să activați JavaScript în browser.
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
În cazuri rare, este posibil să fi apărut o eroare la transferul datelor. Pentru a corecta situația, faceți clic pe
butonul „reîncărcare” al browserului.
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
