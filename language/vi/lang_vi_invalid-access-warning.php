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
 <TITLE>Cảnh báo truy cập không hợp lệ</TITLE>
</HEAD>

<BODY bgcolor="#ffffff">

<table width=100% border=1>
<tr>
<td bgcolor="navy">
<FONT  COLOR="white"  SIZE=+3  FACE="Arial"><STRONG>&nbsp;Truy cập trang không được phép</STRONG></FONT>
</td>
</tr>
<tr>
<td ><p><br>


<center>
<FONT    SIZE=3 color=red  FACE="Arial">
<b>Bạn không có quyền truy cập để mở tài liệu này!</b></font><p>
<FORM >
<INPUT type="button"  value=" OK "  onClick="<?php if ($mode=="close") print 'window.close()'; else print 'history.back()'; ?>"></FORM>
<p>
</font>
</center>
<p>
<ul>
<font size=3 face="verdana,arial">
Nguyên nhân có thể của vấn đề này:
</FONT><p>
<font size=2 face="verdana,arial">
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Bạn có thể đã dùng chức năng "Quay lại" hoặc "Tiến" chuẩn của trình duyệt. Tránh dùng các nút này.<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Bạn có thể đã từ chối cookie. Chương trình phụ thuộc vào cookie để hoạt động đúng. Vì vậy vui lòng chấp nhận
cookie.
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Trình duyệt của bạn có thể không chấp nhận cookie. Vui lòng đặt trình duyệt tự động chấp nhận cookie.
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Trình duyệt của bạn có thể không chạy được javascript hoặc javascript bị tắt. Vui lòng bật javascript trong trình duyệt.
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Trong trường hợp hiếm, có thể đã có lỗi truyền dữ liệu. Để sửa tình trạng này, chỉ cần nhấn
nút "tải lại" của trình duyệt.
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
