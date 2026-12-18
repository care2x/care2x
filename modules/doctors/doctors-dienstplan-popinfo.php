<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
$pinfo = $pinfo ?? array();
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2002,2003,2004,2005 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/
define('LANG_FILE','doctors.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');

require_once($root_path.'include/care_api_classes/class_personell.php');
$pers_obj=new Personell;
$nr = $nr ?? '';
$person=$pers_obj->getPersonellInfo($nr);
if(!is_array($person)) $person=array();

require_once($root_path.'include/care_api_classes/class_department.php');
$dept_obj=new Department;
$dept=$dept_obj->getPhoneInfo((int)($dept_nr ?? 0));
if(!is_array($dept)) $dept=array();

require_once($root_path.'include/care_api_classes/class_globalconfig.php');
$glob_obj=new GlobalConfig($GLOBAL_CONFIG);
$glob_obj->getConfig('person_%');
/* Check whether config foto path exists, else use default path */
$default_photo_path='uploads/photos/registration';
$photo_filename=($person['photo_filename'] ?? '');
$photo_path = (!empty($GLOBAL_CONFIG['person_photo_path']) && is_dir($root_path.$GLOBAL_CONFIG['person_photo_path'])) ? $GLOBAL_CONFIG['person_photo_path'] : $default_photo_path;
require_once($root_path.'include/core/inc_photo_filename_resolve.php');
?>
<?php html_rtl($lang); ?>
<HEAD>
<?php echo setCharSet(); ?>
<TITLE><?php echo $LDInfo4Duty ?></TITLE>

<script language="javascript">

function closethis()
{
	window.opener.focus();
	window.close();
}

</script>

<STYLE type=text/css>
div.box { border: double; border-width: thin; width: 100%; border-color: black; }
</style>

</HEAD>
<BODY  bgcolor="#abcdef" TEXT="#000000" LINK="#0000FF" VLINK="#800080" onLoad="if (window.focus) window.focus()"  >

<font face=verdana,arial size=5 color=maroon>
<b>
<?php
echo care2x_h(ucfirst((string)($person['name_last'] ?? ''))).', '.care2x_h(ucfirst((string)($person['name_first'] ?? '')));
?>
</b>
<img <?php echo $img_source; ?> align="right">
</font>
<p>

<table border=0 >
<tr>
<td bgcolor=#ffffcc><img <?php echo createComIcon($root_path,'authors.gif','0','',FALSE) ?>>&nbsp;<font face=verdana,arial size=2 ><?php echo $LDContactInfo ?><br></font>
</td>
</tr>
<tr>
<td><UL><font face=verdana,arial size=2 ><b><?php echo $LDBeeper ?>:</b><font color=red> <?php echo care2x_h($person['funk1'] ?? ''); ?><br>
<font color=navy><b><?php echo $LDPhone ?>:</b> <?php echo care2x_h($person['inphone1'] ?? ''); ?><br></font></ul>
</td>
</tr>
<tr>
<td bgcolor=#ffffcc><img <?php echo createComIcon($root_path,'listen-sm-legend.gif','0','',FALSE) ?>>&nbsp;<font face=verdana,arial size=2 ><?php echo $LDOnCallContactInfo ?><br></font>
</td>
</tr>
<tr>
<td><UL><font face=verdana,arial size=2 ><b><?php echo $LDBeeper ?>:</b><font color=red> <?php echo care2x_h($dept['funk1'] ?? ''); ?>
<br>
<font color=navy><b><?php echo $LDPhone ?>:</b> <?php echo care2x_h($dept['inphone1'] ?? ''); ?><br></font></ul>
</td>
</tr>

<!-- Temporary deactivated

 <tr>
<td bgcolor=#ffffcc><img <?php echo createComIcon($root_path,'warn.gif') ?>>&nbsp;<font face=verdana,arial size=2 ><b><?php echo $LDMoreInfo ?></b><br></font>
</td>
</tr>


<tr>
<td><font face=verdana,arial size=2 ><?php echo care2x_h($pinfo["info"] ?? ''); ?></font>
</td>
</tr>
 -->
</table>
<p>

<a href="javascript:closethis()"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>

</BODY>

</HTML>
