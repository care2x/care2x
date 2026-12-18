<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
care2x_require_area($root_path, 'op_room'); // Stage 3 guard
?><?php if(function_exists('html_rtl')) html_rtl($lang ?? 'en'); else echo '<HTML>'; ?>
<HEAD>
<TITLE></TITLE>
<META name="description" content="">
<META name="keywords" content="">
<META name="generator" content="CuteHTML">
</HEAD>

<FRAMESET ROWS = "60%,*" BORDER=0>
	<FRAME 
		MARGINHEIGHT="0"
	                    	MARGINWIDTH  ="0"
		NAME = "OPLOGINPUT" SRC = "oploginput.php" 
		>
	<FRAME 
		NAME = "OPLOGIMGBAR" SRC = "oplogimgbar.php">
</FRAMESET>

<BODY BGCOLOR="#FFFFFF" TEXT="#000000" LINK="#0000FF" VLINK="#800080">

</BODY>
</HTML>
