<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);

define('LANG_FILE','products.php');
$local_user='ck_supplier_db_user';
$breakfile=$root_path.'modules/med_depot/medlager.php'.URL_APPEND;
require_once($root_path.'include/core/inc_front_chain_lang.php');

# Initialize request/form variables. This register_globals-era page reads
# them unguarded, so PHP 8 warns on a plain first load (no POST yet).
foreach(array('mode','cat','userck','returnfile','bestellnum','supplier',
	'telephone','fax','representative','picfilename','imgpath','lockflag',
	'encoder','ref_bnum','update') as $care2x_v){
	$$care2x_v=(isset($_REQUEST[$care2x_v])&&is_scalar($_REQUEST[$care2x_v]))
		?(string)$_REQUEST[$care2x_v]
		:((isset($$care2x_v)&&is_scalar($$care2x_v))?(string)$$care2x_v:'');
}
unset($care2x_v);
# Address: the input form posts name="address", but the saveok hidden
# field posts name="adresa" (see below); the save include reads $address.
$address=(isset($_REQUEST['address'])&&is_scalar($_REQUEST['address']))
	?(string)$_REQUEST['address']
	:((isset($_REQUEST['adresa'])&&is_scalar($_REQUEST['adresa']))
		?(string)$_REQUEST['adresa']:'');
$adresa=$address;
# Postal code: form field is name="kodipostar", DB column / save include
# use $postal_code; keep both names in sync.
$kodipostar=(isset($_REQUEST['kodipostar'])&&is_scalar($_REQUEST['kodipostar']))
	?(string)$_REQUEST['kodipostar']
	:((isset($_REQUEST['postal_code'])&&is_scalar($_REQUEST['postal_code']))
		?(string)$_REQUEST['postal_code']:'');
$postal_code=$kodipostar;
# Picture filename round-trips as hidden name="picref"
if($picfilename===''&&isset($_REQUEST['picref'])&&is_scalar($_REQUEST['picref']))
	$picfilename=(string)$_REQUEST['picref'];
# State flags the save include / template logic read; save include may set them
$saveok=false;
$updateok=false;
$error='';
if(!isset($ck_prod_db_user)) $ck_prod_db_user='';
if(!isset($sid)) $sid='';
if(!isset($lang)||$lang==='') $lang='en';
# Label fallbacks if a language table is incomplete (labels now added to
# language/*/lang_*_products.php; this only guards partial installs)
foreach(array('LDNewSupplier'=>'New Supplier','LDAddress'=>'Address',
	'LDTelephone'=>'Telephone','LDRepresentative'=>'Representative',
	'LDClk2EnterNewSupplier'=>'Click to enter a new supplier',
	'LDDbNoSave'=>'Save attempt to DB failed!') as $care2x_k=>$care2x_fallback){
	if(!isset($$care2x_k)||$$care2x_k==='') $$care2x_k=$care2x_fallback;
}
unset($care2x_k,$care2x_fallback);

# Create products object
require_once($root_path.'include/care_api_classes/class_supplier.php');
$supplier_obj=new Supplier();
$title=$LDNewSupplier;
//$db->debug=1;

$thisfile='supplier.php';

# Save data routine
if($mode=='save') include('includes/inc_supplier_db_save_mod.php');

# Start Smarty templating here
 /**
 * LOAD Smarty
 */

 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('common');

 # Title in the title bar
 $smarty->assign('sToolbarTitle',"$LDSupplier::$title");

 # href for the back button
 $smarty->assign('pbBack',$returnfile);

 # href for the help button
 $smarty->assign('pbHelp',"javascript:gethelp('products_db.php','inputsupplier','$mode','$cat')");

 # href for the close button
 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('sWindowTitle',"$title::$LDSupplier::$LDNewSupplier");

 # Assign Body Onload javascript code
 if($mode!='save'&&$mode!='update') $smarty->assign('sOnLoadJs','onLoad="if(document.inputform.bestellnum)document.inputform.bestellnum.focus()"');

 # Collect javascript code

ob_start();

	 # Load the javascript code
	 require('includes/inc_js_products.php');

	$sTemp = ob_get_contents();
ob_end_clean();

$smarty->append('JavaScript',$sTemp);

 # Assign prompt messages
if($saveok){
	$smarty->assign('LDDataSaved',$LDDataSaved);
}

if($error=="supplier_exists"){
	$smarty->assign('sMascotImg',"<img ".createMascot($root_path,'mascot1_r.gif','0','absmiddle').">");
	$smarty->assign('LDOrderNrExists',$LDOrderNrExists);
}

if($update&&(!$updateok)&&($mode=='save'))
	$smarty->assign('sNoSave',$LDDataNoSaved.'<a href="supplier.php'.URL_APPEND.'&cat='.$cat.'"><u>'.$LDClk2EnterNewSupplier.'</u></a>');

 $smarty->assign('sFormStart','<form ENCTYPE="multipart/form-data" action="'.$thisfile.'" method="post" name="inputform" onSubmit="return prufform(this)">');
 $smarty->assign('sFormEnd','</form>');

 # Assign form elements
