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
$lang_tables=array('date_time.php');
define('LANG_FILE','nursing.php');
$local_user='ck_pflege_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');
# Stage 5 nursing: state-changing mode(s) are POST-only
# (legitimate forms are method="post" + Stage 4 CSRF token).
care2x_require_post_for_modes($mode ?? '',array('save'));
//$db->debug=true;
$thisfile=basename(__FILE__);
/* Create charts object */
require_once($root_path.'include/care_api_classes/class_charts.php');
$charts_obj= new Charts;

$title=$LDBpTemp;
$maxelement=10;

	/* Load date formatter */
      include_once($root_path.'include/core/inc_date_format_functions.php');
	// get orig data
	if($mode=='save'){
		$saved=0;
		$data_array=array();
		$data_array['encounter_nr']=$pn;
        $data_array['measured_by']=($_SESSION['sess_user_name'] ?? '');
		$data_array['unit_nr']=14; // 14 = mmHg unit of measurement , must be set to local standards
		$data_array['msr_date']=date('Y-m-d',mktime(0,0,0,$mo,$dy,$yr));
		// Save the blood pressure data
		for($i=0;$i<$maxelement;$i++)
		{
			$tdx="btime".$i;$ddx="bdata".$i;
			if(empty(${$tdx}) || empty(${$ddx})) continue;

			$data_array['msr_time']=strtr(${$tdx},':,;-/_','......');
			$data_array['value']=${$ddx};

			if($charts_obj->saveBPFromArray($data_array)) $saved=1;
		}
		$data_array['unit_nr']=15; // 15 = Celsius unit of measurement , must be set to local standards
		// Save the temperature data
		for($i=0;$i<$maxelement;$i++)
		{
			$tdx="ttime".$i;$ddx="tdata".$i;
			if(empty(${$tdx}) || empty(${$ddx})) continue;

			$data_array['msr_time']=strtr(${$tdx},':,;-/_','......');
			$data_array['value']=${$ddx};
			if($charts_obj->saveTemperatureFromArray($data_array)) $saved=1;
		}

		if($saved){
			header("location:$thisfile?sid=$sid&lang=$lang&edit=$edit&saved=1&pn=$pn&station=$station&winid=$winid&yr=$yr&mo=$mo&dy=$dy&dyidx=$dyidx&yrstart=$yrstart&monstart=$monstart&dystart=$dystart&dyname=$dyname");
			exit;
		}
	}else{ // end of if(mode==save)
		include_once($root_path.'modules/news/includes/inc_editor_fx.php');
		include_once($root_path.'include/core/inc_date_format_functions.php');
		$bpcount=0;
		$tempcount=0;
		$chart_bp=$charts_obj->getDayBP($pn,date('Y-m-d',mktime(0,0,0,$mo,$dy,$yr)));
		if(is_object($chart_bp)){
			$bpcount=$chart_bp->RecordCount();
		}
		$chart_temp=$charts_obj->getDayTemperature($pn,date('Y-m-d',mktime(0,0,0,$mo,$dy,$yr)));
		if(is_object($chart_temp)){
			$tempcount=$chart_temp->RecordCount();
		}


/*		 	$sql="SELECT * FROM $dbtable WHERE patnum='$pn'";

			if($ergebnis=$db->Execute($sql))
       		{
				if($rows=$ergebnis->RecordCount())
				{
					$result=$ergebnis->FetchRow();
					//echo $sql."<br>";
				}
			}
				else {echo "<p>$LDDbNoRead";}*/
	 }
?>
<?php html_rtl($lang); ?>
<HEAD>
<?php echo setCharSet(); ?>
<TITLE><?php echo care2x_h($title)." $LDInputWin" ?></TITLE>
<?php
require($root_path.'include/core/inc_js_gethelp.php');
require($root_path.'include/core/inc_css_a_hilitebu.php');

?>
<script language="javascript" src="<?php echo $root_path; ?>js/setdatetime.js"></script>
<script language="javascript" src="<?php echo $root_path; ?>js/chkValidTime.js"></script>

<script language="javascript">
<!--
  function resetinput(){
	document.infoform.reset();
	}

  function pruf(d){
	if(!d.newdata.value) return false;
	else return true
	}
 function parentrefresh(){
	window.opener.location.href="nursing-station-patientdaten-kurve.php?sid=<?php echo care2x_h($sid)."&lang=".care2x_h(rawurlencode((string)($lang)))."&edit=".care2x_h(rawurlencode((string)($edit)))."&station=".care2x_h(rawurlencode((string)($station)))."&pn=".care2x_h(rawurlencode((string)($pn)))."&tag=".care2x_h(rawurlencode((string)($dystart)))."&monat=".care2x_h(rawurlencode((string)($monstart)))."&jahr=".care2x_h(rawurlencode((string)($yrstart)))."&tagname=".care2x_h(rawurlencode((string)($dyname))) ?>&nofocus=1";
	}
