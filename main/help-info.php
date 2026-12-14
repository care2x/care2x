<?php
require_once('./roots.php');
require_once($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2002,2003,2004,2005 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/
define('LANG_FILE','help.php');
define('NO_CHAIN',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');
?>
<?php html_rtl($lang); ?>

<head>
<?php echo setCharSet(); ?>
<title></title>

</head>
<body onLoad="if (window.focus) window.focus()">

<?php
# Resolve the help file to include
$helpidx = $helpidx ?? '';
$src = $src ?? '';
$x1 = $x1 ?? '';
$x2 = $x2 ?? '';
$x3 = $x3 ?? '';
$x4 = $x4 ?? '';
if($helpidx=='') {
	if(file_exists('../help/'.$lang.'/help_'.$lang.'_main.php')){
		include('../help/'.$lang.'/help_'.$lang.'_main.php');
	}else{
		include('../help/en/help_en_main.php');
	}
}else{
	if(file_exists('../help/'.$lang.'/help_'.$lang.'_'.$helpidx)){
		include('../help/'.$lang.'/help_'.$lang.'_'.$helpidx);
	}else{
	     if(file_exists('../help/en/help_en_'.$helpidx)) include('../help/en/help_en_'.$helpidx);
             else include('../help/en/help_en_main.php');
	}
}
?>
<hr>
<ul>
<a href="javascript:window.parent.close()"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>
</ul>
</body>
</html>