$smarty->assign('LDSupplier',$LDSupplier);
$smarty->assign('LDAddress',$LDAddress);
$smarty->assign('LDTelephone',$LDTelephone);
$smarty->assign('LDFax',$LDFax);
$smarty->assign('LDKodiPostar',$LDKodiPostar);
$smarty->assign('LDRepresentative',$LDRepresentative);

# Assign the preview picture
 if(($saveok||$update)&&($picfilename!="")){
	$smarty->assign('LDPreview',$LDPreview);
	$smarty->assign('sProductImage','<img src="'.$imgpath.$picfilename.'" border=0 name="prevpic">');
}else{
	$smarty->assign('sProductImage','<img src="../../gui/img/common/default/pixel.gif" border=0 name="prevpic">');
}

 # Assign form inputs (or values)

if ($saveok||$update) $smarty->assign('sOrderNrInput',$bestellnum.'</b><input type="hidden" name="bestellnum" value="'.$bestellnum.'">');
 	else $smarty->assign('sOrderNrInput','<input type="text" name="bestellnum" value="'.$bestellnum.'" size=20 maxlength=20>');


if ($saveok){
	$smarty->assign('sSupplier',$supplier.'<input type="hidden" name="supplier" value="'.$supplier.'">');
	$smarty->assign('sAddress',nl2br($address).'<input type="hidden" name="adresa" value="'.$address.'">');
	$smarty->assign('sTelephone',$telephone.'<input type="hidden" name="telephone" value="'.$telephone.'">');
	$smarty->assign('sFax',$fax.'<input type="hidden" name="fax" value="'.$fax.'">');
	$smarty->assign('sKodiPostar',$kodipostar.'<input type="hidden" name="kodipostar" value="'.$kodipostar.'">');
	$smarty->assign('sRepresentative',$representative.'<input type="hidden" name="representative" value="'.$representative.'">');
}else{
	$smarty->assign('sSupplier','<input type="text" name="supplier" value="'.$supplier.'">');
	$smarty->assign('sAddress','<textarea name="address" cols=35 rows=4 >'.$address.'</textarea>');
	$smarty->assign('sTelephone','<input type="text" name="telephone" value="'.$telephone.'">');
	$smarty->assign('sFax','<input type="text" name="fax" value="'.$fax.'">');
	$smarty->assign('sKodiPostar','<input type="text" name="kodipostar" value="'.$kodipostar.'">');
	$smarty->assign('sRepresentative','<input type="text" name="representative" value="'.$representative.'">');

	# CSS capsules (reset keeps type="reset" via createCssResetButton)
	$smarty->assign('LDReset',createCssResetButton($LDReset,'','',array('onclick'=>'if(document.inputform.bestellnum)document.inputform.bestellnum.focus()')));
	$smarty->assign('LDSave','<input type="hidden" name="picref" value="'.$picfilename.'">'.createCssSubmitButton($LDSave));
}

# Collect hidden inputs

ob_start();
$sTemp='';
 ?>

  <input type="hidden" name="sid" value="<?php echo $sid?>">
  <input type="hidden" name="lang" value="<?php echo $lang?>">
  <input type="hidden" name="cat" value="<?php echo $cat?>">
  <input type="hidden" name="userck" value="<?php echo $userck?>">
  <input type="hidden" name="mode" value="<?php if($saveok) echo "update"; else echo "save"; ?>">
  <input type="hidden" name="encoder" value="<?php echo  str_replace(" ","+",($_COOKIE[$local_user.$sid] ?? ''))?>">
  <input type="hidden" name="dstamp" value="<?php echo  str_replace("_",".",date('Y_m_d'))?>">
  <input type="hidden" name="tstamp" value="<?php echo  str_replace("_",".",date('H_i'))?>">
  <input type="hidden" name="lockflag" value="<?php echo  $lockflag?>">
  <input type="hidden" name="update" value="<?php if($saveok) echo "1"; else echo $update;?>">
<?php

$sTemp = ob_get_contents();
ob_end_clean();

if($saveok){

	$smarty->assign('sNewSupplier',"<a href=\"".$thisfile.URL_APPEND."&cat=$cat&userck=$userck&update=0\">$LDNewSupplier</a>");

	# Show update button (CSS capsule replacing update.gif image input)
	$smarty->assign('sUpdateButton',createCssSubmitButton(care2xLangLabel($root_path,$lang,'aufnahme','LDUpdate','Update')));

	$sBreakImg ='close2.gif';

}else{

	$sBreakImg ='cancel.gif';
}
$smarty->assign('sHiddenInputs',$sTemp);

$smarty->assign('sBreakButton','<a href="'.$breakfile.'">'.createCssButton($sBreakImg=='close2.gif'?care2xLangLabel($root_path,$lang,'actions','LDClose','Close'):care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel'),'').'</a>');

# Assign the form template to mainframe

 $smarty->assign('sMainBlockIncludeFile','products/supplier.tpl');

 /**
 * show Template
 */
 $smarty->display('common/mainframe.tpl');
?>