<?php
//error_reporting($ErrorLevel),

### The following arrays are the "role" levels each containing an access point or groups of access points

$all='_a_0_all';
$sysadmin='System_Admin';

$allow_area=array(

'admit'=>array('_a_1_admissionwrite','_a_1_medocswrite', $sysadmin),

'cafe'=>array('_a_1_newsallwrite', '_a_1_newscafewrite', $sysadmin),

'medocs'=>array('_a_1_medocswrite', $sysadmin),

'phonedir'=>array($all, $sysadmin),

'doctors'=>array('_a_1_opdoctorallwrite', '_a_1_doctorsdutyplanwrite', $sysadmin),

'wards'=>array('_a_1_doctorsdutyplanwrite', '_a_1_opdoctorallwrite', '_a_1_nursingstationallwrite',  $all, $sysadmin),

'op_room'=>array('_a_1_opdoctorallwrite', '_a_1_opnursedutyplanwrite', '_a_2_opnurseallwrite', $sysadmin),

'tech'=>array('_a_1_techreception', $sysadmin),

'lab_r'=>array('_a_1_laball', '_a_1_labresultswrite', '_a_2_labresultsread', $sysadmin),

'lab_w'=>array('_a_1_laball', '_a_1_labresultswrite', $sysadmin),

'lab_all'=>array('_a_1_laball', $sysadmin),

'radio'=>array('_a_1_radiowrite', '_a_1_opdoctorallwrite', '_a_2_opnurseallwrite', $sysadmin),

'pharma_db'=>array('_a_1_pharmadbadmin', $sysadmin),

'pharma_receive'=>array('_a_1_pharmadbadmin', '_a_2_pharmareception', $sysadmin),

'pharma'=>array('_a_1_pharmadbadmin', '_a_2_pharmareception',  '_a_3_pharmaorder', $sysadmin),

'depot_db'=>array('_a_1_meddepotdbadmin', $sysadmin),

'depot_receive'=>array('_a_1_meddepotdbadmin', '_a_2_meddepotreception', $sysadmin),

'depot'=>array('_a_1_meddepotdbadmin', '_a_2_meddepotreception', '_a_3_meddepotorder', $sysadmin),

'edp'=>array('no_allow_type_all',),

'news'=>array('_a_1_newsallwrite', $sysadmin),

'cafenews'=>array('_a_1_newsallwrite', '_a_2_newscafewrite', $sysadmin),

'op_docs'=>array('_a_1_opdoctorallwrite', $sysadmin),

'duty_op'=>array('_a_1_opnursedutyplanwrite', $sysadmin),

'fotolab'=>array('_a_1_photowrite', $sysadmin),

'test_diagnose'=>array('_a_1_diagnosticsresultwrite', '_a_1_labresultswrite', $sysadmin),

'test_receive'=>array('_a_1_diagnosticsresultwrite', '_a_1_labresultswrite', '_a_2_diagnosticsreceptionwrite', $sysadmin),

'test_order'=>array('_a_1_diagnosticsresultwrite', '_a_1_labresultswrite', '_a_2_diagnosticsreceptionwrite',   '_a_3_diagnosticsrequest', $sysadmin)
)

?>
