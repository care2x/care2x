<?php
require('./roots.php');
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
define('LANG_FILE','drg.php');

require_once('drg_inc_local_user.php');

if (!$pn) {header("Location:".$root_path."language/".$lang."/lang_".$lang."_invalid-access-warning.php?mode=close"); exit;};

require_once($root_path.'include/core/inc_front_chain_lang.php');

//$db->debug=true;

if(!isset($saveok)) $saveok=false;
if(!isset($mode)) $mode='';
if(!isset($non_grouped)) $non_grouped=false;
foreach(array('code','description','synonyms','parent_code','std_code','notes','target','display','ln','fn','bd','oprm') as $_v){ if(!isset($$_v)) $$_v=''; }
foreach(array('group_nr','edit','opnr','dept_nr','y','m','d','sub_level') as $_v){ if(!isset($$_v)) $$_v=0; }


require_once($root_path.'include/care_api_classes/class_template.php');
$tp_obj = new Template($root_path,$template_path,$template_theme);

require_once($root_path.'include/care_api_classes/class_drg.php');
$DRG_obj = new DRG($pn);

$toggle=0;

$thisfile=basename(__FILE__);

if(isset($mode)){
	/* Prepare the common data */
	$_POST['history']="Create ".date('Y-m-d H:i:s')." ".($_SESSION['sess_user_name'] ?? '')."\n";
	//$_POST['modify_id']=$_SESSION['sess_user_name'];
	$_POST['create_id']=($_SESSION['sess_user_name'] ?? '');
	$_POST['create_time']=date('YmdHis');

	switch($mode){

		case 'save':
		{
			$DRG_obj->useInternalDRGCodes(); // Set the core variables
			$DRG_obj->setDataArray($_POST); // transfer the data
			if($DRG_obj->insertDataFromInternalArray()){
				$oid=$db->Insert_ID(); // Get the insert ID
				$group_nr=$DRG_obj->LastInsertPK('nr',$oid);
				# Quicklist: newly created internal group belongs there
				# immediately (code = group nr, DeptQuicklist joins
				# q.code=d.nr; dept 1 hardcoded in addQuickCode).
				if($group_nr){
					$qdata=array('code'=>$group_nr,'code_parent'=>'','qlist_type'=>'drg_intern','dept_nr'=>$dept_nr);
					$DRG_obj->addQuickCode($qdata);
				}
				$saveok=true;
				//header("location:$thisfile?sid=$sid&lang=$lang&saveok=1&pn=$pn&opnr=$opnr&group_nr=$group_nr&ln=$ln&fn=$fn&bd=$bd&dept_nr=$dept_nr&oprm=$oprm&y=$y&m=$m&d=$d&display=$display&target=$target");
				//exit;
			}else{
				$saveok=false;
			}
			break;
		}
		case 'linkgroup':
		{
			if($DRG_obj->EncounterDRGGroupExists($group_nr)){
				$saveok=true;
			}else{
				$DRG_obj->useInternalDRG(); // Set the core variables to encounter DRG table
				$_POST['clinician']=($_SESSION['sess_user_name'] ?? '');
				$_POST['encounter_nr']=$pn;
				$_POST['date']=date('Y-m-d H:i:s');
				$DRG_obj->setDataArray($_POST); // transfer the data
				if($DRG_obj->insertDataFromInternalArray()){
					$DRG_obj->groupNonGroupedItems($group_nr);
					$saveok=true;
				}
			}
			# Quicklist safety net: add if missing (e.g. group created
			# before this fix). Exists-check avoids double-ranking the
			# row the save step just added.
			if($saveok&&$group_nr&&!$DRG_obj->QuickCodeExists($group_nr,'drg_intern')){
				$qdata=array('code'=>$group_nr,'code_parent'=>'','qlist_type'=>'drg_intern','dept_nr'=>$dept_nr);
				$DRG_obj->addQuickCode($qdata);
			}
			/* No exit here: the save-ok script below refreshes the
			   composite and closes the modal. The old unconditional
			   exit killed it, leaving a blank modal. */
			break;
		}
	}
}

