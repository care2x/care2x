<?php
require_once('inc_init_main.php');
require_once($root_path.'vendor/adodb/adodb-php/adodb.inc.php');
if(file_exists($root_path.'vendor/pear/PEAR.php')) require_once($root_path.'vendor/adodb/adodb-php/adodb-errorpear.inc.php');
require_once($root_path.'vendor/adodb/adodb-php/adodb-pager.inc.php');

/**
 * @class      AccessLogs
 * @short      Simple Read/Write log manager
 * @version    $Id$
 */

class AccessLog {

	private $conn;
	private $TB = "care_accesslog";
	private $ID = "ID";
	private $DT = "DATETIME";
	private $IP = "IP";
	private $LG = "LOGNOTE";
	private $UI = "USERID";
	private $UN = "USERNAME";
	private $PA = "PASSWORD";
	private $TF = "THISFILE";
	private $FF = "FILEFORWARD";
	private $LS = "LOGIN_SUCCESS";


	function __construct(  ) {
		global $dbtype,$dbhost,$dbusername,$dbpassword,$dbname;

		$this->conn = ADONewConnection($dbtype);
		$this->conn->PConnect($dbhost,$dbusername,$dbpassword,$dbname);

		if (!$this->conn || !$this->conn->IsConnected()){
    		error_log('AccessLog: database connection failed');
		}
	}

	# $params: optional bound values for ? placeholders in $sql.
	# ADODB_Pager itself cannot bind (it calls PageExecute without
	# an input array), so a subclass passes them through. Existing
	# callers passing a plain SQL string keep working unchanged.
	public function RenderLogsTable ( $sql, $params = null ) {

		$pager = new AccessLogPager($this->conn,$sql);
		$pager->bind_params = is_array($params) ? array_values($params) : null;
    	return $pager->Render($rows_per_page=10);

	}

	/*
	 * writes a log line
	 *
	 * The $password parameter is kept only so existing callers do not
	 * break: attempted passwords are never written to the log. The
	 * PASSWORD column is always stored empty (schema unchanged).
	 * All values are bound as parameters.
	 */
	public function writeline( $datetime = '', $ip = '', $lognote = '',
							$userid = '', $username = '', $password = '',
							$thisfile = '', $fileforward = '', $loginsuccess = '0' ) {

		# Callers pass 'Y-m-d/H:i'; normalize to a real datetime value
		# so the column stores the actual time (needed for the
		# recent-failure counting below).
		if(preg_match('/^(\d{4}-\d{2}-\d{2})\/(\d{2}:\d{2})$/',(string)$datetime,$m)){
			$datetime=$m[1].' '.$m[2].':00';
		}elseif(!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}(:\d{2})?$/',(string)$datetime)){
			$datetime=date('Y-m-d H:i:s');
		}

		$rs = $this->conn->Execute(
			"INSERT INTO " . $this->TB . " ( "
				. $this->DT . ", "
				. $this->IP . ", "
				. $this->LG . ", "
				. $this->UI . ", "
				. $this->UN . ", "
				. $this->PA . ", "
				. $this->TF . ", "
				. $this->FF . ", "
				. $this->LS . " )
				VALUES (?, ?, ?, ?, ?, '', ?, ?, ?)",
			array(
				(string)$datetime,
				(string)$ip,
				(string)$lognote,
				(string)$userid,
				(string)$username,
				(string)$thisfile,
				(string)$fileforward,
				(int)$loginsuccess,
			)
		);

		if (!$rs){
    		error_log('AccessLog: insert failed: '.$this->conn->ErrorMsg());
    		return false;
		}

		return true;
	}

	/*
	 * Count failed login attempts for one login id + IP pair within
	 * the last $minutes minutes. Used for progressive login delay.
	 * Returns 0 on any error so a log problem never blocks logins.
	 */
	public function recentFailureCount( $userid = '', $ip = '', $minutes = 15 ) {
		if(!$this->conn || !$this->conn->IsConnected()) return 0;
		$minutes=(int)$minutes;
		if($minutes<1) $minutes=15;
		$since=date('Y-m-d H:i:s',time()-($minutes*60));
		$rs=$this->conn->Execute(
			"SELECT COUNT(*) AS cnt FROM " . $this->TB
				. " WHERE " . $this->UI . "=? AND " . $this->IP . "=?"
				. " AND " . $this->LS . "=0 AND " . $this->DT . ">=?",
			array((string)$userid,(string)$ip,$since)
		);
		if(!$rs) return 0;
		$row=$rs->FetchRow();
		return isset($row['cnt']) ? (int)$row['cnt'] : 0;
	}
}

/* Pager that forwards bound parameters to PageExecute(). */
class AccessLogPager extends ADODB_Pager {
	var $bind_params = null;
	function Render($rows=10)
	{
	global $ADODB_COUNTRECS;
		$this->rows = $rows;
		if ($this->db->dataProvider == 'informix') $this->db->cursorType = IFX_SCROLL;
		$savec = $ADODB_COUNTRECS;
		if ($this->db->pageExecuteCountRows) $ADODB_COUNTRECS = true;
		$rs = $this->db->PageExecute($this->sql,$rows,$this->curr_page,$this->bind_params);
		$ADODB_COUNTRECS = $savec;
		$this->rs = $rs;
		if (!$rs) {
			print "<h3>Query failed</h3>";
			return;
		}
		if (!$rs->EOF && (!$rs->AtFirstPage() || !$rs->AtLastPage()))
			$header = $this->RenderNav();
		else
			$header = "&nbsp;";
		$grid = $this->RenderGrid();
		$footer = $this->RenderPageCount();
		$this->RenderLayout($header,$grid,$footer);
		$rs->Close();
		$this->rs = false;
	}
}
?>
