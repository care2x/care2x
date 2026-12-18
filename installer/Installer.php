<?php
/*
 * Base Installer include file
 *
 */
//error_reporting(E_ALL && ~E_NOTICE);
error_reporting(-1);

define('INSTALLER_PATH', realpath(dirname(__FILE__)));
define('INSTALLER_API', true);
define('APP_PATH', realpath(INSTALLER_PATH.'/..'));

require_once(INSTALLER_PATH.'/includes/InstallerConfig.php');
require_once(INSTALLER_PATH.'/includes/InstallerEngine.php');
require_once(INSTALLER_PATH.'/includes/InstallerSmarty.php');
require_once(INSTALLER_PATH.'/includes/Field.php');
require_once(INSTALLER_PATH.'/includes/TextField.php');
require_once(INSTALLER_PATH.'/includes/PasswordField.php');
require_once(INSTALLER_PATH.'/includes/SelectField.php');
require_once(INSTALLER_PATH.'/includes/SeparatorField.php');
require_once(INSTALLER_PATH.'/includes/ErrorStack.php');
require_once(INSTALLER_PATH.'/actions/BaseAction.php');
require_once(INSTALLER_PATH.'/actions/SQLAction.php');
require_once(INSTALLER_PATH.'/actions/SQLFile.php');
require_once(INSTALLER_PATH.'/actions/SQLOptions.php');
require_once(INSTALLER_PATH.'/tests/BaseTest.php');
require_once(INSTALLER_PATH.'/includes/BaseSet.php');
require_once(INSTALLER_PATH.'/includes/VersionSet.php');
require_once(INSTALLER_PATH.'/includes/Version.php');
require_once(INSTALLER_PATH.'/includes/VersionCheck.php');
//gjergji : fix for magic quotes on on windows
require_once(INSTALLER_PATH.'/includes/StripSlashes.php');

class Installer{

	function __construct() {}

	static function getTemplatePath($template_name){
		if(isset($GLOBALS['INSTALLER']['TEMPLATE_DIR'])){
			if(file_exists($GLOBALS['INSTALLER']['TEMPLATE_DIR'].'/'.$template_name)){
				return 	$GLOBALS['INSTALLER']['TEMPLATE_DIR'].'/'.$template_name;
			}
		}

		if(file_exists(INSTALLER_PATH.'/templates/'.$template_name)){
			return INSTALLER_PATH.'/templates/'.$template_name;
		}

		ErrorStack::addError("Could not find template file $template_name!", ERRORSTACK_ERROR, 'Installer');
		return $template_name;
	}

	static function getTestPath($class_name){
		if(isset($GLOBALS['INSTALLER']['TEST_DIRS']) && is_array($GLOBALS['INSTALLER']['TEST_DIRS'])){
			foreach($GLOBALS['INSTALLER']['TEST_DIRS'] as $dir){
				if(file_exists($dir.'/'.$class_name.'.php')){
					return $dir.'/'.$class_name.'.php';
				}
			}
		}

		if(file_exists(INSTALLER_PATH.'/tests/'.$class_name.'.php')){
			return INSTALLER_PATH.'/tests/'.$class_name.'.php';
		}

		ErrorStack::addError("Could not find file for Test class $class_name", ERRORSTACK_FATAL, 'Installer');
		return FALSE;
	}

	static function getActionPath($class_name){
		if(isset($GLOBALS['INSTALLER']['ACTION_DIRS']) && is_array($GLOBALS['INSTALLER']['ACTION_DIRS'])){
			foreach($GLOBALS['INSTALLER']['ACTION_DIRS'] as $dir){
				if(file_exists($dir.'/'.$class_name.'.php')){
					return $dir.'/'.$class_name.'.php';
				}
			}
		}

		if(file_exists(INSTALLER_PATH.'/actions/'.$class_name.'.php')){
			return INSTALLER_PATH.'/actions/'.$class_name.'.php';
		}

		ErrorStack::addError("Could not find file for Action class $class_name", ERRORSTACK_FATAL, 'Installer');
		return FALSE;
	}

}

// Bootstrapping tests
// Setup PHP Version numbers
$version_components = explode('.', phpversion());

$GLOBALS['INSTALLER']['PHP_VERSION_MAJOR'] = $version_components[0];
$GLOBALS['INSTALLER']['PHP_VERSION_MINOR'] = $version_components[1];
$GLOBALS['INSTALLER']['PHP_VERSION_REMAINING'] = implode('.', array_splice($version_components, 2));

// A basic version check we need at least PHP 4.2 to run
$ver = $GLOBALS['INSTALLER']['PHP_VERSION_MAJOR'].'.'.$GLOBALS['INSTALLER']['PHP_VERSION_MINOR'];
if (version_compare($ver, '4.2', '<')) {
	print("Installer Error: PHP version 4.2 or greater is required to run the installer!");
	die();
}

