<!-- Creates the tabs for the patient registration module  -->
<?php
$target = $target ?? '';
$LDDocument=$LDDocument ?? 'Document';
$all_depts=$all_depts ?? '';
if(!isset($notabs)||!$notabs){
?>
<!-- Tabs  -->
<tr>
<td colspan=3><?php if($target=="entry")  $img='document-blue.gif'; //echo ''.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDAdmit','Admit'),'').'';
								else{ $img='document-gray.gif';}
							echo'<a href="op-doku-start.php'.URL_APPEND.'&target=entry&dept_nr='.$dept_nr.'"><img '.createLDImgSrc($root_path,$img,'0').' alt="'.$LDDocument.'"'; if($cfg['dhtml'])echo'class="fadeOut" '; echo '></a>';
							echo '<a href="op-doku-search.php'.URL_APPEND.'&target=search&dept_nr='.$dept_nr.'&all_depts='.$all_depts.'">'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDSearch','Search'),'',array('title'=>($LDSearch ?? ''),'class'=>($target=="search"?'care2x-btn-active':''))).'</a>';
							if($target=="archiv") $img='arch-blu.gif'; //echo '<img '.createLDImgSrc($root_path,'arch-blu.gif','0').'  alt="'.$LDArchive.'">';
								else{$img='arch-gray.gif'; }
							echo '<a href="op-doku-archiv.php'.URL_APPEND.'&target=archiv&dept_nr='.$dept_nr.'"><img '.createLDImgSrc($root_path,$img,'0').' alt="'.$LDArchive.'" ';if($cfg['dhtml'])echo'class="fadeOut" '; echo '></a>';
						?></td>
</tr>
<?php
}
?>
<!--  Horizontal blue line below the tabs -->
<tr>
<td colspan=3  bgcolor=#00009c><img src="../../../gui/img/common/default/p.gif" border=0 width=1 height=5><?php
if(!empty($subtitle)) echo '<font color="#fefefe" SIZE=3  FACE="verdana,Arial"><b>:: '.$subtitle.'</b>';
?></td>
</tr>

