<?php
# Stage 3: include fragment - deny direct web access.
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) { http_response_code(403); exit; }

if (!isset($sex)) $sex=''; // Should normally never happen - because any patient having it :)
function Spacer()
{
/*?>
<TR bgColor=#dddddd height=1>
                <TD colSpan=3><IMG height=1 
                  src="../../gui/img/common/default/pixel.gif" 
                  width=5></TD></TR>
<?php
*/}

$target = ($_REQUEST['target'] ?? '');
?>
<div class="care2x-options-card">
<div class="vi_data"><a href="javascript:gethelp('preg_options.php')" title="<?php echo care2x_h($LDOptsForPerson ?? '') ?>"><img <?php echo createComIcon($root_path,'frage.gif','0','absmiddle',TRUE) ?>></a></div>

<TABLE cellSpacing=0 cellPadding=0 class="submenu_frame" border=0>
        <TBODY>
        <TR>
          <TD>
            <TABLE cellSpacing=1 cellPadding=2 border=0>
              <TBODY class="submenu">


				  
              <TR>  
                <TD vAlign=top ><FONT 
                  face="Verdana,Helvetica,Arial" size=2> 
			 <a class="care2x-option-ajax-link" data-care2x-default-option="1" href="show_appointment.php<?php echo URL_APPEND ?>&pid=<?php echo (int)($pid) ?>&target=<?php echo care2x_h(rawurlencode((string)($target ?? ''))) ?>"><?php echo $LDAppointments ?></a>
				   </FONT></TD>
                </TR>				 

           
			<?php
			if($current_encounter){
			?>
               <TR> 
                <TD vAlign=top ><FONT 
                  face="Verdana,Helvetica,Arial" size=2> <nobr>
				 <a href="aufnahme_daten_zeigen.php<?php echo URL_APPEND ?>&encounter_nr=<?php echo (int)($current_encounter) ?>&origin=patreg_reg"><?php echo $LDPatientData; ?></a>
				  </nobr> </FONT></TD>
                </TR>
			   
			<?php
			$death_date = $death_date ?? '';
			}elseif(!$death_date || ($death_date == DBF_NODATE)){
			?>
               <TR> 
                <TD vAlign=top ><FONT 
                  face="Verdana,Helvetica,Arial" size=2> <nobr>
				 <a href="aufnahme_start.php<?php echo URL_APPEND ?>&pid=<?php echo (int)($pid) ?>&origin=patreg_reg&encounter_class_nr=1"><?php echo $LDAdmission.' - '.$LDStationary; ?></a>
				  </nobr> </FONT></TD>
                </TR>
			   
           <?php Spacer(); ?>
				  
             <TR>
                <TD vAlign=top><FONT 
                  face="Verdana,Helvetica,Arial" size=2> 
				<a href="aufnahme_start.php<?php echo URL_APPEND ?>&pid=<?php echo (int)($pid) ?>&origin=patreg_reg&encounter_class_nr=2"><?php echo $LDVisit.' - '.$LDAmbulant; ?></a>
				   </FONT></TD>
                </TR>
		
			<?php
			}
			?>
			
           <?php Spacer(); ?>
<?php Spacer(); ?>
				  
              <TR>
                <TD vAlign=top ><FONT 
                  face="Verdana,Helvetica,Arial" size=2> <nobr>
				 <a class="care2x-option-ajax-link" href="show_encounter_list.php<?php echo URL_APPEND ?>&pid=<?php echo (int)($pid) ?>&target=<?php echo care2x_h(rawurlencode((string)($target ?? ''))) ?>"><?php echo $LDListEncounters ?></a>
				  </nobr> </FONT></TD>
                </TR>
			   
           <?php Spacer(); ?>
				  
               <TR>
                <TD vAlign=top ><FONT 
                  face="Verdana,Helvetica,Arial" size=2> 
				  <a class="care2x-option-ajax-link" href="show_medocs.php<?php echo URL_APPEND ?>&pid=<?php echo (int)($pid) ?>&target=<?php echo care2x_h(rawurlencode((string)($target ?? ''))) ?>"><?php echo $LDMedocs ?></a>
				   </FONT></TD>
                </TR>
			   
           <?php Spacer(); ?>
				  
               <TR>
                <TD vAlign=top ><FONT 
                  face="Verdana,Helvetica,Arial" size=2> 
				  <a class="care2x-option-ajax-link" href="show_drg.php<?php echo URL_APPEND ?>&pid=<?php echo (int)($pid) ?>&target=<?php echo care2x_h(rawurlencode((string)($target ?? ''))) ?>"><?php echo $LDDRG ?></a>
				   </FONT></TD>
                </TR>
				
           <?php Spacer(); ?>
				  
               <TR>
                <TD vAlign=top ><FONT 
                  face="Verdana,Helvetica,Arial" size=2> 
				  <a class="care2x-option-ajax-link" href="show_diagnostics_result.php<?php echo URL_APPEND ?>&pid=<?php echo (int)($pid) ?>&target=<?php echo care2x_h(rawurlencode((string)($target ?? ''))) ?>"><?php echo $LDDiagXResults ?></a>
				   </FONT></TD>
                </TR>
			   