//-->
</script>

<STYLE type=text/css>
div.box { border: double; border-width: thin; width: 100%; border-color: black; }
.v12 { font-family:verdana,arial;font-size:12; }
.v12 { font-family:verdana,arial;font-size:13; }
</style>

</HEAD>
<BODY  bgcolor="#99ccff" TEXT="#000000" LINK="#0000FF" VLINK="#800080"   topmargin="0" marginheight="0"
onLoad="<?php if($saved) echo "parentrefresh();"; ?>if (window.focus) window.focus(); window.focus();" >
<table border=0 width="100%">
  <tr>
    <td><b><font face=verdana,arial size=5 color=maroon>
<?php
	echo care2x_h($title).'<br><font size=4>';
	echo $LDFullDayName[$dyidx].' ('.care2x_h(formatDate2Local(date('Y-m-d',mktime(0,0,0,$mo,$dy,$yr)),$date_format)).')</font>';
?>
	</font></b>
	</td>
    <td align="right" valign="top"><a href="javascript:gethelp('nursing_feverchart_xp.php',<?php echo care2x_h(json_encode($winid,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)) ?>,'','',<?php echo care2x_h(json_encode($title,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)) ?>)"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDHelp','Help'),'',array('class'=>'care2x-btn-titlebar')); ?></a><a href="javascript:window.close()" ><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a></nobr>
</td>
  </tr>
</table>

<font face=verdana,arial size=3 >
<form name="infoform" action="<?php echo $thisfile ?>" method="post" onSubmit="return pruf(this)">
<font face=verdana,arial size=2 >


<table border=0 width=100% bgcolor="#6f6f6f" cellspacing=0 cellpadding=0>
  <tr>
    <td>
