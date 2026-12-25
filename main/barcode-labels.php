<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
$LDClick2echo = $LDClick2echo ?? '';
error_reporting($ErrorLevel);
/*
CARE2X Integrated Information System  for Hospitals and Health Care Organizations and Services
Deployment 2.1 - 2004-10-02
Copyright (C) 2002,2003,2004,2005  Elpidio Latorilla

GNU GPL. For details read file "copy_notice.txt".
*/
define('LANG_FILE','aufnahme.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');
$en = $_GET['en'] ?? ($_SESSION['sess_en'] ?? '');
$full_en = $_GET['full_en'] ?? ($_SESSION['sess_full_en'] ?? $en);


?>
<?php html_rtl($lang); ?>
<head>
<?php echo setCharSet(); ?>
<title>Barcode Labels Patient nr. <?php echo ($_SESSION['sess_full_en'] ?? '') ?></title>
<style>
/* Label sheet is a full A4 image (745x1080). At natural size it overflows
   the printable area and splits over extra pages (first one blank). */
html,body{margin:0;padding:0;background:#fff}
a{display:block}
img{display:block;margin:0 auto;max-width:100%;height:auto}
@page{size:A4 portrait;margin:5mm}
@media print{
  html,body{width:200mm;height:287mm;overflow:hidden}
  img{width:auto;height:287mm;max-width:200mm}
}
</style>
</head>
<body onLoad="if(window.focus) window.focus()">
<a href="javascript:window.print()"><img src="./imgcreator/barcode-etik.php<?php echo URL_REDIRECT_APPEND ?>&en=<?php echo htmlspecialchars((string)$en) ?>" border=0 alt="<?php echo $LDClick2echo ?>"></a>
</body>
</html>
