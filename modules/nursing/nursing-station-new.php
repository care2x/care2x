<?php
require('../../roots.php');
$root_path='../../';
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2002,2003,2004,2005 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/

if (true) {
	$mode = ($_REQUEST['mode'] ?? '') ?? '';
	$pday='';
	$pmonth='';
	$pyear='';
	$rows='';
	$ward_id='';
	$description='';
	$room_nr_start='';
	$room_nr_end='';
	$roomprefix='';
	$dept_nr='';
	$edit='';
	$name='';
}

$lang_tables[]='departments.php';
define('LANG_FILE','nursing.php');
$local_user='nursing_user';
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');
# Stage 5 nursing: state-changing mode(s) are POST-only
# (legitimate forms are method="post" + Stage 4 CSRF token).
care2x_require_post_for_modes($mode ?? '',array('create'));
/* Load the ward object */
require_once($root_path.'include/care_api_classes/class_ward.php');
$ward = new Ward();
/* Load the dept object */
require_once($root_path.'include/care_api_classes/class_department.php');
$dept = new Department();

$breakfile='nursing-station-manage.php'.URL_APPEND;

if($pday=='') $pday=date('d');
if($pmonth=='') $pmonth=date('m');
if($pyear=='') $pyear=date('Y');
$t_date=$pday.'.'.$pmonth.'.'.$pyear;

if($mode){
	$dbtable='care_ward';

	if(!isset($db)||!$db) {
        include($root_path.'include/core/inc_db_makelink.php');
    }
    if(!isset($dbtype)) { $dbtype = 'mysqli'; }
	if($dblink_ok){
		switch($mode){
			case 'create':
			//$db->debug=1;
				/* check if ward already exists */
                if(!$ward->IDExists($ward_id)){
                    if($ergebnis=$ward->saveWard($_POST)){
                        if($dbtype=='mysqli'){
                            // $ward_nr=$db->Insert_ID();
                            $ward_nr=$ward->getWardNrFromID($ward_id);
                            echo care2x_h($ward_nr);
                        }else{
                            $ward_nr=$ward->postgre_Insert_ID($dbtable,'nr',$db->Insert_ID());
                        }
                        header("location:nursing-station-new-createbeds.php?sid=$sid&lang=$lang&ward_nr=$ward_nr");
                        exit;
                    }else{echo $LDDbNoSave;}
                }else{ $ward_exists=true;}
                break;
		}// end of switch
	}else{echo "$LDDbNoLink<br>";}
}
$depts=$dept->getAllMedical();

# Start the smarty templating
 /**
 * LOAD Smarty
 */
 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('nursing');
 require_once($root_path.'include/core/inc_default_smarty_values.php');
# Added for the common header top block

 $smarty->assign('sToolbarTitle',"$LDCreate::$LDNewStation");

 $smarty->assign('pbHelp',"javascript:gethelp('nursing_ward_mng.php','new')");

 # href for close button
 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('sWindowTitle',"$LDCreate::$LDNewStation");
 $smarty->assign('sTitleImage','<img '.createComIcon($root_path,'patdata.gif','0').'>');

# Buffer page output

ob_start();

?>
<style type="text/css" name="formstyle">

td.pblock{ font-family: verdana,arial; font-size: 12}

div.box { border: solid; border-width: thin; width: 100% }

div.pcont{ margin-left: 3; }

</style>

<script language="javascript">
<!--

function check(d)
{
	if((d.description.value=="")||(d.dept_nr.value=="")||(d.ward_id.value=="")||(d.roomprefix.value=="")){
		alert("<?php echo $LDAlertIncomplete ?>");
		return false;
	}
	if(parseInt(d.room_nr_start.value)>=parseInt(d.room_nr_end.value)){
		alert("<?php echo $LDAlertRoomNr ?>");
		return false;
	}
}

// -->
</script>

<?php

$sTemp = ob_get_contents();
ob_end_clean();

$smarty->append('JavaScript',$sTemp);

# Assign prompt elements
if($rows){
	$smarty->assign('sMascotImg','<img '.createMascot($root_path,'mascot1_r.gif','0','bottom').' align="absmiddle">');
	$smarty->assign('sStationExists',str_replace("~station~",care2x_h(strtoupper($station)),$LDStationExists));
} else {
	$smarty->assign('sMascotImg','');
	$smarty->assign('sStationExists','');
}

$smarty->assign('LDEnterAllFields',$LDEnterAllFields);

# Assign form items
$smarty->assign('LDStation',$LDStation);
$smarty->assign('LDWard_ID',$LDWard_ID);
$smarty->assign('LDDept',$LDDept);
$smarty->assign('LDPlsSelect',$LDPlsSelect);
$smarty->assign('LDNoSpecChars',$LDNoSpecChars);
$smarty->assign('LDDescription',$LDDescription);
$smarty->assign('LDRoom1Nr',$LDRoom1Nr);
$smarty->assign('LDRoom2Nr',$LDRoom2Nr);
$smarty->assign('LDRoomPrefix',$LDRoomPrefix);
$smarty->assign('sSelectIcon','<img '.createComIcon($root_path,'l_arrowgrnsm.gif','0').'>');

# Assign input values
$smarty->assign('name',$name);
$smarty->assign('ward_id',$ward_id);
$smarty->assign('description',$description);
$smarty->assign('room_nr_start',$room_nr_start);
$smarty->assign('room_nr_end',$room_nr_end);
$smarty->assign('roomprefix',$roomprefix);

# Create department select box
$sTemp = '<select name="dept_nr">
			<option value=""> </option>';

if($depts&&is_array($depts)){
	foreach($depts as $i=>$v){
		$sTemp = $sTemp.'
		<option value="'.care2x_h($v['nr']).'"';
		if($v['nr']==$dept_nr) $sTemp = $sTemp.' selected';
		$sTemp = $sTemp.'>';
		if(isset(${$v['LD_var']}) && ${$v['LD_var']}) $sTemp = $sTemp.${$v['LD_var']};
			else $sTemp = $sTemp.$v['name_formal'];
		$sTemp = $sTemp.'</option>';
	}
}
$sTemp = $sTemp.'
	</select>';

$smarty->assign('sDeptSelectBox',$sTemp);

$smarty->assign('sCancel','<a href="'.($breakfile ?? 'nursing-station-manage.php'.URL_APPEND).'">'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel'),'').'</a>');
$smarty->assign('sSaveButton','<input type="hidden" name="sid" value="'.care2x_h($sid).'">
<input type="hidden" name="mode" value="create">
<input type="hidden" name="edit" value="'.care2x_h($edit).'">
<input type="hidden" name="lang" value="'.care2x_h($lang).'">
'.createCssSubmitButton($LDCreateStation));

$smarty->assign('sMainBlockIncludeFile','nursing/ward_create_form.tpl');

 /**
 * show Template
 */
 $smarty->display('common/mainframe.tpl');

?>
