<?php
class AdodbPdoShim {
    private PDO $pdo;
    public $lastError='';
    public $debug=false;
    private int $affectedRows=0;
    private int $transDepth=0;
    public function __construct(PDO $pdo){ $this->pdo = $pdo; }
    public function Execute($sql, $params=null){
        // Legacy inserts often omit NOT NULL columns that had implicit
        // defaults in old MySQL. On strict-mode servers, add the missing
        // column with an empty value and retry (a few times, one column
        // per failure message).
        if (!is_string($sql) || trim($sql)==='') { $this->lastError='Empty query'; return false; }
        $attempts = 0;
        while (true) {
            try {
                $stmt = $this->pdo->prepare($sql);
                $ok = $stmt->execute($params);
                $this->affectedRows = $stmt->rowCount();
                break;
            } catch (PDOException $e) {
                $attempts++;
                if ($attempts <= 8 && preg_match('/^\s*UPDATE/i', $sql) && preg_match("/Incorrect .*?for column (?:`[a-z0-9_]+`\.)*`([a-z_]+)`|Incorrect .*?for column '([a-z_]+)'/", $e->getMessage(), $m)) {
                    $col=($m[1] ?? '') !== '' ? $m[1] : ($m[2] ?? ''); $patched = $col ? preg_replace('/\b'.$col."\s*=\s*''/", $col.'=0', $sql, 1) : $sql;
                    if ($patched !== null && $patched !== $sql) { $sql = $patched; continue; }
                }
                if ($attempts > 8 || !preg_match('/^\s*INSERT/i', $sql)) {
                    // Legacy ADOdb returned false on error; pages check for it.
                    $this->lastError = $e->getMessage();
                    return false;
                }
                $msg = $e->getMessage();
                if (preg_match("/Field '([a-z_]+)' doesn't have a default value/", $msg, $m)) {
                    $fill = "''";
                } elseif (preg_match("/Incorrect .*?for column '([a-z_]+)'/", $msg, $m)) {
                    // strict mode rejects legacy '0000-00-00' defaults
                    $fill = "'1970-01-01'";
                } else {
                    $this->lastError = $e->getMessage();
                    return false;
                }
                if (strpos($sql, '`'.$m[1].'`') !== false) { $this->lastError=$e->getMessage(); return false; }
                $patched = preg_replace('/\(([^)]+)\)\s+VALUES\s*\((.+)\)\s*$/is',
                    '($1,`'.$m[1].'`) VALUES ($2,'.$fill.')', trim($sql), 1);
                if ($patched === null || $patched === $sql) { $this->lastError=$e->getMessage(); return false; }
                $sql = $patched;
            }
        }
        if (!$ok) return false;
        if (preg_match('/^\s*\(?\s*(SELECT|SHOW|DESCRIBE|EXPLAIN)\b/i', $sql)) {
            return new AdodbPdoResultShim($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        return true;
    }
    public function SelectLimit($sql, $maxrows= -1, $offset= -1){
        if ((int)$maxrows >= 0) $sql .= ' LIMIT '.(int)$maxrows;
        if ((int)$offset > 0) $sql .= ' OFFSET '.(int)$offset;
        return $this->Execute($sql);
    }
    public function BeginTrans(){ if($this->transDepth==0 && !$this->pdo->inTransaction()) $this->pdo->beginTransaction(); $this->transDepth++; }
    public function CommitTrans(){ if($this->transDepth>0) $this->transDepth--; if($this->transDepth==0 && $this->pdo->inTransaction()) $this->pdo->commit(); }
    public function RollbackTrans(){ $this->transDepth=0; if($this->pdo->inTransaction()) $this->pdo->rollBack(); }
    public function Affected_Rows(){ return $this->affectedRows; }
    public function Insert_ID(){ return $this->pdo->lastInsertId(); }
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
