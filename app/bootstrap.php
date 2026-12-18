<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/queries.php';

/**
 * Memuat konfigurasi dari config/config.php atau environment variables.
 */
function loadAppConfig(): array
{
    $configFile = dirname(__DIR__) . '/config/config.php';
    if (is_file($configFile)) {
        $loaded = require $configFile;
        if (is_array($loaded)) {
            return $loaded;
        }
    }

    // Fallback untuk environment variables (jika digunakan pada hosting tertentu)
    $envHost = getenv('DB_HOST');
    $envName = getenv('DB_NAME');
    $envUser = getenv('DB_USER');
    if ($envHost !== false && $envName !== false && $envUser !== false) {
        return [
            'db' => [
                'host' => $envHost,
                'port' => getenv('DB_PORT') ?: '3306',
                'name' => $envName,
                'user' => $envUser,
                'pass' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
                'charset' => 'utf8mb4',
            ],
            'app' => [
                'timezone' => getenv('APP_TIMEZONE') ?: 'Asia/Jakarta',
                'default_mahasiswa_id' => (int) (getenv('DEFAULT_MAHASISWA_ID') ?: 1),
            ],
        ];
    }

    return [];
}

$appConfig = loadAppConfig();
$timezone = $appConfig['app']['timezone'] ?? 'Asia/Jakarta';
date_default_timezone_set($timezone);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/**
 * Inisialisasi konteks halaman standar INFOKHS Keuangan.
 * Mengembalikan [$pdo, $mahasiswa] atau menghentikan eksekusi dengan halaman pesan setup yang aman.
 */
function initFinanceContext(array $appConfig): array
{
    if (empty($appConfig['db'])) {
        renderSetupErrorPage(
            'Konfigurasi database belum ditemukan. Salin berkas <code>config/config.example.php</code> menjadi <code>config/config.php</code> dan sesuaikan kredensial MySQL Anda.'
        );
        exit;
    }

    try {
        $pdo = getDbConnection($appConfig['db']);
        $idMahasiswa = (int) ($appConfig['app']['default_mahasiswa_id'] ?? 1);
        $mahasiswa = getMahasiswaById($pdo, $idMahasiswa);
        if (!$mahasiswa) {
            renderSetupErrorPage(
                'Data mahasiswa contoh belum tersedia. Pastikan Anda sudah mengimpor <code>database/schema.sql</code> dan <code>database/seed.sql</code> ke database MySQL.'
            );
            exit;
        }
        return [$pdo, $mahasiswa];
    } catch (Throwable $e) {
        renderSetupErrorPage(
            'Tidak dapat terhubung ke database MySQL. Periksa kembali pengaturan host, nama database, username, password pada <code>config/config.php</code>, serta pastikan tabel telah diimpor.'
        );
        exit;
    }
}

function renderSetupErrorPage(string $messageHtml): void
{
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>Pengaturan Database Diperlukan | INFOKHS UMM</title>';
    echo '<link rel="stylesheet" href="assets/style.css"></head><body>';
    echo '<main class="container" style="padding-block:2rem;"><section class="card card-warning">';
    echo '<h1>Konfigurasi Modul Keuangan Diperlukan</h1>';
    echo '<p>' . $messageHtml . '</p>';
    echo '<p class="muted">Panduan lengkap tersedia di bagian <strong>Cara menjalankan</strong> pada berkas <code>README.md</code>.</p>';
    echo '</section></main></body></html>';
}
