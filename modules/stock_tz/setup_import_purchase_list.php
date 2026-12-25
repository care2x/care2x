<?php

require('./roots.php');

require($root_path.'include/core/inc_environment_global.php');
/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2005 Robert Meggle based on the development of Elpidio Latorilla (2002,2003,2004,2005)
* elpidio@care2x.org, meggle@merotech.de
*
* See the file "copy_notice.txt" for the licence notice
*/

//define('NO_2LEVEL_CHK',1);
$local_user='aufnahme_user';
require($root_path.'include/core/inc_front_chain_lang.php');

$debug = FALSE;
$stock_error='';
$stock_message='';

// The MEMS import was never finished upstream: it read the upload
// and discarded it. Keep the page honest about that instead of
// echoing "1" as if something had been imported, and guard the
// upload so a missing file is a message, not a feof(false) fatal.
if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET')==='POST' && !empty($_POST['evaluate'])) {
	if (!isset($_FILES['import_file']) || !is_array($_FILES['import_file'])
	    || (($_FILES['import_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK)
	    || empty($_FILES['import_file']['tmp_name'])
	    || !is_uploaded_file($_FILES['import_file']['tmp_name'])) {
		$stock_error='No file was uploaded (or the upload failed). Nothing was imported.';
	} else {
		$stock_error='Import is not implemented yet: the file was received but nothing was imported or saved.';
	}
}




require ("gui/gui_setup_import_purchase_list.php");

?>