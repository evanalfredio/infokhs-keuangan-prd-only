<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/layout.php';

[$pdo, $mahasiswa] = initFinanceContext($appConfig);
$idMahasiswa = (int) $mahasiswa['id_mahasiswa'];

$requestedId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
    ?: filter_input(INPUT_POST, 'id_pembayaran', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cek_status') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        redirectTo('status.php?err=csrf');
    }
    refreshLatestPaymentStatus($pdo, $idMahasiswa, $requestedId ?: null);
    $querySuffix = $requestedId ? ('?id=' . (int) $requestedId . '&checked=1') : '?checked=1';
    redirectTo('status.php' . $querySuffix);
}

$summary = getStudentFinanceSummary($pdo, $idMahasiswa);
$payment = null;
if ($requestedId) {
    $payment = getPaymentDetail($pdo, $idMahasiswa, $requestedId);
} elseif ($summary['latest_payment'] !== null) {
    $payment = getPaymentDetail($pdo, $idMahasiswa, (int) $summary['latest_payment']['id_pembayaran']);
}

renderHeader('Status Pembayaran', 'status', $mahasiswa);
?>

<div class="page-head">
  <div>
    <h1>Status Pembayaran</h1>
    <p class="page-lead">
      Pastikan status transaksi sudah tercatat sebelum melanjutkan pengisian KRS atau melakukan pembayaran ulang.
    </p>
  </div>
</div>

<?php if (isset($_GET['checked']) && $_GET['checked'] === '1'): ?>
  <div class="alert alert-info" role="status">
    Pengecekan status selesai pada <strong><?php echo e(formatWaktuWib($summary['last_updated_at'])); ?></strong>. Data di bawah menampilkan kondisi terbaru dari sistem.
  </div>
<?php elseif (isset($_GET['err']) && $_GET['err'] === 'csrf'): ?>
  <div class="alert alert-danger" role="alert">
    Sesi formulir tidak valid. Silakan tekan tombol Cek Status Terbaru kembali.
  </div>
<?php endif; ?>

<?php if ($payment === null): ?>
  <section class="card card-warning">
    <h2>Belum Ada Transaksi Pembayaran</h2>
    <p>Anda belum membuat instruksi atau transaksi pembayaran pada periode ini.</p>
    <div class="hero-actions">
      <a href="bayar.php" class="btn btn-primary">Pilih Tagihan &amp; Bayar</a>
      <a href="keuangan.php" class="btn btn-secondary">Kembali ke Beranda Keuangan</a>
    </div>
  </section>
<?php else: ?>
  <?php $isTercatat = ($payment['status_pembayaran'] === 'tercatat'); ?>
  <!-- FR-05 & FR-10: Status pembayaran (diproses/tercatat) dan tombol cek status terbaru -->
  <section class="card <?php echo $isTercatat ? 'card-success' : 'card-warning'; ?>" aria-labelledby="judul-status-pembayaran">
    <div class="hero-top">
      <div>
        <p class="hero-label">Status Pembayaran Terakhir</p>
        <h2 id="judul-status-pembayaran">
          <?php echo $isTercatat ? 'Pembayaran Sudah Tercatat' : 'Pembayaran Sedang Diproses'; ?>
        </h2>
      </div>
      <span class="badge <?php echo $isTercatat ? 'badge-success' : 'badge-warning'; ?>">
        <?php echo e(ucfirst($payment['status_pembayaran'])); ?>
      </span>
    </div>

    <?php if ($isTercatat): ?>
      <p>
        Pembayaran untuk <strong><?php echo e($payment['nama_tagihan']); ?></strong> sebesar
        <strong><?php echo e(formatRupiah((int) $payment['nominal_bayar'])); ?></strong> telah resmi tercatat di sistem INFOKHS UMM.
      </p>
    <?php else: ?>
      <p>
        Transaksi Anda sedang menunggu konfirmasi/rekonsiliasi sistem keuangan.
        <strong>Mohon jangan melakukan transfer ulang</strong> untuk tagihan ini sambil menunggu status berubah menjadi <strong>tercatat</strong>.
      </p>
    <?php endif; ?>

    <dl class="detail-list" style="margin-block:0.85rem 1rem;">
      <div>
        <dt>Kode Referensi</dt>
        <dd><code><?php echo e($payment['kode_referensi']); ?></code></dd>
      </div>
      <div>
        <dt>Tagihan</dt>
        <dd><?php echo e($payment['nama_tagihan']); ?> (<?php echo e($payment['kode_tagihan']); ?>)</dd>
      </div>
      <div>
        <dt>Kanal &amp; Nomor Bayar</dt>
        <dd><?php echo e($payment['nama_kanal']); ?> &bull; <code><?php echo e($payment['nomor_bayar']); ?></code></dd>
      </div>
      <div>
        <dt>Nominal Pembayaran</dt>
        <dd><?php echo e(formatRupiah((int) $payment['nominal_bayar'])); ?></dd>
      </div>
      <div>
        <dt>Waktu Transaksi Dibuat</dt>
        <dd><?php echo e(formatWaktuWib($payment['waktu_dibuat'])); ?></dd>
      </div>
      <div>
        <dt>Data Terakhir Diperbarui / Dicek</dt>
        <dd><strong><?php echo e(formatWaktuWib($payment['terakhir_dicek'])); ?></strong></dd>
      </div>
      <?php if ($isTercatat && !empty($payment['waktu_tercatat'])): ?>
        <div>
          <dt>Waktu Tercatat Resmi</dt>
          <dd><?php echo e(formatWaktuWib($payment['waktu_tercatat'])); ?></dd>
        </div>
      <?php endif; ?>
      <div>
        <dt>Kesiapan Syarat Keuangan KRS</dt>
        <dd>
          <?php echo $summary['krs_ready'] ? 'Siap KRS (Seluruh tagihan lunas)' : 'Belum memenuhi (Sisa ' . e(formatRupiah($summary['sisa'])) . ')'; ?>
        </dd>
      </div>
    </dl>

    <div class="hero-actions">
      <form method="post" action="status.php" class="inline-form">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
        <input type="hidden" name="action" value="cek_status">
        <input type="hidden" name="id_pembayaran" value="<?php echo e((string) $payment['id_pembayaran']); ?>">
        <button type="submit" class="btn btn-primary">Cek Status Terbaru</button>
      </form>
      <?php if (!$isTercatat): ?>
        <a href="instruksi.php?id=<?php echo e((string) $payment['id_pembayaran']); ?>" class="btn btn-secondary">
          Lihat Instruksi Pembayaran
        </a>
      <?php endif; ?>
      <a href="riwayat.php" class="btn btn-secondary">Riwayat Pembayaran</a>
      <a href="keuangan.php" class="btn btn-secondary">Beranda Keuangan</a>
    </div>
  </section>
<?php endif; ?>

<!-- FR-02: Angka konsisten dengan Beranda Keuangan -->
<section class="card" aria-labelledby="judul-konsisten-status">
  <h2 id="judul-konsisten-status">Ringkasan Keuangan Saat Ini</h2>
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

<?php
renderFinanceHelpSection();
renderFooter();
