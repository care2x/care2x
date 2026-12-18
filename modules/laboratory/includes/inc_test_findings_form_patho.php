<?php

function createDataBlock ( $param ) {
	global $stored_findings, $edit ;
	
	if ($edit) {
		echo '
	 		<textarea name="' . care2x_h($param) . '" cols=82 rows=4 wrap="physical">' . care2x_h(stripslashes ( ($stored_findings [ $param ] ?? '') )) . '</textarea>' ;
	} else {
		echo '
			<blockquote><font color="#000000" size=2>' . nl2br( care2x_h(stripslashes ( $stored_findings [ $param ] )) ) . '</font></blockquote>' ;
	}
}

function createInputBlock ( $param , $value ) {
	global $stored_findings, $date_format, $edit, $lang ;
	
	if ($edit) {
		echo '&nbsp;<input type="text" name="' . care2x_h(rawurlencode((string)($param))) . '"  value="' . care2x_h($value) . '" size=' ;
		if ($param == "doctor_id")
			echo '35 maxlength=35>' ; else
			echo '10 maxlength=10 onBlur="IsValidDate(this,\'' . care2x_h($date_format) . '\')"  onKeyUp="setDate(this,\'' . care2x_h($date_format) . '\',\'' . care2x_h($lang) . '\')">' ;
	} else {
		echo '&nbsp;<font color="#000000" size=2>' . care2x_h($value) . '</font><br>&nbsp;' ;
	}
}
?>

<table cellpadding="0" cellspacing=1 border="0" width=700>
	<tr valign="top" bgcolor="<?php
	echo care2x_h($bgc1) ?>">
		<td width=35%>
		<div class="fva2_ml10"><font size=5 color="#0000ff"> <b><?php
		echo $LDTestFindings ?></b></font><br>
		<font size=3 color="#000099"><b><?php
		echo care2x_h($formtitle) ?></b></font><br>
		<font size=1 color="#000099"><?php
		echo nl2br(care2x_h(preg_replace('/<br\s*\/?>/i',"\n",(string)($global_address [ $subtarget ] ?? '')))) . '<br>' . $LDTel . '&nbsp;' . (care2x_h($global_phone [ $subtarget ] ?? '')) ?></font>
		
		</td>
		<td align="right" width=65%><font size=1 color="#000099">
	    <?php
					echo care2x_h($batch_nr) . '&nbsp;&nbsp;<br>' ;
					echo "<img src='" . $root_path . "classes/barcode/image.php?code=".care2x_h(rawurlencode((string)($batch_nr)))."&style=68&type=I25&width=145&height=40&xres=2&font=5' border=0>" ;
					?>&nbsp;&nbsp;<br>
		 <?php
			
			echo $LDEntryDate . '&nbsp;&nbsp;<br>' ;
			$entry_date = $entry_date ?? '';
			if ($entry_date != "0000-00-00")
				echo care2x_h(formatDate2Local ( $entry_date, $date_format )) ;
			
			?>&nbsp;&nbsp;</font></td>
	</tr>

	<tr bgcolor="<?php
	echo care2x_h($bgc1) ?>">
		<td valign="top" align="right"><font color="#000099" size=2>
		<?php
		echo $LDCaseNr . '<br>' . $LDFamilyName . '<br>' . $LDName . '<br>' . $LDBDay ;
		?>
        </td>
		<td valign="top">
		<div class="fva0_ml10"><font color="#000000" size=2>
		<?php
		echo care2x_h($full_en) . '<br>' . (care2x_h($result [ 'name_last' ] ?? '')) . '<br>' . (care2x_h($result [ 'name_first' ] ?? '')) . '<br>' . care2x_h(formatDate2Local ( ($result [ 'date_birth' ] ?? ''), $date_format )) ;
		?>
		 </div>
		</td>
	</tr>

	<tr bgcolor="<?php
	echo care2x_h($bgc1) ?>">
		<td valign="top" colspan=2>
		<div class="fva0_ml10"><font color="#000099">
		<?php
		echo $LDMaterial ?><br>
		<?php
		createDataBlock ( 'material' ) ?>
		</div>
		</td>
	</tr>

	<tr bgcolor="<?php
	echo care2x_h($bgc1) ?>">
		<td valign="top" colspan=2>
		<div class=fva0_ml10><font color="#000099">
		<?php
		echo $LDMACROFindings ?><br>
		<?php
		createDataBlock ( 'macro' ) ?>
		</div>
		</td>
	</tr>

	<tr bgcolor="<?php
	echo care2x_h($bgc1) ?>">
		<td valign="top" colspan=2>
		<div class=fva0_ml10><font color="#000099">
		<?php
		echo $LDMicroFindings ?><br>
		<?php
		createDataBlock ( 'micro' ) ?>
		</div>
		</td>
	</tr>

	<tr bgcolor="<?php
	echo care2x_h($bgc1) ?>">
		<td valign="top" colspan=2>
		<div class=fva0_ml10><font color="#000099">
		<?php
		echo $LDAddFindings ?><br>
		<?php
		createDataBlock ( 'findings' ) ?>
		</div>
		</td>
	</tr>

	<tr bgcolor="<?php
	echo care2x_h($bgc1) ?>">
		<td valign="top" colspan=2>
		<div class=fva0_ml10><font color="#000099">
		<?php
		echo $LDDiagnosis ?><br>
		<?php
		createDataBlock ( 'diagnosis' ) ?>
		</div>
		</td>
	</tr>
<?php
//#170
//gjergji : new calendar
require_once ('../../js/jscalendar/calendar.php');
$calendar = new DHTML_Calendar('../../js/jscalendar/', $lang, 'calendar-system', true);
$calendar->load_files();
//end gjergji
?>
	<tr bgcolor="<?php
	echo care2x_h($bgc1) ?>">
		<td>
		<div class=fva2_ml10><font color="#000099">
		 <?php
			echo $LDDate ?>:
		 <?php
			//#170
		    //gjergji : new calendar
			if ($edit) {
				echo $calendar->show_calendar($calendar,$date_format,'findings_date',($stored_findings ['findings_date'] ?? ''));
			} else {
				echo @care2x_h(formatDate2Local($stored_findings ['findings_date'],$date_format)) ;
			}		 
			?>
            </div>
		</td>
		<td align="right">
		<div class=fva2_ml10><font color="#000099">
		<?php
		echo $LDReportingDoc ?>:
		<?php
		createInputBlock ( 'doctor_id', ($stored_findings [ 'doctor_id' ] ?? '') ) ;
		?>
        &nbsp;&nbsp;
		</div>
		</td>
	</tr>
</table>
