<?php
require ('./roots.php') ;
require ($root_path . 'include/core/inc_environment_global.php') ;
error_reporting($ErrorLevel);
/**
 * CARE2X Integrated Hospital Information System Deployment 2.2 - 2006-07-10
 * GNU General Public License
 * Copyright 2002,2003,2004,2005,2006 Elpidio Latorilla
 * elpidio@care2x.org,
 *
 * See the file "copy_notice.txt" for the licence notice
 */
$lang_tables = array ( 'departments.php' ) ;
define ( 'LANG_FILE', 'konsil.php' ) ;

$local_user = 'ck_lab_user' ;

require_once ($root_path . 'include/core/inc_front_chain_lang.php') ;
require_once ($root_path . 'global_conf/inc_global_address.php') ;
require_once ('includes/inc_diagnostics_report_fx.php');

$breakfile = 'labor.php' . URL_APPEND ;
$returnfile = 'labor_test_request_admin_' . $subtarget . '.php' . URL_APPEND . '&target=' . $target . '&subtarget=' . $subtarget . '&user_origin=' . $user_origin ;

$thisfile = basename ( __FILE__ ) ;

$bgc1 = '#cde1ec' ;
$edit = 1 ; /* Assume to edit first */

$formtitle = $LDPathology ;
$dept_nr = 8 ; // 8 = department nr. of pathology


//$db_request_table=$subtarget;
$db_request_table = 'patho' ;
# Table-suffix identifier allowlist (Stage 5 laboratory): $subtarget
# arrives from the request and is used in a table name below.
if(!in_array(($subtarget ?? ''),array('chemlabor','baclabor','blood','generic','patho','radio'),true)) $subtarget='patho';
care2x_require_post_for_modes(($mode ?? ''),array('save','update'));
if(($mode ?? '')==='done') care2x_require_csrf_token();

//$db->debug=1;


require_once ($root_path . 'include/care_api_classes/class_encounter.php') ;
$enc_obj = new Encounter ( ) ;

/* Here begins the real work */

require_once ($root_path . 'include/core/inc_date_format_functions.php') ;

/* Check for the patient number = $pn. If available get the patients data, otherwise set edit to 0 */
if (isset ( $pn ) && $pn) {

	if ($enc_obj->loadEncounterData ( $pn )) {

		include_once ($root_path . 'include/care_api_classes/class_globalconfig.php') ;
		$GLOBAL_CONFIG = array ( ) ;
		$glob_obj = new GlobalConfig ( $GLOBAL_CONFIG ) ;
		$glob_obj->getConfig ( 'patient_%' ) ;
		switch ( $enc_obj->EncounterClass ()) {
			case '1' :
				$full_en = ($pn + $GLOBAL_CONFIG [ 'patient_inpatient_nr_adder' ]) ;
			break ;
			case '2' :
				$full_en = ($pn + $GLOBAL_CONFIG [ 'patient_outpatient_nr_adder' ]) ;
			break ;
			default :
				$full_en = ($pn + $GLOBAL_CONFIG [ 'patient_inpatient_nr_adder' ]) ;
		}

		$result = &$enc_obj->encounter ;

		$sql = "SELECT * FROM care_test_request_" . $subtarget . " WHERE batch_nr=?" ;
		if ($ergebnis = $db->Execute ( $sql, array($batch_nr) )) {
			if ($editable_rows = $ergebnis->RecordCount ()) {
				$stored_request = $ergebnis->FetchRow () ;
				$edit_form = 1 ;
			}
		} else {
			echo "<p>$LDDbNoRead" ;
		}
	}
}

if (! isset ( $mode ) && $batch_nr && $pn)
	$mode = "edit" ;

