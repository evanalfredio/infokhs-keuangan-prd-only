<?php
declare(strict_types=1);

/**
 * Escape HTML untuk mencegah XSS.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Format angka bulat ke Rupiah Indonesia (contoh: Rp 2.500.000).
 */
function formatRupiah(int $amount): string
{
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

/**
 * Format tanggal SQL (YYYY-MM-DD) menjadi format Indonesia ringkas (contoh: 10 Des 2026).
 */
function formatTanggalIndo(?string $dateStr): string
{
    if (empty($dateStr)) {
        return '-';
    }
    $ts = strtotime($dateStr);
    if ($ts === false) {
        return '-';
    }
    $bulan = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];
    $m = (int) date('n', $ts);
    return date('d', $ts) . ' ' . ($bulan[$m] ?? date('M', $ts)) . ' ' . date('Y', $ts);
}

/**
 * Format datetime SQL ke format lokal WIB yang mudah dibaca (contoh: 18 Des 2026, 19:40 WIB).
 */
function formatWaktuWib(?string $dateTimeStr): string
{
    if (empty($dateTimeStr)) {
        return '-';
    }
    $ts = strtotime($dateTimeStr);
    if ($ts === false) {
        return '-';
    }
    $bulan = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];
    $m = (int) date('n', $ts);
    return date('d', $ts) . ' ' . ($bulan[$m] ?? date('M', $ts)) . ' ' . date('Y, H:i', $ts) . ' WIB';
}

function csrfToken(): string
{
    return (string) ($_SESSION['csrf_token'] ?? '');
}

function verifyCsrfToken(?string $token): bool
{
    $sessionToken = csrfToken();
    if ($sessionToken === '' || !is_string($token)) {
        return false;
    }
    return hash_equals($sessionToken, $token);
}

function redirectTo(string $path): void
{
    header('Location: ' . $path);
    exit;
}

/**
 * Informasi jalur bantuan resmi Bagian Keuangan UMM (FR-12 / UXR-08).
 */
function getFinanceHelpInfo(): array
{
    return [
        'unit' => 'Biro Keuangan & Administrasi Umum Universitas Muhammadiyah Malang',
        'loket' => 'Gedung Kuliah Bersama (GKB) I Lantai 1, Kampus III UMM',
        'jam_layanan' => 'Senin – Jumat, 08:00 – 15:30 WIB',
        'whatsapp' => '0811-3600-1960 (Chat Verifikasi Pembayaran)',
        'telepon' => '(0341) 464318 ext. 112',
        'email' => 'keuangan@umm.ac.id',
        'catatan' => 'Sertakan NIM dan Kode Referensi transaksi jika status masih "diproses" lebih dari 1x24 jam setelah transfer.',
    ];
}
