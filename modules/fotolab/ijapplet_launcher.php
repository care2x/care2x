<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
care2x_require_area($root_path, 'doctors'); // Stage 3 guard
$img = $img ?? '';
error_reporting($ErrorLevel);
?>
<!-- Runs ImageJ as an Apple -->

<html>
<head>
<title>Editim i Pamjes</title>
</head>
<body>

<h2>Editim i Pamjes</h2>

<applet codebase="."
	code="ij.ImageJApplet.class" archive="ij.jar"
	width=750 height=550
	security=all-permissions>
<param name=url value=<?php echo "$httprotocol://$main_domain/uploads/photos/encounter/$pn/$img"; ?>>
</applet>

<p>
<a href="javascript:window.history.back()">Prapa</a>
</p>
</body>
</html>