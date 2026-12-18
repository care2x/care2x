<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
care2x_require_area($root_path, 'op_room'); // Stage 3 guard
?><?php if ((($rt ?? "")!="timebar")) {header("Location: invalid-access-warning.php"); exit;}; // Stage 3: legacy user-cookie part removed
$rt = $rt ?? '';

echo "hello world!";
//header("Location: oplogtimebar.php"); exit;


?>
