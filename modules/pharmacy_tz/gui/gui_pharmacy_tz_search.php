<?php
$number_of_search_results = $number_of_search_results ?? '';
?><!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 3.0//EN" "html.dtd">
<HTML>
<HEAD>
 <TITLE><?php echo $LDPharmacyDBSearch; ?> - </TITLE>
<meta name="Description" content="Hospital and Healthcare Integrated Information System - CARE2x">
<meta name="Author" content="Elpidio Latorilla">
<meta name="Generator" content="various: Quanta, AceHTML 4 Freeware, NuSphere, PHP Coder">
 <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<script src="../dental/JQ.js" language="javascript"></script>
<script src="../dental/dental_filling_.js" language="javascript"></script>
<script language="javascript" >
<!--
function gethelp(x,s,x1,x2,x3,x4){
	if (!x) x="";
	urlholder="../../main/help-router.php<?php echo URL_APPEND; ?>&helpidx="+x+"&src="+s+"&x1="+x1+"&x2="+x2+"&x3="+x3+"&x4="+x4;
	if(window.care2xOpenHelpModal){care2xOpenHelpModal(urlholder);}else{var _hs=document.createElement('script');_hs.src=(urlholder.indexOf('main/help-router.php')>=0)?urlholder.replace(/main\/help-router\.php.*/,'js/care2x-help-modal.js'):urlholder.replace(/help-router\.php.*/,'../js/care2x-help-modal.js');_hs.onload=function(){care2xOpenHelpModal(urlholder);};_hs.onerror=function(){window.open(urlholder,"helpwin","width=790,height=540,menubar=no,resizable=yes,scrollbars=yes");};document.head.appendChild(_hs);}
}

function sendQest(i){
	var d = document.getElementById('itemx'+i);

	if (d.checked){
		xtarget = 'nav'+i;
		navigate('&D=1'+'&Q='+encodeURIComponent(i)+'&care2x_csrf_token='+encodeURIComponent(<?php echo json_encode(care2x_csrf_token(),JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>),'./pharmacy_tz_item_swapper.php');
	}
	else{
		xtarget = 'nav'+i;
		navigate('&D=0'+'&Q='+encodeURIComponent(i)+'&care2x_csrf_token='+encodeURIComponent(<?php echo json_encode(care2x_csrf_token(),JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>),'./pharmacy_tz_item_swapper.php');
	}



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

/* customized by dennis.mollel@yahoo.com Nov-2010*/
.redd{color:#FF0000 !important;}
.b{border-bottom:1px dotted #cccccc; padding:10px;}
.l{border-left:1px dotted #cccccc;}
.t{border-top:1px dotted #cccccc;}
.r{border-right:1px dotted #cccccc;}

#hovv:hover{background:#ccffcc !important;}

</style>
<script language="JavaScript">
<!--
function popPic(pid,nm){
 if(pid!="") regpicwindow = window.open("../../main/pop_reg_pic.php?sid=<?php echo care2x_h(rawurlencode((string)($sid ?? '')))."&lang=".care2x_h(rawurlencode((string)($lang ?? '')));?>&pid="+pid+"&nm="+nm,"regpicwin","toolbar=no,scrollbars,width=180,height=250");
}
// -->
</script>
</HEAD>
<BODY bgcolor=#ffffff link=#000066 alink=#cc0000 vlink=#000066 onLoad="document.suchform.keyword.select()" >
<table width=102% border=0 cellspacing=0 height=10%>
  <tbody class="main">

	<tr>
		<td  valign="top" align="middle" height="35">
<table cellspacing="0"  class="titlebar" border=0>
 <tr valign=top  class="titlebar" >
  <td bgcolor="#99ccff" >
    &nbsp;&nbsp;<font color="#330066"><?php echo $LDPharmacyDBSearch; ?></font>
       </td>
  <td bgcolor="#99ccff" align=right><a
   href="pharmacy_tz.php<?php echo URL_APPEND; ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDBack','Back'),''); ?></a><a
   href="javascript:gethelp('pharmacy_product_edit.php','Pharmacy :: My Product Catalog :: Search')"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDHelp','Help'),'',array('class'=>'care2x-btn-titlebar')); ?></a><a
   href="pharmacy_tz_product_catalog.php" ><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>  </td>

 </tr>
 </table>		</td>
	</tr>

	<tr>

      <td height="321" valign=top bgcolor=#ffffff> <ul>
          <p> <br>
          <form action="pharmacy_tz_search.php" method="get" name="suchform" >
            <table border=0 cellspacing=2 cellpadding=3>
              <tr bgcolor=#ffffdd>
                <td colspan=2> <FONT color="#800000"><?php echo $LDSearchWordPrompt; ?></font> <br> <p> </td>
              </tr>
              <tr bgcolor=#ffffdd>
                <td align=right><?php echo $LDSearchKeyword; ?></td>
                <td> <input type="text" name="keyword" value="<?php echo care2x_h($keyword ?? '');?>" size=40 maxlength=40>
                    <select name="category" size="1">
				      <?php echo $classfication_options;?>
				    </select>
                </td>
              </tr>
              <tr>
                <td>&nbsp; </td>
                <td align=right>
					<input type="submit" value="Search" >
				</td>
              </tr>
            </table>
          </form>
          <?php if ($number_of_search_results>0) { ?>
          <p><?php echo $LDFound; ?> <?php echo $number_of_search_results;?><?php echo $LDRecordsThatFit; ?> </p>
          <table width="70%" border="0" bgcolor=#ffffdd align="center"  style='border:1px dotted #cccccc;'>
            <tr style="font-weight:bold !important;">
              <td nowrap class="b r" width="10%" height:'10px'><?php echo $LDItemNumber; ?></td>
	      	  <td nowrap class="b r" width="10%"><?php echo $LDPartCode; ?></td>
              <td nowrap class="b r" width="30%"><?php echo $LDItemDesc; ?></td>
              <td nowrap class="b r" width="10%"><?php echo $LDItemClass; ?>n</td>
              <td nowrap class="b r" width="8%"><?php echo $LDUnitPrice; ?></td>
              <td nowrap class="b r" width="5%"><?php echo $LDHitMatch; ?></td>
              <td nowrap class="b r" width="5%"><?php echo $LDShow; ?></td>
              <td nowrap class="b r" width="5%"><?php echo $LDEdit; ?></td>
              <td nowrap class="b r" width="5%"><?php echo $LDdelete; ?></td>
              <td nowrap class="b" width="5%"><?php echo $LDHideThis; ?></td>
            </tr>
            <?php
              echo $http_buffer; ?>
          </table>
          <?php } else { ?>
          <p><?php echo $LDSorryNoItems; ?>  <?php echo care2x_h($keyword ?? '');?>.
          </p>
          <?php } ?>
          <hr>
          <form action="pharmacy_tz_product_catalog.php" method="post">
            <input type="hidden" name="sid" value="<?php echo care2x_h($sid ?? '');?>">
            <?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel')); ?>
          </form>
        </ul>

		</td>
	</tr>

		<tr valign=top >

      <td bgcolor=#ffffff>
<hr> </td>

	</tr>

	</tbody>
 </table>

<p>&nbsp;</p>
</BODY>
</HTML>
