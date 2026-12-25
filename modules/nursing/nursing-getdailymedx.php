<?php
require ('./roots.php') ;
require ($root_path . 'include/core/inc_environment_global.php') ;
error_reporting($ErrorLevel);
/**
 * CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
 * GNU General Public License
 * Copyright 2002,2003,2004,2005 Elpidio Latorilla
 * elpidio@care2x.org,
 *
 * See the file "copy_notice.txt" for the licence notice
 */
define ( 'LANG_FILE', 'nursing.php' ) ;
$local_user = 'ck_pflege_user' ;
require_once ($root_path . 'include/core/inc_front_chain_lang.php') ;
# Stage 5 nursing: state-changing mode(s) are POST-only
# (legitimate forms are method="post" + Stage 4 CSRF token).
care2x_require_post_for_modes($mode ?? '',array('save'));

///$db->debug = true ;
$thisfile = basename ( __FILE__ ) ;
/* Create charts object */
require_once ($root_path . 'include/care_api_classes/class_charts.php') ;
$charts_obj = new Charts ( ) ;

$title = "$LDMedication/$LDDosage" ;

/* Establish db connection */
if (! isset ( $db ) || ! $db)
	include ($root_path . 'include/core/inc_db_makelink.php') ;
if ($dblink_ok) {
	/* Load date formatter */
	include_once ($root_path . 'include/core/inc_date_format_functions.php') ;

	if ($mode == 'save') {
		$saved = false ;
		$data_array = array ( ) ;
		for ( $i = 0 ; $i < $maxelement ; $i ++ ) {
			$notes = 'r' . $i ;
			$prev = 'prev' . $i ;
			$notes_nr = 'notes_nr' . $i ;
			$presc_nr = 'p_nr' . $i ;

			if (! empty ( ${$notes} )) {
				$data_array [ 'short_notes' ] = ${$prev} . ' ' . ${$notes} ;
				if (empty ( ${$notes_nr} )) {
					$data_array [ 'prescription_nr' ] = ${$presc_nr} ;
					$data_array [ 'date' ] = date ( 'Y-m-d', mktime ( 0, 0, 0, $mo, $dy, $yr ) ) ;
					if ($charts_obj->savePrescriptionNotesFromArray ( $data_array ))
						$saved = true ;
				} else {
					$data_array [ 'prescription_nr' ] = '' ;
					if (isset ( $data_array [ 'date' ] ))
						unset ( $data_array [ 'date' ] ) ;
					if (isset ( $data_array [ 'prescription_nr' ] ))
						unset ( $data_array [ 'prescription_nr' ] ) ;
					if ($charts_obj->updatePrescriptionNotesFromArray ( ${$notes_nr}, $data_array ))
						$saved = true ;
				}
			}
		}

		if ($saved) {
			header ( "location:$thisfile?sid=$sid&lang=$lang&edit=$edit&saved=1&pn=$pn&station=$station&winid=$winid&yr=$yr&mo=$mo&dy=$dy&dyidx=$dyidx&yrstart=$yrstart&monstart=$monstart&dystart=$dystart&dyname=$dyname" ) ;
			exit () ;
		}

	}

	// end of if(mode==save)
	$count = 0 ;
	$medis = $charts_obj->getDayPrescriptionNotes ( $pn, date ( 'Y-m-d', mktime ( 0, 0, 0, $mo, $dy, $yr ) ) ) ;
	if (is_object ( $medis )) {
		$count = $medis->RecordCount () ;
	}
	$maxelement = $count ;
} else {
	echo "$LDDbNoLink<br>"."<br>" ;
}
?>

<?php
html_rtl ( $lang ) ;
?>
<HEAD>
<?php echo setCharSet () ; ?>
<TITLE><?php
echo care2x_h($title)." $LDInputWin" ?></TITLE>
<?php
require ($root_path . 'include/core/inc_js_gethelp.php') ;
require ($root_path . 'include/core/inc_css_a_hilitebu.php') ;

?>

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
		window.opener.location.href="nursing-station-patientdaten-kurve.php?sid=<?php
		echo care2x_h($sid)."&lang=".care2x_h(rawurlencode((string)($lang)))."&edit=".care2x_h(rawurlencode((string)($edit)))."&station=".care2x_h(rawurlencode((string)($station)))."&pn=".care2x_h(rawurlencode((string)($pn)))."&tag=".care2x_h(rawurlencode((string)($dystart)))."&monat=".care2x_h(rawurlencode((string)($monstart)))."&jahr=".care2x_h(rawurlencode((string)($yrstart)))."&tagname=".care2x_h(rawurlencode((string)($dyname))) ?>&nofocus=1";
	}
//-->
</script>

<STYLE type=text/css>
div.box {
	border: double;
	border-width: thin;
	width: 100%;
	border-color: black;
}

.v12 {
	font-family: verdana, arial;
	font-size: 12;
}

