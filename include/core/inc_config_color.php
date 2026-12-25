<?php
/*------begin------ This protection code was suggested by Luki R. luki@karet.org ---- */
if (stristr($_SERVER['SCRIPT_NAME'],"inc_config_color.php")) 
	die('<meta http-equiv="refresh" content="0; url=../">');

/*------end------*/

/* Load user config API. Get the user config data from db */

if(!empty($_COOKIE['ck_config'])){
	$ck_userid=($_COOKIE['ck_config'] ?? '');
}else {
	$ck_userid='';
}
$cfg=array();
include_once($root_path.'include/care_api_classes/class_userconfig.php');
$cfg_obj=new UserConfig;

if(is_object($cfg_obj)) {
	$cfg_obj->getConfig($ck_userid);
	$cfg=$cfg_obj->buffer;
}

# Fill in defaults for config keys pages expect but a fresh user
# config may not contain yet (PHP 8 warns on undefined array keys).
if(!is_array($cfg)) $cfg=array();
$cfg_defaults=array(
	'icons'=>'', 'control_buttons'=>'', 'css'=>'', 'mainmenu_tree'=>'', 'desktop_image'=>'',
	'mascot'=>'', 'template_smarty'=>'', 'template_theme'=>'',
	'thispc_dept_nr'=>'', 'thispc_phone'=>'', 'thispc_room_nr'=>'',
	'dhtml'=>'1', 'mask'=>'1', 'bname'=>'', 'bversion'=>'',
	'idx_bgcolor'=>'#99CCFF', 'idx_txtcolor'=>'#000066',
	'idx_hover'=>'#ffffcc', 'idx_alink'=>'#ffffff',
	'top_bgcolor'=>'#99ccff', 'top_txtcolor'=>'#330066',
	'body_bgcolor'=>'#ffffff', 'body_txtcolor'=>'#000066',
	'body_hover'=>'#cc0033', 'body_alink'=>'#cc0000',
	'bot_bgcolor'=>'#cccccc',
);
foreach($cfg_defaults as $cfg_key=>$cfg_val){
	if(!isset($cfg[$cfg_key])) $cfg[$cfg_key]=$cfg_val;
}
?>
