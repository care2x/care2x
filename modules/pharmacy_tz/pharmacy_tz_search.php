<?php

require('./roots.php');


require($root_path.'include/core/inc_environment_global.php');
require($root_path.'include/care_api_classes/class_tz_pharmacy.php');


/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2005 Robert Meggle based on the development of Elpidio Latorilla (2002,2003,2004,2005)
* elpidio@care2x.org, meggle@merotech.de
*
* See the file "copy_notice.txt" for the licence notice
*/
$lang_tables[]='pharmacy.php';
define('NO_2LEVEL_CHK',1);
require($root_path.'include/core/inc_front_chain_lang.php');

require_once($root_path.'include/care_api_classes/class_tz_pharmacy.php');
$debug=FALSE;

$product_obj = new Product();

if ($debug) {
  function print_debug_info($name, $value) {
  if (isset($value))
    echo $name." is set to value: ".$value."<br>";
  }
  print_debug_info("Search pattern", $keyword);
  print_debug_info("Category", $category);
}

// prepare the category-select box:
$classfication_options='';
$all_cassifications_array = $product_obj->get_all_categories();
while ($all_cassifications_array && $classification_array = $all_cassifications_array->FetchRow()) {
	$classification_array=array_values($classification_array);
	if (($category ?? '')==($classification_array[0] ?? '')) {

		$classfication_options=$classfication_options."<option selected>".care2x_h($classification_array[0] ?? '')."</option>\n";
	} else {
		$classfication_options=$classfication_options."<option>".care2x_h($classification_array[0] ?? '')."</option>\n";
	}
}

if (!empty($keyword) || !empty($category)) {
  // We have work...


  if (empty($keyword)) $keyword ="*";


  $search_results = $product_obj->get_array_search_results($keyword,$category);

  $number_of_search_results = $search_results ? $search_results->RecordCount() : 0;

  $bg_color_change = 1;
  $http_buffer = $http_buffer ?? '';

  while ($search_results && $search_element = $search_results->FetchRow()) {
    if ($bg_color_change) {
      $http_buffer.="<tr bgcolor='#ffffaa' id='hovv'>";
      $bg_color_change = 0;
    } else {
      $http_buffer.="<tr bgcolor='#ffffdd' id='hovv'>";
      $bg_color_change = 1;
  $http_buffer = $http_buffer ?? '';
    }

    $item_id = $search_element['item_id'] ?? '';
    $part_code = $search_element['partcode'] ?? '';
    $item_plausibility = $search_element['plausibility'] ?? '';
    $item_description = $product_obj->get_description($item_id);
    $item_number = $product_obj->get_itemnumber($item_id);
    $item_classification = $product_obj->get_item_classification($item_id);
    $item_unit_price = $product_obj->get_all_prices($item_id);
	$inuse = $search_element['not_in_use'] ?? '';
    $check = ($inuse==1)?'checked=\"checked\"':'';

    $desc_html = care2x_h($item_description);
    if (trim((string)$keyword) !== '' && trim((string)$keyword) !== '*')
      $desc_html = preg_replace('/'.preg_quote(care2x_h(trim((string)$keyword)),'/').'/i', '<b>$0</b>', $desc_html);
    $http_buffer.=" <td class=\"b r\">".care2x_h($item_number)."</td>
                    <td class=\"b r\">".care2x_h($part_code)."&nbsp;</td>
                    <td class=\"b r\">".$desc_html."</td>
		   			<td class=\"b r\">".care2x_h($item_classification)."&nbsp;</td>
					<td class=\"b r\" align=\"right\">".care2x_h($item_unit_price)."&nbsp;</td>
                    <td class=\"b r\" align=\"right\">".care2x_h($item_plausibility)."&nbsp;</td>
                    <td class=\"b r\"><div align=\"center\"><a href=\"pharmacy_tz_new_product.php?mode=show&item_id=".care2x_h(rawurlencode((string)$item_id))."&keyword=".care2x_h(rawurlencode((string)$keyword))."\"><img src=\"".$root_path."gui/img/common/default/common_infoicon.gif\" width=\"16\" height=\"16\" border=\"0\"></a></td>
                    <td class=\"b r\"><div align=\"center\"><a href=\"pharmacy_tz_new_product.php?mode=edit&item_id=".care2x_h(rawurlencode((string)$item_id))."&GOBACKTOSEARCH=TRUE&category=".care2x_h(rawurlencode((string)($category ?? '')))."&keyword=".care2x_h(rawurlencode((string)$keyword))."\"><img src=\"".$root_path."gui/img/common/default/hammer.gif\" width=\"16\" height=\"16\" border=\"0\"></a></td>
                    <td class=\"b r\"><div align=\"center\"><a href=\"pharmacy_tz_new_product.php?mode=erase&item_id=".care2x_h(rawurlencode((string)$item_id))."&keyword=".care2x_h(rawurlencode((string)$keyword))."\"><img src=\"".$root_path."gui/img/common/default/delete.gif\" width=\"16\" height=\"16\" border=\"0\"></a></td>
                    <td class=\"b\" nowrap id=\"nav".care2x_h($item_id)."\" class=\"redd\"><input type=\"checkbox\" id=\"itemx".care2x_h($item_id)."\"  value=\"itemx".care2x_h($item_id)."\" ".$check." onclick=\"sendQest(".care2x_h(json_encode((string)$item_id,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)).")\" ></td>";
    $http_buffer.="</tr>";
  }
}


require ("gui/gui_pharmacy_tz_search.php");
exit();
?>
