<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
define('LANG_FILE','vitalcalc.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title><?php echo $LDVitalCalcTitle; ?></title>
<style type="text/css">
body{font-family:verdana,arial,sans-serif;margin:0;background:#f4f9ff;}
.card{margin:18px;border:1px solid #99ccff;border-radius:8px;background:#ffffff;padding:16px 20px;text-align:center;}
h1{font-size:16px;color:#000080;margin:0 0 8px 0;}
p{font-size:12px;line-height:1.5;margin:6px 0;}
.close{margin:14px 0 4px 0;}
</style>
</head>
<body>
<div class="card">
<h1><?php echo $LDVitalCalcTitle; ?></h1>
<p>&copy; Gjergj Sheldija- 2004 - 2014</p>
<div class="close"><button type="button" onclick="window.close()">Close</button></div>
</div>
</body>
</html>