<table border=0 width=100% cellspacing=1>
<?php
if($bpcount||$tempcount){
	$rcount=($bpcount<$tempcount)?care2x_h($tempcount):care2x_h($bpcount);
?>
  <tr>
    <td align=center bgcolor="#ffffff">

<?php
	$tbg= 'background="'.$root_path.'gui/img/common/'.$theme_com_icon.'/tableHeaderbg3.gif"';
?>
 <table border=0 cellpadding=1 cellspacing=1 width=100%>
  <tr bgcolor="#f6f6f6">
    <td <?php echo $tbg; ?>><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDTime; ?></td>
    <td <?php echo $tbg; ?>><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDCurrentEntry; ?></td>
  </tr>
<?php
	$toggle=0;
	$bb=array();
	for($i=0;$i<$rcount;$i++){
		if($bpcount) $bb=$chart_bp->FetchRow();
		if($toggle) $bgc='#efefef';
			else $bgc='#f0f0f0';
		$toggle=!$toggle;
?>

  <tr  bgcolor="<?php echo care2x_h($bgc); ?>"  valign="top">
    <td><FONT SIZE=1  FACE="Arial" color="#000033">
	<?php
		if(!empty($bb['msr_time'])) echo care2x_h($bb['msr_time']);
	?>
	</td>
    <td><FONT SIZE=-1  FACE="Arial"><?php if($bb['value']) echo care2x_h($bb['value']);else echo '&nbsp;'; ?></td>
  </tr>

<?php
	}
?>
</table>

	</td>
    <td align=center bgcolor="#ffffff" >

	<table border=0 cellpadding=1 cellspacing=1 width=100%>
  <tr bgcolor="#f6f6f6">
    <td <?php echo $tbg; ?>><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDTime; ?></td>
    <td <?php echo $tbg; ?>><FONT SIZE=-1  FACE="Arial" color="#000066"><?php echo $LDCurrentEntry; ?></td>
  </tr>
<?php
	$toggle=0;
	$bb=array();
	for($i=0;$i<$rcount;$i++){
		if($tempcount) $bb=$chart_temp->FetchRow();
		if($toggle) $bgc='#efefef';
			else $bgc='#f0f0f0';
		$toggle=!$toggle;
?>

  <tr  bgcolor="<?php echo care2x_h($bgc); ?>"  valign="top">
    <td><FONT SIZE=1  FACE="Arial" color="#000033">
	<?php
		if(!empty($bb['msr_time'])) echo care2x_h($bb['msr_time']);
	?>
	</td>
    <td><FONT SIZE=-1  FACE="Arial"><?php if($bb['value']) echo care2x_h($bb['value']); else echo '&nbsp;';?></td>
  </tr>

<?php
	}
?>
</table>

	</td>
  </tr>
<?php
}
?>

  <tr>
    <td  align=center bgcolor="#cfcfcf" class="v13"><font color="#ff0000"><?php echo $LDBp ?></td>
    <td  align=center bgcolor="#cfcfcf" class="v13"><font color="#0000ff"><?php echo $LDTemp ?></td>
  </tr>


  <tr>
    <td align=center bgcolor="#ffffff">

		<table border=0 border=0 cellspacing=0 cellpadding=0>
			<tr>
   			 <td  align=center class="v12"><?php echo $LDClockTime ?>:</td>
   			 <td  align=center class="v12"><?php echo $LDBp ?>:</td>
		  </tr>
			<?php
			$bb=array();
			for($i=0;$i<$maxelement;$i++)
			{
				if($bpcount) $bb=$chart_bp->FetchRow();
				echo '
 						 <tr>
   						 <td ><input type="text" name="btime'.$i.'" size=6 maxlength=5 value="'.care2x_h($bb['msr_time']).'" onKeyUp="isvalidtime(this,'.care2x_h(json_encode($lang,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).')">
        				</td>
   						 <td class="v12"><input type="text" name="bdata'.$i.'" size=8 maxlength=7 value="'.care2x_h($bb['value']).'">mm/Hg'.care2x_h($GLOBAL_CONFIG['measure_bp_unit_id']).'</td>
  						</tr>
 						 ';
				}
 			?>
		</table>

	</td>
    <td align=center bgcolor="#ffffff">

		<table border=0 border=0 cellspacing=0 cellpadding=0>
			<tr>
   			 <td  align=center class="v12"><?php echo $LDClockTime ?>:</td>
   			 <td  align=center class="v12"><?php echo $LDTemp ?>:</td>
		  </tr>
			<?php
			for($i=0;$i<$maxelement;$i++)
			{
				if($tempcount) $bb=$chart_temp->FetchRow();
				echo '
 						 <tr>
   						 <td><input type="text" name="ttime'.$i.'" size=6 maxlength=5 value="'.care2x_h($bb['msr_time']).'" onKeyUp="isvalidtime(this,'.care2x_h(json_encode($lang,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).')">
        				</td>
   						 <td class="v12"><input type="text" name="tdata'.$i.'" size=8 maxlength=7 value="'.care2x_h($bb['value']).'">°C'.care2x_h($GLOBAL_CONFIG['measure_temp_unit_id']).'</td>
  						</tr>
  						';
			}
 			?>
		</table>

	</td>
  </tr>
</table>
</td>
  </tr>
</table>


<input type="hidden" name="sid" value="<?php echo care2x_h($sid) ?>">
<input type="hidden" name="lang" value="<?php echo care2x_h($lang) ?>">
<input type="hidden" name="winid" value="<?php echo care2x_h($winid) ?>">
<input type="hidden" name="station" value="<?php echo care2x_h($station) ?>">
<input type="hidden" name="yr" value="<?php echo care2x_h($yr) ?>">
<input type="hidden" name="mo" value="<?php echo care2x_h($mo) ?>">
<input type="hidden" name="dy" value="<?php echo care2x_h($dy) ?>">
<input type="hidden" name="dyidx" value="<?php echo care2x_h($dyidx) ?>">
<input type="hidden" name="dystart" value="<?php echo care2x_h($dystart) ?>">
<input type="hidden" name="monstart" value="<?php echo care2x_h($monstart) ?>">
<input type="hidden" name="yrstart" value="<?php echo care2x_h($yrstart) ?>">
<input type="hidden" name="dyname" value="<?php echo care2x_h($dyname) ?>">
<input type="hidden" name="pn" value="<?php echo care2x_h($pn) ?>">
<input type="hidden" name="edit" value="<?php echo care2x_h($edit) ?>">
<!-- <input type="hidden" name="sformat" value="<?php echo care2x_h($sformat) ?>"> -->
<input type="hidden" name="mode" value="save">

</form>
<p>
<a href="javascript:document.infoform.submit();"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save'),'',array('title'=>($LDSave ?? ''))); ?></a>
&nbsp;&nbsp;
&nbsp;&nbsp;
<?php if($saved)  : ?>
<a href="javascript:window.close()"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>
<?php else : ?>
<a href="javascript:window.close()"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel'),'',array('title'=>($LDClose ?? ''))); ?>
</a>
<?php endif ?>

</BODY>

</HTML>