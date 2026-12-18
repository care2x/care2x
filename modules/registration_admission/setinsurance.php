<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
care2x_require_area($root_path, 'admit'); // Stage 3 guard
error_reporting($ErrorLevel);

/*
 * Stage 5: blocked stub. This was a dead one-off utility that
 * renumbered care_insurance_firm.firm_id sequentially by name on
 * every GET, with no confirmation and no caller in the codebase.
 * Renumbering firm_id would orphan existing insurance references,
 * so the utility is disabled outright rather than parameterized.
 * If a renumbering is ever genuinely needed, do it as a reviewed
 * one-off migration with a backup, not from a web page.
 */
if(!headers_sent()){
	http_response_code(403);
	header('Content-Type: text/html; charset=UTF-8');
}
echo '<!DOCTYPE html><html><head><title>Disabled</title></head><body>'
	.'<h2>Disabled</h2>'
	.'<p>This utility has been disabled. No insurance data was changed.</p>'
	.'</body></html>';
exit;
?>
