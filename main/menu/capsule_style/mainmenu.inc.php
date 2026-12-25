<?php
/**
* "Capsule Style" main menu: text-only uniform-length capsules, no icons.
* Included by /main/gui_bridge/gui_indexframe.php; will not run alone.
* Based on Mac Style logic: same care_menu_main query, visibility,
* login/logout handling and label resolution.
*/

$sql = "SELECT nr,sort_nr,name,LD_var AS \"LD_var\",url,is_visible FROM care_menu_main WHERE is_visible=1 OR LD_var='LDEDP' OR LD_var='LDLogin' ORDER by sort_nr";

$db = $db ?? null;
$result = $db ? $db->Execute($sql) : false;

if ($result) {
	include_once($root_path.'main/menu/capsule_style/tags.php');
	$sid = $sid ?? '';
?>
<!-- Styles: gui/css/care2x.css (Stage A central CSS, loaded by gui_indexframe.php) -->
<nav class="care2x-capsule-menu" aria-label="Main menu">
<?php
	$care2xLoggedIn = !empty($_SESSION['sess_login_username'])
		|| (($_COOKIE['ck_login_logged'.$sid] ?? '') == 'true');
	while ($menu = $result->FetchRow()) {
		$ldVar = $menu['LD_var'] ?? '';
		if ($ldVar === 'LDLogout') {
			// Single auth tile: the LDLogin row below becomes Logout when
			// logged in. A separate visible LDLogout row would duplicate it.
			continue;
		}
		if ($ldVar === 'LDHome') {
			$menu['url'] = 'main/landing.php';
		}
		if ($ldVar === 'LDLogin' && $care2xLoggedIn) {
			$menu['url'] = 'main/logout_confirm.php';
			$ldVar = 'LDLogout';
		}
		$label = (isset(${$ldVar}) && !empty(${$ldVar})) ? ${$ldVar} : ($menu['name'] ?? '');
		$href = htmlspecialchars($root_path.($menu['url'] ?? '').URL_APPEND, ENT_QUOTES, 'UTF-8');
		$labelHtml = htmlspecialchars((string)$label, ENT_QUOTES, 'UTF-8');
		echo '<a class="care2x-capsule" href="'.$href.'" target="CONTENTS" rel="child" aria-label="'.$labelHtml.'">'.$labelHtml."</a>\n";
	}
	echo "</nav>\n";
}
?>
