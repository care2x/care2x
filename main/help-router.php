<?php
 // globalize POST, GET, & COOKIE  vars
require('./roots.php');
require_once($root_path.'include/core/inc_environment_global.php');
care2x_require_login($root_path); // Stage 3 guard
$helpidx = $helpidx ?? '';
$src = $src ?? '';
$x1 = $x1 ?? '';
$x2 = $x2 ?? '';
$x3 = $x3 ?? '';
$x4 = $x4 ?? '';
error_reporting($ErrorLevel);
require_once($root_path.'include/core/inc_charset_fx.php') // load the charset functions
?>
<?php html_rtl($lang); ?>
<head>
<?php echo setCharSet(); ?>
<title>?</title>

</head>

<?php if($lang=='ar'||$lang=='fa'){
?>
<frameset cols="*,20%">
  <frame name="HELPINFOFRAME" src="help-info.php?helpidx=<?php echo "$helpidx&src=$src&x1=$x1&x2=$x2&x3=$x3&x4=$x4&lang=$lang" ?>">
  <frame name="HELPINDEXFRAME" src="help-index.php?helpidx=<?php echo "$helpidx&src=$src&x1=$x1&x2=$x2&x3=$x3&x4=$x4&lang=$lang" ?>">
<noframes>
<body>
</body>
</noframes>
</frameset>

<?php
}else{
?>
<frameset cols="20%,*">
  <frame name="HELPINDEXFRAME" src="help-index.php?helpidx=<?php echo "$helpidx&src=$src&x1=$x1&x2=$x2&x3=$x3&x4=$x4&lang=$lang" ?>">
  <frame name="HELPINFOFRAME" src="help-info.php?helpidx=<?php echo "$helpidx&src=$src&x1=$x1&x2=$x2&x3=$x3&x4=$x4&lang=$lang" ?>">
<noframes>
<body>
</body>
</noframes>
</frameset>

<?php
}
?>

</html>
