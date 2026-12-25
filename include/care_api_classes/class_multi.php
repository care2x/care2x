<?php

	require_once($root_path.'include/care_api_classes/class_core.php');

	/**
	*
	* Class for Multiple small functionalities of the system
	*
	* You should initialize "$db" in each db query
	*
	* @author Dennis Mollel
	*
	* @version beta 2.05.4d
	* @package multi_moduler
	*
	*/

	class multi extends Core {
		/**#@+
		* @access private
		*/
		var $str;
		var $sql;
		var $enc = '';

		var $notin = '-- UNKNOWN --';

		# docSTATS
		var $docname = '';
		var $docroom = '';
		var $docpatient = '';
		var $docdept = '';

		var $tb_users = ' `care_users` ';
		var $tb_region = ' `care_tz_region` ';
		var $tb_ward = ' `care_tz_ward` ';
		var $tb_district = ' `care_tz_district` ';
		var $tb_room = '`care_tz_hospital_rooms`';
		var $tb_diagnosis = '`care_tz_diagnosis`';
		var $tb_conf = '`care_tz_hospital_rooms_conf`';
		var $tb_chemlabor = 'care_test_request_chemlabor' ;
		var $tb_measurement = 'care_encounter_measurement';
		var $tb_prescription = 'care_encounter_prescription';
		var $tb_docHistory = '`care_tz_hospital_doctor_history`';
		var $tb_encounter = '`care_encounter`';
		var $tb_notes = 'care_encounter_notes';
		var $tb_doctor_history = 'care_tz_hospital_doctor_history';

		# ASSIGN REPORT DATE
		var $Dates = '';

		# current department
		var $dept  = '';

		# return name only
		var $room_display = 'name';

		var $userlist = array();
		function _h($v){ return function_exists('care2x_h') ? care2x_h($v) : htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8'); }

		/*
		 * Save Patient numbers
		 */

		function _saveNumbers($s){
			global $db;

			#replace if incoming string is not in corect format
			if (strlen((string)$s)<5) $s = '1|1|1|0|0|0|0|0|1|0|0|0';
			$this->sql = "UPDATE `care_config_global` SET `value`=? WHERE `type`='hospital_numbers_to_display'";
			if ($db->Execute($this->sql,array((string)$s))) return 'saved';

		}

		/*
		 * Edit Patient numbers
		 */
		function __read_hospno(){
			global $db;
			$this->sql="Select `value` FROM `care_config_global` WHERE `type` = 'hospital_numbers_to_display'";
			$dc = $db->Execute($this->sql);

			# if have data
			if ($dc && $row=$dc->FetchRow()) return $row[0] ?? '';

			# its the first time to initialize this feature
			# create a single row of default values
			else {
				$this->sql="INSERT INTO `care_config_global` (`type`, `value`, `notes`, `status`, `history`, `modify_id`, `modify_time`, `create_id`, `create_time`)
										VALUES (" .
											"'hospital_numbers_to_display', " .
											"'1|1|1|0|0|0|0|0|1|0|0|0', "   .
											"NULL, '', '', '', "      .
											"CURRENT_TIMESTAMP, '', " .
											"'0000-00-00 00:00:00'"   .
										"); ";

				if($db->Execute($this->sql))
					return '1|1|1|0|0|0|0|0|1|0|0|0';

			}
		}

		# get all system config numbers
		# @ str
		function __genNumbers(){
			$vt = $this->__read_hospno();
			$vc = explode('|',(string)$vt);
			return $vc;
		}




		function _save_Password_Expiring($s){
			global $db;

			#replace if incoming string is not in corect format
			$s=(string)max(0,intval($s));
			$this->sql = "UPDATE `care_config_global` SET `value`=? WHERE `type`='system_password_expire'";
			if ($db->Execute($this->sql,array($s))) return 'saved';

		}

		/*
		 * Edit Patient numbers
		 */
		function __read_Password_Expiring(){
			global $db;
			$this->sql="Select `value` FROM `care_config_global` WHERE `type` = 'system_password_expire'";
			$dc = $db->Execute($this->sql);

			# if have data
			if ($dc && $row=$dc->FetchRow()) return $row[0] ?? '';

			# its the first time to initialize this feature
			# create a single row of default values
			else {
				$this->sql="INSERT INTO `care_config_global` (`type` ,`value` ,`notes` ,`status` ,`history` ,`modify_id` ,`modify_time` ,`create_id` ,`create_time`)
									VALUES (
										'system_password_expire', '0', 'Password Expiring Time', '', '', '',
										CURRENT_TIMESTAMP , 'system', '2010-11-23 00:00:00'
									);";

				if($db->Execute($this->sql))
					return 0;

			}
		}



		/*save room (system conf)*/
		function SaveRoom($v){
			global $db;
			if(!is_array($v)) return -1;
			$name=(string)($v['name'] ?? ''); $notes=(string)($v['notes'] ?? '');
			$status=(string)($v['status'] ?? ''); $dpt=(int)($v['dpt'] ?? 0);
			$sql=''; $params=array();
			if (($v['mode'] ?? '')=='add'){
				$sql="INSERT INTO ".$this->tb_room." (`name`,`notes`,`active`,`dpt`,`createdby`,`createdate`) VALUES (?,?,?,?,?,?)";
				$params=array($name,$notes,$status,$dpt,(string)($v['by'] ?? ''),date('Y-m-d'));
			} else if (($v['mode'] ?? '')=='edit'){
				$sql="UPDATE ".$this->tb_room." SET `notes`=?,`active`=?,`name`=?,`dpt`=? WHERE `name`=? AND `dpt`=?";
				$params=array($notes,$status,$name,$dpt,(string)($v['iname'] ?? ''),(int)($v['idpt'] ?? 0));
			} else if (($v['mode'] ?? '')=='remove'){
				$sql="DELETE FROM ".$this->tb_room." WHERE `name`=? AND `dpt`=? LIMIT 1";
				$params=array($name,$dpt);
			} else if (($v['mode'] ?? '')=='conf') {
				$db->Execute("DELETE FROM ".$this->tb_conf." WHERE `name`=? AND `dpt`=? AND `date`=?",
					array($name,$dpt,(string)($v['dates'] ?? '')));
				$sql="INSERT INTO ".$this->tb_conf." (`name`,`dpt`,`users`,`date`) VALUES (?,?,?,?)";
				$params=array($name,$dpt,(string)($v['users'] ?? ''),(string)($v['dates'] ?? ''));
			}
			if ($sql!=='')
				return $db->Execute($sql,$params) ? 1 : -1;
			return -1;
		}


		/*get list of room saved (sys conf)*/
		function listRooms($v=''){
			global $db;
			# $v was a raw WHERE fragment; only a dept filter is honoured.
			$params=array(); $where='';
			if(is_numeric($v)){ $where=' WHERE `dpt`=?'; $params[]=(int)$v; }
			elseif(preg_match('/^\s*WHERE\s+`?dpt`?\s*=\s*(\d+)\s*$/i',(string)$v,$m)){ $where=' WHERE `dpt`=?'; $params[]=(int)$m[1]; }
			$sql="SELECT * FROM ".$this->tb_room.$where." ORDER BY name ASC";
			$o=$db->Execute($sql,$params);
			return $o ? $o : array();
		}

		/*get user list (sys conf)*/
		function GetAllUsers($jk='',$v=''){
			global $db;
			# $jk was a raw quoted-name list; parse names and bind them.
			$names=array('admin');
			if(is_array($jk)) $names=array_merge($names,array_map('strval',$jk));
			elseif(preg_match_all("/'([^']*)'/",(string)$jk,$m)) $names=array_merge($names,$m[1]);
			$ph=implode(',',array_fill(0,count($names),'?'));
			$sql="SELECT `name`,`login_id` FROM ".$this->tb_users." WHERE (`lockflag`=0 AND `staff_nr` NOT IN (0)) OR (`name` NOT IN ($ph)) ORDER BY name ASC";
			return $db->Execute($sql,$names);
		}


		function StripUsers($str){
			global $db;
			$str = explode('|',$str);
			$this->userlist = array();
			$temp = '';
			$h = 1;
			foreach($str as $u){
				if ($u!=''){
					$s = 'SELECT name FROM '. $this->tb_users .' WHERE login_id=?';
					$y = $db->Execute($s,array((string)$u));
					if ($y && $r=$y->FetchRow()){
						$temp .= ($h==1)?$this->_h($r[0] ?? ''):'<br />'.$this->_h($r[0] ?? '');
						$this->userlist[$u] = $r[0];
						$h++;
					}
				}
			}
			return $temp;
		}

		/* Get room assigned by patient */
		function GetPatientRoom($id){
			global $db;
			$id = ($id)?$id:'-1';
			$sql="SELECT `room` FROM " . $this->tb_encounter . " WHERE `encounter_nr`=?";
		    if ($o = $db->Execute($sql,array((int)$id)))
		    if ($rw = $o->FetchRow())
				return $rw[0] ?? '';
			# !v!
		}

		/* Get users assigned to a room */
		function ListAsignedUsers($n,$d){
			global $db;
			$sql="SELECT `users` FROM " . $this->tb_conf . " WHERE `name`=? AND `dpt`=? AND `date`=?";
		    if ($o = $db->Execute($sql,array((string)$n,(int)$d,(string)$this->Dates))){
		    	$u = $o->FetchRow();
				return is_array($u) ? ($u[0] ?? '') : '';
		    }
		}

		/*get list of room assigned to the department */
		function GetRoomsAssigned($dpt){
			global $db;
			$dpt = ($dpt!='')?$dpt : '-1';
			if(!in_array($this->room_display,array('name','*','users','dpt','date'),true)) $this->room_display='name';
			$this->Dates = ($this->Dates!='')? $this->Dates : date('Y-m-d');
			$sql="SELECT ".$this->room_display." FROM " . $this->tb_conf .
						 " WHERE `dpt`=? AND `date`=? ORDER BY name";
		    if ($o = $db->Execute($sql,array((int)$dpt,(string)$this->Dates)))
				return $o;
		}

		/* Get a room assigned from */
		function user_RoomLookup($users,$dpt){
			global $db;
			$room = 'General Room';
			$sql="SELECT * FROM " . $this->tb_conf . " WHERE `dpt`=? AND `date`=?";
		    $o = $db->Execute($sql,array((int)$dpt,date('Y-m-d')));
	    	while($o && $u = $o->FetchRow()){
	    		$uza = explode('|',(string)($u['users'] ?? ''));
				foreach((array)$uza as $vx){
					if (strtolower($vx)==strtolower($users)){
		    			$room = $u['name'] ?? $room;
		    			break;
					}
				if ($room!='General Room') break;
	    		}
			}

			return $room;
		}

		function unlink_user_assign(){
			global $db;


		}

		/* transfer room from one room to another of any department*/
		function SwapPatientRoom($enc,$rm){
			global $db;
			$enc=(int)$enc;
			$rh=''; $dh='';
			$W=$db->Execute("Select `room`,`room_history`,`current_dept_nr`,`current_dept_history` FROM ".$this->tb_encounter." WHERE encounter_nr=?",array($enc));
			if ($W && $r=$W->FetchRow()){
				$rh=($r[0] ?? '').'|'.($r[1] ?? '');
				$dh=($r[2] ?? '').'|'.($r[3] ?? '');
			}
			$db->Execute("UPDATE ".$this->tb_encounter." SET room=?,`room_history`=?,`current_dept_history`=? WHERE encounter_nr=?",
				array((string)$rm,$rh,$dh,$enc));
		}

		function PrintPatientHistory(){

		 	for($i=1; $i<5; $i++)
			echo '<tr>
		            <td width="15%" bgcolor="#D2DFD0" style="border-top:1px solid black;" valign="top"><strong>Diagnosis '.$i.'</strong></td>
		            <td width="85%" style="border-top:1px solid black;">lasjdf askdjf; alsfj <br ><br><br> lasjdfl</td>
		          </tr>';

		}

		function GetPreviousVisit($n,$id){
			global $db;
			$n = ($n!='')?(int)$n:-1;
			$v=0;
			$sql="SELECT encounter_nr FROM " . $this->tb_encounter . " WHERE pid=? AND encounter_nr<? order by encounter_nr ASC LIMIT 1";
		    $hb = $db->Execute($sql,array((int)$id,$n));
		    if($hb && $rw = $hb->FetchRow())
				$v = $rw[0] ?? 0;

			if ($v>0) return  array($v,1);
			else return array($n,0);
		}

		function room_GetVisits($rm){
			global $db;
			$rm = ($rm!='')?$rm:'GENERAL';
			$sum = 0;
			$s='SELECT attend FROM '.$this->tb_doctor_history.' WHERE date LIKE ? AND room LIKE ? AND dept=?';
			$like=function($v){ return addcslashes((string)$v,'%_\\'); };
			$u=$db->Execute($s,array($like($this->Dates).'%','%'.$like($rm).'%',(int)$this->dept));
			if ($u && $p=$u->FetchRow()) $sum += (int)($p[0] ?? 0);
			return $sum;
		}

		# creates all encounter of $this->Dates
		function create_visits($kn,$rm){
			global $db;
			$this->enc = array();

			$s='SELECT encounter_nr FROM '.$this->tb_encounter.' WHERE encounter_date LIKE ?';
			if ($u = $db->Execute($s,array(addcslashes((string)$this->Dates,'%_\\').'%')))
				while($m = $u->FetchRow())
					$this->enc[] = $m[0];
		}

		# creates all encounter of using PID
		function get_5_visits($nr){
			global $db;
			$enc = array();

			$s='SELECT encounter_nr FROM '.$this->tb_encounter.' WHERE pid=? ORDER BY encounter_nr DESC LIMIT 5';
			if ($u = $db->Execute($s,array((int)$nr)))
				while($m = $u->FetchRow())
					$enc[] = $m[0];

			return $enc;
		}

		function doctors_attend_patients($str){
			global $db;
			$user=array();
			if ($str!=''){
				$like=function($v){ return addcslashes((string)$v,'%_\\'); };
				$sql='SELECT doctor,attend FROM '.$this->tb_doctor_history.' WHERE date LIKE ? AND room=? AND dept LIKE ?';
				$y=$db->Execute($sql,array($like($this->Dates).'%',(string)$str,$like($this->dept).'%'));
				while($y && $E=$y->FetchRow())
					$user[$E[0]]=($user[$E[0]] ?? 0)+(int)($E[1] ?? 0);
			}
			if(!count($user)) return '---';
			$all='';
			foreach($user as $h=>$k)
				$all.='<FONT color="red"> ['.(int)$k.']</font> '.$this->_h($h).'<br />';
			return $all;
		}

		/**
		 *
		 * HOSPITAL ROOM SEARCHING REPORT
		 *
		 */

		function GetRowsFromRooming($var,$ca,$cb,$action,$dept){
			global $db;

			$dpt=is_array($var)?($var['dpt'] ?? ''):''; $mnth=is_array($var)?(int)($var['mnth'] ?? 0):0; $yrs=is_array($var)?(int)($var['yrs'] ?? 0):0; $print=is_array($var)?($var['print'] ?? ''):''; $users=is_array($var)?($var['users'] ?? ''):'';

			$cc='0';
			$toto = 0;
			$nipo = FALSE;

			 echo '<table width="' .
				  '' .
				  '' ;
					($print == '1') ? print '95%' : print '70%';

			echo  '" border="0" align="left" cellpadding="5" cellspacing="1" class="tablebg">
				    <tr class="searchtxthead" id="rowhead" valign="middle">
				      <td width="15%" align="center" height="25" nowrap>Date</td>
				      <td width="15%" align="center" nowrap>Room Name</td>
				      <td width="10%" align="center" nowrap>Patients Attended</td>
				      <td width="30%" align="center" nowrap>Doctors Assigned</td>
				      <td width="30%" align="center" nowrap>Doctors Attend</td>
				    </tr>';

			$nim = 0;

			if ($dpt!=''){
		        $nim = cal_days_in_month(CAL_GREGORIAN, $mnth, $yrs);
		        $this->dept = $dpt;
		        $this->room_display = '*'; # return all fields
				$nim++;
				$zz = 1;
				$vc = 1;
				$oo = 1;
				$psd = array();
		        while($zz!=$nim):
		        	$dat = (($zz<10)?'0'.$zz:$zz).'/'.$mnth.'/'.$yrs;
		        	$this->Dates = $yrs . '-' . $mnth . '-' . (($zz<10)?'0'.$zz:$zz);
		        	$qr = $this->GetRoomsAssigned($dpt);

		        	# GENERAL
					$nr = $this->room_GetVisits('GENERAL');
					$attend = $this->doctors_attend_patients('GENERAL');
					echo
					   '<!--<tr valign="middle" class="'.(($oo==1)?$ca:$cb).'">
					      <td align="center" valign="top" nowrap>'.$dat.'</td>
					      <td align="center" valign="top" nowrap>General</td>
					      <td align="center" valign="top" nowrap>'.$nr.'</td>
					      <td align="center" valign="top" nowrap>---</td>
					      <td align="left" valign="top" nowrap>'  .$attend.'</td>
					    </tr>-->';

					$oo = ($oo==1)?2:1;

		        	if ($qr && $qr->RecordCount()>0){
		        		while($rw=$qr->FetchRow()){
							$nr = $this->room_GetVisits($rw[0]);
							$attend= $this->doctors_attend_patients($rw[0]);
							echo
							   '<tr valign="middle" class="'.(($oo==1)?$ca:$cb).'">
							      <td align="center" valign="top" nowrap>&raquo;</td>
							      <td align="center" valign="top" nowrap>'.$this->_h($rw['name'] ?? '').'</td>
							      <td align="center" valign="top" nowrap>'.$nr.   '</td>
							      <td align="left" valign="top" nowrap>'  .$this->_h($users).'</td>
					      		  <td align="left" valign="top" nowrap>'  .$attend.'</td>
							    </tr>';
							$vc++;
							$oo = ($oo==1)?2:1;
		        		}
		        	}
					$zz++;
				endwhile;
			}

		   echo ' <tr style="font:normal 12px Tahoma, monospace; color:black; " bgcolor="#DEFDD9">
		  			<td colspan=5 align="center" valign="middle">' .
				    	((($vc==1)&&($dept!=''))?'<span style="color:red; font:bold 17px Tahoma;">NO ONE ATTEND A PATIENT</span>':' SELECT OPTIONS ABOVE ') .
			    	'</td>
			  </tr>
			</table>';

		}

		function doctorSTAT($docn,$id){
			global $db;
			$in4=$this->load_Encounter_info($id);
			if(!is_array($in4)) return '';
			$room=$in4['room'] ?? '';
			$this->docname=$docn;
			$this->docdept=$in4['current_dept_nr'] ?? '';
			if (($room!='')&&($id!='')&&($this->docname!='')&&($this->docdept!='')){
				$where="date=? AND doctor=? AND dept=? AND room=?";
				$wp=array(date('Y-m-d'),(string)$this->docname,(int)$this->docdept,(string)$room);
				$g=$db->Execute("SELECT * FROM ".$this->tb_docHistory." WHERE $where",$wp);
				if (!$g || $g->RecordCount()<1){
					$db->Execute("INSERT INTO ".$this->tb_docHistory." (`date`,`doctor`,`dept`,`room`,`attend`,`patients`) VALUES (?,?,?,?,?,?)",
						array(date('Y-m-d'),(string)$this->docname,(int)$this->docdept,(string)$room,1,(string)$id));
				}else{
					$dv=$g->FetchRow();
					if(!is_array($dv)) return '';
					$yy=explode('|',(string)($dv['patients'] ?? ''));
					if (in_array((string)$id,$yy,true)) return '';
					$p=(($dv['patients'] ?? '')!='')?$dv['patients'].'|'.$id:(string)$id;
					$db->Execute("UPDATE ".$this->tb_docHistory." SET attend=?, patients=? WHERE $where",
						array_merge(array((int)($dv['attend'] ?? 0)+1,$p),$wp));
				}
			}
		}

		function load_Encounter_info($wn){
			global $db;
			if (intval($wn)){
				$y=$db->Execute('SELECT * FROM '.$this->tb_encounter.' where encounter_nr=? LIMIT 1',array((int)$wn));
				return $y ? $y->FetchRow() : false;
			}
			return false;
		}

		function Affect($i,$k){
			global $db;
			return false;
			#''

		}


		/*get user list (sys conf)*/
		function has_notes($enc){
			global $db;
			if ($enc!=''){
				$sql="SELECT count(*) FROM " . $this->tb_notes . " WHERE encounter_nr=?";
			    $o = $db->Execute($sql,array((int)$enc));
				if ($o && $v=$o->FetchRow())
					return $v[0]; # done;
				else return 0;
			} else return 0;
		}

		function CheckDiagnosis($enc){
			global $db;
			if ($enc!=''){
				$sql="SELECT count(*) FROM " . $this->tb_diagnosis . " WHERE encounter_nr=?";
			    $o = $db->Execute($sql,array((int)$enc));
				if ($o && $v=$o->FetchRow())
					return $v[0]; # done;
				else return 0;
			} else return 0;
		}

		function dateDiff($dateTimeBegin, $dateTimeEnd){
			$arBegin = getdate(strtotime($dateTimeBegin));
			$dateBegin = mktime(0, 0, 0, $arBegin["mon"], $arBegin["mday"], $arBegin["year"]);

			$arEnd = getdate(strtotime($dateTimeEnd));
			$dateEnd = mktime(0, 0, 0, $arEnd["mon"], $arEnd["mday"], $arEnd["year"]);

			$df = $dateEnd - $dateBegin;

			return floor($df/(60*60*24));
		}



		function GetRegionName($id){
			global $db;
			if ($id!=''){
				$sql="SELECT region_name FROM " . $this->tb_region . " WHERE region_id=? ORDER BY region_id desc LIMIT 1";
			    $o = $db->Execute($sql,array((int)$id));
				if ($o && $v=$o->FetchRow())
					return $v[0]; # gat u right;
				else return $this->notin;
			} else return $this->notin;
		}

		function GetDistrictName($id){
			global $db;
			if ($id!=''){
				$sql="SELECT district_name FROM " . $this->tb_district . " WHERE district_id=? ORDER BY district_id desc LIMIT 1";
			    $o = $db->Execute($sql,array((int)$id));
				if ($o && $v=$o->FetchRow())
					return $v[0]; # gat u;
				else return $this->notin;
			} else return $this->notin;
		}

		function GetWardName($id){
			global $db;
			if ($id!=''){
				$sql="SELECT ward_name FROM " . $this->tb_ward . " WHERE ward_id=? ORDER BY ward_id desc LIMIT 1";
			    $o = $db->Execute($sql,array((int)$id));
				if ($o && $v=$o->FetchRow())
					return $v[0]; # gat u;
				else return $this->notin;
			} else return $this->notin;
		}
	}
?>