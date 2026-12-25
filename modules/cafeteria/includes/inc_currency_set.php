<?php
/*------begin------ This protection code was suggested by Luki R. luki@karet.org ---- */
if (stristr($_SERVER['SCRIPT_NAME'],'inc_currency_set.php'))
	die('<meta http-equiv="refresh" content="0; url=../">');
/*------end------*/

if(!isset($mode)) $mode='';

if(!isset($db) || !$db) include_once($root_path.'include/core/inc_db_makelink.php');


if($dblink_ok)
{

 $new_main_currency=0;
 if(($mode=='save')&&(int)($old_main_item ?? 0)!=(int)($new_main_item ?? 0)&&(int)($new_main_item ?? 0)>0)
 {
       $sql="UPDATE care_currency SET status='main', modify_id=?, modify_time=? WHERE item_no=?";
	   $date_result=$db->Execute($sql,array((string)($_COOKIE['ck_cafenews_user'.($sid ?? '')] ?? $_SESSION['sess_user_name'] ?? ''),date('YmdHis'),(int)$new_main_item));
	   if($date_result && $db->Affected_Rows())
	  {
  	      $new_main_currency=1;
	      $sql="UPDATE care_currency SET status='', modify_time=? WHERE item_no=?";
	      $date_result=$db->Execute($sql,array(date('YmdHis'),(int)($old_main_item ?? 0)));
	  }
 }
 elseif (($mode=='delete') && (int)($item_no ?? 0)>0)
 {
    # Server-side gate: the main currency can never be deleted
    # (previously only the JS confirm checked this).
    $sql="DELETE FROM care_currency WHERE item_no=? AND status<>'main'";
	if(!$db->Execute($sql,array((int)$item_no))) echo ($LDDbNoDelete ?? 'Delete failed')."<p>";
 }

 $kwamoja_db=(string)($GLOBAL_CONFIG['kwamoja_database'] ?? '');
 if($kwamoja_db==='' || !preg_match('/^[a-z0-9_]+$/i',$kwamoja_db)) {
  $sql="SELECT * FROM care_currency WHERE status<>'hidden' ORDER BY short_name";
} else {
	 $sql = "SELECT currabrev AS item_no, symbol AS short_name, currabrev AS long_name, '' AS status,
					CONCAT(currency,' (ISO=',currabrev,')') AS info
					FROM `" . $kwamoja_db . "`.currencies";
}
  $ergebnis=$db->Execute($sql);
  $rows=$ergebnis ? $ergebnis->RecordCount() : 0;

} else { echo ($LDDbNoLink ?? 'No database link')."<br>"; $rows=0; }

?>
