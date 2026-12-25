<?php
if(!isset($notabs)||!$notabs){
	
	if($target=="entry")  $img='document-blue.gif'; //echo ''.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDAdmit','Admit'),'').'';
		else{ $img='document-gray.gif';}

	$smarty->assign('pbNew',createCssButton($LDAdmit,'medocs_start.php'.URL_APPEND.'&target=entry',array('title'=>$LDAdmit,'class'=>($target=="entry"?'care2x-btn-active':''))));

	$smarty->assign('pbSearch','<a href="medocs_data_search.php'.URL_APPEND.'&target=search">'.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDSearch','Search'),'',array('title'=>($LDSearch ?? ''),'class'=>($target=="search"?'care2x-btn-active':''))).'</a>');

}

if(!empty($subtitle)) $smarty->assign('subtitle','<font color="#fefefe" SIZE=3  FACE="verdana,Arial"><b>:: '.care2x_h($subtitle));
?>