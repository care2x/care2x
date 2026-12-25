<?php
ini_set('display_errors','0'); ob_start(); // warnings must never corrupt the PNG stream
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/*
CARE2X Integrated Information System Deployment 2.1 - 2004-10-02 for Hospitals and Health Care Organizations and Services
Copyright (C) 2002 - 2005  Elpidio Latorilla & Intellin.org

GNU GPL. For details read file "copy_notice.txt".
*/
# Version History:
#        modified on ( 22/01/2004) By Walid Fathalla
#
# Bug Report and Suggestion to:
#        Walid Fathalla
#        fathalla_w@hotmail.com


header ('Content-type: image/png');

define('LANG_FILE','konsil.php');
define('NO_CHAIN',1);
require($root_path.'include/core/inc_front_chain_lang.php');

$im =@ ImageCreateFromPNG($root_path.'gui/img/common/default/blood_wardfill.png');
if(!$im) { $im=ImageCreate(27,492); $imw=ImageColorAllocate($im,255,255,255); }
$arial = $arial ?? ($root_path.'main/imgcreator/ARIAL.TTF');
$LDFillByLab = $LDFillByLab ?? '';
$LDFillByWard = $LDFillByWard ?? '';

$black = ImageColorAllocate ($im, 0, 0, 0);

$form_bottom = $form_bottom ?? '';
if($form_bottom) $str_print=$LDFillByLab;
 else $str_print=$LDFillByWard;


$ttf_render = $ttf_render ?? '';
if($ttf_render){
//ImageColorTransparent($im,$green);
// *******************************************************************
// * the following code is for ttf fonts use only for php machines with ttf support
// *******************************************************************


ImageTTFText($im,14,90,16,390,$black,$arial,$str_print);


/* -------------- END -------------------------------------------------*/


// ******************************************************************
// * the following code is the default - uses system fonts
// ******************************************************************
}else{
/* -------------- START  ----------------------*/

ImageStringUp($im,5,2,390,$str_print,$black);


/* -------------- END --------------------------*/
}
while(ob_get_level()>0) ob_end_clean(); 
Imagepng ($im);
ImageDestroy ($im);
 ?>
