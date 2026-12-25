<?php
/**
* @package care_api
*/
/**
*/
require_once($root_path.'include/care_api_classes/class_core.php');
/**
*  Person methods.
*
* Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance
* @author Elpidio Latorilla
* @version beta 2.0.1
* @copyright 2002,2003,2004,2005,2005 Elpidio Latorilla
* @package care_api
*/
class Person extends Core {
	/**#@+
	* @access private
	*/
	/**
	* Table name for person registration data.
	* @var string
	*/
    var $tb_person='care_person';
	/**
	* Table name for city town name.
	* @var string
	*/
	var $tb_citytown='care_address_citytown';
	/**
	* Table name for ethnic origin.
	* Add by Jean-Philippe LIOT 13/05/2004
	* @var string
	*/
	var $tb_ethnic_orig='care_type_ethnic_orig';
	/**
	* Table name for encounter data.
	* @var string
	*/
	var $tb_enc='care_encounter';
	/**
	* Table name for employee data.
	* @var string
	*/
	var $tb_employ='care_personell';
	/**
	* SQL query
	*/
	var $sql;
	/**#@-*/
	/**
	* PID number
	* @var int
	*/
	var $pid;
	/**
	* Sql query result buffer
	* @var adodb record object
	*/
	var $result;
	/**
	* Universal flag
	* @var boolean
	*/
	var $ok;
	/**
	* Internal data buffer
	* @var array
	*/
	var $data_array;
	/**
	* Universal buffer
	* @var mixed
	*/
	var $buffer;
	/** Bound params matching the SearchSelect $buffer SQL. */
	var $buffer_params=array();
	/**
	* Returned row buffer
	* @var array
	*/
	var $row;
	/**
	* Returned person data buffer
	* @var array
	*/
	var $person=array();
	/**
	* Preloaded data flag
	* @var boolean
	*/
	var $is_preloaded=false;
	/**
	* Valid number flag
	* @var boolean
	*/
	var $is_nr=false;
	/**
	* Field names of basic registration data to be returned.
	* @var array
	*/
	var $basic_list='pid,title,name_first,name_last,name_2,name_3,name_middle,name_maiden,name_others,date_birth,
				           sex,addr_str,addr_str_nr,addr_zip,addr_citytown_nr,photo_filename,blood_group';
	/**
	* Field names of table care_person
	* @var array
	*/
	var  $elems_array=array(
				'pid',
				 'title',
				 'date_reg',
				 'name_last',
				 'name_first',
				 'date_birth',
				 'sex',
				 'name_2',
				 'name_3',
				 'name_middle',
				 'name_maiden',
				 'name_others',
				 'date_birth',
				 'blood_group',
				 'addr_str',
				 'addr_str_nr',
				 'addr_zip',
				 'addr_citytown_nr',
				 'phone_1_code',
				 'phone_1_nr',
				 'phone_2_code',
				 'phone_2_nr',
				 'cellphone_1_nr',
				 'cellphone_2_nr',
				 'fax',
				 'email',
				 'civil_status',
				 'photo_filename',
				 'ethnic_orig',
				 'org_id',
				 'sss_nr',
				 'nat_id_nr',
				 'religion',
				 'mother_pid',
				 'father_pid',
				 'contact_person',
				 'contact_pid',
				 'contact_relation',
				 'death_date',
				 'death_encounter_nr',
				 'death_cause',
				 'death_cause_code',
				 'status',
				 'history',
				 'modify_id',
				 'modify_time',
				 'create_id',
				 'create_time',
                 'relative_name_first',
                 'relative_name_last',
                 'relative_phone');
	/**
	* Constructor
	* @param int PID number
	*/
	function __construct($pid='') {
	    $this->pid=$pid;
		$this->ref_array=$this->elems_array;
		$this->coretable=$this->tb_person;
	}
	/**
	* Sets the PID number.
	* @access public
	* @param int PID number
	*/
	function setPID($pid) {
	    $this->pid=$pid;
	}
	/**
	* Resolves the PID number to used in the methods.
	* @access public
	* @param int PID number
	* @return boolean
	*/
	function internResolvePID($pid) {
	    if (empty($pid)) {
		    if(empty($this->pid)) {
			    return false;
			} else { return true; }
		} else {
		     $this->pid=$pid;
			return true;
		}
	}
	/**
	* Checks if PID number exists in the database.
	* @access public
	* @param int PID number
	* @return boolean
	*/
	function InitPIDExists($init_nr){
		global $db;
		// Patch for db where the pid does not start with the predefined init
		//$this->sql="SELECT pid FROM $this->tb_person WHERE pid=$init_nr";
		$this->sql="SELECT pid FROM $this->tb_person";
		if($this->result=$db->Execute($this->sql)){
			if($this->result->RecordCount()){
				return true;
			} else { return false; }
		} else { return false; }
	}
	/**
	* Prepares the internal buffer array for insertion routine.
	* @access private
	*/
	function prepInsertArray(){
        global $_POST;
		$x='';
		$v='';
		$this->data_array=NULL;
		if(!isset($_POST['create_time'])||empty($_POST['create_time'])||(is_string($_POST['create_time'])&&strtolower($_POST['create_time'])==='null')) $_POST['create_time']=date('YmdHis');
		foreach($this->elems_array as $x=>$v) {
	    	if(isset($_POST[$v])&&!empty($_POST[$v])) $this->data_array[$v]=($_POST[$v] ?? '');
	    }
    }
	/**
	* Database transaction. Uses the adodb transaction method.
	* @access private
	*/
	function Transact($sql='',$params=null) {

	    global $db;
	    //$db->debug=true;
        if(!empty($sql)) $this->sql=$sql;

        $db->BeginTrans();
        $this->ok=$db->Execute($this->sql,$params);
        if($this->ok) {
            $db->CommitTrans();
			return true;
        } else {
	        $db->RollbackTrans();
			return false;
	    }
    }
	/**
	* Inserts the data into the care_person table.
	* @access private
	* @param int PID number
	* @return boolean
	*/
    function insertDataFromArray(&$array) {
		global $root_path, $db;
		if(!is_array($array)||empty($array)) return false;
		if(empty($array['death_date'])) $array['death_date']='1970-01-01';
		foreach($array as $k=>$val){ if(is_string($val) && strpos(trim($val),'0000-00-00')===0) $array[$k]='1970-01-01'; }
		$table=$this->_quotedTable($this->tb_person);
		if($table===FALSE) return false;
		$cols=array();
		$frags=array();
		$params=array();
		foreach($array as $x=>$v) {
			$col=$this->_quotedIdentifier(is_string($x)?$x:(string)$x);
			if($col===FALSE) continue;
			$frag=$this->_valueFragment($x,$v,$params,FALSE);
			if($frag===FALSE) continue;
			$cols[]=$col;
			$frags[]=$frag;
		}
		if(empty($cols)) return false;
		$this->sql="INSERT INTO $table (".implode(',',$cols).") VALUES (".implode(',',$frags).")";
		if(!$this->Transact('',$params)) return false;
		require_once($root_path.'include/care_api_classes/class_globalconfig.php');
		$glob_obj=new GlobalConfig($GLOBAL_CONFIG);
		$glob_obj->getConfig();
		/* Fetch the pid */
		$DataArray['name_last'] = $array['name_last'];
		$DataArray['name_first'] = $array['name_first'];
		$DataArray['date_birth'] = $array['date_birth'];
		$DataArray['sex'] = $array['sex'];
		$PIDResult = $this->PIDbyData($DataArray);
		$PIDArray = ($PIDResult && is_object($PIDResult) && method_exists($PIDResult,'FetchRow')) ? $PIDResult->FetchRow() : ['pid'=>null];
		$this->pid = $PIDArray['pid'] ?? null;
		# KwaMoja schema name is an identifier: validate + backquote,
		# never bind; all values bound. Invalid schema skips ERP sync.
		$kwamoja_db=$GLOBAL_CONFIG['kwamoja_database'] ?? '';
		if($kwamoja_db != '' && preg_match('/^[A-Za-z0-9_]+$/',(string)$kwamoja_db)) {
			$kwamoja_db='`'.$kwamoja_db.'`';
			/* Insert into the KwaMoja database */
			/* Get the city/town name */
			$CityResult = $db->Execute(
				"SELECT name FROM care_address_citytown WHERE nr=?",
				array($array['addr_citytown_nr'] ?? ''));
			$CityRow = $CityResult ? $CityResult->FetchRow() : array();
			/* Get the default currency code */
			$DefaultCurrencyResult = $db->Execute(
				"SELECT currencydefault FROM $kwamoja_db.companies");
			$DefaultCurrencyRow = $DefaultCurrencyResult ? $DefaultCurrencyResult->FetchRow() : array();
			/* Get the default price list */
			$DefaultPriceListResult = $db->Execute(
				"SELECT confvalue FROM $kwamoja_db.config WHERE confname='DefaultPriceList'");
			$DefaultPriceListRow = $DefaultPriceListResult ? $DefaultPriceListResult->FetchRow() : array();
			$Result = $db->Execute(
				"INSERT INTO $kwamoja_db.debtorsmaster (
					debtorno, name, address1, address2, address3,
					currcode, salestype, clientsince, paymentterms,
					holdreason, typeid, gender
				) VALUES (?,?,?,?,?,?,?,CURRENT_DATE,?,?,?,?)",
				array($PIDArray['pid'] ?? null,
					($array['name_first'] ?? '').' '.($array['name_last'] ?? ''),
					($array['addr_str_nr'] ?? '').' '.($array['addr_str'] ?? ''),
					$CityRow['name'] ?? '', $array['addr_zip'] ?? '',
					$DefaultCurrencyRow['currencydefault'] ?? '',
					$DefaultPriceListRow['confvalue'] ?? '',
					$GLOBAL_CONFIG['kwamoja_default_terms'] ?? '',
					$GLOBAL_CONFIG['kwamoja_default_reason'] ?? '',
					$GLOBAL_CONFIG['kwamoja_default_debtor_type'] ?? '',
					$array['sex'] ?? ''));
			if ($Result) {
				/* Default branch, always called CASH. */
				$Result = $db->Execute(
					"INSERT INTO $kwamoja_db.custbranch (
						branchcode, debtorno, brname, area, salesman,
						defaultlocation, defaultshipvia, taxgroupid, phoneno
					) VALUES ('CASH',?,?,?,?,?,?,?,?)",
					array($PIDArray['pid'] ?? null,
						'CASH - '.($array['name_first'] ?? '').' '.($array['name_last'] ?? ''),
						$GLOBAL_CONFIG['kwamoja_default_area'] ?? '',
						$GLOBAL_CONFIG['kwamoja_default_salesman'] ?? '',
						$GLOBAL_CONFIG['kwamoja_default_location'] ?? '',
						$GLOBAL_CONFIG['kwamoja_default_shipper'] ?? '',
						$GLOBAL_CONFIG['kwamoja_default_tax_group'] ?? '',
						$PhoneNumber ?? ''));
			}
		}
		return true;
	}
	/**
	* Inserts the data from the internal buffer array into the care_person table.
	*
	* The data must be packed in the buffer array with index keys as outlined in the <var>$elems_array</var> array.
	* @access public
	* @return boolean
	*/
	function insertDataFromInternalArray() {
	    //$this->data_array=NULL;
		$this->prepInsertArray();
		# Check if  "create_time" key has a value, if no, create a new value
		if(!isset($this->buffer_array['create_time'])||empty($this->buffer_array['create_time'])) $this->buffer_array['create_time']=date('YmdHis');
		return $this->insertDataFromArray($this->data_array);
	}


	/**
	* Gets all person registration information based on its PID number key.
	*
	* The returned adodb record object contains a row or array.
	* This array contains data with the following index keys:
	* - all index keys as outlined in the <var>$elems_array</var> array
	* - addr_citytown_name = name of the city or town
	*
	* @access public
	* @param int PID number
	* @return mixed adodb object or boolean
	*/
	function getAllInfoObject($pid='') {
	    global $db;

		if(!$this->internResolvePID($pid)) return false;
	    $this->sql="SELECT p.*, addr.name AS addr_citytown_name,ethnic.name AS ethnic_orig_txt
					FROM $this->tb_person AS p
					LEFT JOIN  $this->tb_citytown AS addr ON p.addr_citytown_nr=addr.nr
					LEFT JOIN  $this->tb_ethnic_orig AS ethnic ON p.ethnic_orig=ethnic.nr
					WHERE p.pid=? ";
        if($this->result=$db->Execute($this->sql,array($this->pid))) {
            if($this->result->RecordCount()) {
				 return $this->result;
			} else { return false; }
		} else { return false; }
	}
	/**
	* Same as getAllInfoObject() but returns a 2 dimensional array.
	*
	* The returned  data in the array have the following index keys:
	* - all index keys as outlined in the <var>$elems_array</var> array
	* - citytown = name of the city or town
	*
	* @access public
	* @param int PID number
	* @return mixed array or boolean
	*/
	function getAllInfoArray($pid='') {
	    global $db;
		 $x='';
		 $v='';
		if(!$this->internResolvePID($pid)) return false;

	    $this->sql="SELECT p.* , addr.name AS citytown
					FROM $this->tb_person AS p LEFT JOIN $this->tb_citytown AS addr ON p.addr_citytown_nr=addr.nr
					WHERE p.pid=?";

        	if($this->result=$db->Execute($this->sql,array($this->pid))) {

			if($this->result->RecordCount()) {
				return $this->row=$this->result->FetchRow();
			} else { return false; }
		} else { return false; }
	}
	/**
	* Gets a particular registration item based on its PID number.
	*
	* Use this preferably after the person registration data was successfully preloaded in the internal buffer with the <var>preloadPersonInfo()</var> method.
	* For details on field names of items that can be fetched, see the <var>$elems_array</var> array.
	* @access private
	* @param string Field name of the item to be fetched
	* @param int PID number
	* @return mixed string, integer, or boolean
	*/
	function getValue($item,$pid='') {
	    global $db;

	    if($this->is_preloaded) {
		    if(isset($this->person[$item])) return $this->person[$item];
		        else  return false;
		} else {
		    if(!$this->internResolvePID($pid)) return false;
		    # Column name is an identifier: allowlist (elems_array
		    # plus fields the named getters request), never bound.
		    $allowed=array_merge($this->elems_array,
		    	array('citizenship','addr_is_valid','ethnic_origin','date_update'));
		    if(!in_array($item,$allowed,true)) return false;
		    $this->sql="SELECT `$item` FROM $this->tb_person WHERE pid=?";
           		 if($this->result=$db->Execute($this->sql,array($this->pid))) {
                		if($this->result->RecordCount()) {
				     $this->person=$this->result->FetchRow();
				     return $this->person[$item];
			    } else { return false; }
		    } else { return false; }
		}
	}
	/**
	* Gets registration items based on an item list and PID number.
	*
	* For details on field names of items that can be fetched, see the <var>$elems_array</var> array.
	* Several items can be fetched at once but their field names must be separated by comma.
	* @access public
	* @param string Field names of items to be fetched separated by comma.
	* @param int PID number
	* @return mixed
	*/
	function getValueByList($list,$pid='') {
	    global $db;

		if(empty($list)) return false;
		if(!$this->internResolvePID($pid)) return false;
		# Column list identifiers: keep only allowlisted fields.
		$allowed=array_merge($this->elems_array,
			array('citizenship','addr_is_valid','ethnic_origin','date_update'));
		$cols=array();
		foreach(explode(',',$list) as $col){
			$col=trim($col);
			if(in_array($col,$allowed,true)) $cols[]='`'.$col.'`';
		}
		if(empty($cols)) return false;
		$this->sql="SELECT ".implode(',',$cols)." FROM $this->tb_person WHERE pid=?";
        if($this->result=$db->Execute($this->sql,array($this->pid))) {
            if($this->result->RecordCount()) {
				$this->person=$this->result->FetchRow();
				return $this->person;
			} else { return false; }
		} else { return false; }
	}
	/**
	* Preloads the person registration data in the internal buffer <var>$person</var>.
	*
	* The preload success status is stored in the <var>$is_preloaded</var> variable.
	* The buffered adodb record object contains a row or array.
	* This array contains data with index keys as outlined in the <var>$elems_array</var> array
	*
	* @access public
	* @param int PID number
	* @return boolean
	*/
	function preloadPersonInfo($pid) {
	    global $db;

		if(!$this->internResolvePID($pid)) return false;
		$this->sql="SELECT * FROM $this->tb_person WHERE pid=?";
        if($this->result=$db->Execute($this->sql,array($this->pid))) {
            if($this->result->RecordCount()) {
				 $this->person=$this->result->FetchRow();
				 $this->is_preloaded=true;
				 return true;
			} else { return false; }
		} else { return false; }
	}
	/**#@+
	*
	* Use this preferably after the person registration data was successfully preloaded in the internal buffer with the <var>preloadPersonInfo()</var> method.
	* @access public
	* @return string
	*/
	/**
	* Returns person's first name.
	*/
	function FirstName() {
        return $this->getValue('name_first');
	}
	/**
	* Returns person's last or family name.
	*/
	function LastName() {
        return  $this->getValue('name_last');
	}
	/**
	* Returns person's second name.
	*/
	function SecondName() {
        return  $this->getValue('name_2');
	}
	/**
	* Returns person's third name.
	*/
	function ThirdName() {
        return  $this->getValue('name_3');
	}
	/**
	* Returns person's middle name.
	*/
	function MiddleName() {
        return  $this->getValue('name_middle');
	}
	/**
	* Returns person's maiden (unmarried) name.
	*/
	function MaidenName() {
        return  $this->getValue('name_maiden');
	}
	/**
	* Returns person's other name(s).
	*/
	function OtherName() {
        return  $this->getValue('name_others');
	}
	/**
	* Returns person's date of birth.
	*/
	function BirthDate() {
        return  $this->getValue('date_birth');
	}
	/**
	* Returns street number. Not stricly numeric. Could be alphanumeric.
	*/
	function StreetNr() {
        return  $this->getValue('addr_str_nr');
	}
	/**
	* Returns street name.
	*/
	function StreetName() {
        return  $this->getValue('addr_str');
	}
	/**
	* Returns ZIP code.
	*/
	function ZIPCode() {
        return  $this->getValue('addr_zip');
	}
	/**
	* Returns the valid address status. Returns 1 or 0.
	*/
	function isValidAddress() {
        return  $this->getValue('addr_is_valid');
	}
	/**
	* Returns the city or town code number. Reserved.
	*/
	function CityTownCode() {
        return  $this->getValue('addr_citytown_nr');
	}
	/**
	* Returns citizenship.
	*/
	function Citizenship() {
        return  $this->getValue('citizenship');
	}
	/**
	* Returns first phone area code.
	*/
	function FirstPhoneAreaCode() {
        return  $this->getValue('phone_1_code');
	}
	/**
	* Returns first phone number. Can be used as private phone number.
	*/
	function FirstPhoneNumber() {
        return  $this->getValue('phone_1_nr');
	}
	/**
	* Returns second phone area code.
	*/
	function SecondPhoneAreaCode() {
        return  $this->getValue('phone_2_code');
	}
	/**
	* Returns second phone number. Can be used as business phone number.
	*/
	function SecondPhoneNumber() {
        return  $this->getValue('phone_2_nr');
	}
	/**
	* Returns first cellphone number. Can be used as private cellphone number.
	*/
	function FirstCellphoneNumber() {
        return  $this->getValue('cellphone_1_nr');
	}
	/**
	* Returns second cellphone number.Can be used as business cellphone number
	*/
	function SecondCellphoneNumber() {
        return  $this->getValue('cellphone_2_nr');
	}
	/**
	* Returns fax number.
	*/
	function FaxNumber() {
        return  $this->getValue('fax');
	}
	/**
	* Returns email address.
	*/
	function EmailAddress() {
        return  $this->getValue('email');
	}
	/**
	* Returns sex.
	*/
	function Sex() {
        return  $this->getValue('sex');
	}
	/**
	* Returns title.
	*/
	function Title() {
        return  $this->getValue('title');
	}
	/**
	* Returns filename of stored id photo.
	*/
	function PhotoFilename() {
        return  $this->getValue('photo_filename');
	}
	/**
	* Returns ethnic origin.
	*/
	function EthnicOrigin() {
        return  $this->getValue('ethnic_origin');
	}
	/**
	* Returns organization id.
	*/
	function OrgID() {
        return  $this->getValue('org_id');
	}
	/**
	* Returns social security (system) number.
	*/
	function SSSNumber() {
        return  $this->getValue('sss_nr');
	}
	/**
	* Returns national id number.
	*/
	function NationalIDNumber() {
        return  $this->getValue('nat_id_nr');
	}
	/**
	* Returns religion.
	*/
	function Religion() {
        return  $this->getValue('religion');
	}
	/**
	* Returns pid number of mother.
	*/
	function MotherPID() {
        return  $this->getValue('mother_pid');
	}
	/**
	* Returns pid number of father.
	*/
	function FatherPID() {
        return  $this->getValue('father_pid');
	}
	/**
	* Returns date of death. In case person is deceased.
	*/
	function DeathDate() {
        return  $this->getValue('death_date');
	}
	/**
	* Returns case of death. In case person is deceased.
	*/
	function DeathCause() {
        return  $this->getValue('death_cause');
	}
	/**
	 * returns a list of other hospital numbers
	 *
	 * Added by Kurt Brauchli
	 * @access public
	 * @return Associative array
	 */
	function OtherHospNrList(){
		global $db;
		if($this->pid){
			$sql = "SELECT * FROM care_person_other_number WHERE pid=? AND status NOT IN ($this->dead_stat)";
			$result = $db->Execute($sql,array($this->pid));
			if( !$result )
				return false;

			unset($other_hosp_no);
			while( $row = $result->FetchRow() ){
				$other_hosp_no[$row['org']] = $row['other_nr'];
			}
			return (isset($other_hosp_no)) ? $other_hosp_no : '';
		}else{
			return FALSE;
		}
	}
	/**
	 * Sets the number for other hospitals (orgs)
	 *
	 * Added by Kurt Brauchli. Enhanced by Elpidio Latorilla 2004-05-23
	 * @access public
	 * @param string The other hospital, org , or institution
	 * @param int The other number
	 * @param string User id
	 * @return Boolean
	 */
	function OtherHospNrSet($org='',$other_nr='',$user='system'){
		global $db;

		if(empty($org)) return FALSE;
		if(empty($other_nr)){
			// We do not delete the record but instead set its status to "deleted"
			$this->sql = "UPDATE care_person_other_number
							SET status='deleted',
								history=CONCAT(history,?),
								modify_id=?,
								modify_time=?
							WHERE org=? AND pid=?";
			$params=array("Deleted ".date('Y-m-d H:i:s')." ".$user."\n",
				$user,date('YmdHis'),$org,$this->pid);
		}else{
			$this->sql = "SELECT other_nr FROM care_person_other_number WHERE org=? AND pid=?";

			if($result = $db->Execute($this->sql,array($org,$this->pid))){
				if( $row = $result->FetchRow() ){
					# If old number equals new number, we just set the status to "normal"
					# else change the number but document the old number in history
					if($row['other_nr']==$other_nr){
						$this->sql="UPDATE care_person_other_number
									SET status='normal',
									history=CONCAT(history,?),
									modify_id=?, modify_time=?
									WHERE org=? AND pid=?";
						$params=array("Reactivated ".date('Y-m-d H:i:s')." ".$user."\n",
							$user,date('YmdHis'),$org,$this->pid);
					}else{
						$this->sql="UPDATE care_person_other_number
									SET other_nr=?,
									status='normal',
									history=CONCAT(history,?),
									modify_id=?, modify_time=?
									WHERE org=? AND pid=?";
						$params=array($other_nr,
							"Changed (".$row['other_nr'].") -> ($other_nr) ".date('Y-m-d H:i:s')." ".$user."\n",
							$user,date('YmdHis'),$org,$this->pid);
					}
				}else{
					$this->sql = "INSERT INTO care_person_other_number (pid,other_nr,org,status,history,create_id,create_time) ".
								" VALUES(?,?,?,'normal',?,?,?)";
					$params=array($this->pid,$other_nr,$org,
						"Created ".date('Y-m-d H:i:s')." ".$user."\n",
						$user,date('YmdHis'));
				}
			}else{
				return FALSE;
			}
		}
		return $this->Transact($this->sql,$params);
	}
	/**
	* Returns table record's technical status.
	*/
	function RecordStatus() {
        return  $this->getValue('status');
	}
	/**
	* Returns table record's history.
	*/
	function RecordHistory() {
        return  $this->getValue('history');
	}
	/**#@-*/
	/**
	* Returns encounter number in case person died during that encounter.
	* @access public
	* @return int
	*/
	function DeathEncounterNumber() {
        return  $this->getValue('death_encounter_nr');
	}
	/**
	* Returns city or town name based on its "nr" key.
	* @access public
	* @return mixed string or boolean
	*/
	function CityTownName($code_nr=''){
	    global $db;
		if(!$this->is_preloaded && !is_numeric($code_nr)) return false;
		if($this->is_preloaded && !is_numeric($this->CityTownCode())) return false;
		$nr=(!$this->is_preloaded) ? $code_nr : $this->CityTownCode();
		$this->sql="SELECT name FROM $this->tb_citytown WHERE nr=?";
        if($this->result=$db->Execute($this->sql,array($nr))) {
            if($this->result->RecordCount()) {
				 $this->row=$this->result->FetchRow();
				 return $this->row['name'];
			} else { return false; }
		} else { return false; }
    }
	/**
	* Returns person registration items as listed in the <var>$basic_list</var> array based on pid key.
	*
	* The data is returned as associative array.
	* @access public
	* @param int PID number
	* @return mixed string or boolean
	*/
	function BasicDataArray($pid){
        if(!$this->internResolvePID($pid)) return false;
		return $this->getValueByList($this->basic_list,$this->pid);
	}
	/**
	* Adds a "View" note in the history field of the person's registration record.
	*
	* @access public
	* @param string Name of viewing person
	* @param int PID number
	* @return mixed string or boolean
	*/
	function setHistorySeen($encoder='',$pid=''){
		if(empty($encoder)) return false;
		if(!$this->internResolvePID($pid)) return false;
        $this->sql="UPDATE $this->tb_person SET history=CONCAT(history,?) WHERE pid=?";
		return $this->Transact($this->sql,
			array("\nView ".date('Y-m-d H:i:s')." = $encoder",$this->pid)) ? true : false;
	}
	/**
	* Checks if a person is currently admitted (either inpatient & outpatient).
	*
	* If person is currently admitted, his current encounter number is returned, else FALSE.
	* @access public
	* @param int PID number
	* @return mixed integer or boolean
	*/
	function CurrentEncounter($pid){
	    global $db;
		if(!$pid) return false;
		$this->sql="SELECT encounter_nr FROM $this->tb_enc WHERE pid=? AND is_discharged=0 AND (encounter_status <> 'cancelled' OR encounter_status IS NULL) AND (status NOT IN ($this->dead_stat) OR status IS NULL)";
		if($buf=$db->Execute($this->sql,array($pid))){
		    if($buf->RecordCount()) {
				$buf2=$buf->FetchRow();
				//echo $this->sql;
				return $buf2['encounter_nr'];
			}else{return false;}
		}else{return false;}
	}
	/**
	* Gets all encounters of a person based on its pid key.
	*
	* The returned adodb record object contains rows of arrays.
	* Each array contains the encounter data with the following index keys:
	* - encounter_nr = the encounter number
	* - encounter_class_nr = encountr class number, contains 1 (inpatient) or 2 (outpatient), etc.
	* - is_discharged = discharge flag, contains 0 (not discharged) or  1 (discharged)
	* - discharge_date = date of discharge (end of encounter)
	*
	* @access public
	* @param int PID number
	* @return mixed integer or boolean
	*/
	function EncounterList($pid){
	    global $db;
		if(!$pid) return false;
		$this->sql="SELECT encounter_nr,encounter_date,encounter_class_nr,is_discharged,discharge_date FROM $this->tb_enc WHERE pid=? AND status NOT IN ($this->dead_stat)";
		if($this->res['_enl']=$db->Execute($this->sql,array($pid))){
		    if($this->rec_count=$this->res['_enl']->RecordCount()) {
				return $this->res['_enl'];
			}else{return false;}
		}else{return false;}
	}
	/**
	* Searches and returns a list of persons based on search key.
	*
	* The returned adodb record object contains rows of arrays.
	* Each array contains the encounter data with the following index keys:
	* - pid = the PID number
	* - name_last = person's last or family name
	* - name_first = person's first or given name
	* - date_birth = date of birth
	* - sex = sex
	*
	* @access public
	* @param string Search keyword
	* @param string Sort by the item name, default = name_last (last/family name)
	*�@param string Sort direction, default = ASC (ascending)
	* @return mixed integer or boolean
	*/
	function Persons($searchkey='',$order_item='name_last',$order_dir='ASC'){
	    global $db, $sql_LIKE;
		$searchkey=trim($searchkey);
		$searchkey=strtr($searchkey,'*?','%_');
		if(is_numeric($searchkey)) {
			$searchkey=(int) $searchkey;
			$this->is_nr=true;
			$order_item='pid';
			if(empty($order_dir)) $order_dir='DESC';
		} else {
			if(empty($order_item)) $order_item='name_last';
			if(empty($order_dir)) $order_dir='ASC';
			$this->is_nr=false;
		}

		return $this->SearchSelect($searchkey,'','',$order_item,$order_dir);
	}
	/**
	* Searches and returns a block list of persons based on search key.
	*
	* The following can be set:
	* - maximum number of rows in the returned list
	* - beginning row offset
	* - Field name for sorting
	* - Sort direction
	* - A boolean flag to include the first name in searching
	*
	* The returned adodb record object contains rows of arrays.
	* Each array contains the encounter data with the following index keys:
	* - pid = the PID number
	* - name_last = person's last or family name
	* - name_first = person's first or given name
	* - date_birth = date of birth in YYYY-mm-dd format
	* - sex = sex
	* - death_date = The date the person died (if applicable)
	* - addr_zip = Address zip code
	* - status = Record status
	*
	* @access public
	* @param string Search keyword
	* @param string Sort by the item name, default = name_last (last/family name)
	*�@param string Sort direction, default = ASC (ascending)
	* @return mixed integer or boolean
	*/
	function SearchSelect($searchkey='',$maxcount=100,$offset=0,$oitem='name_last',$odir='ASC',$fname=FALSE){
		global $db, $sql_LIKE, $root_path;
		if(empty($maxcount)) $maxcount=100;
		if(empty($offset)) $offset=0;
		$maxcount=(int)$maxcount; $offset=(int)$offset;

		include_once($root_path.'include/core/inc_date_format_functions.php');

		# Stage 5 LIKE policy: values bound; intentional *? user
		# wildcards (translated to %_ as before) and typed %/_ stay
		# live, backslash escaped to match literally.
		$like_esc=function($v){ return str_replace('\\','\\\\',(string)$v); };
		$params=array();
		# ORDER BY identifiers cannot be bound: allowlist, else none.
		if(!in_array($oitem,array('pid','sex','name_last','name_first','date_birth','addr_zip'),true)) $oitem='';
		$odir=strtoupper((string)$odir);
		if(!in_array($odir,array('ASC','DESC'),true)) $odir='';

		# convert * and ? to % and &
		$searchkey=strtr((string)$searchkey,'*?','%_');
		$searchkey=trim($searchkey);
		$suchwort=$searchkey;

		if(is_numeric($suchwort)) {
			$suchwort=(int) $suchwort;
			$this->is_nr=TRUE;
			if(empty($oitem)) $oitem='pid';
			if(empty($odir)) $odir='DESC'; # default, latest pid at top
			$sql2="	WHERE pid=? ";
			$params=array($suchwort);
		} else {
			# Try to detect if searchkey is composite of first name + last name
			$lastnamefirst=stristr($searchkey,',') ? TRUE : FALSE;
			$searchkey=strtr($searchkey,',',' ');
			$cbuffer=explode(' ',$searchkey);
			$comp=array();
			for($x=0;$x<sizeof($cbuffer);$x++){
				$cbuffer[$x]=trim($cbuffer[$x]);
				if($cbuffer[$x]!='') $comp[]=$cbuffer[$x];
			}
			if($lastnamefirst){
				$fn=$comp[1] ?? ''; $ln=$comp[0] ?? ''; $bd=$comp[2] ?? '';
			}else{
				$fn=$comp[0] ?? ''; $ln=$comp[1] ?? ''; $bd=$comp[2] ?? '';
			}
			# Check the size of the comp
			if(sizeof($comp)>1){
				$sql2=" WHERE (name_last $sql_LIKE ? AND name_first $sql_LIKE ?)";
				$params=array($like_esc(strtr($ln,'+',' ')).'%',$like_esc(strtr($fn,'+',' ')).'%');
				if(!empty($bd)){
					$DOB=@formatDate2STD($bd,$date_format ?? null);
					if($DOB=='') {
						$sql2.=" AND date_birth $sql_LIKE ? ";
						$params[]=$like_esc($bd).'%';
					}else{
						$sql2.=" AND date_birth = ? ";
						$params[]=$DOB;
					}
				}
			}else{
				# Check if * or %
				if($suchwort=='%'||$suchwort=='%%'){
					$sql2=" WHERE status NOT IN ($this->dead_stat)";
				}else{
					# Check if it is a complete DOB
					$DOB=@formatDate2STD($suchwort,$date_format ?? null);
					if($DOB=='') {
						if(defined('SHOW_FIRSTNAME_CONTROLLER')&&SHOW_FIRSTNAME_CONTROLLER&&$fname){
							$sql2=" WHERE name_last $sql_LIKE ? OR name_first $sql_LIKE ?";
							$params=array($like_esc(strtr($suchwort,'+',' ')).'%',
								$like_esc(strtr($suchwort,'+',' ')).'%');
						}else{
							$sql2=" WHERE name_last $sql_LIKE ? ";
							$params=array($like_esc(strtr($suchwort,'+',' ')).'%');
						}
					}else{
						$sql2=" WHERE date_birth = ?";
						$params=array($DOB);
					}
					$sql2.=" AND status NOT IN ($this->dead_stat) ";
				}
			}
		 }

		# Buffer + params are stored together for pagination
		# (class_gui_search_person saves both to the session).
		$this->buffer=$this->tb_person.$sql2;
		$this->buffer_params=$params;

		if(!in_array($oitem,array('pid','sex','name_last','name_first','date_birth','addr_zip','status','death_date'),true)) $oitem='';
		$odir=(strtoupper((string)$odir)==='DESC')?'DESC':'ASC';
		if(!empty($oitem)) {
			$sql3 =" ORDER BY $oitem $odir";
		} else {
			$sql3 =" ";
		}

		$this->sql='SELECT pid, name_last, name_first, date_birth, addr_zip, sex, death_date, status FROM '.$this->buffer.$sql3; // base query

		# Shim SelectLimit binds params and int-casts LIMIT/OFFSET.
		# Return type preserved: array of rows, or false when empty.
		$result=$db->SelectLimit($this->sql,$maxcount,$offset,$params);
		if($result===false) return false;
		$rows=$result->GetArray();
		$this->rec_count=count($rows);
		return $rows ?: false;
	}
	/**
	* Checks if the person is currently employed in this hospital.
	*
	* If currently employed the employee number is returned, else FALSE.
	* @access public
	* @param int PID number
	* @return mixed integer or boolean
	*/
	function CurrentEmployment($pid){
	    global $db;
		if(!$pid) return false;
		$this->sql="SELECT nr FROM $this->tb_employ
							WHERE pid=? AND is_discharged IN ('',0) AND status NOT IN ($this->dead_stat)";
		if($buf=$db->Execute($this->sql,array($pid))){
			if($buf->RecordCount()){
				$buf2=$buf->FetchRow();
				return is_array($buf2) ? ($buf2['nr'] ?? false) : false;
			}else{return false;}
		}else{return false;}
	}
	/**
	* Sets death information.
	*
	* The data must be passed by reference with associative array.
	* Data array must have the following index keys.
	* - 'death_date' = date of death
	* - 'death_encounter_nr' = encounter number in case person died during that encounter
	* - 'death_cause' = text of death cause
	* - 'death_cause_code' = code of death cause (if available)
	* - 'history' = text to be appended to "history" item
	* - 'modify_id' = name of user
	* - 'modify_time' = time of this modification in yyyymmddhhMMss format
	*
	* @access public
	* @param int PID number
	* @param array Death information.
	* @return mixed integer or boolean
	*/
	function setDeathInfo($pid,&$data){
		$this->setDataArray($data);
		$this->setWhereCondition('pid=?',array($pid));
		return $this->updateDataFromInternalArray($pid);
	}
	/**
	* Returns the PID ('nr' of a column) based on OID key
	*
	* Special for postgresql or dbms that returns an OID key after an insert
	*
	* @access public
	* @param int OID return insert key of a column
	* @return mixed integer or boolean
	*/
	function postgre_PIDbyOID($oid=0){
		if(!$oid) return false;
		else return $this->postgre_Insert_ID($this->tb_person,'pid',$oid);
	}

	/**
	* returns basic data of living person(s) based on family name, first name & b-day
	*
	* @access public
	* @param array The data keys
	* @param boolean Flags if non-living persons are also returned. Default = FALSE
	* @return mixed array or boolean
	*/
	function PIDbyData(&$data,$deadtoo=FALSE){
		global $db, $sql_LIKE, $dbf_nodate;
		$table=$this->_quotedTable($this->tb_person);
		if($table===FALSE) return false;
		$like=($sql_LIKE==='LIKE'||$sql_LIKE==='like')?'LIKE':'=';
		$esc=function($v){ return str_replace(array('\\','%','_'),array('\\\\','\\%','\\_'),(string)$v); };
		$this->sql="SELECT pid,name_last,name_first,date_birth,sex FROM $table WHERE name_last $like ?
					AND name_first $like ?
					AND date_birth=?
					AND sex $like ?";
		$params=array($esc($data['name_last'] ?? ''),$esc($data['name_first'] ?? ''),($data['date_birth'] ?? ''),$esc($data['sex'] ?? ''));
		if(!$deadtoo){ $this->sql.=" AND death_date=?"; $params[]=$dbf_nodate; }
		try {
			$pdo = Database::pdo();
			$stmt = $pdo->prepare($this->sql);
			$stmt->execute($params);
			$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
			if($rows){
				return new class($rows) {
					private $rows; public $RecordCount;
					function __construct($r){ $this->rows=$r; $this->RecordCount=count($r); }
					function FetchRow(){ return array_shift($this->rows); }
					function RecordCount(){ return $this->RecordCount; }
				};
			} else { return false; }
		} catch(Throwable $e){ return false; }
	}
	/**
	* Sets the  filename if the person in the databank
	*
	* @access public
	* @param int PID number
	* @param string Filename
	* @return mixed string or boolean
	*/
	function setPhotoFilename($pid='',$fn=''){
	    global $db, $_SESSION;
		if(empty($pid)||empty($fn)) return false;
		if(!$this->internResolvePID($pid)) return false;

		 $this->sql="UPDATE $this->tb_person SET photo_filename=?,
		 			history=CONCAT(history,?) WHERE pid=?";
		return $this->Transact($this->sql,array($fn,
			"\nPhoto set ".date('Y-m-d H:i:s')." = ".($_SESSION['sess_user_name'] ?? ''),
			$this->pid));
	}
}
?>
