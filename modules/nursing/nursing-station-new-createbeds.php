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

define('DEFAULT_NR_OF_BEDS',2); // Define here the default number of beds if the bed value is empty or 0

define('LANG_FILE','nursing.php');
$local_user='ck_pflege_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');
# Stage 5 nursing: state-changing mode(s) are POST-only
# (legitimate forms are method="post" + Stage 4 CSRF token).
care2x_require_post_for_modes($mode ?? '',array('save_beds'));

$thisfile=basename(__FILE__);
$breakfile='nursing-station-info.php?sid='.$sid.'&lang='.$lang;
/* Load the ward object */
require_once($root_path.'include/care_api_classes/class_ward.php');
if(empty($ward_nr)){
	# Fall back to the most recently created ward
	$ward_nr = 0;
	if($res=$db->Execute("SELECT MAX(nr) AS max_nr FROM care_ward")){
		$row=$res->FetchRow();
		if($row) $ward_nr=(int)$row['max_nr'];
	}
}
$ward_obj = new Ward($ward_nr);

//$db->debug=1;

if(isset($mode) && $mode=='save_beds'){
	$saved_ok=false;

	// Set the values common to all rooms
	$_POST['date_create']=date('Y-m-d');
	$_POST['history']="Created: ".date('Y-m-d H:i:s')." ".($_SESSION['sess_user_name'] ?? '')."\n";
	//$_POST['modify_id']=$_SESSION['sess_user_name'];
	$_POST['create_id']=($_SESSION['sess_user_name'] ?? '');
	$_POST['create_time']=date('YmdHis');
	//$db->debug=1;
	for($i=$room_nr_start;$i<=$room_nr_end;$i++){

		if(!$ward_obj->RoomExists($i)){
			$beds='beds'.$i;
			$info='info'.$i;
			$_POST['room_nr']=$i;
			if(empty(${$beds})) ${$beds}=DEFAULT_NR_OF_BEDS;
			$_POST['nr_of_beds']=${$beds};
			if(empty(${$info})) $_POST['info'] = ' ';
				else $_POST['info']=${$info};
			if($ward_obj->saveWardRoomInfoFromArray($_POST)) $saved_ok=true;
			//echo $ward_obj->getLastQuery().'<p>';
		}
	}

	if($saved_ok){
		//gjergji : commented it out for the changing of the magament
		//header("location:nursing-station.php".URL_REDIRECT_APPEND."&edit=1&ward_nr=$ward_nr&retpath=ward_mng");
		header("location:nursing-station-info.php".URL_REDIRECT_APPEND."&edit=0&mode=show&ward_id=$station&ward_nr=$ward_nr");
        //end : gjergji
		exit;
	}else{
		echo $LDDbNoSave;
	}
}else{
	/* Get the ward's data */
	$ward=$ward_obj->getWardInfo($ward_nr);
	$mode='';
	$edit='';
}
?>
<!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 3.0//EN" "html.dtd">
<?php html_rtl($lang); ?>
<HEAD>

<script language="javascript">
<!--
function checkForm(f){
	var i;
	var v;
	var ret=true;
	for(i=<?php echo (care2x_h($ward['room_nr_start'] ?? '')); ?>;i<=<?php echo (care2x_h($ward['room_nr_end'] ?? '')); ?>;i++){
		eval("v=f.beds"+i+".value;");
		if(isNaN(v)||v==""||v==" "||v=="  "||v<1||!v){
			ret=false;
			break;
		}
	}
	if(ret){
		return true;
	}else{
		alert("<?php echo $LDNrOfBedsRoom.' '.(care2x_h($ward['roomprefix'] ?? '')); ?> "+i+" <?php echo $LDIsNotANumber; ?>!");
		eval("f.beds"+i+".focus();");
		eval("f.beds"+i+".select();");
		return false;
	}
}
// -->
</script>
<?php echo setCharSet(); ?>

