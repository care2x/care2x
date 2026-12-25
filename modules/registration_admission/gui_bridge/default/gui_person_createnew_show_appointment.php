<?php

if(!$death_date || $death_date == DBF_NODATE){

	$smarty->assign('sPromptLink','<div class="warnprompt">'.createCssButton($LDScheduleNewAppointment,$thisfile.URL_APPEND.'&target='.rawurlencode((string)($target ?? '')).'&mode=new',array('class'=>'care2x-option-ajax-link')).'</div>');
}

?>
