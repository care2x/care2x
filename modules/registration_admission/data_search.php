<?php
require ('./roots.php');
require ($root_path . 'include/core/inc_environment_global.php');
error_reporting ($ErrorLevel);
/**
 *
 * Jean-Philippe LIOT  <flip-zali@tiscali.fr>
 * added the ff: functionalities
 * search for Ethnic origin types  2004-05-11
 * search for Immunization types 2004-04-12
 * zip_code addition to city town address 2004-05-13
 * revised by Elpidio for cross database compatibility 2004-05-13
 *
 * CARE2X Integrated Hospital Information System beta 2.0.1 - 2004-07-04
 * GNU General Public License
 * Copyright 2002,2003,2004,2005,2006 Elpidio Latorilla
 * elpidio@care2x.org,
 *
 * See the file "copy_notice.txt" for the licence notice
 *
 */
define ( 'LANG_FILE', 'aufnahme.php' );
$local_user = 'aufnahme_user';
require_once ($root_path . 'include/core/inc_front_chain_lang.php');
require_once ($root_path . 'include/core/inc_date_format_functions.php');
require_once ($root_path . 'classes/datetimemanager/class.dateTimeManager.php');
include_once($root_path.'include/care_api_classes/class_globalconfig.php');
$GLOBAL_CONFIG=array();
$glob_obj=new GlobalConfig($GLOBAL_CONFIG);
$glob_obj->getConfig('kwamoja%');

# Create time manager object
$datetime_obj = new dateTimeManager ( );

$thisfile = basename ( __FILE__ );
$searchmask_bgcolor = "#f3f3f3";
$searchprompt = $LDEnterSearchKeyword;

$quicklistmaxnr = 10; // The maximum number of quicklist popular items


# Uncomment the following to debug the sql queries
///$db->debug=1;


$sql = '';
$sql_params = array();
# Stage 5 LIKE policy: searchkey bound; typed %/_ remain live
# wildcards as before, backslash escaped to match literally.
$like_esc=function($v){ return str_replace('\\','\\\\',(string)($v ?? '')); };

if (! isset ( $mode ))
	$mode = '';

# Set limited query result to false as default
$limitselect = FALSE;

# Set the default name of of the form
# Note to Jean-Philippe LIOT
# the form name was moved outside of the sql query because otherwise the element names become too long and get pruned by PostgreSQL


$formname = 'aufnahmeform';
# In-page modal mode (2026-12-23): loaded in a <dialog> iframe by
# popSearchWin; setValue() then writes to window.parent and closes
# the dialog instead of a popup window. Keep modal=1 through the
# search form POST by pointing its action back here with the flag.
$care2x_modal = !empty($_REQUEST['modal']);
if($care2x_modal) $search_script = $thisfile.'?modal=1';

