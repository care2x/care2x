<?php
/*
 * CreateLock Class
 *
 * This action marks the installation as finished by creating the
 * LOCK file in the installer directory. While that file exists the
 * installer is not available; see Installer.php.
 */
class CreateLock extends BaseAction {

    function __construct($title, $params){
        parent::__construct($title, $params);

        $this->interactive = false;
        $this->grouping = true;
    }

    function perform() {
        $lock_file = INSTALLER_PATH . '/LOCK';
        if (!file_exists($lock_file)
            && @file_put_contents($lock_file, "Installation finished. Remove this file to run the installer again.\n") === false) {
            $this->result = INSTALLER_ACTION_FAIL;
            $this->result_message = "Could not create the installer LOCK file. Possibly, there is a file permissions problem.";
            return $this->result;
        }
        $this->result_message = isset($this->params['message']) && !empty($this->params['message'])
            ? $this->params['message'] : "Installer locked";
        $this->result = INSTALLER_ACTION_SUCCESS;
        return $this->result;
    }
}
?>
