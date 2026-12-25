<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
define('LANG_FILE','billing.php');
define('NO_CHAIN',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>eComBill Credits</title>
<style type="text/css">
body{font-family:verdana,arial,sans-serif;margin:0;background:#f4f9ff;}
.card{margin:18px;border:1px solid #99ccff;border-radius:8px;background:#ffffff;padding:16px 20px;}
h1{font-size:16px;color:#000080;margin:0 0 4px 0;}
h2{font-size:13px;color:#006666;margin:12px 0 4px 0;}
p{font-size:12px;line-height:1.5;margin:6px 0;}
.close{text-align:center;margin:14px 0 4px 0;}
</style>
</head>
<body>
<div class="card">
<h1>eComBill</h1>
<h2>Dilip Bharatee (IN)</h2>
<p>He is one of the pioneering members of the project. Shortly after Care2x was opened to the public in 2002, Dilip joined and offered the support of his software development company ecomscience.com. He provided up to 3 fully paid programmers to develop a generic billing module for Care2x called Ecombill.</p>
<p>Developed by ecomscience.com &mdash; Dilip Bharatee, Abrar Hazarika, Prantar Deka. GPL License.</p>
<div class="close"><?php echo createCssPlainButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),array('onclick'=>'window.close()')); ?></div>
</div>
</body>
</html>
