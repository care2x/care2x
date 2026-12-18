<?php
/*
 * Central runtime defaults, loaded once per request from
 * inc_db_makelink.php right after inc_init_main.php has been read.
 *
 * 1. Error display.
 *    Errors are logged, not shown in the page, by default. For local
 *    testing the full messages can be shown again with one switch:
 *    add this line to include/core/inc_init_main.php
 *
 *        define('CARE2X_DEBUG', 1);
 *
 *    or set the CARE2X_DEBUG environment variable to 1 in the web
 *    server configuration. Remove the line / variable to return to
 *    the default. Pages still set their own error_reporting() level
 *    afterwards; this switch controls whether messages are displayed.
 *
 * 2. Configuration values.
 *    On a set-up system (database values of its own), if the three key
 *    values in inc_init_main.php are still the sample values shipped
 *    with the source, they are replaced once with new
 *    random values (a timestamped backup of the file is kept next to
 *    it) and the current request continues with the new values.
 *    Existing login cookies stop working, so users log in again.
 *    If the file cannot be updated, the request continues unchanged
 *    and a note is written to the error log; update the values by
 *    hand or with the key rotation script in that case.
 */

if (!defined('CARE2X_BOOTSTRAP_DONE')) {
    define('CARE2X_BOOTSTRAP_DONE', 1);

    $care2x_debug = (defined('CARE2X_DEBUG') && CARE2X_DEBUG)
        || getenv('CARE2X_DEBUG') === '1';
    ini_set('log_errors', '1');
    ini_set('display_errors', $care2x_debug ? '1' : '0');
    ini_set('display_startup_errors', $care2x_debug ? '1' : '0');
    if ($care2x_debug) {
        error_reporting(E_ALL);
    }

    if (!function_exists('care2x_bootstrap_parse_value')) {
        function care2x_bootstrap_parse_value($src, $name)
        {
            if (preg_match('/\$' . $name . '\s*=\s*\'([^\']*)\'/', $src, $m)) {
                return $m[1];
            }
            if (preg_match('/\$' . $name . '\s*=\s*"([^"]*)"/', $src, $m)) {
                return $m[1];
            }
            return null;
        }
    }

    // Hashes of the sample values shipped with the source. The values
    // themselves are not repeated here.
    $care2x_sample_hashes = array(
        'key'        => '45d56c240a18d56b64c368fae1620761eaaa09e08ec190102664ffb92fbe9ccb',
        'key_2level' => '8745568d264e4242a62966bc7653fd724362d6c37445061458dfac4a611f6d57',
        'key_login'  => '4d6b0f3fc6bafed938b3362d3adb3d766c14ca5ae41d2ed09991bd86b03c72cf',
    );

    $care2x_needs_update = false;
    foreach ($care2x_sample_hashes as $care2x_name => $care2x_hash) {
        $care2x_value = isset($$care2x_name) ? $$care2x_name
            : (isset($GLOBALS[$care2x_name]) ? $GLOBALS[$care2x_name] : null);
        if (is_string($care2x_value)
            && hash_equals($care2x_hash, hash('sha256', $care2x_value))) {
            $care2x_needs_update = true;
            break;
        }
    }

    // Only update a system that is actually set up: its database
    // values differ from the sample ones. A fresh copy that still
    // holds all sample values is left alone so the installer can run
    // first and write the configuration itself.
    $care2x_db_sample_hashes = array(
        'dbusername' => '4813494d137e1631bba301d5acab6e7bb7aa74ce1185d456565ef51d737677b2',
        'dbpassword' => 'cf051ed6ab60b92f94b7632662f491b8e1d579a2cf2b2349807495e59a6397cb',
    );
    $care2x_is_configured = false;
    foreach ($care2x_db_sample_hashes as $care2x_name => $care2x_hash) {
        $care2x_value = isset($$care2x_name) ? $$care2x_name
            : (isset($GLOBALS[$care2x_name]) ? $GLOBALS[$care2x_name] : null);
        if (is_string($care2x_value) && $care2x_value !== ''
            && !preg_match('/^INSTALL_[A-Z0-9_]+$/', $care2x_value)
            && !hash_equals($care2x_hash, hash('sha256', $care2x_value))) {
            $care2x_is_configured = true;
            break;
        }
    }
    if ($care2x_needs_update && !$care2x_is_configured) {
        $GLOBALS['care2x_config_warning'] =
            'The key values in include/core/inc_init_main.php are still the '
            . 'sample values. Run the installer or update them by hand.';
    }

    if ($care2x_needs_update && $care2x_is_configured) {
        $care2x_config_file = __DIR__ . '/inc_init_main.php';
        $care2x_new_values = null;
        $care2x_problem = null;
        $care2x_lock = @fopen($care2x_config_file . '.lock', 'c');
        if ($care2x_lock === false || !flock($care2x_lock, LOCK_EX)) {
            $care2x_problem = 'could not lock the configuration file';
        } else {
            try {
                $care2x_src = @file_get_contents($care2x_config_file);
                if ($care2x_src === false) {
                    $care2x_problem = 'could not read the configuration file';
                } else {
                    // Re-check the file itself inside the lock: another
                    // request may have updated it already, or the values
                    // loaded above may come from a stale opcode cache.
                    $care2x_file_values = array();
                    $care2x_file_is_sample = false;
                    foreach ($care2x_sample_hashes as $care2x_name => $care2x_hash) {
                        $care2x_file_values[$care2x_name] =
                            care2x_bootstrap_parse_value($care2x_src, $care2x_name);
                        if (is_string($care2x_file_values[$care2x_name])
                            && hash_equals($care2x_hash, hash('sha256', $care2x_file_values[$care2x_name]))) {
                            $care2x_file_is_sample = true;
                        }
                    }
                    if (!$care2x_file_is_sample) {
                        // The file already holds this system's own values;
                        // use them for the rest of this request.
                        $care2x_new_values = $care2x_file_values;
                    } else {
                        $care2x_generated = array();
                        $care2x_new_src = $care2x_src;
                        foreach (array_keys($care2x_sample_hashes) as $care2x_name) {
                            $care2x_generated[$care2x_name] = bin2hex(random_bytes(24));
                            $care2x_count = 0;
                            $care2x_new_src = preg_replace(
                                '/(\$' . $care2x_name . '\s*=\s*[\'"])[^\'"]*([\'"])/',
                                '${1}' . $care2x_generated[$care2x_name] . '${2}',
                                $care2x_new_src,
                                1,
                                $care2x_count
                            );
                            if ($care2x_count !== 1) {
                                $care2x_problem = 'could not find $' . $care2x_name
                                    . ' in the configuration file';
                                break;
                            }
                        }
                        if ($care2x_problem === null) {
                            $care2x_backup = $care2x_config_file . '.bak-'
                                . date('Ymd-His') . '-' . bin2hex(random_bytes(3));
                            $care2x_tmp = @tempnam(__DIR__, '.inc_init_main.');
                            if (!@copy($care2x_config_file, $care2x_backup)) {
                                $care2x_problem = 'could not back up the configuration file';
                            } elseif ($care2x_tmp === false
                                || @file_put_contents($care2x_tmp, $care2x_new_src) === false) {
                                $care2x_problem = 'could not write the updated configuration';
                                if ($care2x_tmp !== false) {
                                    @unlink($care2x_tmp);
                                }
                            } else {
                                $care2x_perms = @fileperms($care2x_config_file);
                                if ($care2x_perms !== false) {
                                    @chmod($care2x_tmp, $care2x_perms & 0777);
                                }
                                if (!@rename($care2x_tmp, $care2x_config_file)) {
                                    $care2x_problem = 'could not replace the configuration file';
                                    @unlink($care2x_tmp);
                                } else {
                                    // Write-then-verify: read the file back
                                    // and confirm the new values are in place.
                                    $care2x_check = @file_get_contents($care2x_config_file);
                                    $care2x_verified = $care2x_check !== false;
                                    if ($care2x_verified) {
                                        foreach ($care2x_generated as $care2x_name => $care2x_value) {
                                            if (care2x_bootstrap_parse_value($care2x_check, $care2x_name)
                                                !== $care2x_value) {
                                                $care2x_verified = false;
                                                break;
                                            }
                                        }
                                    }
                                    if ($care2x_verified) {
                                        $care2x_new_values = $care2x_generated;
                                        if (function_exists('opcache_invalidate')) {
                                            @opcache_invalidate($care2x_config_file, true);
                                        }
                                        error_log('[care2x] Configuration key values were '
                                            . 'updated automatically; backup kept at '
                                            . $care2x_backup
                                            . '. Existing login cookies no longer work.');
                                        $GLOBALS['care2x_config_notice'] =
                                            'Configuration values updated; please log in again.';
                                    } else {
                                        @copy($care2x_backup, $care2x_config_file);
                                        $care2x_problem = 'the updated configuration '
                                            . 'could not be verified and was restored '
                                            . 'from the backup';
                                    }
                                }
                            }
                        }
                    }
                }
            } catch (Throwable $care2x_e) {
                $care2x_problem = 'unexpected error while updating the configuration';
            }
            flock($care2x_lock, LOCK_UN);
            fclose($care2x_lock);
        }

        if ($care2x_new_values !== null) {
            foreach ($care2x_new_values as $care2x_name => $care2x_value) {
                if (is_string($care2x_value) && $care2x_value !== '') {
                    $$care2x_name = $care2x_value;
                    $GLOBALS[$care2x_name] = $care2x_value;
                }
            }
        } else {
            $care2x_message = 'The key values in include/core/inc_init_main.php are '
                . 'still the sample values and could not be updated automatically ('
                . $care2x_problem . '). Please update them by hand or with the key '
                . 'rotation script, then log in again.';
            error_log('[care2x] ' . $care2x_message);
            $GLOBALS['care2x_config_warning'] = $care2x_message;
            if ($care2x_debug) {
                trigger_error($care2x_message, E_USER_WARNING);
            }
        }
        unset($care2x_config_file, $care2x_new_values, $care2x_problem,
            $care2x_lock, $care2x_src, $care2x_file_values,
            $care2x_file_is_sample, $care2x_generated, $care2x_new_src,
            $care2x_count, $care2x_backup, $care2x_tmp, $care2x_perms,
            $care2x_check, $care2x_verified, $care2x_e, $care2x_message);
    }

    unset($care2x_debug, $care2x_sample_hashes, $care2x_needs_update,
        $care2x_db_sample_hashes, $care2x_is_configured,
        $care2x_name, $care2x_hash, $care2x_value);
}
