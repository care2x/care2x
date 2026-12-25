<?php
/**
* "Mac Style" main menu: small rounded-square tiles, macOS/iMac app-icon look.
* Included by /main/gui_bridge/gui_indexframe.php; will not run alone.
* Based on big_icon menu logic: same care_menu_main query, visibility,
* login/logout handling, icon fallback and label resolution.
*/

$sql = "SELECT nr,sort_nr,name,LD_var AS \"LD_var\",url,is_visible FROM care_menu_main WHERE is_visible=1 OR LD_var='LDEDP' OR LD_var='LDLogin' ORDER by sort_nr";

$db = $db ?? null;
$result = $db ? $db->Execute($sql) : false;

if ($result) {
	include_once($root_path.'main/menu/mac_style/tags.php');
	$sid = $sid ?? '';
?>
<!-- Styles: gui/css/care2x.css (Stage A central CSS, loaded by gui_indexframe.php) -->
<nav class="care2x-mac-menu" aria-label="Main menu">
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
			// Home shows the landing page; headlines moved to Special Functions.
			$menu['url'] = 'main/landing.php';
		}
		if ($ldVar === 'LDLogin' && $care2xLoggedIn) {
			$menu['url'] = 'main/logout_confirm.php';
			$ldVar = 'LDLogout';
		}
		$label = (isset(${$ldVar}) && !empty(${$ldVar})) ? ${$ldVar} : ($menu['name'] ?? '');
		$href = htmlspecialchars($root_path.($menu['url'] ?? '').URL_APPEND, ENT_QUOTES, 'UTF-8');
		$labelHtml = htmlspecialchars((string)$label, ENT_QUOTES, 'UTF-8');

		echo '<a class="care2x-mac-tile" href="'.$href.'" target="CONTENTS" rel="child" data-tooltip="'.$labelHtml.'" aria-label="'.$labelHtml.'">';
		echo '<span class="care2x-mac-icon">';
		$iconPath = '';
		if (isset($sMenuIcon[$ldVar]) && !empty($sMenuIcon[$ldVar])) {
			// Values containing '/' are root-relative (Mac Style CC0 icons);
			// plain filenames live in the shared icon directory.
			$iconPath = (strpos($sMenuIcon[$ldVar], '/') !== false)
				? $root_path.$sMenuIcon[$ldVar]
				: $sIconDirPath.'/'.$sMenuIcon[$ldVar];
		}
		if ($iconPath !== '' && file_exists($iconPath)) {
			echo '<img src="'.htmlspecialchars($iconPath, ENT_QUOTES, 'UTF-8').'" alt="">';
		} elseif (!empty($sDefaultIcon) && file_exists($sIconDirPath.'/'.$sDefaultIcon)) {
			echo '<img src="'.htmlspecialchars($sIconDirPath.'/'.$sDefaultIcon, ENT_QUOTES, 'UTF-8').'" alt="">';
		} else {
			echo '<img '.createComIcon($root_path, 'smiley.gif', '0').' alt="">';
		}
		echo '</span>';
		echo "</a>\n";
	}
	echo "</nav>\n";
}
?>