if($saveok&&$mode=='linkgroup'){
?>

    <script language="javascript" >
    var _op=window.opener;try{if(!_op&&window.top&&window.top.__care2xDrgReturn)_op=window.top.__care2xDrgReturn;}catch(e){}
if(_op)_op.parent.location.replace('drg-composite-start.php?sid=<?php echo "$sid&lang=$lang&pn=$pn&opnr=$opnr&group_nr=$group_nr&edit=$edit&ln=$ln&fn=$fn&bd=$bd&dept_nr=$dept_nr&oprm=$oprm&y=$y&m=$m&d=$d&display=composite&newsave=1"; ?>');
    //window.opener.parent.INTERN.location.reload();
    try{if(window.top&&window.top.__care2xDrgClose)window.top.__care2xDrgClose();else window.close();}catch(e){window.close();}
   </script>
 <?php
	exit;
}
?>
<!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 3.0//EN" "html.dtd">
<?php html_rtl($lang); ?>
<HEAD>
<?php echo setCharSet(); ?>
 <TITLE><?php echo $LDCreateInternDRGGroup ?></TITLE>
  <script language="javascript" src="<?php echo $root_path; ?>js/showhide-div.js?v=<?php echo @filemtime($root_path.'js/showhide-div.js'); ?>">
</script>
  <script language="javascript">
<!--
function checkform(d)
{
	if(d.code.value==""){
		alert("<?php echo $LDAlertNoCode ?>");
		d.code.focus();
		return false;
	}else if(d.description.value==""){
		alert("<?php echo $LDAlertNoDescription ?>");
		d.description.focus();
		return false;
	}else{
		return true;
	}
}
// -->
</script>

  <?php
require($root_path.'include/core/inc_css_a_hilitebu.php');
?>

</HEAD>

<BODY class="care2x-drg-page"   onLoad="if(window.focus) window.focus();" bgcolor="<?php echo $cfg['body_bgcolor']; ?>"
<?php if (!$cfg['dhtml']){ echo ' link='.$cfg['idx_txtcolor'].' alink='.$cfg['body_alink'].' vlink='.$cfg['idx_txtcolor']; } ?>>


<a class="care2x-modal-hide" href="javascript:window.close()"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>

<FONT    SIZE=3  FACE="Arial" color="#0d5c63">
<b><?php echo $LDCreateInternDRGGroup ?></b>
</FONT>

<ul>

<p>

<form name="new_intern_drg" <?php if(!$saveok) echo 'onSubmit="return checkform(this)"'; ?> method="post">
<?php
if($saveok){
	# Convert new lines to <br>
	$description=nl2br($description);
	$synonyms=nl2br($synonyms);
	$notes=nl2br($notes);
	# Resolve sub-group radio button value to text
	if($sub_level) $TP_radio_value=$LDYes;
		else $TP_radio_value=$LDNo;

	if($non_grouped){
		# Create the submit button
		$TP_submit_src=$LDUseToGroupItems;
	}else{
		$TP_submit_src=$LDAddGroupEncounter;
	}

	# Load the template
	$tp=$tp_obj->load('drg/tp_drg_group_create_show.htm');
}else{
	// Create the submit button
	$TP_submit_src=createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save'));
	# Load the template
	$tp=$tp_obj->load('drg/tp_drg_group_create.htm');
}
care2x_echo_template($tp,get_defined_vars());
?>

<input type="hidden" name="sid" value="<?php echo $sid; ?>">
<input type="hidden" name="lang" value="<?php echo $lang; ?>">
<input type="hidden" name="pn" value="<?php echo $pn; ?>">
<input type="hidden" name="opnr" value="<?php echo $opnr; ?>">
<input type="hidden" name="ln" value="<?php echo $ln; ?>">
<input type="hidden" name="fn" value="<?php echo $fn; ?>">
<input type="hidden" name="bd" value="<?php echo $bd; ?>">
<input type="hidden" name="dept_nr" value="<?php echo $dept_nr; ?>">
<input type="hidden" name="group_nr" value="<?php echo $group_nr; ?>">
<input type="hidden" name="edit" value="<?php echo $edit; ?>">
<input type="hidden" name="oprm" value="<?php echo $oprm; ?>">
<input type="hidden" name="display" value="<?php echo $display; ?>">
<input type="hidden" name="target" value="<?php echo $target; ?>">
<input type="hidden" name="non_grouped" value="<?php echo $non_grouped?1:0; ?>">

</form>

</ul>

</BODY>
</HTML>
