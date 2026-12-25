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
 <TITLE>Paralajmërim për qasje të pavlefshme</TITLE>
</HEAD>

<BODY bgcolor="#ffffff">

<table width=100% border=1>
<tr>
<td bgcolor="navy">
<FONT  COLOR="white"  SIZE=+3  FACE="Arial"><STRONG>&nbsp;Qasje e paautorizuar në faqe</STRONG></FONT>
</td>
</tr>
<tr>
<td ><p><br>


<center>
<FONT    SIZE=3 color=red  FACE="Arial">
<b>Nuk keni të drejta qasjeje për të hapur këtë dokument!</b></font><p>
<FORM >
<INPUT type="button"  value=" OK "  onClick="<?php if ($mode=="close") print 'window.close()'; else print 'history.back()'; ?>"></FORM>
<p>
</font>
</center>
<p>
<ul>
<font size=3 face="verdana,arial">
Shkaqet e mundshme të këtij problemi:
</FONT><p>
<font size=2 face="verdana,arial">
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Mund të keni përdorur funksionin standard "Kthehu" ose "Përpara" të shfletuesit tuaj. Shmangni përdorimin e këtyre butonave.<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Mund të keni refuzuar një cookie. Programi varet nga cookie-t për të funksionuar siç duhet. Prandaj ju lutemi pranoni
cookie-t.
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Shfletuesi juaj mund të mos pranojë cookie. Ju lutemi konfiguroni shfletuesin që të pranojë cookie automatikisht.
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Shfletuesi juaj mund të mos jetë në gjendje të ekzekutojë javascript ose javascript mund të jetë i çaktivizuar. Ju lutemi aktivizoni javascript në shfletuesin tuaj.
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Në raste të rralla mund të ketë ndodhur një gabim në transferimin e të dhënave. Për të korrigjuar situatën, thjesht klikoni
butonin "ringarko" të shfletuesit tuaj.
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

