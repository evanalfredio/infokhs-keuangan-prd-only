<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/layout.php';

[$pdo, $mahasiswa] = initFinanceContext($appConfig);
$idMahasiswa = (int) $mahasiswa['id_mahasiswa'];

$summary = getStudentFinanceSummary($pdo, $idMahasiswa);
$history = getPaymentHistory($pdo, $idMahasiswa);

renderHeader('Riwayat Pembayaran', 'riwayat', $mahasiswa);
?>

<div class="page-head">
  <div>
    <h1>Riwayat Pembayaran</h1>
    <p class="page-lead">
      Cocokkan setiap transaksi pembayaran Anda dengan nama tagihan, kode referensi, dan status pencatatan.
    </p>
  </div>
</div>

<!-- FR-02: Ringkasan konsisten -->
<section class="card" aria-labelledby="judul-konsisten-riwayat">
  <h2 id="judul-konsisten-riwayat">Ringkasan Keuangan Saat Ini</h2>
  <div class="summary-grid">
    <div class="metric-box">
      <p class="metric-label">Total Tagihan</p>
      <p class="metric-value"><?php echo e(formatRupiah($summary['total_tagihan'])); ?></p>
    </div>
    <div class="metric-box">
      <p class="metric-label">Sudah Dibayar</p>
      <p class="metric-value"><?php echo e(formatRupiah($summary['sudah_dibayar'])); ?></p>
    </div>
    <div class="metric-box is-highlight">
      <p class="metric-label">Sisa Tagihan</p>
      <p class="metric-value"><?php echo e(formatRupiah($summary['sisa'])); ?></p>
    </div>
  </div>
</section>

<!-- FR-11: Tabel Riwayat Pembayaran responsif -->
<section class="card" aria-labelledby="judul-tabel-riwayat">
  <h2 id="judul-tabel-riwayat">Daftar Transaksi Pembayaran</h2>

  <?php if (empty($history)): ?>
    <p class="muted">Belum ada riwayat transaksi pembayaran.</p>
    <a href="bayar.php" class="btn btn-primary btn-sm">Buat Pembayaran Pertama</a>
  <?php else: ?>
    <div tabindex="0" role="region" aria-labelledby="caption-riwayat" class="table-wrapper">
      <table class="data-table">
        <caption id="caption-riwayat">
          Riwayat transaksi pembayaran atas nama <?php echo e($mahasiswa['nama_lengkap']); ?> (urut terbaru)
        </caption>
        <thead>
          <tr>
            <th scope="col">Tagihan Terkait</th>
            <th scope="col">Tanggal</th>
            <th scope="col">Kanal</th>
            <th scope="col">Nominal</th>
            <th scope="col">Kode Referensi</th>
            <th scope="col">Status</th>
            <th scope="col">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($history as $item): ?>
            <?php $isTercatat = ($item['status_pembayaran'] === 'tercatat'); ?>
            <tr>
              <th scope="row">
                <?php echo e($item['nama_tagihan']); ?>
                <br>
                <span class="muted"><?php echo e($item['kode_tagihan']); ?></span>
              </th>
              <td data-label="Tanggal"><?php echo e(formatWaktuWib($item['waktu_tercatat'] ?: $item['waktu_dibuat'])); ?></td>
              <td data-label="Kanal"><?php echo e($item['nama_kanal']); ?></td>
              <td data-label="Nominal"><strong><?php echo e(formatRupiah((int) $item['nominal_bayar'])); ?></strong></td>
              <td data-label="Kode Referensi"><code><?php echo e($item['kode_referensi']); ?></code></td>
              <td data-label="Status">
                <span class="badge <?php echo $isTercatat ? 'badge-success' : 'badge-warning'; ?>">
                  <?php echo e(ucfirst($item['status_pembayaran'])); ?>
                </span>
              </td>
              <td data-label="Aksi">
                <a href="status.php?id=<?php echo e((string) $item['id_pembayaran']); ?>" class="btn btn-secondary btn-sm">
                  Detail Status
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<?php
renderFinanceHelpSection();
renderFooter();
