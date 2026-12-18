<?php
$lang = $lang ?? '';

function StdHeader()
{
	global $lang;
?>
<!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 3.0//EN" "html.dtd">
<?php html_rtl($lang); ?>
<HEAD>
<?php
}

function StdCopyright()
{

    global $lang, $root_path;
   
    $care2x_lang=preg_replace('/[^a-z]/','',strtolower((string)$lang));
    if($care2x_lang!=='' && file_exists($root_path.'language/'.$care2x_lang.'/'.$care2x_lang.'_copyrite.php')) include($root_path.'language/'.$care2x_lang.'/'.$care2x_lang.'_copyrite.php');
    else include($root_path.'language/en/en_copyrite.php');
}

function StdFooter()
{
?>
</BODY>
</HTML>
<?php
}
?>


