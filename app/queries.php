<?php
declare(strict_types=1);

/**
 * Mengambil profil mahasiswa berdasarkan ID.
 */
function getMahasiswaById(PDO $pdo, int $idMahasiswa): ?array
{
    $stmt = $pdo->prepare(
        'SELECT id_mahasiswa, nim, nama_lengkap, program_studi, semester, email, status_krs, created_at
         FROM mahasiswa
         WHERE id_mahasiswa = :id_mahasiswa
         LIMIT 1'
    );
    $stmt->execute([':id_mahasiswa' => $idMahasiswa]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Sumber kebenaran tunggal (Single Source of Truth) untuk seluruh perhitungan keuangan mahasiswa (FR-02).
 * Seluruh halaman (Beranda INFOKHS, Beranda Keuangan, Pilih Tagihan, Instruksi, Status)
 * wajib memakai fungsi ini agar angka Total, Sudah Dibayar, dan Sisa selalu identik.
 */
function getStudentFinanceSummary(PDO $pdo, int $idMahasiswa): array
{
    $stmt = $pdo->prepare(
        "SELECT
            t.id_tagihan,
            t.id_mahasiswa,
            t.kode_tagihan,
            t.nama_tagihan,
            t.keterangan_peruntukan,
            t.periode_akademik,
            t.nominal_total,
            t.tanggal_jatuh_tempo,
            t.status_tagihan,
            t.updated_at,
            COALESCE(SUM(CASE WHEN p.status_pembayaran = 'tercatat' THEN p.nominal_bayar ELSE 0 END), 0) AS sudah_dibayar,
            COALESCE(SUM(CASE WHEN p.status_pembayaran = 'diproses' THEN p.nominal_bayar ELSE 0 END), 0) AS sedang_diproses,
            COUNT(CASE WHEN p.status_pembayaran = 'diproses' THEN 1 END) AS jumlah_diproses,
            MAX(CASE WHEN p.status_pembayaran = 'diproses' THEN p.id_pembayaran ELSE NULL END) AS latest_diproses_id
         FROM tagihan t
         LEFT JOIN pembayaran p ON p.id_tagihan = t.id_tagihan
         WHERE t.id_mahasiswa = :id_mahasiswa
         GROUP BY
            t.id_tagihan, t.id_mahasiswa, t.kode_tagihan, t.nama_tagihan,
            t.keterangan_peruntukan, t.periode_akademik, t.nominal_total,
            t.tanggal_jatuh_tempo, t.status_tagihan, t.updated_at
         ORDER BY
            (GREATEST(t.nominal_total - COALESCE(SUM(CASE WHEN p.status_pembayaran = 'tercatat' THEN p.nominal_bayar ELSE 0 END), 0), 0) > 0) DESC,
            t.tanggal_jatuh_tempo ASC,
            t.id_tagihan ASC"
    );
    $stmt->execute([':id_mahasiswa' => $idMahasiswa]);
    $rawBills = $stmt->fetchAll();

    $todayWib = date('Y-m-d');
    $bills = [];
    $totalTagihan = 0;
    $totalSudahDibayar = 0;
    $batasWaktuTerdekat = null;
    $adaJatuhTempo = false;
    $unpaidCount = 0;

    foreach ($rawBills as $row) {
        $nominalTotal = (int) $row['nominal_total'];
        $sudahDibayar = (int) $row['sudah_dibayar'];
        $sisa = max(0, $nominalTotal - $sudahDibayar);
        $isLunas = ($sisa === 0);
        $isJatuhTempo = (!$isLunas && $row['tanggal_jatuh_tempo'] < $todayWib);

        if (!$isLunas) {
            $unpaidCount++;
            if ($batasWaktuTerdekat === null || $row['tanggal_jatuh_tempo'] < $batasWaktuTerdekat) {
                $batasWaktuTerdekat = $row['tanggal_jatuh_tempo'];
            }
            if ($isJatuhTempo) {
                $adaJatuhTempo = true;
            }
        }

        $totalTagihan += $nominalTotal;
        $totalSudahDibayar += $sudahDibayar;

        $bills[] = [
            'id_tagihan' => (int) $row['id_tagihan'],
            'kode_tagihan' => $row['kode_tagihan'],
            'nama_tagihan' => $row['nama_tagihan'],
            'keterangan_peruntukan' => $row['keterangan_peruntukan'],
            'periode_akademik' => $row['periode_akademik'],
            'nominal_total' => $nominalTotal,
            'sudah_dibayar' => $sudahDibayar,
            'sisa' => $sisa,
            'sedang_diproses' => (int) $row['sedang_diproses'],
            'jumlah_diproses' => (int) $row['jumlah_diproses'],
            'latest_diproses_id' => $row['latest_diproses_id'] !== null ? (int) $row['latest_diproses_id'] : null,
            'tanggal_jatuh_tempo' => $row['tanggal_jatuh_tempo'],
            'is_lunas' => $isLunas,
            'is_jatuh_tempo' => $isJatuhTempo,
            'updated_at' => $row['updated_at'],
        ];
    }

    $totalSisa = max(0, $totalTagihan - $totalSudahDibayar);

    $latestStmt = $pdo->prepare(
        "SELECT
            p.id_pembayaran,
            p.id_tagihan,
            p.id_kanal,
            p.kode_referensi,
            p.nomor_bayar,
            p.nominal_bayar,
            p.status_pembayaran,
            p.waktu_dibuat,
            p.waktu_tercatat,
            p.terakhir_dicek,
            t.kode_tagihan,
            t.nama_tagihan,
            k.nama_kanal,
            k.tipe_kanal
         FROM pembayaran p
         INNER JOIN tagihan t ON p.id_tagihan = t.id_tagihan
         INNER JOIN kanal_pembayaran k ON p.id_kanal = k.id_kanal
         WHERE t.id_mahasiswa = :id_mahasiswa
         ORDER BY p.waktu_dibuat DESC, p.id_pembayaran DESC
         LIMIT 1"
    );
    $latestStmt->execute([':id_mahasiswa' => $idMahasiswa]);
    $latestPayment = $latestStmt->fetch() ?: null;

    $lastUpdatedAt = null;
    if ($latestPayment !== null) {
        $lastUpdatedAt = $latestPayment['terakhir_dicek']
            ?: ($latestPayment['waktu_tercatat'] ?: $latestPayment['waktu_dibuat']);
    } elseif (!empty($bills)) {
        $lastUpdatedAt = $bills[0]['updated_at'];
    } else {
        $lastUpdatedAt = date('Y-m-d H:i:s');
    }

    return [
        'bills' => $bills,
        'total_tagihan' => $totalTagihan,
        'sudah_dibayar' => $totalSudahDibayar,
        'sisa' => $totalSisa,
        'unpaid_count' => $unpaidCount,
        'batas_waktu_terdekat' => $batasWaktuTerdekat,
        'ada_jatuh_tempo' => $adaJatuhTempo,
        'krs_ready' => ($totalSisa === 0),
        'latest_payment' => $latestPayment,
        'last_updated_at' => $lastUpdatedAt,
    ];
}

/**
 * Mengambil detail satu tagihan milik mahasiswa tertentu memakai sumber hitung tunggal.
 */
function getStudentBillById(PDO $pdo, int $idMahasiswa, int $idTagihan): ?array
{
    $summary = getStudentFinanceSummary($pdo, $idMahasiswa);
    foreach ($summary['bills'] as $bill) {
        if ($bill['id_tagihan'] === $idTagihan) {
            return $bill;
        }
    }
    return null;
}

/**
 * Mengambil seluruh kanal pembayaran yang aktif (FR-08).
 */
function getActivePaymentChannels(PDO $pdo): array
{
    $stmt = $pdo->prepare(
        'SELECT id_kanal, kode_kanal, nama_kanal, tipe_kanal, nomor_tujuan_template, petunjuk_singkat
         FROM kanal_pembayaran
         WHERE is_aktif = 1
         ORDER BY id_kanal ASC'
    );
    $stmt->execute();
    return $stmt->fetchAll();
}

function getActiveChannelById(PDO $pdo, int $idKanal): ?array
{
    $stmt = $pdo->prepare(
        'SELECT id_kanal, kode_kanal, nama_kanal, tipe_kanal, nomor_tujuan_template, petunjuk_singkat
         FROM kanal_pembayaran
         WHERE id_kanal = :id_kanal AND is_aktif = 1
         LIMIT 1'
    );
    $stmt->execute([':id_kanal' => $idKanal]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Membuat instruksi pembayaran baru dengan status awal 'diproses' (FR-09).
 * Nominal diambil dari sisa tagihan di server (tidak pernah menerima nominal dari client).
 */
function createPaymentInstruction(PDO $pdo, array $mahasiswa, int $idTagihan, int $idKanal): array
{
    $idMahasiswa = (int) $mahasiswa['id_mahasiswa'];

    $pdo->beginTransaction();
    try {
        // Kunci baris tagihan milik mahasiswa agar perhitungan sisa aman dari race condition
        $billLockStmt = $pdo->prepare(
            "SELECT
                t.id_tagihan,
                t.nominal_total,
                COALESCE(SUM(CASE WHEN p.status_pembayaran = 'tercatat' THEN p.nominal_bayar ELSE 0 END), 0) AS sudah_dibayar
             FROM tagihan t
             LEFT JOIN pembayaran p ON p.id_tagihan = t.id_tagihan
             WHERE t.id_tagihan = :id_tagihan AND t.id_mahasiswa = :id_mahasiswa
             GROUP BY t.id_tagihan, t.nominal_total
             FOR UPDATE"
        );
        $billLockStmt->execute([
            ':id_tagihan' => $idTagihan,
            ':id_mahasiswa' => $idMahasiswa,
        ]);
        $billRow = $billLockStmt->fetch();

        if (!$billRow) {
            $pdo->rollBack();
            return ['ok' => false, 'error' => 'Tagihan tidak ditemukan atau bukan milik akun ini.'];
        }

        $sisa = max(0, (int) $billRow['nominal_total'] - (int) $billRow['sudah_dibayar']);
        if ($sisa <= 0) {
            $pdo->rollBack();
            return ['ok' => false, 'error' => 'Tagihan yang dipilih sudah lunas dan tidak perlu dibayar lagi.'];
        }

        $channel = getActiveChannelById($pdo, $idKanal);
        if (!$channel) {
            $pdo->rollBack();
            return ['ok' => false, 'error' => 'Kanal pembayaran tidak valid atau sedang tidak aktif.'];
        }

        $kodeReferensi = 'PAY-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(2)));
        if ($channel['tipe_kanal'] === 'virtual_account') {
            $nimSuffix = substr(preg_replace('/\D+/', '', (string) $mahasiswa['nim']), -8);
            $nomorBayar = $channel['nomor_tujuan_template'] . str_pad($nimSuffix, 8, '0', STR_PAD_LEFT);
        } else {
            $nomorBayar = $channel['nomor_tujuan_template'];
        }

        $insertStmt = $pdo->prepare(
            "INSERT INTO pembayaran (
                id_tagihan, id_kanal, kode_referensi, nomor_bayar,
                nominal_bayar, status_pembayaran, waktu_dibuat, waktu_tercatat, terakhir_dicek
             ) VALUES (
                :id_tagihan, :id_kanal, :kode_referensi, :nomor_bayar,
                :nominal_bayar, 'diproses', NOW(), NULL, NOW()
             )"
        );
        $insertStmt->execute([
            ':id_tagihan' => $idTagihan,
            ':id_kanal' => $idKanal,
            ':kode_referensi' => $kodeReferensi,
            ':nomor_bayar' => $nomorBayar,
            ':nominal_bayar' => $sisa,
        ]);

        $newId = (int) $pdo->lastInsertId();
        $pdo->commit();

        return ['ok' => true, 'id_pembayaran' => $newId];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return ['ok' => false, 'error' => 'Gagal membuat instruksi pembayaran. Silakan coba lagi.'];
    }
}

/**
 * Mengambil detail satu pembayaran milik mahasiswa untuk halaman instruksi/status.
 */
function getPaymentDetail(PDO $pdo, int $idMahasiswa, int $idPembayaran): ?array
{
    $stmt = $pdo->prepare(
        'SELECT
            p.id_pembayaran,
            p.id_tagihan,
            p.id_kanal,
            p.kode_referensi,
            p.nomor_bayar,
            p.nominal_bayar,
            p.status_pembayaran,
            p.waktu_dibuat,
            p.waktu_tercatat,
            p.terakhir_dicek,
            t.kode_tagihan,
            t.nama_tagihan,
            t.keterangan_peruntukan,
            t.periode_akademik,
            t.nominal_total,
            t.tanggal_jatuh_tempo,
            k.kode_kanal,
            k.nama_kanal,
            k.tipe_kanal,
            k.petunjuk_singkat
         FROM pembayaran p
         INNER JOIN tagihan t ON p.id_tagihan = t.id_tagihan
         INNER JOIN kanal_pembayaran k ON p.id_kanal = k.id_kanal
         WHERE p.id_pembayaran = :id_pembayaran AND t.id_mahasiswa = :id_mahasiswa
         LIMIT 1'
    );
    $stmt->execute([
        ':id_pembayaran' => $idPembayaran,
        ':id_mahasiswa' => $idMahasiswa,
    ]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Mengambil seluruh riwayat pembayaran milik mahasiswa (FR-11), urut dari terbaru.
 */
function getPaymentHistory(PDO $pdo, int $idMahasiswa): array
{
    $stmt = $pdo->prepare(
        'SELECT
            p.id_pembayaran,
            p.id_tagihan,
            p.kode_referensi,
            p.nomor_bayar,
            p.nominal_bayar,
            p.status_pembayaran,
            p.waktu_dibuat,
            p.waktu_tercatat,
            p.terakhir_dicek,
            t.kode_tagihan,
            t.nama_tagihan,
            t.periode_akademik,
            k.nama_kanal,
            k.tipe_kanal
         FROM pembayaran p
         INNER JOIN tagihan t ON p.id_tagihan = t.id_tagihan
         INNER JOIN kanal_pembayaran k ON p.id_kanal = k.id_kanal
         WHERE t.id_mahasiswa = :id_mahasiswa
         ORDER BY p.waktu_dibuat DESC, p.id_pembayaran DESC'
    );
    $stmt->execute([':id_mahasiswa' => $idMahasiswa]);
    return $stmt->fetchAll();
}

/**
 * Memperbarui waktu pengecekan status terbaru langsung dari database (FR-05, FR-10)
 * serta menyinkronkan kolom status_tagihan dan status_krs berdasarkan hasil hitung tunggal.
 */
function refreshLatestPaymentStatus(PDO $pdo, int $idMahasiswa, ?int $idPembayaran = null): void
{
    if ($idPembayaran !== null && $idPembayaran > 0) {
        $stmt = $pdo->prepare(
            'UPDATE pembayaran p
             INNER JOIN tagihan t ON p.id_tagihan = t.id_tagihan
             SET p.terakhir_dicek = NOW()
             WHERE t.id_mahasiswa = :id_mahasiswa AND p.id_pembayaran = :id_pembayaran'
        );
        $stmt->execute([
            ':id_mahasiswa' => $idMahasiswa,
            ':id_pembayaran' => $idPembayaran,
        ]);
    } else {
        $stmt = $pdo->prepare(
            'UPDATE pembayaran p
             INNER JOIN tagihan t ON p.id_tagihan = t.id_tagihan
             SET p.terakhir_dicek = NOW()
             WHERE t.id_mahasiswa = :id_mahasiswa'
        );
        $stmt->execute([':id_mahasiswa' => $idMahasiswa]);
    }

    // Sinkronkan status_tagihan & status_krs dari perhitungan tunggal
    $summary = getStudentFinanceSummary($pdo, $idMahasiswa);
    $syncTagihanStmt = $pdo->prepare(
        'UPDATE tagihan SET status_tagihan = :status_tagihan WHERE id_tagihan = :id_tagihan AND id_mahasiswa = :id_mahasiswa'
    );
    foreach ($summary['bills'] as $bill) {
        $syncTagihanStmt->execute([
            ':status_tagihan' => $bill['is_lunas'] ? 'lunas' : 'belum_lunas',
            ':id_tagihan' => $bill['id_tagihan'],
            ':id_mahasiswa' => $idMahasiswa,
        ]);
    }

    $syncMhsStmt = $pdo->prepare(
        'UPDATE mahasiswa SET status_krs = :status_krs WHERE id_mahasiswa = :id_mahasiswa'
    );
    $syncMhsStmt->execute([
        ':status_krs' => $summary['krs_ready'] ? 'siap_krs' : 'belum_memenuhi',
        ':id_mahasiswa' => $idMahasiswa,
    ]);
}
