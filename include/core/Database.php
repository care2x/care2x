<?php
/**
 * Lightweight PDO factory and helper for transitioning from mysql_* and ADODB to PDO.
 * Provides simple query/prepare wrappers and legacy-style fetch helpers.
 */
class Database
{
    private static ?PDO $pdo = null;

    // Connection charset must match the schema: Stage 3 converted the
    // Care2X tables to utf8mb4 (utf8mb4_general_ci), so the connection
    // defaults to utf8mb4. A mismatched connection charset makes bound
    // parameters carry a different collation, and MySQL 8 rejects e.g.
    // CONCAT(history, ?) with ERROR 1267 Illegal mix of collations.
    // Use this file only with a Stage 3 converted database; the latin1
    // branch below remains for an explicit rollback connection.
    public static function init(string $host, string $dbname, string $user, string $pass, string $charset = 'utf8mb4'): void
    {
        if (self::$pdo !== null) {
            return; // already initialized
        }
        $port = null;
        if (strpos($host, ':') !== false) {
            list($host, $port) = explode(':', $host, 2);
        }
        $dsn = "mysql:host={$host}" . ($port ? ";port={$port}" : "") . ";dbname={$dbname};charset={$charset}";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        self::$pdo = new PDO($dsn, $user, $pass, $options);
        // Pin collation_connection to the schema collation so bound
        // parameters and columns never mix collations (ERROR 1267).
        if ($charset === 'utf8mb4') {
            self::$pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_general_ci");
        } elseif ($charset === 'latin1') {
            self::$pdo->exec("SET NAMES latin1 COLLATE latin1_general_ci");
        }
    }

    public static function pdo(): PDO
    {
        if (!self::$pdo) {
            throw new RuntimeException('PDO not initialized');
        }
        return self::$pdo;
    }

    // Legacy convenience wrappers
    public static function query(string $sql, array $params = []): PDOStatement
    {
        if (!$params) {
            return self::pdo()->query($sql);
        }
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function fetchAll(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    public static function fetchOne(string $sql, array $params = []): ?array
    {
        $stmt = self::query($sql, $params);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function exec(string $sql, array $params = []): int
    {
        $stmt = self::query($sql, $params);
        return $stmt->rowCount();
    }
}
