<?php
/**
* Care2x API package
* @package care_api
*/

/**
*  Core methods. Will be extended by other classes.
*  Note this class should be instantiated only after a "$db" adodb  connector object
* has been established by an adodb instance
* @author Elpidio Latorilla
* @version beta 2.0.1
* @copyright 2002,2003,2004,2005,2005 Elpidio Latorilla
* @package care_api
*/
/**
* Code-only SQL expression value for the Core insert/update builder.
*
* Constructible only in PHP code (never from request data): the builder
* recognizes values solely by `instanceof SqlExpr`, so every string --
* including "NULL", "nullable" or text containing "concat" -- is bound
* as data. This replaces the old substring test that inserted any value
* containing 'null' or 'concat' into the SQL unquoted.
*/
class SqlExpr {
	private $kind;
	private $column;
	private $suffix;
	private function __construct($kind,$column=null,$suffix=null){
		$this->kind=$kind;
		$this->column=$column;
		$this->suffix=$suffix;
	}
	/** SQL NULL literal; binds no parameter. */
	public static function null(){
		return new SqlExpr('null');
	}
	/** Append $suffix to the current value of $column: `col`=CONCAT(`col`,?) with $suffix bound. */
	public static function concatSelf($column,$suffix){
		return new SqlExpr('concat',$column,(string)$suffix);
	}
	public function kind(){ return $this->kind; }
	public function column(){ return $this->column; }
	public function suffix(){ return $this->suffix; }
	/**
	* Legacy string form for raw-SQL call sites that still interpolate
	* ConcatHistory()/ConcatFieldString() into a query string (Stage 5
	* sweep territory). The suffix is quote-escaped here; builder call
	* sites never use this form -- they bind the suffix as a parameter.
	*/
	public function __toString(){
		if($this->kind==='null') return 'NULL';
		if(!is_string($this->column)||!preg_match('/^[a-z0-9_]+$/i',$this->column)){
			error_log('SqlExpr: invalid concat column dropped');
			return 'NULL';
		}
		global $dbtype;
		$esc=str_replace("'","''",$this->suffix);
		if($dbtype=='postgres7'||$dbtype=='postgres') return $this->column." || '".$esc."'";
		return "CONCAT(".$this->column.",'".$esc."')";
	}
}

