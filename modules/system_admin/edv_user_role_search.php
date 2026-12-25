<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
$LDActualAccessRoles = $LDActualAccessRoles ?? '';
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2002,2003,2004,2005 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/
$lang_tables[] = 'access.php';
define('LANG_FILE','edp.php');
$local_user='ck_edv_user';

require_once($root_path.'include/core/inc_front_chain_lang.php');
/**
* The following require loads the access areas that can be assigned for
* user permissions.
*/
require($root_path.'include/core/inc_accessplan_areas_functions.php');

require_once($root_path.'include/core/inc_config_color.php');

$breakfile='edv.php?sid='.$sid.'&lang='.$lang;
$returnfile=basename((string)($_SESSION['sess_file_return'] ?? 'edv_user_role_edit.php')).URL_APPEND;
$mode=$mode ?? '';
$name=is_scalar($name ?? '') ? (string)$name : '';
$rows=0;
$ergebnis=false;
$_SESSION['sess_file_return']=basename(__FILE__);

$thisfile=basename(__FILE__);

if($mode=='search') {
	/* Bound LIKE prefix search; wildcards in the keyword are
	   escaped so they match literally. */
	$like=str_replace(array('\\','%','_'),array('\\\\','\\%','\\_'),(string)$name).'%';
	$ergebnis=$db->Execute('SELECT * FROM care_user_roles WHERE role_name LIKE ?',array($like));
	$rows=$ergebnis ? $ergebnis->RecordCount() : 0;
}

?>

<?php html_rtl($lang); ?>
<HEAD>
<?php echo setCharSet(); ?>
<?php
require($root_path.'include/core/inc_css_a_hilitebu.php');
?>
<script language="javascript">
<!--

function gethelp(x,s,x1,x2,x3)
{
	if (!x) x="";
	urlholder="<?php echo $root_path; ?>main/help-router.php<?php echo URL_REDIRECT_APPEND ?>&helpidx="+x+"&src="+s+"&x1="+x1+"&x2="+x2+"&x3="+x3;
	if(window.care2xOpenHelpModal){care2xOpenHelpModal(urlholder);}else{var _hs=document.createElement('script');_hs.src=(urlholder.indexOf('main/help-router.php')>=0)?urlholder.replace(/main\/help-router\.php.*/,'js/care2x-help-modal.js'):urlholder.replace(/help-router\.php.*/,'../js/care2x-help-modal.js');_hs.onload=function(){care2xOpenHelpModal(urlholder);};_hs.onerror=function(){window.open(urlholder,"helpwin","width=790,height=540,menubar=no,resizable=yes,scrollbars=yes");};document.head.appendChild(_hs);}
}
// -->
</script>
</HEAD>

<BODY topmargin=0 leftmargin=0 marginheight=0 marginwidth=0 bgcolor=<?php echo care2x_h($cfg['bot_bgcolor'] ?? '');?> onLoad="document.searchwin.name.select()">


<FONT    SIZE=-1  FACE="Arial">

<P>


<table width=100% border=0 cellspacing=0>
<tr>
<td bgcolor="<?php echo care2x_h($cfg['top_bgcolor'] ?? ''); ?>" height="45"><FONT  COLOR="<?php echo care2x_h($cfg['top_txtcolor'] ?? ''); ?>"  SIZE=+2  FACE="Arial">
<STRONG> <?php echo "$LDEDP - $LDActualAccessRoles - $LDSearch" ?></STRONG></FONT></td>
<td bgcolor="<?php echo care2x_h($cfg['top_bgcolor'] ?? ''); ?>" height="10" align=right>
<?php if(!empty($cfg['dhtml']))echo'<a href="'.$returnfile.'">'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDBack','Back'),'').'';?></a>
<a href="javascript:gethelp('')"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDHelp','Help'),'',array('class'=>'care2x-btn-titlebar')); ?></a><a href="<?php echo $breakfile;?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a></td>
</tr>
<tr>
<td bgcolor=<?php echo care2x_h($cfg['body_bgcolor'] ?? '');?> colspan=2>

<p><br>
<ul>

<?php if(($mode=='search')&&($rows))
{
 echo '
				<table border=0 bgcolor="#999999" cellpadding=0 cellspacing=0>
				<tr><td>
				<table border="0" cellpadding="5" cellspacing="1">';
        echo '
					<tr bgcolor="#dddddd" background="'.$root_path.'gui/img/common/default/tableHeaderbg3.gif">';
		echo "
					<td colspan=8><FONT SIZE=1  FACE=verdana,Arial color=\"#800000\"><b>$LDActualAccessRoles</b></td>";
        echo "
					</tr>";
        echo '
					<tr bgcolor="#dfdfdf">';
		for($i=0;$i<sizeof($LDRoleIndex);$i++)
			echo "
			<td><FONT    SIZE=1  FACE=verdana,Arial><b>".$LDRoleIndex[$i]."</b></td>";
            echo "</tr>";

		while ($ergebnis && ($zeile=$ergebnis->FetchRow())) {
			 echo '
						<tr  bgcolor="#efefef">';
			echo "
						<td><FONT    SIZE=1  FACE=Arial>".care2x_h($zeile['role_name'] ?? '')."</td>\n";

			echo "
						</td>\n <td><FONT    SIZE=1  FACE=Arial>";
			/* Display the permitted areas */

			$area=explode(' ',(string)($zeile['permission'] ?? ''));
			for($j=0;$j<sizeof($area);$j++) if(isset($area_opt[$area[$j]])) echo $area_opt[$area[$j]].'<br>';
            echo "
					<td>
					<a href=\"edv_user_role_edit.php?sid=".care2x_h($sid)."&lang=".care2x_h(rawurlencode((string)$lang))."&mode=edit&id=".(int)$zeile['id']."\" title=\"$LDChange\"> $LDInitChange</a> \n
					<a href=\"edv_user_role_delete.php?sid=".care2x_h($sid)."&lang=".care2x_h(rawurlencode((string)$lang))."&itemname=".(int)$zeile['id']."\" title=\"$LDDelete\">	$LDInitDelete</a>
					</td>";
			echo "</tr>";
        };
        echo "
					</table>
				</td></tr>
				</table>";
}
?>

<form method="post" action="<?php echo $thisfile; ?>" name="searchwin">
<table  border=1 cellpadding="20">
<tr>
<td bgcolor="#ffffdd"><font face=verdana,arial size=2 color=#800000>
<p>
<b><?php echo $LDKeywordPrompt ?></b><p>

<table border="0" cellpadding="5" cellspacing="1">
<tr>
<td><font face=verdana,arial size=2 color=#000080><?php echo "$LDRoleStartsWith" ?>:<br>
<input type="text" name="name" size=25 maxlength=40 value="<?php echo care2x_h($name) ?>">
</td>
</tr>

<tr><td><?php echo createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSearch','Search')); ?>
		</td>
</tr>
</table>
<input type="hidden" name="sid" value="<?php echo care2x_h($sid);?>">
<input type="hidden" name="lang" value="<?php echo care2x_h($lang);?>">
<input type="hidden" name="mode" value="search">

</form>
</ul>
</td>
</tr>
</table>

<p>

</td>
</tr>
</table>
<br>

<FORM  method=get action="<?php echo $breakfile;?>" >
<input type="hidden" name="sid" value="<?php echo care2x_h($sid);?>">
<input type="hidden" name="lang" value="<?php echo care2x_h($lang);?>">
<INPUT type="submit"  value="<?php echo $LDCancel ?>"></FORM>
<p>

<?php
require($root_path.'include/core/inc_load_copyrite.php');
?>


</FONT>


</BODY>
</HTML>
