<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System version deployment 1.1 (mysql) 2004-01-11
* GNU General Public License
* Copyright 2002,2003,2004,2005 Elpidio Latorilla
* , elpidio@care2x.org
*
* See the file "copy_notice.txt" for the licence notice
*/
$lang_tables=array('personell.php','edp.php');
define('LANG_FILE','aufnahme.php');
$local_user='ck_edv_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');
require_once($root_path.'include/core/inc_date_format_functions.php');

$toggle=0;
$breakfile= 'edv_user_access_edit.php'.URL_APPEND.'&target='.rawurlencode((string)($target ?? ''));
$linecount=0;
$ergebnis=false;
 /* Set color values for the search mask */
$searchmask_bgcolor='#f3f3f3';
$searchprompt=$LDEntryPrompt;
$entry_block_bgcolor='#fff3f3';
$entry_border_bgcolor='#6666ee';
$entry_body_bgcolor='#ffffff';

if(!isset($searchkey) || !is_scalar($searchkey)) $searchkey='';
if(!isset($mode)) $mode='';

//$db->debug=1;

if(($mode=='search')and($searchkey)){
	/* Search employees (care_personell + care_person), not only
	   existing care_users accounts: employees without an account
	   must be findable so one can be created for them (audit #11).
	   care_users.staff_nr links an account to its personell row. */
	$suchwort=trim((string)$searchkey);
	$numeric=is_numeric($suchwort) ? 1 : 0;

	$GLOBAL_CONFIG=array();
	require_once($root_path.'include/care_api_classes/class_globalconfig.php');
	$glob_obj=new GlobalConfig($GLOBAL_CONFIG);
	$glob_obj->getConfig('personell_nr_adder');
	$pnr_adder=(int)($GLOBAL_CONFIG['personell_nr_adder'] ?? 0);

	$sql="SELECT ps.nr AS nr, p.name_last, p.name_first, p.date_birth, u.login_id
		FROM care_personell AS ps
		INNER JOIN care_person AS p ON p.pid=ps.pid
		LEFT JOIN care_users AS u ON u.staff_nr=ps.nr
		WHERE (ps.is_discharged=0 OR ps.is_discharged='') AND ";
	if($numeric){
		$sql.="ps.nr=? ";
		$params=array((int)$suchwort);
	}else{
		$like=str_replace(array('\\','%','_'),array('\\\\','\\%','\\_'),$suchwort).'%';
		$sql.="(p.name_last LIKE ? OR p.name_first LIKE ?) ";
		$params=array($like,$like);
	}
	$sql.="ORDER BY p.name_last, p.name_first";

	if($ergebnis=$db->Execute($sql,$params)){
		$linecount=$ergebnis->RecordCount();
		if(($linecount==1) && $numeric){
			$zeile=$ergebnis->FetchRow();
			if(!empty($zeile['login_id'])){
				$append='&mode=edit&userid='.rawurlencode((string)$zeile['login_id']);
			}else{
				$append='&is_employee=1&personell_nr='.(int)$zeile['nr']
					.'&username='.rawurlencode(trim(($zeile['name_first'] ?? '').' '.($zeile['name_last'] ?? '')))
					.'&userid='.rawurlencode(strtr((string)($zeile['name_last'] ?? ''),' ','_'));
			}
			header("location:edv_user_access_edit.php".URL_REDIRECT_APPEND.$append);
			exit;
		}
	}else{echo "<p>$LDDbNoRead";};
}else{
	$mode='';
}

# Start Smarty templating here
 /**
 * LOAD Smarty
 */
 # Note: it is advisable to load this after the inc_front_chain_lang.php so
 # that the smarty script can use the user configured template theme

 require_once($root_path.'gui/smarty_template/smarty_care.class.php');
 $smarty = new smarty_care('system_admin');

# Title in toolbar
 $smarty->assign('sToolbarTitle',"$LDPersonellData :: $LDSearch");

 # hide return button
 $smarty->assign('pbBack',FALSE);

# href for help button
 $smarty->assign('pbHelp',"javascript:gethelp('employee_search.php')");

 # href for close button
 $smarty->assign('breakfile',$breakfile);

 # Window bar title
 $smarty->assign('sWindowTitle',"$LDPersonellData :: $LDSearch");

 # Body onLoad Javascript
 $smarty->assign('sOnLoadJs','onLoad="document.searchform.searchkey.select()"');

 # Buffer page output

 ob_start();

?>

<ul>