if (isset ( $target )) {
	switch ($target) {
		case 'insurance' :
			if($GLOBAL_CONFIG['kwamoja_database']=='') {
				$sql = "SELECT name AS \"insurance_firm_name.value\", firm_id AS \"insurance_firm_id.value\", use_frequency FROM care_insurance_firm";
				if ($mode == 'search') {
					$sql .= " WHERE name $sql_LIKE ? OR firm_id $sql_LIKE ?";
					$sql_params=array($like_esc($searchkey).'%',$like_esc($searchkey).'%');
				} else {
					$sql .= " ORDER BY use_frequency DESC";
					$limitselect = TRUE;
				}
			} else {
				# Schema name is an identifier: validate + backquote, never bind.
				$kwamoja_db=$GLOBAL_CONFIG['kwamoja_database'];
				$sql = preg_match('/^[A-Za-z0-9_]+$/',(string)$kwamoja_db)
					? "SELECT name AS \"insurance_firm_name.value\", id AS \"insurance_firm_id.value\", \"\" AS use_frequency FROM `".$kwamoja_db."`.insuranceco LIMIT 10"
					: '';
			}
			$title = $LDSearch . ' :: ' . $LDInsuranceCo;
			$itemname = $LDInsuranceCo;
			break;

		case 'citytown' :
			$sql = "SELECT name AS \"addr_citytown_name.value\", nr AS \"addr_citytown_nr.value\", zip_code AS \"addr_zip.value\", use_frequency FROM care_address_citytown ";
			if ($mode == 'search') {
				$sql .= " WHERE name $sql_LIKE ? OR unece_locode $sql_LIKE ?";
					$sql_params=array($like_esc($searchkey).'%',$like_esc($searchkey).'%');
			} else {
				$sql .= " ORDER BY use_frequency DESC";
				$limitselect = TRUE;
			}
			$title = $LDSearch . ' :: ' . $LDAddress . ' (' . $LDTownCity . ')';
			$itemname = $LDTownCity;
			break;

		case 'immunization' :
			$sql = "SELECT name AS \"type.value\", medicine AS \"medicine.value\", dosage AS \"dosage.value\", titer AS \"titer.value\", application AS \"application_type_nr.selectedIndex\", period as \"refresh_date.value\", 0 AS use_frequency FROM care_type_immunization ";
			if ($mode == 'search') {
				$sql .= "WHERE  name $sql_LIKE ?";
					$sql_params=array($like_esc($searchkey).'%');
			} else {
				$sql .= " ORDER BY name DESC ";
				$limitselect = TRUE;
			}
			$title = $LDSearch . ' :: ' . $LDImmunization . ' (' . $LDImmunization . ')';
			$itemname = $LDImmunization;
			$formname = 'reportform';
			break;

		case 'ethnic_orig' :
			$sql = "SELECT name AS \"ethnic_orig_txt.value\" ,nr AS \"ethnic_orig.value\", 0 AS use_frequency FROM care_type_ethnic_orig ";
			if ($mode == 'search') {
				$sql .= " WHERE name $sql_LIKE ?";
					$sql_params=array($like_esc($searchkey).'%');
			} else {
				$sql .= " ORDER BY name DESC";
				$limitselect = TRUE;
			}

			$title = $LDSearch . ' :: ' . $LDEthnicOrigin . ' (' . $LDEthnicOrigin . ')';
			$itemname = $LDEthnicOrigin;
			break;
	}

	# The adodb function of limited nr of return query is now used here


	if ($limitselect) {
		if ($sql!=='' && $result = $db->SelectLimit ( $sql, $quicklistmaxnr, -1, $sql_params )) {
			$linecount = $result->RecordCount ();
		}
	} else {
		if ($sql!=='' && $result = $db->Execute ( $sql, $sql_params )) {
			$linecount = $result->RecordCount ();
		}
	}
	$linecount = $linecount ?? '';
	if ($linecount)
		$sql_value = $result->GetArray ();

}

/* Set color values for the search mask */
$entry_block_bgcolor = '#fff3f3';
$entry_border_bgcolor = '#66ee66';
$entry_body_bgcolor = '#ffffff';
?>
<?php

html_rtl ( $lang );
?>
<head>
<?php
echo setCharSet ();
?>
<title><?php
$title = $title ?? '';
echo care2x_h($title)?></title>
<?php include($root_path.'include/core/inc_css_a_hilitebu.php'); ?>


<script language="javascript">
<!-- Script Begin
function setValue(val) {
	mywin=window.opener||window.parent;
	var array_val= val.split("|");
	<?php
	$sql_value = $sql_value ?? array();
	$var_parent_document = array_keys ( is_array($sql_value[0] ?? null) ? $sql_value[0] : array() );
	$indice = 0;
	foreach ( $var_parent_document as $vpd ) {
		if (is_integer ( $vpd ) || $vpd === 'use_frequency')
			continue;
		# $vpd is a fixed SQL column alias (field.value / .selectedIndex);
		# validate before emitting it as a JS identifier path.
		if(!preg_match('/^[A-Za-z_][A-Za-z0-9_]*\.(value|selectedIndex)$/',(string)$vpd)) continue;
		echo 'mywin.document.' . $formname . '.' . $vpd . '=array_val[' . $indice . ']; ';
		$indice ++;
	}
	;
	?>
	if(window.opener){ this.window.close(); }
	else if(window.parent.care2xCloseSearchModal){ window.parent.care2xCloseSearchModal(); }
	mywin.focus();
}