.v13 {
	font-family: verdana, arial;
	font-size: 13;
}

.v10 {
	font-family: verdana, arial;
	font-size: 10;
}
</style>

</HEAD>
<BODY bgcolor="#99ccff" TEXT="#000000" LINK="#0000FF" VLINK="#800080"
	onLoad="<?php
	if ($saved)
		echo "parentrefresh();" ;
	?>if (window.focus) window.focus(); window.focus();">
<table border=0 width="100%">
	<tr>
		<td><b><font face=verdana,arial size=5 color=maroon>
<?php
echo care2x_h($title) . '<br><font size=4>' ;
echo $LDFullDayName [ $dyidx ] . ' (' . care2x_h(formatDate2Local ( date ( 'Y-m-d', mktime ( 0, 0, 0, $mo, $dy, $yr ) ), $date_format )) . ')</font>' ;
?>
	</font></b></td>
		<td align="right" valign="top">
			<a href="javascript:gethelp('nursing_feverchart_xp.php','medication_dailydose','',<?php echo care2x_h(json_encode($mdcsize,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)) ?>,<?php echo care2x_h(json_encode($title,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)) ?>)"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDHelp','Help'),'',array('class'=>'care2x-btn-titlebar')); ?></a><a href="javascript:window.close()"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?>' ;?></a>
			</nobr>
		</td>
	</tr>
</table>


<font face=verdana,arial size=3>
<form name="infoform" action="<?php echo $thisfile ?>" method="post"
	onSubmit="return pruf(this)"><font face=verdana,arial size=2>


<table border=0 bgcolor="#6f6f6f" cellspacing=0 cellpadding=0>
	<tr>
		<td>
		<table border=0 width=100% cellspacing=1>
			<tr>
				<td align=center class="v12" bgcolor="#cfcfcf"><?php echo $LDMedication ?></td>
				<td align=center class="v12" bgcolor="#cfcfcf"><?php echo $LDDosage ?></td>
				<td align=center class="v12" bgcolor="#cfcfcf"><?php echo $LDTodaysReport ?>:</td>
			</tr>
		<?php
		if ($count) {
			for ( $i = 0 ; $i < $maxelement ; $i ++ ) {
				//if(!$mdc[$i]) continue;
				$v = $medis->FetchRow () ;
				;
				echo '
 					<tr>
   					<td  class="v12" bgcolor="#ffffff">&nbsp;' . care2x_h($v [ 'article' ]) . '&nbsp;</td>
   					<td class="v12" bgcolor="#ffffff"> &nbsp;' . care2x_h($v [ 'admin_time' ]) . '&nbsp;</td>
   					<td class="v12" bgcolor="#ffffff" align="right">&nbsp;' . care2x_h($v [ 'day_notes' ]) . '
					<input type="text" name="r' . $i . '" size=4 maxlength=10 ';
				if( $v['prescribe_date'] < date("Y-m-d")) echo ' disabled ';
				echo '>&nbsp;
					<input type="hidden" name="prev' . $i . '" value="' . care2x_h($v [ 'day_notes' ]) . '">
					<input type="hidden" name="notes_nr' . $i . '" value="' . care2x_h($v [ 'notes_nr' ]) . '">
								 <input type="hidden" name="p_nr' . $i . '" value="' . care2x_h($v [ 'prescription_nr' ]) . '">
						 	</td>
  						</tr>' ;
			}
		} else {
			echo '
		 		<tr>
	   				<td  colspan="3" bgcolor="#ffffff"><img ' . createMascot ( $root_path, 'mascot1_r.gif', '0', 'absmiddle' ) . '>
		        		<font face="Verdana, Arial" size=4 color="#800000">' . $LDNoMedicineYet . '&nbsp;</font>
	        		</td>
  				</tr>' ;
		}
		?>
</table>
		</td>
	</tr>
</table>


<input type="hidden" name="sid" value="<?php echo care2x_h($sid) ?>">
<input type="hidden" name="winid" value="<?php echo care2x_h($winid) ?>">
<input type="hidden" name="lang" value="<?php echo care2x_h($lang) ?>">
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
<input type="hidden" name="mode" value="save">
<input type="hidden" name="maxelement" value="<?php echo care2x_h($maxelement) ?>">
</form>
<p>
<?php
if ($count) {
	?>
<a href="javascript:document.infoform.submit();">
	<?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save'),'',array('title'=>($LDSave ?? ''))); ?>
</a> &nbsp;&nbsp;
&nbsp;&nbsp;
<?php
}
?>

<?php
if ($saved) {
	?>
<a href="javascript:window.close()">
 <?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?>">
</a>
<?php
} else {
	?>
<a href="javascript:window.close()">
	<?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel'),'',array('title'=>($LDClose ?? ''))); ?>
</a>
<?php } ?>



</BODY>

</HTML>
