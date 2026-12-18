<?php
$debug = FALSE;
($debug) ? $db->debug=TRUE : $db->debug=FALSE;



require_once($root_path."include/core/inc_img_fx.php");
require_once($root_path.'include/core/inc_date_format_functions.php');
/**
*  A help function to either create input elements for lab's intern entries or
*  to show the entries in case of status != pending
*  Used in pathology
*/
function printLabInterns($param)
{
   global $stored_request, $date_format;

		   if(($stored_request['status'] ?? '')=="pending")
		   {
	           echo '
	                   <input type="text" name="'.care2x_h($param).'" size=10 maxlength=10 value="';

			   if(!empty($stored_request[$param])) echo care2x_h($stored_request[$param]);

			   echo '">&nbsp;';
		    }
			else
			{
			   echo '<font face="verdana" size=2 color="#000000">'.care2x_h($stored_request[$param] ?? '').'</font>';
			}

}

function printCheckBox($param,$printout=true)
{
   	global $stored_request, $root_path;

    if(($stored_request[$param] ?? '')==1) $buffer= '<img '.createComIcon($root_path,'chkbox_chk.gif','0','absmiddle',TRUE).'>';
	  else $buffer= '<img '.createComIcon($root_path,'chkbox_blk.gif','0','absmiddle',TRUE).'>';
	if($printout) echo $buffer;
		else return $buffer;

}

function printRadioButton($param,$value,$printout=true)
{
   	global $stored_request, $root_path;

    if($value )
	{
	   if(!empty($stored_request[$param])) $buffer= '<img '.createComIcon($root_path,'radio_chk.gif','0','absmiddle',TRUE).'>';
	   else $buffer='';
	}
	  elseif(empty($stored_request[$param])) $buffer= '<img '.createComIcon($root_path,'radio_chk.gif','0','absmiddle',TRUE).'>';
	    else $buffer='';

	if(empty($buffer)) $buffer= '<img '.createComIcon($root_path,'radio_blk.gif','0','absmiddle',TRUE).'>';

	if($printout) echo $buffer;
		else return $buffer;

}

/* The following routine creates the list of pending requests */

if(!isset($tracker)||!$tracker) $tracker=1;


$tracker=1;
echo "<br><br>";

$send_date="";


		$sql="SELECT
									care_person.pid AS selian_pid,
									care_person.pid,
		              name_first,
		              name_last,
		              bi.encounter_nr,
		              bi.first_date,
		              care_person.pid as batch_nr
		      FROM care_encounter, care_person, care_tz_billing bi, care_tz_billing_elem biel
		      WHERE care_encounter.pid = care_person.pid
		            AND bi.encounter_nr = care_encounter.encounter_nr
		            AND biel.nr = bi.nr

		      group by batch_nr
		      ORDER BY batch_nr ASC";

		$pdng_req=$db->Execute($sql);

/* Display the list of pending requests */
if($pdng_req) $pdng_req->MoveFirst();
while($pdng_req && $test_request=$pdng_req->FetchRow())
{
  if ($debug) echo $tracker."<br>";
  $buf_parts=explode(" ",$test_request['prescribe_date'] ?? ''); $buf_date=$buf_parts[0] ?? ''; $x=$buf_parts[1] ?? '';
  if($buf_date!=$send_date)
  {
     echo "<FONT size=2 color=\"#990000\"><b>".formatDate2Local($buf_date,$date_format)."</b></font><br>";
	 $send_date=$buf_date;

  }
  if ($debug) echo "Batch_nr=".$batch_nr." -- test_request['batch_nr']=".$test_request['batch_nr']."<br>";
  if ($debug) echo "prescription_date=".$prescription_date." -- test_request['prescribe_date'=".$test_request['prescribe_date']."<br>";
  if ($debug) echo "Patient number:".$pn."<br>";
  if(($batch_nr ?? '')!=($test_request['batch_nr'] ?? '') || ($prescription_date ?? '') != ($test_request['prescribe_date'] ?? '') )
  {
        echo "<img src=\"".$root_path."gui/img/common/default/pixel.gif\" border=0 width=4 height=7>
        <a onmouseover=\"showBallon(".care2x_h(json_encode(($test_request['name_first'] ?? '').' '.($test_request['name_last'] ?? '').' encounter: '.($test_request['encounter_nr'] ?? '').' Hospital file nr: '.($test_request['selian_pid'] ?? ''),JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).",0,150,'#99ccff'); window.status='Care2x Tooltip'; return true;\"
	onmouseout=\"hideBallon(); return true;\" href=\"".care2x_h($thisfile ?? '').care2x_h(URL_APPEND)."&target=".care2x_h(rawurlencode((string)($target ?? '')))."&subtarget=".care2x_h(rawurlencode((string)($subtarget ?? '')))."&batch_nr=".care2x_h(rawurlencode((string)($test_request['batch_nr'] ?? '')))."&prescription_date=".care2x_h(rawurlencode((string)($test_request['prescribe_date'] ?? '')))."&pn=".care2x_h(rawurlencode((string)($test_request['encounter_nr'] ?? '')))."&user_origin=".care2x_h(rawurlencode((string)($user_origin ?? '')))."&tracker=".care2x_h(rawurlencode((string)$tracker))."\">";

			if($test_request['batch_nr'])
			{
					echo care2x_h($enc_obj->showPID($test_request['pid'] ?? '')).' - '.care2x_h($test_request['name_first'] ?? '').' '.care2x_h($test_request['name_last'] ?? '');
			}
	    echo " ".care2x_h($test_request['room_nr'] ?? '')."</a><br>";
   }
   else
   {
        echo "<img ".createComIcon($root_path,'redpfeil.gif','0','',TRUE)."> <FONT size=1 color=\"red\">";
			if($test_request['batch_nr'])
			{
					echo care2x_h($enc_obj->showPID($test_request['pid'] ?? ''));
			}
	echo " ".care2x_h($test_request['room_nr'] ?? '')."</font><br>";
        $track_item=$tracker;
   }


  $tracker++;
}
/* Reset tracker to the actual request being shown */
$track_item = $track_item ?? '';
$tracker=$track_item;
?>