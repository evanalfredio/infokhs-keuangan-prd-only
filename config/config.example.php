<?php
/**
 * Salin berkas ini menjadi `config/config.php` dan sesuaikan kredensial database.
 * Jangan pernah melakukan commit berkas `config/config.php` yang berisi kredensial asli.
 */

return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'name' => 'infokhs_keuangan',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'timezone' => 'Asia/Jakarta',
        // ID mahasiswa aktif untuk demo sesi tanpa login terpisah (Raka Adiputra)
        'default_mahasiswa_id' => 1,
    ],
];
