<?php
# Stage 5: do not override the global error level (was error_reporting(E_ALL),
# which displayed warnings/paths on this page).
require_once('./roots.php');

require_once($root_path.'include/core/inc_environment_global.php');
$local_user='aufnahme_user';
require($root_path.'include/core/inc_front_chain_lang.php');

$thisfile=basename($_SERVER['PHP_SELF'] ?? 'prescription.php');

require_once('./model/class_prescription_module.php');

# Stage 5: encounter_nr must be explicit. Resolution order:
#  - save/update/delete (mutations): POST hidden field only, never the
#    session (stale-patient risk, audit #8);
#  - create/show display: explicit POST/GET first, session encounter only
#    as the opening fallback (the Pharmacy TZ popup caller passes no
#    encounter_nr), and the resolved value is then carried explicitly in
#    hidden form fields / redirect URLs from that point on.
$model = $_POST['model'] ?? ($_GET['model'] ?? '');
if (!is_string($model)) $model = '';
$task = $_POST['task'] ?? '';
if (!is_string($task)) $task = '';

$encounter_post = (isset($_POST['encounter_nr']) && is_numeric($_POST['encounter_nr']))
	? (int)$_POST['encounter_nr'] : 0;
$encounter_get = (isset($_GET['encounter_nr']) && is_numeric($_GET['encounter_nr']))
	? (int)$_GET['encounter_nr'] : 0;
$encounter_explicit = $encounter_post > 0 ? $encounter_post : $encounter_get;
$encounter_session = (isset($_SESSION['sess_en']) && is_numeric($_SESSION['sess_en']))
	? (int)$_SESSION['sess_en'] : 0;

$is_mutation = ($task === 'save' || $model === 'update' || $model === 'delete');
$encounter_nr = $is_mutation
	? $encounter_post
	: ($encounter_explicit > 0 ? $encounter_explicit : $encounter_session);

# Stage 5 POST-gate: saves/updates/deletes are POST-only (CSRF token is
# enforced centrally in inc_environment_global.php for every POST).
care2x_require_post_for_modes($task, array('save'));
care2x_require_post_for_modes($model, array('update', 'delete'));

$debug=FALSE;
if (isset($db)) $db->debug = $debug;

# PatientPrescriptionWebERP is the class this page has always used (the old
# $is_weberp_enabled flag was inverted and both branches were equivalent).
$patient_prescription_obj = new PatientPrescriptionWebERP($encounter_nr > 0 ? $encounter_nr : NULL);
$patient_prescription_obj->root_path=$root_path;
$patient_prescription_obj->top_dir=$top_dir;

$append = '?sid='.rawurlencode((string)($sid ?? ''))
	.'&lang='.rawurlencode((string)($lang ?? 'en'))
	.($encounter_nr > 0 ? '&encounter_nr='.$encounter_nr : '');

switch ($model) {
	case 'show':
					$patient_prescription_obj->ShowPrescriptions();
					break;
	case 'create':
					if ($encounter_nr <= 0) {
						# Refuse create with no encounter: never guess a patient.
						echo '<div class="modul"><h3>No encounter given</h3>'
							.'<p>No encounter number was passed to the prescription module, '
							.'so no prescription can be created. Open this page from a '
							.'patient encounter (encounter_nr) and try again.</p></div>';
						break;
					}
					// The creation of one or more prescriptions will be done in two steps:
					// Step 1: Make a collection of items what will be prescribed
					// Step 2: Add attributes (amount etc.) to each prescribed item
					if ($task=='save') {
						// Save the parameterised items as pending prescriptions.
						// $encounter_nr here is the POST hidden field only (see above).
						$result = $patient_prescription_obj->SavePrescription($_POST['prescription'] ?? array());
						$patient_prescription_obj->ShowSaveConfirmation($result);
					} elseif ($task=='parameterisation') {
						$patient_prescription_obj->tpd=10;
						$patient_prescription_obj->d=160;
						$patient_prescription_obj->CreatePrescription('parameterisation',$_POST['ListBoxPrescriptionArrangements'] ?? array());
					} else {
						// preselection (also the no-task entry view)
						$patient_prescription_obj->CreatePrescription('preselection');
					}
					break;
	case 'update':
					// POST + CSRF (gated above); pending prescriptions only.
					$result = $patient_prescription_obj->UpdatePrescription(
						$_POST['prescription_nr'] ?? 0, $_POST['notes'] ?? '');
					$patient_prescription_obj->ShowPrescriptions($result);
					break;
	case 'delete':
					// POST + CSRF (gated above); pending prescriptions only.
					$result = $patient_prescription_obj->DeletePrescription(
						$_POST['prescription_nr'] ?? 0);
					$patient_prescription_obj->ShowPrescriptions($result);
					break;
	default:
					# Default route is create (show was a blank stub), preserving
					# sid/lang/encounter_nr explicitly.
					header('Location: prescription.php'.$append.'&model=create');
					exit;
}
?>
