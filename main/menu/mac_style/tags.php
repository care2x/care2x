<?php
/**
* This is the tag file for "Mac Style" main menu style.
* Small rounded-square tiles, similar to macOS/iMac app icons.
*/

$sMainMenuStyleName = "Mac Style";
$sMainMenuStyleLocation = "mac_style";
$sMainMenuStyleDescription = "Small rounded-square icon tiles, similar to macOS app icons.";
$sMainMenuStyleDesigner = "";
$sMainMenuStyleScreenShot = "";

#
# The directory where the icons are placed (without trailing slash)
#
$root_path = $root_path ?? '';
$sIconDirPath = $root_path.'gui/img/common/default';

$sDefaultIcon = 'kwheel.gif';

$sMenuIcon = array();
$sMenuIcon['LDHome'] = 'home50x50.gif';
$sMenuIcon['LDPerson'] = 'smiley.gif';
$sMenuIcon['LDPatient'] = 'smiley.gif';
$sMenuIcon['LDDoctors'] = 'employee.gif';
$sMenuIcon['LDSpecials'] = 'colorfolders.gif';
$sMenuIcon['LDTechSupport'] = 'disk_tools.gif';
$sMenuIcon['LDInterEmail'] = 'lang_key.gif';
$sMenuIcon['LDIntraEmail'] = 'writeletter.gif';
$sMenuIcon['LDAppointments'] = 'clock.gif';
$sMenuIcon['LDAdmission'] = 'persons.gif';
$sMenuIcon['LDMedocs'] = 'penpaper.gif';
$sMenuIcon['LDOR'] = 'swimring.gif';
$sMenuIcon['LDAmbulatory'] = 'xplaster.gif';
$sMenuIcon['LDRadiology'] = 'sthorax.png';
$sMenuIcon['LDMedDepot'] = 'box_arrow.gif';
$sMenuIcon['LDPharmacy'] = 'lampboard.gif';
# Distinct CC0 icons (see icons/README.md): values with '/' are root-relative.
$sMenuIcon['LDPharmacyTZ'] = 'main/menu/mac_style/icons/pharmacy_tz.svg';
$sMenuIcon['LDStockTZ'] = 'main/menu/mac_style/icons/stock_tz.svg';
$sMenuIcon['LDLabs'] = 'culture.gif';
$sMenuIcon['LDLogin'] = 'key.gif';
$sMenuIcon['LDLogout'] = 'key.gif';
$sMenuIcon['LDDirectory'] = 'oldtelephone.gif';
$sMenuIcon['LDNursing'] = 'wheelchair.gif';
$sMenuIcon['LDEDP'] = 'main/menu/mac_style/icons/system_admin.svg';
$sMenuIcon['LDBilling'] = 'main/menu/mac_style/icons/billing.svg';
?>
