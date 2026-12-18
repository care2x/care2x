<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
care2x_require_area($root_path, 'admit'); // Stage 3 guard
?>

<!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 3.0//EN" "html.dtd">
<?php if(function_exists('html_rtl')) html_rtl($lang ?? 'en'); else echo '<HTML>'; ?>
<HEAD>
<?php echo function_exists('setCharSet') ? setCharSet() : '<meta http-equiv="Content-Type" content="text/html; charset=utf8">'; ?>
 <TITLE>RAdiologie</TITLE>

</HEAD>

<BODY bgcolor=black onLoad="if (window.focus) window.focus()">

<center ><img src="http://192.168.0.2/uploads/radiology/xrayfilms/thorax.jpg"><br>
<FONT    SIZE=4  FACE="Arial" color=white>

Thorax aufnahme: Rechtsseitiger Pneumothorax. Die rechte Lunge ist zu einem schattendichten Gebilde in Hilusnhe
kollabiert.
</FONT>
<p>
<form>
<input type="button" value="Schliessen" onClick="window.top.location.replace('radiolog-xray-javastart.php?sid=<?php echo $sid ?>')">

</form>
</center>
<p>






</BODY>
</HTML>
