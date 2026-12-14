<?php

/*------begin------ This protection code was suggested by Luki R. luki@karet.org ---- */
$root_path = $root_path ?? '';
if (stristr($_SERVER['PHP_SELF'],'roots.php')) die('<meta http-equiv="refresh" content="0; url='.$root_path.'">');
$root_path='../../';
?>
