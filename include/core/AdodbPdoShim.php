<?php
class AdodbPdoShim {
    private PDO $pdo;
    public $lastError='';
    public $debug=false;
    private int $affectedRows=0;
    private int $transDepth=0;
    private $lastInsertId=null;
    public function __construct(PDO $pdo){ $this->pdo = $pdo; }
    public function Execute($sql, $params=null){
        // Legacy inserts often omit NOT NULL columns that had implicit
        // defaults in old MySQL. On strict-mode servers, add the missing
        // column with an empty value and retry (a few times, one column
        // per failure message). Placeholder SQL is handled param-aware:
        // a rejected empty-string parameter is replaced in place.
        if (!is_string($sql) || trim($sql)==='') { $this->lastError='Empty query'; return false; }
        $attempts = 0;
        while (true) {
            try {
                $stmt = $this->pdo->prepare($sql);
                if (is_array($params)) {
                    foreach ($params as $k => $v) {
                        $placeholder = is_int($k) ? $k + 1 : (strpos((string)$k, ':') === 0 ? $k : ':' . $k);
                        if ($v === null) {
                            $stmt->bindValue($placeholder, null, PDO::PARAM_NULL);
                        } elseif (is_int($v)) {
                            $stmt->bindValue($placeholder, $v, PDO::PARAM_INT);
                        } elseif (is_bool($v)) {
                            $stmt->bindValue($placeholder, $v ? 1 : 0, PDO::PARAM_INT);
                        } elseif (is_float($v)) {
                            $stmt->bindValue($placeholder, (string)$v, PDO::PARAM_STR);
                        } else {
                            $stmt->bindValue($placeholder, (string)$v, PDO::PARAM_STR);
                        }
                    }
                    $ok = $stmt->execute();
                } else {
                    $ok = $stmt->execute();
                }
                $this->affectedRows = $stmt->rowCount();
                break;
            } catch (PDOException $e) {
                $attempts++;
                if ($attempts > 8) {
                    $this->lastError = $e->getMessage();
                    return false;
                }
                $msg = $e->getMessage();
                $col = null;
                if (preg_match("/Incorrect .*?for column (?:`[a-z0-9_]+`\.)*`([a-z0-9_]+)`/i", $msg, $m)) {
                    $col = $m[1];
                } elseif (preg_match("/Incorrect .*?for column '([a-z0-9_]+)'/i", $msg, $m)) {
                    $col = $m[1];
                }
                if ($col !== null && preg_match('/^\s*UPDATE/i', $sql)) {
                    // Param-aware: UPDATE `col`=? with '' bound -> bind 0.
                    if (is_array($params) && $this->patchUpdateParam($sql, $params, $col)) {
                        continue;
                    }
                    // Legacy literal form: col='' -> col=0.
                    $patched = preg_replace('/(`?' . $col . '`?)\s*=\s*\'\'/', '$1=0', $sql, 1);
                    if ($patched !== null && $patched !== $sql) { $sql = $patched; continue; }
                    $this->lastError = $msg;
                    return false;
                }
                if (!preg_match('/^\s*INSERT/i', $sql)) {
                    // Legacy ADOdb returned false on error; pages check for it.
                    $this->lastError = $msg;
                    return false;
                }
                if (preg_match("/Field '([a-z0-9_]+)' doesn't have a default value/i", $msg, $m)) {
                    $fill = "''";
                } elseif ($col !== null) {
                    // Column present but value rejected (e.g. '' bound for a
                    // numeric/date column): replace that parameter in place.
                    if ($this->patchInsertParam($sql, $params, $col, $msg)) {
                        continue;
                    }
                    // strict mode rejects legacy '0000-00-00' defaults;
                    // 00:00:01 keeps the fill inside TIMESTAMP range too
                    $fill = preg_match('/Incorrect time/i', $msg) ? "'00:00:00'" : "'1970-01-01 00:00:01'";
                    $m = array(null, $col);
                } else {
                    $this->lastError = $msg;
                    return false;
                }
                if (strpos($sql, '`'.$m[1].'`') !== false) { $this->lastError=$msg; return false; }
                $patched = preg_replace('/\(([^)]+)\)\s+VALUES\s*\((.+)\)\s*$/is',
                    '($1,`'.$m[1].'`) VALUES ($2,'.$fill.')', trim($sql), 1);
                if ($patched === null || $patched === $sql) { $this->lastError=$msg; return false; }
                $sql = $patched;
            }
        }
        if (!$ok) return false;
        // PDO/MySQL resets lastInsertId() after COMMIT, but legacy
        // callers read $db->Insert_ID() after the builder's
        // transaction commits (Medocs ref_notes_nr, prescription,
        // nursing report/todo, dept, lab...). Remember it here,
        // inside the transaction, and serve it from Insert_ID().
        if (preg_match('/^\s*INSERT\b/i', $sql)) {
            $lid = $this->pdo->lastInsertId();
            if ($lid !== false && $lid !== '' && $lid !== '0') $this->lastInsertId = $lid;
        }
        if (preg_match('/^\s*\(?\s*(SELECT|SHOW|DESCRIBE|EXPLAIN)\b/i', $sql)) {
            return new AdodbPdoResultShim($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        return true;
    }
    // Split a SQL list on top-level commas (parens/quotes aware).
    private function splitTopLevel($list){
        $parts = array();
        $depth = 0;
        $quote = null;
        $start = 0;
        $len = strlen($list);
        for ($i = 0; $i < $len; $i++) {
            $c = $list[$i];
            if ($quote !== null) {
                if ($c === $quote) {
                    if ($i + 1 < $len && $list[$i + 1] === $quote) { $i++; }
                    else { $quote = null; }
                }
                continue;
            }
            if ($c === "'" || $c === '"' || $c === '`') { $quote = $c; }
            elseif ($c === '(') { $depth++; }
            elseif ($c === ')') { $depth--; }
            elseif ($c === ',' && $depth === 0) {
                $parts[] = substr($list, $start, $i - $start);
                $start = $i + 1;
            }
        }
        $parts[] = substr($list, $start);
        return $parts;
    }
    private function countPlaceholders($fragment){
        // Generated builder SQL never puts '?' inside quotes; strip quoted
        // spans anyway so raw SQL with literal '?' is not miscounted.
        $stripped = preg_replace("/'([^']|'')*'/", "''", $fragment);
        return substr_count($stripped, '?');
    }
    // UPDATE ... SET a=?,b=CONCAT(b,?),c=NULL WHERE nr=? : find $col's own
    // placeholder (RHS exactly '?') and replace an '' param with 0.
    private function patchUpdateParam($sql, &$params, $col){
        if (!preg_match('/^\s*UPDATE\s+.+?\s+SET\s+(.+?)(\s+WHERE\s+|\s*$)/is', $sql, $m)) return false;
        $pos = 0; // placeholder index across the whole statement prefix
        $prefix = substr($sql, 0, strpos($sql, $m[1]));
        $pos = $this->countPlaceholders($prefix);
        foreach ($this->splitTopLevel($m[1]) as $assign) {
            if (!preg_match('/^\s*(?:`?[a-z0-9_]+`?\.)?`?([a-z0-9_]+)`?\s*=\s*(.+)$/is', trim($assign), $am)) {
                $pos += $this->countPlaceholders($assign);
                continue;
            }
            $rhs = trim($am[2]);
            if (strcasecmp($am[1], $col) === 0 && $rhs === '?') {
                if (array_key_exists($pos, $params) && $params[$pos] === '') {
                    $params[$pos] = 0;
                    return true;
                }
                return false;
            }
            $pos += $this->countPlaceholders($rhs);
        }
        return false;
    }
    // INSERT INTO t (`a`,`b`) VALUES (?,NULL) : replace $col's '' param
    // with 0 (numeric) or '1970-01-01' (date/datetime) per the error.
    private function patchInsertParam(&$sql, &$params, $col, $msg){
        if (!preg_match('/^(\s*INSERT\s+INTO\s+\S+\s*)\(([^)]+)\)(\s+VALUES\s*)\((.+)\)\s*$/is', trim($sql), $m)) return false;
        $head = $m[1]; $mid = $m[3]; $m = array(null, $m[2], $m[4]);
        $cols = array_map(function($c){ return trim(trim($c), '`'); }, $this->splitTopLevel($m[1]));
        $vals = $this->splitTopLevel($m[2]);
        if (count($cols) !== count($vals)) return false;
        $pos = 0;
        foreach ($cols as $i => $c) {
            $v = trim($vals[$i]);
            if (strcasecmp($c, $col) === 0 && $v === '?') {
                if (is_array($params) && array_key_exists($pos, $params) && $params[$pos] === '') {
                    $params[$pos] = preg_match('/Incorrect (date|datetime|timestamp)/i', $msg) ? '1970-01-01 00:00:01'
                        : (preg_match('/Incorrect time/i', $msg) ? '00:00:00' : 0);
                    return true;
                }
                return false;
            }
            if (strcasecmp($c, $col) === 0 && $v === "''") {
                // Literal '' appended by an earlier missing-default retry.
                $vals[$i] = preg_match('/Incorrect (date|datetime|timestamp)/i', $msg) ? "'1970-01-01 00:00:01'"
                    : (preg_match('/Incorrect time/i', $msg) ? "'00:00:00'" : '0');
                $sql = $head . '(' . $m[1] . ')' . $mid . '(' . implode(',', $vals) . ')';
                return true;
            }
            $pos += $this->countPlaceholders($v);
        }
        return false;
    }
    public function SelectLimit($sql, $maxrows= -1, $offset= -1, $params=null){
        // LIMIT/OFFSET stay int-cast concatenation (safe, and avoids
        // native-prepare LIMIT binding quirks); other values bind.
        if ((int)$maxrows >= 0) $sql .= ' LIMIT '.(int)$maxrows;
        if ((int)$offset > 0) $sql .= ' OFFSET '.(int)$offset;
        return $this->Execute($sql, $params);
    }
    public function BeginTrans(){ if($this->transDepth==0 && !$this->pdo->inTransaction()) $this->pdo->beginTransaction(); $this->transDepth++; }
    public function CommitTrans(){ if($this->transDepth>0) $this->transDepth--; if($this->transDepth==0 && $this->pdo->inTransaction()) $this->pdo->commit(); }
    public function RollbackTrans(){ $this->transDepth=0; if($this->pdo->inTransaction()) $this->pdo->rollBack(); }
    public function Affected_Rows(){ return $this->affectedRows; }
    public function Insert_ID(){
        $lid = $this->pdo->lastInsertId();
        if (($lid === false || $lid === '' || $lid === '0') && $this->lastInsertId !== null) {
            return $this->lastInsertId;
        }
        return $lid;
    }
    public function ErrorMsg(){ if($this->lastError) return $this->lastError; $e = $this->pdo->errorInfo(); return $e[2] ?? ''; }
}
class AdodbPdoResultShim {
    private array $rows;
    private int $pos = 0;
    public bool $EOF = false;
    public function __construct(array $rows){
        $this->rows = array_values($rows);
        $this->EOF = count($this->rows) === 0;
    }
    public function RecordCount(){ return count($this->rows); }
    public function Affected_Rows(){ return count($this->rows); }
    public function numRows(){ return count($this->rows); }
    public function FetchRow(){
        if ($this->pos >= count($this->rows)) { $this->EOF = true; return false; }
        $row = $this->rows[$this->pos++];
        $this->EOF = $this->pos >= count($this->rows);
        return $row;
    }
    public function GetArray($nrows = -1){
        $out = array_slice($this->rows, $this->pos, $nrows < 0 ? null : $nrows);
        $this->pos += count($out);
        $this->EOF = $this->pos >= count($this->rows);
        return $out;
    }
    public function GetRows($nrows = -1){ return $this->GetArray($nrows); }
    public function MoveFirst(){ $this->pos = 0; $this->EOF = count($this->rows) === 0; return true; }
    public function MoveNext(){
        if ($this->pos < count($this->rows)) $this->pos++;
        $this->EOF = $this->pos >= count($this->rows);
        return !$this->EOF;
    }
    public function Fields($col){
        $row = $this->rows[min($this->pos, max(0, count($this->rows) - 1))] ?? null;
        return $row[$col] ?? null;
    }
    public function FieldCount(){
        return isset($this->rows[0]) ? count($this->rows[0]) : 0;
    }
    public function FetchObject(){
        $row = $this->FetchRow();
        return $row === false ? false : (object)$row;
    }
    public function Close(){ return true; }
}