switch ( $mode) {
	case 'save' :
		{
			# Values bound raw (no encode-on-save); output escaping at display.
			$sql = "INSERT INTO care_test_findings_" . $db_request_table . "
			          (batch_nr, encounter_nr, dept_nr, material, macro,
				   micro, findings, diagnosis, doctor_id, findings_date, findings_time,
				   status, history, create_id, create_time)
				   VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
			$sql_params = array($batch_nr,$pn,$dept_nr,$material,$macro,$micro,$findings,$diagnosis,
				$doctor_id,formatDate2STD($findings_date,$date_format),date('H:i:s'),'initial',
				"Create: ".date('Y-m-d H:i:s')." = ".($_SESSION['sess_user_name'] ?? '')."\n",
				($_SESSION['sess_user_name'] ?? ''),date('YmdHis'));

			if ($ergebnis = $enc_obj->Transact ( $sql, $sql_params )) {

				signalNewDiagnosticsReportEvent ( $findings_date ) ;
				header ( "location:$thisfile" . URL_REDIRECT_APPEND . "&edit=$edit&saved=insert&mode=edit&pn=$pn&station=$station&user_origin=$user_origin&status=$status&target=$target&subtarget=$subtarget&noresize=$noresize&batch_nr=$batch_nr&entry_date=$entry_date" ) ;
				exit () ;
			} else {
				echo "<p>$LDDbNoSave" ;
				$mode = "" ;
			}
			break ; // end of case 'save'
		}

	case 'update' :
		{
			$sql = "UPDATE care_test_findings_" . $db_request_table . " SET
					   material=?, macro=?, micro=?, findings=?, diagnosis=?,
					   doctor_id=?, findings_date=?, findings_time=?,
					   history=CONCAT(history,?), modify_id=?, modify_time=?
					   WHERE batch_nr=?";
			$sql_params = array($material,$macro,$micro,$findings,$diagnosis,$doctor_id,
				formatDate2STD($findings_date,$date_format),date('H:i:s'),
				"Update: ".date('Y-m-d H:i:s')." = ".($_SESSION['sess_user_name'] ?? '')."\n",
				($_SESSION['sess_user_name'] ?? ''),date('YmdHis'),$batch_nr);

			if ($ergebnis = $enc_obj->Transact ( $sql, $sql_params )) {
				signalNewDiagnosticsReportEvent ( $findings_date ) ;
				

				header ( "location:$thisfile?sid=$sid&lang=$lang&edit=$edit&saved=insert&mode=edit&pn=$pn&station=$station&user_origin=$user_origin&status=$status&target=$target&subtarget=$subtarget&noresize=$noresize&batch_nr=$batch_nr&entry_date=$entry_date" ) ;
				exit () ;
			} else {
				echo "<p>$LDDbNoSave" ;
				$mode = "" ;
			}
			break ; // end of case 'save'
		}

	case 'done' :
		{
			$sqlbuffer = " SET status='done', history=CONCAT(history,?), modify_id=?, modify_time=? WHERE batch_nr=?";
			$sql_params = array("Done: ".date('Y-m-d H:i:s')." = ".($_SESSION['sess_user_name'] ?? '')."\n",
				($_SESSION['sess_user_name'] ?? ''),date('YmdHis'),$batch_nr);

			# Update the findings record first


			if ($ergebnis = $enc_obj->Transact ( "UPDATE care_test_findings_" . $db_request_table . $sqlbuffer, $sql_params )) {
				
				# Then update the request record

				if ($ergebnis = $enc_obj->Transact ( "UPDATE care_test_request_" . $db_request_table . $sqlbuffer, $sql_params )) {
					// Load the visual signalling functions
					include_once ($root_path . 'include/core/inc_visual_signalling_fx.php') ;
					// Set the visual signal
					setEventSignalColor ( $pn, SIGNAL_COLOR_DIAGNOSTICS_REPORT ) ;

					header ( "location:$thisfile?sid=$sid&lang=$lang&edit=$edit&saved=insert&mode=edit&pn=$pn&station=$station&user_origin=$user_origin&status=$status&target=$target&subtarget=$subtarget&noresize=$noresize&batch_nr=$batch_nr&entry_date=$entry_date" ) ;
					exit () ;
				} else {
					echo "<p>$LDDbNoSave" ;
					$mode = "save" ;
				}
			} else {
				echo "<p>$LDDbNoSave" ;
				$mode = "save" ;
			}
			break ; // end of case 'save'
		}
	/* If mode is edit, get the stored test findings
		*/
	case 'edit' :
		{
			$sql = "SELECT * FROM care_test_findings_" . $db_request_table . " WHERE batch_nr=?" ;

			if ($ergebnis = $db->Execute ( $sql, array($batch_nr) )) {
				if ($editable_rows = $ergebnis->RecordCount ()) {

					$stored_findings = $ergebnis->FetchRow () ;
					# Legacy rows were htmlspecialchars-encoded on save; decode
					# once so display escaping shows them correctly.
					foreach(array('material','macro','micro','findings','diagnosis') as $fld)
						if(isset($stored_findings[$fld])) $stored_findings[$fld]=htmlspecialchars_decode((string)$stored_findings[$fld],ENT_QUOTES);

					if ($stored_findings [ 'status' ] == "done")
						$edit = 0 ; /* Inhibit editing of the findings */

					$edit_form = 1 ;

				} else {
					$mode = "save" ;
				}
			} else {
				$mode = "save" ;
			}
			break ; ///* End of case 'edit': */
		}

	default :
		$mode = "" ;

} // end of switch($mode)


if ($edit)
	$returnfile .= '&batch_nr=' . $batch_nr . '&pn=' . $pn . '&tracker=' . $tracker ;

# Prepare title
$sTitle = $LDDiagnosticTest . " (" . care2x_h($batch_nr) . ")" ;

# Start Smarty templating here
/**
 * LOAD Smarty
 */
# Note: it is advisable to load this after the inc_front_chain_lang.php so
# that the smarty script can use the user configured template theme


require_once ($root_path . 'gui/smarty_template/smarty_care.class.php') ;
$smarty = new smarty_care ( 'common' ) ;

# Title in toolbar
$smarty->assign ( 'sToolbarTitle', $sTitle ) ;

# href for help button
$smarty->assign ( 'pbHelp', "javascript:gethelp('pending_patho_findings.php')" ) ;

# href for return  button
$smarty->assign ( 'pbBack', $returnfile ) ;

# href for close button
$smarty->assign ( 'breakfile', $breakfile ) ;

# Window bar title
$smarty->assign ( 'sWindowTitle', $sTitle ) ;

