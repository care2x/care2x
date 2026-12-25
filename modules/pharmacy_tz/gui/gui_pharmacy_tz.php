

<!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 3.0//EN" "html.dtd">
<HTML>
<HEAD>
 <TITLE> - </TITLE>
 <meta name="Description" content="Hospital and Healthcare Integrated Information System - CARE2x">
<meta name="Author" content="Elpidio Latorilla">
<meta name="Generator" content="various: Quanta, AceHTML 4 Freeware, NuSphere, PHP Coder">
 <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

  	<script language="javascript" >
<!--
function gethelp(x,s,x1,x2,x3,x4)
{
	if (!x) x="";
	urlholder="../../main/help-router.php?sid=<?php echo care2x_h(rawurlencode((string)($sid ?? '')))."&lang=".care2x_h(rawurlencode((string)($lang ?? '')));?>&helpidx="+x+"&src="+s+"&x1="+x1+"&x2="+x2+"&x3="+x3+"&x4="+x4;
	if(window.care2xOpenHelpModal){care2xOpenHelpModal(urlholder);}else{var _hs=document.createElement('script');_hs.src=(urlholder.indexOf('main/help-router.php')>=0)?urlholder.replace(/main\/help-router\.php.*/,'js/care2x-help-modal.js'):urlholder.replace(/help-router\.php.*/,'../js/care2x-help-modal.js');_hs.onload=function(){care2xOpenHelpModal(urlholder);};_hs.onerror=function(){window.open(urlholder,"helpwin","width=790,height=540,menubar=no,resizable=yes,scrollbars=yes");};document.head.appendChild(_hs);}
}
// -->
</script>
<?php require($root_path.'include/core/inc_css_a_hilitebu.php'); ?>
<script language="javascript" src="../../js/hilitebu.js"></script>

