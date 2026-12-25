<?php

require_once(APP_PATH.'/include/core/inc_smarty_loader.php');

/*
 * InstallerSmarty class
 *
 * Base Smarty class to be used by the installer. This
 * class will setup some necessary variables.
 * Composer Smarty 5 preferred, bundled fallback.
 */
class InstallerSmarty extends Care2xSmartyBase {

	public function __construct(){
		parent::__construct();
		$writable = $GLOBALS['INSTALLER']['ENGINE']->getSetting('WRITABLE_DIR');
		// Smarty 5 compiled templates are incompatible with the
		// Smarty 3 cache; keep them in their own subdirectory.
		$compileDir = $writable.(defined('CARE2X_SMARTY_COMPOSER') && CARE2X_SMARTY_COMPOSER ? '/smarty5' : '');
		if (!is_dir($compileDir)) @mkdir($compileDir, 0775, true);
		if (method_exists($this,'setTemplateDir')) {
			$this->setTemplateDir(INSTALLER_PATH);
			$this->setCacheDir($writable);
			$this->setConfigDir(realpath(dirname(__FILE__)).'/smarty');
			$this->setCompileDir($compileDir);
		} else {
			$this->template_dir = INSTALLER_PATH;
			$this->cache_dir = $writable;
			$this->config_dir = realpath(dirname(__FILE__)).'/smarty';
			$this->compile_dir = $compileDir;
		}
		if (method_exists($this,'setDebugging')) $this->setDebugging(false);

		// Setup some variables
		$this->assign('APP_NAME', $GLOBALS['INSTALLER']['ENGINE']->getSetting('APP_NAME'));
	}
}
