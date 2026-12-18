<?php
$sid=$sid ?? '';
if(($_SESSION['sess_user_origin'] ?? '')=='admission') {
	$breakfile=$root_path.'modules/registration_admission/aufnahme_daten_zeigen.php'.URL_APPEND.'&encounter_nr='.rawurlencode((string)($_SESSION['sess_en'] ?? ''));
}elseif(($_SESSION['sess_user_origin'] ?? '')=='registration'){
	$breakfile=$root_path.'modules/registration_admission/show_medocs.php'.URL_APPEND.'&pid='.rawurlencode((string)($_SESSION['sess_pid'] ?? ''));
}elseif(function_exists('care2x_session_authenticated') && care2x_session_authenticated()){
	$breakfile=$root_path.'main/startframe.php';
}else{
	$breakfile='medocs_pass.php';
}

# Patch for break urls that have lang param already

if(!stristr($breakfile,'lang=')) $breakfile.=URL_APPEND;
?>