<STYLE TYPE="text/css">
A:link  {color: #000066;}
A:hover {color: #cc0033;}
A:active {color: #cc0000;}
A:visited {color: #000066;}
A:visited:active {color: #cc0000;}
A:visited:hover {color: #cc0033;}
</style>
<script language="JavaScript">
<!--
function popPic(pid,nm){

 if(pid!="") regpicwindow = window.open("../../main/pop_reg_pic.php?sid=<?php echo care2x_h(rawurlencode((string)($sid ?? '')))."&lang=".care2x_h(rawurlencode((string)($lang ?? '')));?>&pid="+pid+"&nm="+nm,"regpicwin","toolbar=no,scrollbars,width=180,height=250");

}
function closewin()
{
	location.href='../../main/landing.php?sid=<?php echo care2x_h(rawurlencode((string)($sid ?? '')))."&lang=".care2x_h(rawurlencode((string)($lang ?? '')));?>';
}

function open_pending_prescriptions(admission_type) {
	urlholder="<?php echo $root_path;?>modules/prescription_tz/prescription.php?model=create&sid=<?php echo care2x_h(rawurlencode((string)($sid ?? '')))."&lang=".care2x_h(rawurlencode((string)($lang ?? '')));?>&prescrServ=prescr&admission="+encodeURIComponent(admission_type||'')+"&comming_from=pharmacy&encounter_nr=<?php echo (int)($_REQUEST['encounter_nr'] ?? $_SESSION['sess_en'] ?? 0); ?>";
	patientwin=window.open(urlholder,"Ziel","width=1000,height=800,status=yes,menubar=no,resizable=yes,scrollbars=yes,statusbar=yes,top=0,left=0");
	patientwin.moveTo(0,0);
	patientwin.resizeTo(screen.availWidth,screen.availHeight);

}

// -->
</script>



</HEAD>
<BODY bgcolor=#ffffff link=#000066 alink=#cc0000 vlink=#000066  >
<table width=100% border=0 cellspacing=0 height=100%>
<tbody class="main">
	<tr>
		<td  valign="top" align="middle" height="35">
			 <table cellspacing="0"  class="titlebar" border=0>
 <tr valign=top  class="titlebar" >
  <td bgcolor="#99ccff" >
    &nbsp;&nbsp;<font color="#330066"><?php echo $LDPharmacy; ?></font>

       </td>
  <td bgcolor="#99ccff" align=right><a
   href="pharmacy_tz.php<?php echo URL_APPEND; ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDBack','Back'),''); ?></a><a
   href="javascript:gethelp('pharmacy_menu.php','Pharmacy :: Main Menu')"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDHelp','Help'),'',array('class'=>'care2x-btn-titlebar')); ?></a><a
   href="../../main/landing.php?ntid=false&lang=<?php echo care2x_h(rawurlencode((string)($lang ?? ''))); ?>" ><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>  </td>
 </tr>
 </table>		</td>
	</tr>

	<tr>
		<td bgcolor=#ffffff valign=top>


												 <blockquote>
			<TABLE cellSpacing=0  width=600 class="submenu_frame" cellpadding="0">
			<TBODY>
			<TR>
				<TD>
					<TABLE cellSpacing=1 cellPadding=3 width=600>
                    <TBODY class="submenu">
                      <TR>
                        <td align=center><img src="../../gui/img/common/default/prescription.gif" border=0 width="27" height="17"></td>
                        <TD class="submenu_item"><nobr><a href="javascript:open_pending_prescriptions()" ><?php echo $LDDrugPrescription; ?> (NEW)</a></nobr></TD>
                        <TD><?php echo $LDShowPrescriptionsofPatients; ?></TD>
                      </tr>
                      <TR>
                        <td align=center><img src="../../gui/img/common/default/prescription.gif" border=0 width="27" height="17"></td>
                        <TD class="submenu_item"><nobr><a href="javascript:open_pending_prescriptions()" ><?php echo $LDDrugPrescription; ?></a></nobr></TD>
                        <TD><?php echo $LDShowPrescriptionsofPatients; ?></TD>
                      </tr>
                      <TR  height=1>
                        <TD colSpan=3 class="vspace"><IMG height=1 src="../../gui/img/common/default/pixel.gif" width=5></TD>
                      </TR>
		      <TR>
                        <td align=center><img src="../../gui/img/common/default/prescription.gif" border=0 width="27" height="17"></td>
                        <TD class="submenu_item"><nobr><a href="javascript:open_pending_prescriptions('outpatient')" ><?php echo $LDDrugPrescriptionOPD; ?>
</a></nobr></TD>
                        <TD><?php echo $LDShowPrescriptionsofPatientsOPD; ?></TD>
                      </tr>
                      <TR  height=1>
                        <TD colSpan=3 class="vspace"><IMG height=1 src="../../gui/img/common/default/pixel.gif" width=5></TD>
                      </TR>
		      <TR>
                        <td align=center><img src="../../gui/img/common/default/prescription.gif" border=0 width="27" height="17"></td>
                        <TD class="submenu_item"><nobr><a href="javascript:open_pending_prescriptions('inpatient')" ><?php echo $LDDrugPrescriptionIPD; ?>
</a>
</nobr></TD>
                        <TD><?php echo $LDShowPrescriptionsofPatientsIPD ?? ''; ?></TD>
                      </tr>
                      <TR  height=1>
                        <TD colSpan=3 class="vspace"><IMG height=1 src="../../gui/img/common/default/pixel.gif" width=5></TD>
                      </TR>
                      <!--
                      <TR>
                        <td height="26" align=center><img src="../../gui/img/common/default/bestell.gif" border=0 width="16" height="16"></td>
                        <TD class="submenu_item"><nobr><a href="#"><?php echo $LDOrderingProducts; ?></a></nobr></TD>
                        <TD><?php echo $LDorderingOfProducts; ?></TD>
                      </tr>
                      -->
                      <TR>
                        <td align=center><img src="../../gui/img/common/default/templates.gif" border=0 width="16" height="17"></td>
                        <TD class="submenu_item"><nobr><a href="pharmacy_tz_product_catalog.php"><?php echo $LDMyProductCatalog; ?></a></nobr></TD>
                        <TD><?php echo $LDCreateEditUpdateRemove; ?></TD>
                      </tr>
                      <TR  height=1>
                        <TD colSpan=3 class="vspace"><IMG height=1 src="../../gui/img/common/default/pixel.gif" width=5></TD>
                      </TR>

                      <!--
                      <TR>

                        <td align=center><img src="../../gui/img/common/default/documents.gif" border=0 width="16" height="17"></td>
                        <TD class="submenu_item"><nobr><a href="apotheke-pass.php?ntid=false&lang=<?php echo care2x_h(rawurlencode((string)($lang ?? ''))); ?>&mode=archive"><?php echo $LDArchive; ?></a></nobr></TD>
                        <TD><?php echo $LDViewEditArchiveProcessedOrders; ?></TD>
                      </tr>
                      -->

                      <TR>

                        <td align=center><img src="../../gui/img/common/default/documents.gif" border=0 width="16" height="17"></td>
                        <TD class="submenu_item"><nobr><a href="./magage_pricelist.php"><?php echo $LDManagePriceList; ?></a></nobr></TD>
                        <TD><?php echo $LDManagePriceList_description; ?></TD>
                      </tr>

                      <TR  height=1>
                        <TD colSpan=3 class="vspace"><IMG height=1 src="../../gui/img/common/default/pixel.gif" width=5></TD>
                      </TR>

                      <TR>

                        <td align=center><img src="../../gui/img/common/default/documents.gif" border=0 width="16" height="17"></td>
                        <TD class="submenu_item"><nobr><a href="./pharmacy_tz_show_prescr.php"><?php echo $LDPrescrWard; ?></a></nobr></TD>
                        <TD><?php echo $LDShowPrescrPerWardAndDay; ?></TD>
                      </tr>


                    </TBODY>
                  </TABLE>
				</TD>
			</TR>
			</TBODY>
			</TABLE>

			<p>
			<a href="../../main/landing.php?ntid=false&lang=<?php echo care2x_h(rawurlencode((string)($lang ?? ''))); ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>

			<p>
			</blockquote>
		</td>
	</tr>

		<tr valign=top >
		<td bgcolor=#cccccc>
							<table width="100%" border="0" cellspacing="0" cellpadding="1" bgcolor="#cfcfcf">
<tr>
<td align="center">
  <table width="100%" bgcolor="#ffffff" cellspacing=0 cellpadding=5>

   <tr>
   	<td>
	    <div class="copyright">
<script language="JavaScript">
<!-- Script Begin
function openCreditsWindow() {

	urlholder="../../language/<?php echo care2x_h(rawurlencode((string)($lang ?? ''))); ?>/<?php echo care2x_h(rawurlencode((string)($lang ?? ''))); ?>_credits.php?lang=<?php echo care2x_h(rawurlencode((string)($lang ?? ''))); ?>";
	creditswin=window.open(urlholder,"creditswin","width=500,height=600,menubar=no,resizable=yes,scrollbars=yes");

}
//  Script End -->
</script>


 <a href="http://www.care2x.org" target=_new>CARE2X ELCT Ver.2.05.3.9</a> :: <a href="../../legal_gnu_gpl.htm" target=_new> License</a> ::
 <a href=mailto:info@care2x.org>Contact</a>  :: <a href="../../language/en/en_privacy.htm" target="pp"> Our Privacy Policy </a> ::
 <a href="../../docs/show_legal.php?lang=<?php echo care2x_h(rawurlencode((string)($lang ?? ''))); ?>" target="lgl"> Legal </a> ::
 <a href="javascript:openCreditsWindow()"> Credits </a> ::.<br>

</div>
    </td>
   <tr>
  </table>
</td>
</tr>
</table>
					</td>

	</tr>

	</tbody>
 </table>
</BODY>
</HTML>
