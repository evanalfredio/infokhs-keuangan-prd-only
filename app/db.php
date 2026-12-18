<?php
declare(strict_types=1);

/**
 * Mengembalikan instance PDO tunggal untuk koneksi database MySQL.
 */
function getDbConnection(array $dbConfig): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = (string) ($dbConfig['host'] ?? '127.0.0.1');
    $port = (string) ($dbConfig['port'] ?? '3306');
    $name = (string) ($dbConfig['name'] ?? '');
    $user = (string) ($dbConfig['user'] ?? '');
    $pass = (string) ($dbConfig['pass'] ?? '');
    $charset = (string) ($dbConfig['charset'] ?? 'utf8mb4');

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', $host, $port, $name, $charset);

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    // Menjaga konsistensi zona waktu MySQL (NOW/CURDATE) sesuai WIB (+07:00)
    $stmt = $pdo->prepare("SET time_zone = '+07:00'");
    $stmt->execute();

    return $pdo;
}
