<!-- Creates the tabs for the patient registration module  -->
<?php
if(!isset($notabs)||!$notabs){
?>
<!-- Tabs  -->
<tr>
<td colspan=3>
<?php 
	echo '<a href="upload_person_search.php'.URL_APPEND.'&target=search">'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDSearch','Search'),'',array('title'=>($LDSearch ?? ''),'class'=>($target=="search"?'care2x-btn-active':''))).'</a>';
?>
</td>
</tr>
<?php
}
?>
<!--  Horizontal blue line below the tabs -->
<tr>
<td class="wardlisttitlerow"><img src="../../../../gui/img/common/default/p.gif" border=0 width=1 height=5></td>
</tr>

