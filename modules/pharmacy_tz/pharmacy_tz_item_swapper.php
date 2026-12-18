<?php
	
	require('./roots.php');

	require($root_path.'include/core/inc_environment_global.php');
care2x_require_area($root_path, 'pharma', array('mode'=>'403')); // Stage 3 guard
	care2x_require_csrf_token(); // Stage 5: GET state changer (in-use toggle)
	include_once($root_path.'include/care_api_classes/class_multi.php');

	$multi= new multi;

	$Q=$_GET['Q'] ?? ''; $D=$_GET['D'] ?? '';

	if ($Q!=='' && is_numeric($Q)){
		$g=($D>0)?1:0;
	    $check = ($g==1)?'checked=\"checked\"':'';
		$r     = ($D>0)?'OOS':'IS';
	    $r     = "<input type=\"checkbox\" id=\"itemx".care2x_h($Q)."\" value=\"itemx".care2x_h($Q)."\" ".$check." onclick=\"sendQest(".care2x_h(json_encode((string)$Q,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).")\" >".$r;
		$sql   = 'UPDATE `care_tz_drugsandservices` SET `not_in_use` = ? WHERE `item_id` = ?';
		print ($db->Execute($sql,array($g,$Q)))?$r:'Error';
	}


	?>
