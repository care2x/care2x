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
 <TITLE>تحذير من وصول غير صالح</TITLE>
</HEAD>

<BODY bgcolor="#ffffff">

<table width=100% border=1>
<tr>
<td bgcolor="navy">
<FONT  COLOR="white"  SIZE=+3  FACE="Arial"><STRONG>&nbsp;وصول غير مصرّح به إلى الصفحة</STRONG></FONT>
</td>
</tr>
<tr>
<td ><p><br>


<center>
<FONT    SIZE=3 color=red  FACE="Arial">
<b>ليس لديك حقوق وصول لفتح هذا المستند!</b></font><p>
<FORM >
<INPUT type="button"  value=" OK "  onClick="<?php if ($mode=="close") print 'window.close()'; else print 'history.back()'; ?>"></FORM>
<p>
</font>
</center>
<p>
<ul>
<font size=3 face="verdana,arial">
الأسباب المحتملة لهذه المشكلة:
</FONT><p>
<font size=2 face="verdana,arial">
<img <?php echo createComIcon('../../','achtung.gif') ?>>
ربما استخدمت وظيفة «رجوع» أو «تقدم» القياسية في متصفحك. تجنّب استخدام هذين الزرين.<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
ربما رفضت ملف تعريف ارتباط. يعتمد البرنامج على ملفات تعريف الارتباط للعمل بشكل صحيح. لذا يرجى قبول
ملفات تعريف الارتباط.
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
ربما لا يقبل متصفحك ملفات تعريف الارتباط. يرجى ضبط متصفحك لقبول ملفات تعريف الارتباط تلقائيًا.
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
ربما لا يستطيع متصفحك تشغيل جافاسكريبت أو أن جافاسكريبت معطّلة. يرجى تفعيل جافاسكريبت في متصفحك.
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
في حالات نادرة قد يكون حدث خطأ في نقل البيانات. لتصحيح الوضع انقر فقط
زر «إعادة التحميل» في متصفحك.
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