<table border=0 cellpadding=10 bgcolor="<?php echo $entry_border_bgcolor ?>">
	<tr>
		<td>
	   <?php

            include($root_path.'include/core/inc_patient_searchmask.php');

	   ?>
		</td>
	</tr>
</table>


<p>
<a href="<?php  echo $breakfile; ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDCancel','Cancel'),''); ?></a>
<p>

<?php
if($mode=='search'){

	if(!$linecount) $linecount=0;

	echo '<hr width=80% align=left><p>'.str_replace("~nr~",$linecount,$LDSearchFound).'<p>';

	if ($linecount) {

		/* Load the common icons & images */
		$img_options=createCssButton(care2xLangLabel($root_path,$lang,'actions','LDOk','OK'),'',array('title'=>($alt ?? '')));
		$img_status=createComIcon($root_path,'redflag.gif');
		$bg_skin=createBgSkin($root_path,'tableHeaderbg.gif');

?>
		<table border=0 cellpadding=2 cellspacing=1>
		<tr class="wardlisttitlerow">
		<td><b><?php echo $LDStatus; ?></b></td>
		<td><b><?php echo $LDPersonellNr; ?></b></td>
		<td><b><?php echo $LDLastName; ?></td>
		<td><b><?php echo $LDFirstName; ?></td>
		<td><b><?php echo $LDBday; ?></td>
		<td><b><?php echo $LDOptions; ?></td>
		</tr>

<?php
		while($ergebnis && ($zeile=$ergebnis->FetchRow())){

			echo "<tr class=";
			if($toggle) { echo '"wardlistrow2">';} else {echo '"wardlistrow1">';};
			$toggle=!$toggle;

			echo'<td align="center">&nbsp;';
			if(!empty($zeile['login_id'])){
				echo '<img '.$img_status.'>';
				$mode='edit';
				$alt=$LDEdit;
				$append='&mode=edit&userid='.rawurlencode((string)$zeile['login_id']);
			}else{
				$mode='';
				$alt=$LDCreate;
				$append='&is_employee=1&personell_nr='.(int)$zeile['nr'].'&username='.rawurlencode(trim(($zeile['name_first'] ?? '').' '.($zeile['name_last'] ?? ''))).'&userid='.rawurlencode(strtr((string)($zeile['name_last'] ?? ''),' ','_'));
			}
			echo "</td>";

			echo"<td>";
			echo '&nbsp;'.((int)$zeile['nr']+($pnr_adder ?? 0));
			echo "</td>";
			echo"<td>";
			echo "&nbsp;".care2x_h(ucfirst((string)($zeile['name_last'] ?? '')));
			echo "</td>";
			echo "<td>&nbsp;".care2x_h(ucfirst((string)($zeile['name_first'] ?? '')))."</td>";
			echo "<td>&nbsp;".care2x_h(formatDate2Local($zeile['date_birth'] ?? '',$date_format ?? 'Y-m-d'))."</td>";
/*			echo"<td>";
			echo "&nbsp;".@formatDate2Local($zeile['date_birth'],$date_format);
			echo "</td>";*/

			echo '
				<td>&nbsp;
					<a href="edv_user_access_edit.php'.URL_APPEND.$append.'">
					'.$img_options.'</a>&nbsp;';

			$barcode_nr=(int)$zeile['nr']+($pnr_adder ?? 0);
			if(!file_exists($root_path.'cache/barcodes/en_'.$barcode_nr.'.png'))
			{
				echo "<img src='".$root_path."classes/barcode/image.php?code=".$barcode_nr."&style=68&type=I25&width=180&height=50&xres=2&font=5&label=2&form_file=en' border=0 width=0 height=0>";
			}
			echo '</td></tr>';

		}
		echo "
			</table>";
		if($linecount>15)
		{
			/* Set the appending nr for the searchform */
			$searchform_count=2;
?>
			<p>
		 <table border=0 cellpadding=10 bgcolor="<?php echo $entry_border_bgcolor ?>">
     <tr>
       <td>
	   <?php
            include($root_path.'include/core/inc_patient_searchmask.php');
	   ?>
</td>
     </tr>
   </table>
<?php
		}
	}
}
?>
<p>

</ul>

<p>

<?php

$sTemp = ob_get_contents();
ob_end_clean();

# Assign page output to the mainframe template

$smarty->assign('sMainFrameBlockData',$sTemp);
 /**
 * show Template
 */
 $smarty->display('common/mainframe.tpl');

?>