$GLOBALS['INSTALLER']['CONFIG_FILE'] = INSTALLER_PATH.'/config.php';
if(!file_exists($GLOBALS['INSTALLER']['CONFIG_FILE'])){
	print("Installer Error: Cound not find config file at ".$GLOBALS['INSTALLER']['CONFIG_FILE']);
	die();
}

$GLOBALS['INSTALLER']['INSTALLER_CONFIG'] = new InstallerConfig($GLOBALS['INSTALLER']['CONFIG_FILE']);
if($GLOBALS['INSTALLER']['INSTALLER_CONFIG']->parse() === FALSE){
	print("Installer Error: Error parsing config file {$GLOBALS['INSTALLER']['CONFIG_FILE']}<BR>\n");
	print($GLOBALS['INSTALLER']['INSTALLER_CONFIG']->getErrorsHTML());
	die();
}

// No timeout
set_time_limit(0);

//TODO Detect if session is already started, if so display error
session_start();

/*
 * Availability check.
 *
 * The installer is only available on a system that has not been set
 * up yet. It stays unavailable when either of these is true:
 *   - a file named LOCK exists in this installer directory, or
 *   - include/core/inc_init_main.php already holds this system's own
 *     configuration values (rather than the sample values or the
 *     placeholders from inc_init_main.php.dist).
 * To run the installer again on a configured system, remove the LOCK
 * file if present and temporarily rename
 * include/core/inc_init_main.php, then reload the installer page.
 * Both steps need access to the server file system.
 */
(function () {
    $installer_dir = dirname(__FILE__);
    $locked = file_exists($installer_dir . '/LOCK');
    $configured = false;
    if (!$locked) {
        $config_file = $installer_dir . '/../include/core/inc_init_main.php';
        $config = is_file($config_file) ? @file_get_contents($config_file) : false;
        if ($config !== false) {
            // Hashes of the sample values shipped with the source, so a
            // fresh copy that still holds them counts as not set up yet.
            $sample_hashes = array(
                'dbusername'  => '4813494d137e1631bba301d5acab6e7bb7aa74ce1185d456565ef51d737677b2',
                'dbpassword'  => 'cf051ed6ab60b92f94b7632662f491b8e1d579a2cf2b2349807495e59a6397cb',
                'key'         => '45d56c240a18d56b64c368fae1620761eaaa09e08ec190102664ffb92fbe9ccb',
                'key_2level'  => '8745568d264e4242a62966bc7653fd724362d6c37445061458dfac4a611f6d57',
                'key_login'   => '4d6b0f3fc6bafed938b3362d3adb3d766c14ca5ae41d2ed09991bd86b03c72cf',
            );
            foreach ($sample_hashes as $name => $sample_hash) {
                if (preg_match('/\$' . $name . '\s*=\s*\'([^\']*)\'/', $config, $m)
                    || preg_match('/\$' . $name . '\s*=\s*"([^"]*)"/', $config, $m)) {
                    $value = $m[1];
                    if ($value !== ''
                        && !preg_match('/^INSTALL_[A-Z0-9_]+$/', $value)
                        && !hash_equals($sample_hash, hash('sha256', $value))) {
                        $configured = true;
                        break;
                    }
                }
            }
        }
    }
    // An installation that is already in progress in this session may
    // finish, even though saving the configuration is one of its steps.
    // The LOCK file has no such exception.
    $in_progress = isset($_SESSION['INSTALLER']['ENGINE'])
        && isset($_SESSION['INSTALLER']['STARTED'])
        && (time() - (int)$_SESSION['INSTALLER']['STARTED'] < 7200);
    if (!$locked && !$configured && empty($_SESSION['INSTALLER']['STARTED'])) {
        $_SESSION['INSTALLER']['STARTED'] = time();
    }
    if ($locked || ($configured && !$in_progress)) {
        if (php_sapi_name() !== 'cli') {
            http_response_code(403);
            header('Content-Type: text/plain; charset=utf-8');
        }
        echo "The installer is not available on this system.\n";
        exit;
    }
})();
if(isset($_REQUEST['restart_installer']) || !isset($_SESSION['INSTALLER']['ENGINE']) || !is_a($_SESSION['INSTALLER']['ENGINE'], 'InstallerEngine')){
	$_SESSION['INSTALLER']['ENGINE'] = new InstallerEngine($GLOBALS['INSTALLER']['INSTALLER_CONFIG']);
}
$GLOBALS['INSTALLER']['ENGINE'] = $_SESSION['INSTALLER']['ENGINE'];

if(isset($_REQUEST['previous_step'])){
	$GLOBALS['INSTALLER']['ENGINE']->previousStep();
}elseif(isset($_REQUEST['next_step'])){
	$GLOBALS['INSTALLER']['ENGINE']->nextStep();
}
?>