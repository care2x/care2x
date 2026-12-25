<?php
/**
 * Smarty loader (Composer migration 2026-12-25).
 *
 * Prefers Composer-managed Smarty 5 (vendor/autoload.php,
 * namespaced Smarty\Smarty). Falls back to the bundled Smarty
 * 3.1.40 (classes/smarty/libs/Smarty.class.php) when vendor/ is
 * absent, so removing vendor/ is a clean rollback.
 *
 * Either way the base class is aliased to Care2xSmartyBase so
 * smarty_care / InstallerSmarty extend one name.
 */
if (!class_exists('Care2xSmartyBase', false)) {
	$care2xRoot = dirname(__DIR__, 2) . '/';
	$care2xComposerSmarty = false;
	if (file_exists($care2xRoot . 'vendor/autoload.php')) {
		require_once $care2xRoot . 'vendor/autoload.php';
		if (class_exists('Smarty\\Smarty')) {
			class_alias('Smarty\\Smarty', 'Care2xSmartyBase');
			$care2xComposerSmarty = true;
		}
	}
	if (!$care2xComposerSmarty) {
		require_once $care2xRoot . 'classes/smarty/libs/Smarty.class.php';
		class_alias('Smarty', 'Care2xSmartyBase');
	}
	if (!defined('CARE2X_SMARTY_COMPOSER')) {
		define('CARE2X_SMARTY_COMPOSER', $care2xComposerSmarty);
	}
	unset($care2xRoot, $care2xComposerSmarty);
}
