<?php
# Creates the tabs for the personnel administration module 
if(!isset($notabs)||!$notabs){

	if($target=='person_reg') $tab_bot_line='reg_div';
		else $tab_bot_line='adm_div';
?>

<!-- Tabs  -->
<tr>
<td colspan=3><?php if($target=="personell_reg") $img='add_employee_blue.gif';
								else{ $img='add_employee_gray.gif'; }
							echo createCssButton($LDEnterNewEmployment,'personell_register.php'.URL_APPEND.'&target=personell_reg',array('class'=>($target=="personell_reg"?'care2x-btn-active':'')));
							echo createCssButton(care2xLangLabel($root_path,$lang,'personell','LDSearchPersonell','Search an employee'),'personell_search.php'.URL_APPEND.'&target=personell_search',array('class'=>($target=="personell_search"?'care2x-btn-active':''),'title'=>$LDFindPersonell));
							echo createCssButton(care2xLangLabel($root_path,$lang,'stdpass','LDListAll','List all'),'personell_listall.php'.URL_APPEND.'&target=personell_listall',array('class'=>($target=="personell_listall"?'care2x-btn-active':''),'title'=>$LDFindPersonell));
							echo '<img src="'.$root_path.'gui/img/common/default/pixel.gif" width=20>';
							if($target=="person_reg")  $img='register_green.gif'; //echo ''.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDAdmit','Admit'),'').'';
								else{ $img='register_gray.gif';}
							echo createCssButton($LDRegNewPerson,'person_register.php'.URL_APPEND.'&target=person_reg',array('class'=>($target=="person_reg"?'care2x-btn-active':'')));
							?></td>
</tr> 
<?php
}
?>
<!--  Horizontal  line below the tabs -->
<tr>
<td colspan=3  class="<?php echo $tab_bot_line; ?>"><img src="../../../../gui/img/common/default/p.gif" border=0 width=1 height=5><?php
if(!empty($subtitle)) echo '<font color="#fefefe" SIZE=3><b>:: '.$subtitle.'</b>';
if(isset($current_employ) && $current_employ) echo '<font color="white"> <img '.createComIcon($root_path,'warn.gif','0','absmiddle').'> <b>'.$LDPersonIsEmployed.'</b></font>';
?></td>
</tr>

