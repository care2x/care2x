<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
define('LANG_FILE','');
//define('LANG_FILE','aufnahme.php');
$local_user='aufnahme_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'include/core/inc_date_format_functions.php');
# Create the notes object
require_once($root_path.'include/care_api_classes/class_notes.php');
$obj=new Notes;
# Load the notes
$nr = $nr ?? '';
$notes=array();
if($n_obj=$obj->getEncounterNotes($nr)) $notes=$n_obj->FetchRow() ?: array();

# Prepare variables for template
$bd=care2x_h(@formatDate2Local($bd ?? '',$date_format));
# Pre-escape plain-data placeholders in the eval template (Stage 5)
$title=care2x_h($title ?? ''); $ln=care2x_h($ln ?? ''); $fn=care2x_h($fn ?? '');
$TP_CHARSET=setCharSet();
$TP_DATE=care2x_h(@formatDate2Local($notes['date'] ?? '',$date_format));
$TP_TIME=care2x_h(@convertTimeToLocal($notes['time'] ?? ''));
$TP_DOC=(care2x_h($notes['personell_name'] ?? ''));
$TP_USR=(care2x_h($notes['modify_id'] ?? ''));
$TP_NOTES=nl2br((care2x_h($notes['notes'] ?? '')));
$TP_CLOSE=createCssButton($LDClose ?? 'Close','javascript:window.close()');

# Load the template
$tp_notes=$TP_obj->load('registration_admission/tp_show_notes_details.htm');
care2x_echo_template($tp_notes,get_defined_vars());
?>