//  Script End -->
</script>
</head>
<body class="care2x-popup-search<?php echo $care2x_modal ? ' care2x-modal-search' : ''; ?>">
<font face=arial> <font size=3><b><?php
echo care2x_h($title)?></b></font>

<table border=0 cellpadding=10 class="care2x-popup-search-card">
	<tr>
		<td>
<?php
include ($root_path . 'include/core/inc_patient_searchmask.php');

?>
</td>
	</tr>
</table>

<?php
if ($mode == 'search') {
	if (! $linecount)
		$linecount = 0;
	echo str_replace ( "~nr~", $linecount, $LDSearchFoundData ) . '<p>';
}

//echo $mode;
if ($linecount) {
	$count = 0;
	echo '
						<table border=0 cellpadding=2 cellspacing=1 class="care2x-popup-results">
						<tr class="care2x-popup-results-head">';

	echo '
						<td><font face=arial size=2 color="#336633"><b>' . care2x_h($itemname) . '</b></td>';

	echo '
						<td><font face=arial size=2 color="#336633">&nbsp;</td>';

	echo "</tr>";
	$toggle=1;
	$sql_value_without_key = array_values ( $sql_value );
	for($i = 0; $i < sizeof ( $sql_value ); $i ++) {
		if (($mode != 'search') && ($count == $quicklistmaxnr))
			break;
		else
			$count ++;

		echo "
							<tr bgcolor=";
		if ($toggle) {
			echo "#efefef>";
			$toggle = 0;
		} else {
			echo "#ffffff>";
			$toggle = 1;
		}
		;
		echo "<td><font face=arial size=2>";
		echo "&nbsp;" . care2x_h(ucfirst ( (string)($sql_value_without_key [$i] [0] ?? (is_array($sql_value_without_key[$i] ?? null) ? reset($sql_value_without_key[$i]) : '')) ));

		# This formats the refresh date to local data if available
		# Uses the dateTimeManager object
		# Note: the second parameter of the method ::shift_dates is negative to shift the date to the future


		if (isset ( $sql_value_without_key [$i] ['refresh_date.value'] ) && ! empty ( $sql_value_without_key [$i] ['refresh_date.value'] )) {

			$shifted_date = $datetime_obj->shift_dates ( date ( 'Y-m-d' ), - ($sql_value_without_key [$i] ['refresh_date.value']), 'd' );

			$sql_value_without_key [$i] ['refresh_date.value'] = formatDate2Local ( $shifted_date, $date_format );
		}
		// Creation du tableau export vers java


		// Elimination des doublons
		// The original code of Jean-Philippe was modified to patch the bug of inaccurate result of "sizeof" command


		$sql_java_string = '';
		foreach($sql_value_without_key [$i] as $x=>$v) {
			if (is_integer ( $x ))
				continue;
			else
				$sql_java_string .= "$v|";
		}

		echo "</td>";
		echo "<td><font face=arial size=2>";
		echo '<a href="javascript:setValue(' . care2x_h(json_encode($sql_java_string,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)) . ')">';
		echo ''.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDOk','OK'),'',array('title'=>($LDTestThisPatient ?? ''))).'</a>&nbsp;';
		echo '</td></tr>';
	}
	echo "
						</table>";
	if ($mode == 'search' && $linecount > 15) {
		?>
         <p>


<table border=0 cellpadding=10 class="care2x-popup-search-card">
	<tr>
		<td>
	   <?php

		$searchform_count = 2;
		include ($root_path . 'include/core/inc_patient_searchmask.php');

		?>
</td>
	</tr>
</table>
<?php
	}
}

?>

</font>
</body>
</html>
