<!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 3.0//EN" "html.dtd">
<HTML>
<HEAD>
 <TITLE> - </TITLE>
 <meta name="Description" content="Hospital and Healthcare Integrated Information System - CARE2x">
<meta name="Author" content="Robert Meggle">
<meta name="Generator" content="various: Quanta, AceHTML 4 Freeware, NuSphere, PHP Coder">
 <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

  	<script language="javascript" >
<!-- 
function gethelp(x,s,x1,x2,x3,x4)
{
	if (!x) x="";
	urlholder="../../main/help-router.php<?php echo URL_APPEND; ?>&helpidx="+x+"&src="+s+"&x1="+x1+"&x2="+x2+"&x3="+x3+"&x4="+x4;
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

 if(pid!="") regpicwindow = window.open("../../main/pop_reg_pic.php?sid=<?php echo care2x_h($sid ?? '')."&lang=".care2x_h($lang ?? 'en');?>&pid="+pid+"&nm="+nm,"regpicwin","toolbar=no,scrollbars,width=180,height=250");

}
// -->
</script>

  	<script language="javascript">
	
	
<!--
function closewin()
{
	location.href='../../main/landing.php?sid=<?php echo care2x_h($sid ?? '')."&lang=".care2x_h($lang ?? 'en');?>';
}


function open_drug_services() {
	urlholder="<?php echo $root_path;?>/modules/pharmacy_tz/pharmacy_tz_pending_prescriptions.php<?php echo URL_APPEND; ?>&target=search&task=newprescription&back_path=billing";
	patientwin=window.open(urlholder,"Ziel","width=750,height=550,status=yes,menubar=no,resizable=yes,scrollbars=yes");
	patientwin.moveTo(0,0);
	patientwin.resizeTo(screen.availWidth,screen.availHeight);
}
function open_lab_request(){
	urlholder="<?php echo $root_path;?>modules/laboratory/labor_test_request_pass.php?<?php echo URL_APPEND; ?>&target=chemlabor&user_origin=bill";
	patientwin=window.open(urlholder,"Ziel","width=750,height=550,status=yes,menubar=no,resizable=yes,scrollbars=yes");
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
    &nbsp;&nbsp;<font color="#330066">Stock</font>

       </td>
  <td bgcolor="#99ccff" align=right><a
   href="javascript:window.history.back()"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDBack','Back'),''); ?></a><a
   href="javascript:gethelp('submenu1.php','Pharmacy')"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDHelp','Help'),'',array('class'=>'care2x-btn-titlebar')); ?></a><a
   href="stock_main_menu.php" ><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>  </td>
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
                        <td align=center><img src="../../gui/img/common/default/showdata.gif" border=0></td>
                        <TD class="submenu_item"><nobr><a href="purchase_items_step1.php">Purchase Items</a></nobr></TD>
                        <TD>Purchase new items from suppliers</TD>
                      </tr>
                      <TR> 
                        <td align=center><img src="../../gui/img/common/default/waiting.gif" border=0></td>
                        <TD class="submenu_item"><nobr><a href="receive_items_step1.php">Receive Items</a></nobr></TD>
                        <TD>To put incoming shipments into stock</TD>
                      </tr>
                      <TR> 
                        <td height="26" align=center><img src="../../gui/img/common/default/common_infoicon.gif" border=0 width="16" height="16"></td>
                        <TD class="submenu_item"><nobr><a href="manage_stock_status.php">Manage stock</a></nobr></TD>
                        <TD>Inventory and more</TD>
                      </tr>
                      <TR> 
                        <td align=center><img src="../../gui/img/common/default/xchange.gif" border=0></td>
                        <TD class="submenu_item"><nobr><a href="assignments_step1.php">Assignments</a></nobr></TD>
                        <TD>Transfer items between stocks (not implemented yet)</TD>
                      </tr>

                      <TR  height=1> 
                        <TD colSpan=3 class="vspace"><IMG height=1 src="../../gui/img/common/default/pixel.gif" width=5></TD>
                      </TR>
                      <TR> 
                        <td height="26" align=center><img src="../../gui/img/common/default/hammer.gif" border=0 width="16" height="16"></td>
						<TD class="submenu_item"><nobr><a href="#"><i><s>Manage Druglist</s></i></a></nobr></TD>
                        <TD><s>Insert/Edit/Delete basic druglist data</s></TD>
                      </tr>
                      <TR> 
                        <td height="26" align=center><img src="../../gui/img/common/default/patdata.gif" border=0 width="16" height="16"></td>
						<TD class="submenu_item"><nobr><a href="manage_dealers.php<?php echo URL_APPEND; ?>">Manage Dealers</a></nobr></TD>
                        <TD>Insert/Edit/Delete dealer lists</TD>
                      </tr>
                      <TR> 
                        <td height="26" align=center><img src="../../gui/img/common/default/settings_tree.gif" border=0 width="16" height="16"></td>
                       <TD class="submenu_item"><nobr><a href="setup.php" >Stock setup</a></nobr></TD>
						
						<TD>Manage basic stock info like behaviour</TD>
                      </tr>

                    </TBODY>
                  </TABLE>
				</TD>
			</TR>
			</TBODY>
			</TABLE>

			<p>
			<a href="../../main/landing.php?ntid=false&lang=<?php echo care2x_h($lang ?? 'en'); ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>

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

	urlholder="../../language/<?php echo care2x_h($lang ?? 'en'); ?>/<?php echo care2x_h($lang ?? 'en'); ?>_credits.php?lang=<?php echo care2x_h($lang ?? 'en'); ?>";
	creditswin=window.open(urlholder,"creditswin","width=500,height=600,menubar=no,resizable=yes,scrollbars=yes");

}
//  Script End -->
</script>

	
 <a href="http://www.care2x.org" target=_new>CARE2X ELCT Ver.2.05.3.9</a> :: <a href="../../legal_gnu_gpl.htm" target=_new> License</a> ::
 <a href=mailto:info@care2x.org>Contact</a>  :: <a href="../../language/en/en_privacy.htm" target="pp"> Our Privacy Policy </a> ::
 <a href="../../docs/show_legal.php?lang=<?php echo care2x_h($lang ?? 'en'); ?>" target="lgl"> Legal </a> ::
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