# collect extra javascript code
ob_start () ;
?>

<style type="text/css">
div.fva2_ml10 {
	font-family: verdana, arial;
	font-size: 12;
	margin-left: 10;
}

div.fa2_ml10 {
	font-family: arial;
	font-size: 12;
	margin-left: 10;
}

div.fva2_ml3 {
	font-family: verdana;
	font-size: 12;
	margin-left: 3;
}

div.fa2_ml3 {
	font-family: arial;
	font-size: 12;
	margin-left: 3;
}

.fva2_ml10 {
	font-family: verdana, arial;
	font-size: 12;
	margin-left: 10;
	color: #000099;
}

.fva2b_ml10 {
	font-family: verdana, arial;
	font-size: 12;
	margin-left: 10;
	color: #000000;
}

.fva0_ml10 {
	font-family: verdana, arial;
	font-size: 10;
	margin-left: 10;
	color: #000099;
}

.fvag_ml10 {
	font-family: verdana, arial;
	font-size: 10;
	margin-left: 10;
	color: #969696;
}
</style>

<script language="javascript">
<!--

<?php
/**
 *  Output the following function only when in edit mode
 */
if ($edit) {
	?>

function chkForm(d){

  if(d.material.value=="" && d.macro.value=="" && d.micro.value=="" && d.findings.value=="" && d.diagnosis.value=="") return false;
   else if(d.findings_date.value=="" || d.findings_date.value==" ")
	{
		alert("<?php
	echo $LDPlsEnterDate ?>");
		d.findings_date.focus();
		return false;
	}
	else if(d.doctor_id.value=="" || d.doctor_id.value==" ")
	{
		alert("<?php
	echo $LDPlsEnterDoctorName ?>");
		d.doctor_id.focus();
		return false;
	}
	else
	{
	   return true;
	}
}

<?php
}
?>

function printOut()
{
	urlholder="labor_test_findings_printpop.php?sid=<?php
	echo rawurlencode((string)($sid)) ?>&lang=<?php
	echo rawurlencode((string)($lang)) ?>&user_origin=<?php
	echo rawurlencode((string)($user_origin)) ?>&subtarget=<?php
	echo rawurlencode((string)($subtarget)) ?>&batch_nr=<?php
	echo rawurlencode((string)($batch_nr)) ?>&pn=<?php
	echo rawurlencode((string)($pn)) ?>&entry_date=<?php
	$entry_date = $entry_date ?? '';
	echo rawurlencode((string)($entry_date)) ?>";
	findings_printout<?php
	echo care2x_h($sid) ?>=window.open(urlholder,"findings_printout<?php
	echo care2x_h($sid) ?>","width=800,height=600,menubar=no,resizable=yes,scrollbars=yes");
    findings_printout<?php
				echo care2x_h($sid) ?>.print();
}

<?php
require ($root_path . 'include/core/inc_checkdate_lang.php') ;
?>
//-->
</script>
<?php

$sTemp = ob_get_contents () ;
ob_end_clean () ;

$smarty->append ( 'JavaScript', $sTemp ) ;

# Buffer page output


ob_start () ;

echo '<ul>' ;

if ($edit) {
	echo '<form name="form_test_request" method="post" action="' . $thisfile . '" onSubmit="return chkForm(this)">' ;
}

require_once ('includes/inc_test_findings_form_patho.php') ;

echo '&nbsp;<br>' ;
if ($edit) {
	echo '
         '.createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save')).'' ;
}

echo '<a href="javascript:printOut()">'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDPrint','Print'),'').'</a>' ;

if (isset ( $stored_findings [ 'status' ] ) && $stored_findings [ 'status' ] != 'done') {

	echo '
         <a href="' . $thisfile . '?sid=' . care2x_h(rawurlencode((string)($sid))) . '&lang=' . care2x_h(rawurlencode((string)($lang))) . '&edit=' . care2x_h(rawurlencode((string)($edit))) . '&mode=done&care2x_csrf_token='.care2x_csrf_token().'&target=' . care2x_h(rawurlencode((string)($target))) . '&subtarget=' . care2x_h(rawurlencode((string)($subtarget))) . '&batch_nr=' . care2x_h(rawurlencode((string)($batch_nr))) . '&pn=' . care2x_h(rawurlencode((string)($pn))) . '&user_origin=' . care2x_h(rawurlencode((string)($user_origin))) . '&entry_date=' . care2x_h(rawurlencode((string)($entry_date))) . '">'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDdone','Done'),'',array('title'=>($LDDone ?? ''))).'</a>' ;
}

if ($edit) {

	include ($root_path . 'modules/laboratory/includes/inc_test_request_hiddenvars.php') ;

	echo '<input type="hidden" name="entry_date" value="' . care2x_h($entry_date) . '">
	</form>' ;
}

echo '</ul>' ;

$sTemp = ob_get_contents () ;
ob_end_clean () ;

# Assign the page output to main frame template


$smarty->assign ( 'sMainFrameBlockData', $sTemp ) ;

/**
 * show Template
 */
$smarty->display ( 'common/mainframe.tpl' ) ;

?>