<!-- 				   
           <?php Spacer(); ?>
				  
			  <TR>
                <TD vAlign=top ><FONT 
                  face="Verdana,Helvetica,Arial" size=2> <nobr>
				 <a href="show_diagnosis.php<?php echo URL_APPEND ?>&pid=<?php echo (int)($pid) ?>&target=<?php echo care2x_h(rawurlencode((string)($target ?? ''))) ?>"><?php echo $LDDiagnoses ?></a>
				  </nobr> </FONT></TD>
                </TR>
			   
           <?php Spacer(); ?>

               <TR> 
                <TD vAlign=top ><FONT 
                  face="Verdana,Helvetica,Arial" size=2> <nobr>
				 <a href="show_procedure.php<?php echo URL_APPEND ?>&pid=<?php echo (int)($pid) ?>&target=<?php echo care2x_h(rawurlencode((string)($target ?? ''))) ?>"><?php echo $LDProcedures ?></a>
				  </nobr> </FONT></TD>
                </TR>
			   
 -->           <?php Spacer(); ?>
				  
              <TR>
                <TD vAlign=top ><FONT 
                  face="Verdana,Helvetica,Arial" size=2> <nobr>
				 <a class="care2x-option-ajax-link" href="show_prescription.php<?php echo URL_APPEND ?>&pid=<?php echo (int)($pid) ?>&target=<?php echo care2x_h(rawurlencode((string)($target ?? ''))) ?>"><?php echo $LDPrescriptions ?></a>
				  </nobr> </FONT></TD>
               </TR>
<!-- 			   
           <?php Spacer(); ?>
				  
              <TR>
                <TD vAlign=top ><FONT 
                  face="Verdana,Helvetica,Arial" size=2> <nobr>
				 <a href="show_notes.php<?php echo URL_APPEND ?>&pid=<?php echo (int)($pid) ?>&target=<?php echo care2x_h(rawurlencode((string)($target ?? ''))) ?>&type_nr=21"><?php echo "$LDNotes - $LDPatientDev" ?></a>
				  </nobr> </FONT></TD>
                </TR>
 -->				
      	<?php Spacer(); ?>
				  
              <TR>
                <TD vAlign=top ><FONT 
                  face="Verdana,Helvetica,Arial" size=2> <nobr>
				 <a href="show_notes.php<?php echo URL_APPEND ?>&pid=<?php echo (int)($pid) ?>&target=<?php echo care2x_h(rawurlencode((string)($target ?? ''))) ?>"><?php echo "$LDNotes $LDAndSym $LDReports" ?></a>
				  </nobr> </FONT></TD>
                </TR>
           <?php Spacer(); ?>
				  
				  <TR>
                <TD vAlign=top><FONT 
                  face="Verdana,Helvetica,Arial" size=2> 
				<a class="care2x-option-ajax-link" href="show_immunization.php<?php echo URL_APPEND ?>&pid=<?php echo (int)($pid) ?>&target=<?php echo care2x_h(rawurlencode((string)($target ?? ''))) ?>"><?php echo $LDImmunization ?></a>
				   </FONT></TD>
                </TR>
			   
           <?php Spacer(); ?>
				  
				  <TR>
                <TD vAlign=top><FONT 
                  face="Verdana,Helvetica,Arial" size=2> 
				<a class="care2x-option-ajax-link" href="show_weight_height.php<?php echo URL_APPEND ?>&pid=<?php echo (int)($pid) ?>&target=<?php echo care2x_h(rawurlencode((string)($target ?? ''))) ?>"><?php echo $LDMeasurements ?></a>
				   </FONT></TD>
                </TR>
				
		  <?php
		  /* If the sex is female, show the pregnancies option link */
		   if($sex=='f') { 
		   ?>
           <?php Spacer(); ?>
				  
				  <TR>
                <TD vAlign=top><FONT 
                  face="Verdana,Helvetica,Arial" size=2> 
				<a class="care2x-option-ajax-link" href="show_pregnancy.php<?php echo URL_APPEND ?>&pid=<?php echo (int)($pid) ?>&target=<?php echo care2x_h(rawurlencode((string)($target ?? ''))) ?>"><?php echo $LDPregnancies ?></a>
				   </FONT></TD>
                </TR>				  
		  <?php } ?>
		  
           <?php Spacer(); ?>
				  
				  <TR>
                <TD vAlign=top><FONT 
                  face="Verdana,Helvetica,Arial" size=2> 
				<a class="care2x-option-ajax-link" href="show_birthdetail.php<?php echo URL_APPEND ?>&pid=<?php echo (int)($pid) ?>&target=<?php echo care2x_h(rawurlencode((string)($target ?? ''))) ?>"><?php echo $LDBirthDetails ?></a>
				   </FONT></TD>
                </TR>	

           <?php Spacer(); ?>
				  <TR>
                <TD vAlign=top><FONT 
                  face="Verdana,Helvetica,Arial" size=2> 
				<a href="<?php echo $root_path."modules/pdfmaker/registration/regdata.php".URL_APPEND."&pid=".(int)($pid) ?>" target=_blank><?php echo $LDPrintPDFDoc ?></a>
				   </FONT></TD>
                </TR>					
				</TBODY>
		</TABLE>
		</TD></TR>
		</TBODY>
		</TABLE>
</div>