<?php
require($root_path.'include/core/inc_js_gethelp.php');
require($root_path.'include/core/inc_css_a_hilitebu.php');
?>
<style type="text/css" name="formstyle">
td.pblock{ font-family: verdana,arial; font-size: 12}
td.pv{ font-family: verdana,arial; font-size: 12; color: #0000cc}

div.box { border: solid; border-width: thin; width: 100% }

div.pcont{ margin-left: 3; }

</style>

</HEAD>

<BODY bgcolor=<?php echo care2x_h($cfg['body_bgcolor']); ?> onLoad="if (window.focus) window.focus()" topmargin=0 leftmargin=0 marginwidth=0 marginheight=0
<?php if (!$cfg['dhtml']){ echo 'link='.care2x_h($cfg['idx_txtcolor']).' alink='.care2x_h($cfg['body_alink']).' vlink='.care2x_h($cfg['idx_txtcolor']); } ?>>


<table width=100% border=0 cellpadding=0 cellspacing=0>
<tr>
<td bgcolor="<?php echo care2x_h($cfg['top_bgcolor']); ?>" height="10">
<FONT  COLOR="<?php echo care2x_h($cfg['top_txtcolor']); ?>"  SIZE=+2  FACE="Arial"><STRONG> &nbsp; <?php echo "$LDNursing $LDStation - $LDProfile" ?></STRONG></FONT></td>
<td bgcolor="<?php echo care2x_h($cfg['top_bgcolor']); ?>" height="10" align=right>
<?php
$LDCloseAlt = $LDCloseAlt ?? '';
if($cfg['dhtml'])echo'<a href="'.($breakfile ?? 'nursing-station-manage.php'.URL_APPEND).'">'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDBack','Back'),'').'';?></a><a href="javascript:gethelp('nursing_ward_mng.php',<?php echo care2x_h(json_encode($mode,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)) ?>,<?php echo care2x_h(json_encode($edit,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)) ?>)"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDHelp','Help'),'',array('class'=>'care2x-btn-titlebar')); ?></a><a href="<?php echo $breakfile;?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a></td>
</tr>
<tr valign=top >
<td bgcolor=<?php echo care2x_h($cfg['body_bgcolor']); ?> valign=top colspan=2>
 <ul>
<?php if(is_array($ward)) { ?>
<p><br>

<?php
$room_nr=$ward['room_nr_end']-$ward['room_nr_start'];

$bgc=$root_path.'gui/img/skin/default/tableHeaderbg3.gif';
$bgc2='#eeeeee';

?>
<form action="nursing-station-new-createbeds.php" method="post" name="newbeds" onSubmit="return checkForm(this)">

<table border=0 cellpadding=2 cellspacing=1>
  <tr>
    <td class=pblock background="<?php echo care2x_h($bgc) ?>">&nbsp;<b><?php echo $LDStation ?></b>:</td>
    <td class=pblock bgcolor="<?php echo care2x_h($bgc2) ?>"  colspan=2>&nbsp; <?php echo care2x_h($ward['name']) ?><br></td>
  </tr>
  <tr>
    <td class=pblock background="<?php echo care2x_h($bgc) ?>">&nbsp;<b><?php echo $LDWard_ID ?></b>:</td>
    <td class=pblock bgcolor="<?php echo care2x_h($bgc2) ?>" colspan=2>&nbsp; <?php echo care2x_h($ward['ward_id']) ?><br></td>
  </tr>
  <tr>
    <td class=pblock colspan=3>&nbsp;</td>
  </tr>
  <tr>
    <td class=pblock colspan=3><font face="Verdana, Arial" size=-1><?php echo $LDEnterAllFields ?></td>
  </tr>

<?php
$bgc=$root_path.'gui/img/skin/default/tableHeaderbg3.gif';
echo '<tr>
		<td background="'.care2x_h($bgc).'"><font face="verdana,arial" size="2" >&nbsp;<b>'.$LDRoom.'</b></td>
		<td background="'.care2x_h($bgc).'"><font face="verdana,arial" size="2" >&nbsp;<nobr><b>'.$LDBedNr.'</b></nobr></td>
		<td background="'.care2x_h($bgc).'"><font face="verdana,arial" size="2" > <b>&nbsp; '.$LDRoomShortDescription.' &nbsp;</b></td>
		</tr>';
$toggle=0;
	for($i=$ward['room_nr_start'];$i<=$ward['room_nr_end'];$i++){
		if($toggle)	$trc='#dedede';
			else $trc='#efefef';
		$toggle=!$toggle;
		echo '
	<tr bgcolor="'.care2x_h($trc).'">
    <td>&nbsp;<font face="Verdana, Arial" size=2>'.care2x_h(strtoupper($ward['roomprefix'])).' '.$i.'&nbsp;&nbsp;&nbsp;
	</td>
	<td>&nbsp;<font color="#ff0000"><b>*</b><input type="text" name="beds'.$i.'" size=2 maxlength=2 value="2">
     &nbsp;
	</td>
	<td>&nbsp; <input type="text" name="info'.$i.'" size=60 maxlength=100 value="">
	</td>
	</tr>';
	}
?>
</table>
<input type="hidden" name="sid" value="<?php echo care2x_h($sid) ?>">
<input type="hidden" name="lang" value="<?php echo care2x_h($lang) ?>">
<input type="hidden" name="ward_nr" value="<?php echo care2x_h($ward['nr']) ?>">
<input type="hidden" name="mode" value="save_beds">
<input type="hidden" name="room_nr_start" value="<?php echo care2x_h($ward['room_nr_start']) ?>">
<input type="hidden" name="room_nr_end" value="<?php echo care2x_h($ward['room_nr_end']) ?>">
<p>
<?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save')); ?>
</form>
<p>
  <?php } ?>

 <font face="Verdana, Arial" size=2>

</FONT>

</ul>

<p>
</td>
</tr>
</table>
<p>
<?php
require($root_path.'include/core/inc_load_copyrite.php');
?>
</BODY>
</HTML>
