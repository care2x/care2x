<?php
require_once('./roots.php');
require_once($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/*
CARE2X Integrated Information System Deployment 2.1 - 2004-10-02 for Hospitals and Health Care Organizations and Services
Copyright (C) 2002,2003,2004,2005  Elpidio Latorilla & Intellin.org

GNU GPL. For details read file "copy_notice.txt".
*/
define('LANG_FILE','editor.php');
$local_user='ck_editor_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');

/* Set navigation paths for this page*/
$thisfile=basename(__FILE__);
$breakfile=$root_path.($_SESSION['sess_file_break'] ?? '').URL_APPEND;

if(($_SESSION['sess_file_return'] ?? '')==$thisfile) $returnfile='start_page.php'.URL_APPEND;
    else $returnfile=$root_path.($_SESSION['sess_file_return'] ?? '').URL_APPEND;

/* Set the new return file for the preview page */
$_SESSION['sess_file_return']=$thisfile;

$_SESSION['sess_file_forward']='headline-read.php';

$title= ($_SESSION['sess_title'] ?? '');
?>
<?php html_rtl($lang); ?>
<head>
<?php echo setCharSet(); ?>
<title></title>

<script language="javascript">
function chkForm(d)
{
	if((d.artopt[0].checked)||(d.artopt[1].checked)||(d.artopt[2].checked)) return true;
		else return false;
}
</script>

<?php require($root_path.'include/core/inc_css_a_hilitebu.php'); ?>

</head>
<body>
<form name="selectform" method="get" action="headline-edit.php" onSubmit="return chkForm(this)">
<FONT  SIZE=6 COLOR="#cc6600">
<b><?php echo $title ?></b></FONT>
<hr>
<table border=0>
  <tr>
    <td><img <?php echo createMascot($root_path,'mascot1_r.gif','0') ?>></td>
    <td colspan=2><FONT  SIZE=5 COLOR="#000066"><?php echo $LDWhereTo ?></font><p>
			<?php echo $LDPlsSelect ?></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td bgcolor="ccffff"><p><br>
<!-- 		&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $LDArticle1 ?><br>
		<input type="hidden" name="artopt" value="">
 -->
 		<input type="radio" name="artopt" value="1"> <a href="#" onClick="document.selectform.artopt[0].checked=true"><?php echo $LDArticle1 ?></a><br>
 		<input type="radio" name="artopt" value="2"> <a href="#" onClick="document.selectform.artopt[1].checked=true"><?php echo $LDArticle2 ?></a><br>
    	<input type="radio" name="artopt" value="3"> <a href="#" onClick="document.selectform.artopt[2].checked=true"><?php echo $LDArticle3 ?></a><br><p>
  </td>
    <td><img <?php echo createLDImgSrc($root_path,'headline.jpg') ?>></td>
  </tr>
  <tr>
    <td>
		<a href="<?php echo $returnfile ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDBack','Back'),''); ?></a>
	</td>
    <td >
<?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDContinue','Continue')); ?>
  </td>
    <td align=right >
		<a href="<?php echo $breakfile ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel'),''); ?></a>
 </td>
  </tr>
</table>
<input type="hidden" name="sid" value="<?php echo $sid ?>">
<input type="hidden" name="lang" value="<?php echo $lang ?>">
<input type="hidden" name="title" value="<?php echo $title ?>">
<p>
<?php
require($root_path.'include/core/inc_load_copyrite.php');
?>
</form>
</body>
</html>