class Core {
	/**
	* @var string Table name used for core routines. Default table name.
	*/
    var $coretable;
	/**
	* @var string Holder for SQL query. Can be extracted with the "getLastQuery()" method.
	*/
	var $sql='';
	/**
	* @var array  Contains fieldnames of the table named in the $coretable. For internal update/insert operations.
	*/
	var $ref_array=array();
	/**
	* @var array   For internal update/insert operations
	*/
	var $data_array=array();
	/**
	* @var array   For internal update/insert operations
	*/
	var $buffer_array=array();
	/**
	* @var ADODB record object  For sql query results.
	*/
	var $result;
	/**
	* @var string  For update sql queries condition
	*/
	var $where;
	/**
	* @var array Bound parameters for the $where template, in placeholder order.
	*/
	var $where_params=array();
	/**
	* @var string Last transaction error message (never contains bound values).
	*/
	var $last_error='';
	/**
	* @var int  For counting resulting rows. Can be extracted w/ the "LastRecordCount()" method.
	*/
	var $rec_count;
	/**
	* @var mixed
	*/
	var $buffer;
	/**
	* @var array  Used for containing results returned as pointer.
	*/
	var $res=array();
	/**#@+
	* @var boolean
	* @access private
	*/
	var $do_intern;
	var $ok;
	/**#@-*/
	var $is_preloaded=FALSE;
	/**
	*  Internal error message  usually used in debugging.
	* @var string
	* @access private
	*/
	var $error_msg='';
	/**
	* Status items used in sql queries "IN (???)"
	* @var string
	* @access private
	*/
	var $dead_stat="'deleted','hidden','inactive','void'";
	/**
	* Status items used in sql queries "IN (???)"
	* @var string
	* @access private
	*/
	var $normal_stat="'','normal'";
	/**
	* Holds the last inserted private key
	* Needed when SQL entered as a transaction
	* @var string
	* @access private
	*/
	var $last_insert='';
	/**
	* Sets the coretable variable to the name of the database table.
	*
	* This points the core object to that database table and all core routines will use this table
	* until the core table is reset or replaced with another table name
	* @param string Table name
	* @return void
	*/
	function setTable($table) {
	    $this->coretable=$table;
	}
	/**
	* Points the reference variable $ref_array to the field names' array.
	*
	* This field names array corresponds to  the database table set by the setTable() method
	* @param array By reference, the associative array containing the field names.
	* @return boolean
	*/
	function setRefArray(&$array) {
	    if(!is_array($array)){
			return FALSE;
		}else{
	   		$this->ref_array=$array;
			return TRUE;
		}
	}
	/**
	* Points the core data array to the external array that holds the data to be stored.
	* @param array  By reference, the associative array holding the data.
	*/
	function setDataArray(&$array){
	    $this->data_array=$array;
	}
	/**
	* Legacy column-name aliases vs the installed schema.
	*
	* Several tables were renamed in the installer schema
	* (care_encounter_notes, care_target_test, care_yellow_paper,
	* care_phone, care_users: staff_nr/staff_name) while the code --
	* field lists, form fields, data arrays -- kept the old
	* personell_nr/personell_name names, so builder inserts/updates
	* died with "Unknown column 'personell_name'" (Medocs, target
	* paper, yellow paper, phone directory). Map the legacy key to
	* the installed column, but only when the actual table proves
	* it: source column present = keep as-is (e.g.
	* care_personell_assignment.personell_nr is real), target
	* present = rename, neither = drop the legacy key instead of
	* failing the whole save (e.g. personell_nr on
	* care_yellow_paper, which has staff_name only).
	* costitution_type is the same story on care_target_test
	* (installed: tipo_costituzionale).
	* @access private
	*/
	function _legacyColumnAliases(){
		return array('personell_name'=>'staff_name',
			'personell_nr'=>'staff_nr',
			'financial_class'=>'financial_class_nr',
			'current_att_dr'=>'current_att_dr_nr',
			'costitution_type'=>'tipo_costituzionale');
	}
	/** Installed column names of the coretable, cached; null if unknown. */
	function _tableColumns(){
		static $cache=array();
		$table=is_string($this->coretable)?trim($this->coretable,"` \t"):'';
		if($table===''||!$this->_validIdentifier($table)) return null;
		if(array_key_exists($table,$cache)) return $cache[$table];
		$cols=null;
		global $db;
		if(isset($db)&&$db){
			try {
				$res=$db->Execute("SHOW COLUMNS FROM `".$table."`");
				if(is_object($res)){
					$cols=array();
					while($row=$res->FetchRow()){
						if(isset($row['Field'])) $cols[$row['Field']]=true;
					}
					if(empty($cols)) $cols=null;
				}
			} catch(Throwable $ignored){ $cols=null; }
		}
		$cache[$table]=$cols;
		return $cols;
	}
	/**
	* Translate legacy alias keys in a data array (by reference)
	* to the installed column names of the coretable.
	* @access private
	*/
	function _mapLegacyColumns(&$array){
		if(!is_array($array)) return;
		$aliases=$this->_legacyColumnAliases();
		$hit=false;
		foreach($aliases as $from=>$to){
			if(array_key_exists($from,$array)) $hit=true;
		}
		if(!$hit) return;
		$cols=$this->_tableColumns();
		if($cols===null) return;
		foreach($aliases as $from=>$to){
			if(!array_key_exists($from,$array)) continue;
			if(isset($cols[$from])) continue;
			if(isset($cols[$to])){
				if(!array_key_exists($to,$array)) $array[$to]=$array[$from];
			}
			unset($array[$from]);
		}
	}
	/** Same translation for the ref (field-name) array. */
	function _mapLegacyRefArray(){
		if(!is_array($this->ref_array)) return;
		$aliases=$this->_legacyColumnAliases();
		$hit=false;
		foreach($this->ref_array as $v){
			if(isset($aliases[$v])) $hit=true;
		}
		if(!$hit) return;
		$cols=$this->_tableColumns();
		if($cols===null) return;
		$ref=array();
		foreach($this->ref_array as $v){
			if(isset($aliases[$v])&&!isset($cols[$v])){
				if(isset($cols[$aliases[$v]])) $ref[]=$aliases[$v];
				// neither column installed: drop the field name
			}else{
				$ref[]=$v;
			}
		}
		$this->ref_array=$ref;
	}
	/**
	* Checks if a certain database record exists based onthe supplied query condition.
	*
	* Should be used privately.
	* @param string The query "where" condition without the WHERE word.
	* @return boolean
	*/
	function _RecordExists($cond='',$params=array()){
		if(empty($cond)) return FALSE;
		$table=$this->_quotedTable($this->coretable);
		if($table===FALSE) return FALSE;
		# $cond is a code-side fragment; values are bound. Refuse
		# anything beyond column comparisons joined by AND/OR.
		if(!preg_match('/^[a-z0-9_]+\s*(=|<>|!=|>=|<=|>|<)\s*(\?|\'[a-z0-9_ -]*\'|-?\d+)(\s+(AND|OR)\s+[a-z0-9_]+\s*(=|<>|!=|>=|<=|>|<)\s*(\?|\'[a-z0-9_ -]*\'|-?\d+))*$/i',trim((string)$cond))) return FALSE;
		global $db;
		if(!isset($db)||!$db) return FALSE;
		try {
			$res=$db->Execute("SELECT create_time FROM $table WHERE $cond",is_array($params)?array_values($params):array($params));
			return ($res && $res->RecordCount()) ? TRUE : FALSE;
		} catch(Throwable $e){ return FALSE; }
	}
	/** Identifier allowlist: letters, digits, underscore only. */
	function _validIdentifier($name){
		return is_string($name)&&preg_match('/^[a-z0-9_]+$/i',$name)===1;
	}
	/** Backquoted identifier, or FALSE if it fails the allowlist. */
	function _quotedIdentifier($name){
		if(!$this->_validIdentifier($name)){
			error_log('Core builder: invalid column identifier dropped: '.(is_string($name)?$name:gettype($name)));
			return FALSE;
		}
		global $dbtype;
		if($dbtype=='postgres7'||$dbtype=='postgres') return $name;
		return '`'.$name.'`';
	}
	/** Backquoted table name (optional schema.table form), or FALSE if invalid. */
	function _quotedTable($table){
		if(!is_string($table)||$table===''){
			error_log('Core builder: missing table name');
			return FALSE;
		}
		$parts=explode('.',$table);
		if(sizeof($parts)>2){
			error_log('Core builder: invalid table identifier dropped');
			return FALSE;
		}
		$quoted=array();
		foreach($parts as $part){
			$q=$this->_quotedIdentifier($part);
			if($q===FALSE) return FALSE;
			$quoted[]=$q;
		}
		return implode('.',$quoted);
	}
	/**
	* SQL fragment for one builder value; appends bound parameters to $params.
	* Strings are always bound as data. Only SqlExpr (code-only) emits SQL.
	* Returns FALSE for values that cannot be stored (array/object).
	*/
	function _valueFragment($column,$value,&$params,$is_update){
		if($value instanceof SqlExpr){
			if($value->kind()==='null') return 'NULL';
			if($value->kind()==='concat'){
				$col=$this->_quotedIdentifier($value->column());
				if($col===FALSE) return FALSE;
				$params[]=$value->suffix();
				// On INSERT there is no existing row value to append to;
				// store the suffix itself (the old raw CONCAT(col,...) in
				// VALUES evaluated to NULL and lost the history text).
				if(!$is_update) return '?';
				global $dbtype;
				if($dbtype=='postgres7'||$dbtype=='postgres') return $col.' || ?';
				return 'CONCAT('.$col.',?)';
			}
			error_log('Core builder: unknown SqlExpr kind dropped');
			return FALSE;
		}
		if(is_array($value)||is_object($value)){
			error_log('Core builder: non-scalar value for column '.$column.' dropped');
			return FALSE;
		}
		if(is_bool($value)) $value=$value?1:0;
		if(is_float($value)) $value=(string)$value;
		// null stays null, int stays int, everything else (including
		// numeric strings and empty string) stays a string: no sniffing.
		$params[]=$value;
		return '?';
	}
	/**
	* Builds "`col`=fragment,..." for UPDATE; appends params in column order.
	* Invalid column keys are dropped and logged, never interpolated.
	* Note: ref_array membership is enforced by _prepSaveArray() on the
	* internal-array path; direct-array callers use code-written keys that
	* may legitimately include columns outside the current ref_array, so
	* here the identifier allowlist is the gate.
	*/
	function _buildSetList(&$array,&$params){
		$elems=array();
		foreach($array as $x=>$v){
			$col=$this->_quotedIdentifier(is_string($x)?$x:(string)$x);
			if($col===FALSE) continue;
			$frag=$this->_valueFragment($x,$v,$params,TRUE);
			if($frag===FALSE) continue;
			$elems[]=$col.'='.$frag;
		}
		return empty($elems)?FALSE:implode(',',$elems);
	}
	/**
	* Sets the internal sql query variable to the sql query.
	* @param string Query statement.
	*/
	function setSQL(&$sql){
		$this->sql=$sql;
	}
	/**
	* Transaction routine, ADODB transaction. It internally uses the ADODB transaction routine.
	*
	* <code>
	* $sql="INSERT INTO care_users (item) VALUES ('value')";
	* $core->Transact($sql);
	* </code>
	* If the query parameter is empty, the method will use the sql query stored internally.
	* This internal sql query statement must be set with the setSQL() method or direct setting of variable before Transact() is called.
	*
	* <code>
	* $sql="INSERT INTO care_users (item) VALUES ('value')";
	* $core->setSQL($sql);
	* $core->Transact();
	* </code>
	*
	* or internally in class extensions
	*
	* <code>
	* $this->sql="INSERT INTO care_users (item) VALUES ('value')";
	* $this->Transact();
	* </code>
	*
	* @param string sql  SQL query statement.
	* @return TRUE/FALSE
	* @global ADODB db link
	* @access public
	*/
	function Transact($sql='',$params=null) {
		global $db;
		if(!empty($sql)) $this->sql=$sql;
		// Route through the ADOdb shim so legacy inserts get the
		// missing-default-column retry on strict-mode servers.
		try {
			$db->BeginTrans();
			$this->ok = $db->Execute($this->sql,$params);
			$this->last_insert = $db->Insert_ID();
			if($this->ok) { $db->CommitTrans(); return TRUE; } else { $db->RollbackTrans(); return FALSE; }
		} catch(Throwable $e){
			$this->last_error = $e->getMessage();
			try { $db->RollbackTrans(); } catch(Throwable $ignored) {}
			return FALSE;
		}
		if($this->ok) {
			// Legacy ADODB commit removed; PDO handled above
		}
	}
	/**
	* Filters the data array intended for saving, removing the key-value pairs that do not correspond to the table's field names.
	* @access private
	* @return int Size of the resulting data array.
	*/
	function _prepSaveArray(){
		$x='';
		$v='';
		# Legacy personell_*/costitution_type keys -> installed
		# staff_*/tipo_costituzionale columns (see _legacyColumnAliases).
		# This is the choke point for every insert/update from the
		# internal array, including direct callers that bypass the
		# Notes::_insertNotesFromInternalArray() mapping (Medocs).
		$this->_mapLegacyColumns($this->data_array);
		$this->_mapLegacyRefArray();
		reset($this->ref_array);
		reset($this->data_array);
		foreach($this->ref_array as $v){
			// deleted && ($this->data_array[$v]!='') gives errors when var value == 0
			if(array_key_exists($v, $this->data_array)) {
				$this->buffer_array[$v] = $this->data_array[$v];
				if($v==='create_time' && !empty($this->data_array['create_time']) && !($this->data_array['create_time'] instanceof SqlExpr)) $this->buffer_array[$v] = date('YmdHis');
			}
		}
		# Reset the source array index to start
		reset($this->ref_array);
		return sizeof($this->buffer_array);
	}
	/**
	* Inserts data from the internal array previously filled with data by the <var>setDataArray()</var> method.
	*
	* This method also uses the field names from the internal array $ref_array previously set by "use????" methods that point
	* the core object to the proper table and fields names.
	* @access public
	* @return boolean
	*/
	function insertDataFromInternalArray() {
		//$this->data_array=NULL;
		$this->_prepSaveArray();
		# Check if  "create_time" key has a value, if no, create a new value
		//if(!isset($this->buffer_array['create_time'])||empty($this->buffer_array['create_time'])) $this->buffer_array['create_time']=date('YmdHis');
		return $this->insertDataFromArray($this->buffer_array);
	}
	/**
	* Returns all records with the needed items from the table.
	*
	* The table name must be set in the coretable first by <var>setTable()</var> method.
	* @param string  items By reference. Items to be returned from each record fetched from the table. The items should be separted with commas.
	* @return mixed ADODB record object or boolean
	*
	* Example:
	*
	* <code>
	* $items="pid, name_last, name_first, birth_date, sex";
	* $core->setTable('care_person');
	* $persons = $core->getAllItemsObject($items);
	* while($row=$persons->FetchRow()){
	* ...
	* }
	* </code>
	*
	*/
	# Validate a comma-separated select-item list: identifiers,
	# optional table prefix, optional AS alias, or *. FALSE if bad.
	function _validItemList($items){
		if(!is_string($items)||trim($items)==='') return FALSE;
		$out=array();
		foreach(explode(',',$items) as $part){
			$part=trim($part);
			if($part==='*'){ $out[]='*'; continue; }
			if(preg_match('/^([a-z0-9_]+\.)?([a-z0-9_]+)(\s+AS\s+"?([a-z0-9_]+)"?)?$/i',$part,$m)){
				$col=(isset($m[1])&&$m[1]!=='') ? $m[1].'`'.$m[2].'`' : '`'.$m[2].'`';
				if(!empty($m[4])) $col.=' AS "'.$m[4].'"';
				$out[]=$col;
			}else return FALSE;
		}
		return implode(', ',$out);
	}
	function getAllItemsObject(&$items) {
		global $db;
		$cols=$this->_validItemList($items); $table=$this->_quotedTable($this->coretable);
		if($cols===FALSE||$table===FALSE) return FALSE;
		$this->sql="SELECT $cols FROM $table";
        	if($this->res['gaio']=$db->Execute($this->sql)) {
			if($this->rec_count=$this->res['gaio']->RecordCount()) {
				 return $this->res['gaio'];
			} else { return FALSE; }
		} else { return FALSE; }
	}
	/**
	* Returns all records with all items from the table.
	*
	* The table name must be set in the coretable first by setTable() method.
	* @return mixed ADODB record object or boolean
	*
	* Example:
	*
	* <code>
	* $core->setTable('care_person');
	* $persons = $core->getAllDataObject();
	* while($row=$persons->FetchRow()){
	* ...
	* }
	* </code>
	*/
	function getAllDataObject() {
	    global $db;
	    $table=$this->_quotedTable($this->coretable); if($table===FALSE) return FALSE;
	    $this->sql="SELECT * FROM $table";
        if($this->res['gado']=$db->Execute($this->sql)) {
            if($this->rec_count=$this->res['gado']->RecordCount()) {
				 return $this->res['gado'];
			} else { return FALSE; }
		} else { return FALSE; }
	}
	/**
	* Similar to getAllItemsObject() method but returns the records in an associative array.
	*
	* Returns all records with the needed items from the table. The table name must be set in the coretable first by <var>setTable()</var> method.
	*
	* Example:
	* <code>
	* $items="pid, name_last, name_first, birth_date, sex";
	* $core->setTable('care_person');
	* $persons = $core->getAllItemsArray($items);
	* foreach( as =>){
	* ...
	* }
	* </code>
	*
	* @param  string items By reference. Items to be returned from each record fetched from the table. The items should be separted with commas.
	* @return array associative
	* @access private
	*/
	function getAllItemsArray(&$items) {
	    global $db;
	    $cols=$this->_validItemList($items); $table=$this->_quotedTable($this->coretable);
	    if($cols===FALSE||$table===FALSE) return FALSE;
	    $this->sql="SELECT $cols FROM $table";
        if($this->result=$db->Execute($this->sql)) {
            if($this->result->RecordCount()) {
				 //while($this->ref_array=$this->result->FetchRow());
				 //return $this->ref_array;
				 return $this->result->GetArray();
			} else { return FALSE; }
		} else { return FALSE; }
	}
	/**
	* Returns all records with the all items from the table.
	*
	* The table name must be set in the coretable first by setTable() method.
	* @return mixed ADODB record object or boolean
	* @global ADODB db link
	*
	* Example:
	* <code>
	* $core->setTable('care_person');
	* $persons = $core->getAllDataArray();
	* foreach( as =>){
	* ...
	* }
	* </code>
	*/
	function getAllDataArray() {
	    global $db;
	    $table=$this->_quotedTable($this->coretable); if($table===FALSE) return FALSE;
	    $this->sql="SELECT * FROM $table";
        if($this->result=$db->Execute($this->sql)) {
            if($this->result->RecordCount()) {
				 return $this->result->GetArray();
			} else { return FALSE; }
		} else { return FALSE; }
	}
	/**
	* Inserts data from an array  (passed by reference) into a table.
	*
	* This method  uses the table and field names from  internal variables previously set by "use????" methods that point
	* the object to the proper table and fields names. Private or public (preferably private being called by other methods).
	* @access private
	* @param array By reference. The array containing the data. Note: the array keys must correspond to the table field names.
	* @return boolean
	*/
   function insertDataFromArray(&$array) {
		if(!is_array($array)||empty($array)){ return FALSE;}
		$this->_mapLegacyColumns($array);
		$table=$this->_quotedTable($this->coretable);
		if($table===FALSE) return FALSE;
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
		reset($array);
		if(empty($cols)) return FALSE;
		$this->sql="INSERT INTO $table (".implode(',',$cols).") VALUES (".implode(',',$frags).")";
		return $this->Transact('',$params);
	}
	/**
	* Updates a record with the data from an array  (passed by reference) based on the primary key.
	*
	* This method also uses the field names from an internal array previously set by "use????" methods that point
	* the object to the proper table and fields names.
	* private or public (preferably private being called by other methods)
	* @param array Data. By reference. Note: the array keys must correspond to the table field names
	* @param int Key used in the update queries' "where" condition
	* @param boolean Flags if the param $item_nr should be strictly numeric or not. Defaults to TRUE = strictly numeric.
	* @return boolean
	*/
    function updateDataFromArray(&$array,$item_nr='',$isnum=TRUE) {
		if(empty($array)||!is_array($array)) return FALSE;
		$this->_mapLegacyColumns($array);
		if(empty($item_nr)||($isnum&&!is_numeric($item_nr))) return FALSE;
		$table=$this->_quotedTable($this->coretable);
		if($table===FALSE) return FALSE;
		$params=array();
		$elems=$this->_buildSetList($array,$params);
		reset($array);
		if($elems===FALSE){
			$this->where='';
			$this->where_params=array();
			return FALSE;
		}
		if(empty($this->where)){
			$where='`nr`=?';
			// int only for integer-shaped keys; other numeric/string keys
			// bind as strings and MySQL coerces, as before.
			$params[]=($isnum&&preg_match('/^-?[0-9]+$/',(string)$item_nr))?(int)$item_nr:(string)$item_nr;
		}else{
			$where=$this->where;
			foreach($this->where_params as $wp) $params[]=$wp;
		}
		$this->sql="UPDATE $table SET $elems WHERE $where";
		# Reset the condition to prevent affecting subsequent update calls.
		$this->where='';
		$this->where_params=array();
		return $this->Transact('',$params);
	}
	/**
	* Updates a table using data from an internal array previously filled with data by the <var>setDataArray()</var> method.
	*
	* Update the record based on the primary key.
	* This method also uses the field names from an internal array previously set by "use????" methods that point
	* the object to the proper table and fields names.
	* @access public
	* @param int Key used in the update queries' "where" condition
	* @param boolean Flags if the param $item_nr should be strictly numeric or not. Defaults to TRUE = strictly numeric.
	* @return boolean
	*/
    function updateDataFromInternalArray($item_nr='',$isnum=TRUE) {
		if(empty($item_nr)||($isnum&&!is_numeric($item_nr))) return FALSE;
	    $this->_prepSaveArray();
		return $this->updateDataFromArray($this->buffer_array,$item_nr,$isnum);
	}
	/**
	* Returns the the last sql query string
	* @return string
	*/
	function getLastQuery(){
		// Placeholder template only; bound values are never interpolated.
		return $this->sql;
	}
	/**
	* Feturns the value of result
	* @return mixed
	*/
	function getResult(){
		return $this->result;
	}
	/**
	* Feturns the value of error_msg, the internal error message.
	* @return string
	*/
	function getErrorMsg(){
		return $this->error_msg;
	}
	/**
	* Sets the "where"  condition in an update query used with the updateDataFromInternalArray() method.
	*
	* The where condition defaults to "nr='$nr'".
	* @access private
	* @param string cond The constraint for the sql query.
	* @return void
	*/
	function setWhereCondition($cond,$params=array()){
		$this->where=$cond;
		$this->where_params=is_array($params)?array_values($params):array($params);
	}
	/**
	* Returns the value of is_preloaded that is set by methods that preload large number of data.
	* @return boolean
	*/
	function isPreLoaded(){
		return $this->is_preloaded;
	}
	/**
	* Returns the value of rec_count
	* @return int
	*/
	function LastRecordCount(){
		return $this->rec_count;
	}
	/**
	* Saves temporary data to a cache in database.
	* @access public
	* @param string Cached data identification
	* @param mixed By referece.  Data to be saved.
	* @param boolean Signals the type of the data contained in the param $data.  FALSE=nonbinary data, TRUE=binary
	* @return boolean
	*/
	function saveDBCache($id,$data,$bin=FALSE){
		if($bin) $elem='cbinary';
			else $elem='ctext';
		$this->sql="INSERT INTO care_cache (id,$elem,tstamp) VALUES (?,?,?)";
		return $this->Transact('',array($id,$data,date('YmdHis')));
	}
	/**
	* Gets temporary data from the database cache.
	* @access public
	* @param string Cached data identification
	* @param mixed By reference.  Variable for the data to be fetched.
	* @param boolean   Signals the type of data contained in the $data.  FALSE=nonbinary data, TRUE=binary.
	* @return mixed string, binary or boolean
	*/
	function getDBCache($id,&$data,$bin=FALSE){
		global $db;
		$buf = $buf ?? array();
		$buf;
		$row = $row ?? array();
		$row;
		if($bin) $elem='cbinary';
			else $elem='ctext';
		$this->sql="SELECT $elem FROM care_cache WHERE id = ?";
        if($buf=$db->Execute($this->sql,array($id))) {
            if($buf->RecordCount()) {
				 $row=$buf->FetchRow();
				 if(!is_array($row)) return FALSE;
				 $data=$row[$elem] ?? '';
				 return TRUE;
			} else { return FALSE; }
		} else { return FALSE; }
	}
	/**
	* Deletes data from the database cache based on the id key.
	* @access public
	* @param char ID of data for deletion.
	* @return boolean
	*/
	function deleteDBCache($id){
		global $sql_LIKE;
		if(empty($id)) return FALSE;
		$this->sql="DELETE  FROM care_cache WHERE id = ?";
		return $this->Transact('',array($id));
	}
	/**
	* Deletes data from a database table based on the job_id and
	* batch_nr. Used in the update action for the laboratory tables
	* ( chemlabor and baclabor )
	* @access public
	* @param varchar $batch_nr
	* @param varchar $job_id
	* @return boolean
	*/
	function deleteOldValues($batch_nr, $encounter_nr){
		if(empty($batch_nr) || empty($encounter_nr)) return FALSE;
		$table=$this->_quotedTable($this->coretable);
		if($table===FALSE) return FALSE;
		$this->sql="DELETE FROM $table WHERE `batch_nr`=? AND `encounter_nr`=?";
		return $this->Transact('',array($batch_nr,$encounter_nr));
	}
	/**
	* Returns the  core field names of the core table in an array.
	* @access public
	* @return array
	*/
	function coreFieldNames(){
		return $this->ref_array;
	}
	/**
	* Returns a list of filename within a path in array.
	* @access public
	* @param string Path of the filenames relative to the root path.
	* @param string Discriminator string.
	* @param  string The sort direction (ASC or DESC) defaults to ASC (ascending)
	* @return mixed  array or boolean
	*/
	function FilesListArray($path='',$filter='',$sort='ASC'){
		$localpath=$path.'/.';
		//echo "<br>$localpath<br>";
		$this->res['fla']=array();
		if(file_exists($localpath)){
			$handle=@opendir($path);
			if($handle===FALSE) return FALSE;
			$count=0;
 			while (FALSE!==($file = readdir($handle))) {
     			if ($file != "." && $file != ".."){
					if(!empty($filter)){
						if(stristr($file,$filter)){
							$this->res['fla'][$count]=$file;
							$count++;
						}
					}else{
						$this->res['fla'][$count]=$file;
						$count++;
					}
     			}
			}
 			closedir($handle);
			if($count){
				$this->rec_count=$count;
				if($sort=='ASC'){
					@sort($this->res['fla']);
				}elseif($sort=='DESC'){
					@rsort($this->res['fla']);
				}
					return $this->res['fla'];
			}
		}else{
			return FALSE;
		}
	}
	/**
	* Returns the  value of the primary key of a row based on the column OID key
	*
	* Special for postgre and other dbms that returns OID after an insert query
	* @param str Table name
	* @param str Field name of the primary key
	* @param int OID value
	* @return int Non-zero if value ok, else zero if not found
	*/
	function postgre_Insert_ID($table,$pk,$oid=0){
		global $db;
		if(empty($oid)){
			 return 0;
		}else{
			$qt=$this->_quotedTable($table); $qp=$this->_quotedIdentifier($pk);
			if($qt===FALSE||$qp===FALSE) return 0;
			$this->sql="SELECT $qp FROM $qt WHERE oid=?";
			if($result=$db->Execute($this->sql,array((int)$oid))) {
				if($result->RecordCount()) {
					$buf=$result->FetchRow();
					 return is_array($buf) ? ($buf[$pk] ?? 0) : 0;
				} else { return 0; }
			} else { return 0; }
		}
	}
	/**
	* Returns the  value of the last inserted primary key of a row based on the column field name
	*
	* This function uses the  core table set by the child class
	* @param str Field name of the primary key
	* @param int OID value
	* @return int Non-zero if value ok, else zero if not found
	*/
	function LastInsertPK($pk='',$oid=0){
		global $dbtype;
		if(empty($pk)||empty($oid)){
			return $oid;
		}else{
			switch($dbtype){
				case 'mysqli': return $oid;
					break;
				case 'postgres': return $this->postgre_Insert_ID($this->coretable,$pk,$oid);
					break;
				case 'postgres7': return $this->postgre_Insert_ID($this->coretable,$pk,$oid);
					break;
				default: return $oid;
			}
		}
	}
	/**
	* Returns  a field concat string for sql query.
	*
	* This function resolves the problems of concatenating a field value with a string in different db types
	* @param str Field name
	* @param str String to concate
	* @return string
	*/
	function ConcatFieldString($fieldname,$str=''){
		// Returns a code-only SqlExpr: bound as a parameter by the builder,
		// or rendered as an escaped legacy fragment if interpolated into
		// raw SQL by a not-yet-swept call site.
		return SqlExpr::concatSelf($fieldname,$str);
	}
	/**
	* Returns  a "history" field concat string for sql query.
	*
	* This function resolves the problems of concatenating the "history" field value with a string in different db types
	* @param str String
	* @return string
	*/
	function ConcatHistory($str=''){
		return $this->ConcatFieldString('history',$str);
	}
	/**
	* Returns  a "notes" field concat string for sql query.
	*
	* This function resolves the problems of concatenating the "note"  field value with a string in different db types
	* @param str String
	* @return string
	*/
	function ConcatNotes($str=''){
		return $this->ConcatFieldString('notes',$str);
	}
	/**
	* Returns  a field's string for sql query. Portions of the string is replaced by a string.
	*
	* This function resolves the problems of replacing a field value with a string in different db types
	* @param str Field name
	* @param str String to be replaced
	* @param str Replacement string
	* @return string
	*/
	function ReplaceFieldString($fieldname,$str1='',$str2=''){
		if(!$this->_validIdentifier($fieldname)){
			error_log('Core: invalid ReplaceFieldString column dropped');
			return 'NULL';
		}
		$esc1=str_replace("'","''",(string)$str1);
		$esc2=str_replace("'","''",(string)$str2);
		return "REPLACE($fieldname,'$esc1','$esc2')";
	}
}
?>
