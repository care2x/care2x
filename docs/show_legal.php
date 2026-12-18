<?php
# Stage 6: lang is request data used in the redirect target path;
# only an installed two-letter language code may reach the header.
$care2x_lang=(isset($_GET['lang']) && is_string($_GET['lang'])
    && preg_match('/^[a-z]{2}$/',$_GET['lang'])) ? $_GET['lang'] : 'en';
if(file_exists('../language/'.$care2x_lang.'/'.$care2x_lang.'_legal.htm')) {
    $page = '../language/'.$care2x_lang.'/'.$care2x_lang.'_legal.htm';
} else {
	$page = '../language/en/en_legal.htm';
}

header("Location: $page");
exit;
	
?>
