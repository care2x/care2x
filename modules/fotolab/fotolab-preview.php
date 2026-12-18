<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
care2x_require_area($root_path, 'doctors'); // Stage 3 guard
error_reporting($ErrorLevel);

?>
<?php html_rtl($lang); ?>
<head>
</head>
<body>
 <img src="../../gui/img/common/default/pixel.gif"   border=0 name="previewpic" title="previewpic">
</body>
</html>
