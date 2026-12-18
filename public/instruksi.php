<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/layout.php';

[$pdo, $mahasiswa] = initFinanceContext($appConfig);
$idMahasiswa = (int) $mahasiswa['id_mahasiswa'];

$summary = getStudentFinanceSummary($pdo, $idMahasiswa);
$requestedId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$payment = null;
if ($requestedId) {
    $payment = getPaymentDetail($pdo, $idMahasiswa, $requestedId);
} elseif ($summary['latest_payment'] !== null) {
    $payment = getPaymentDetail($pdo, $idMahasiswa, (int) $summary['latest_payment']['id_pembayaran']);
}

renderHeader('Instruksi Pembayaran', 'bayar', $mahasiswa);
?>

<div class="page-head">
  <div>
    <h1>Instruksi Pembayaran</h1>
    <p class="page-lead">
      Salin nomor tujuan dan nominal tepat hingga satuan Rupiah sebelum melakukan pembayaran.
    </p>
  </div>
</div>

<!-- FR-02: Ringkasan konsisten -->
<section class="card" aria-labelledby="judul-konsisten-instruksi">
  <h2 id="judul-konsisten-instruksi">Ringkasan Keuangan Anda</h2>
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

<?php if ($payment === null): ?>
  <section class="card card-warning">
    <h2>Instruksi Pembayaran Tidak Ditemukan</h2>
    <p>Silakan pilih tagihan dan kanal pembayaran terlebih dahulu untuk membuat instruksi pembayaran.</p>
    <div class="hero-actions">
      <a href="bayar.php" class="btn btn-primary">Pilih Tagihan &amp; Kanal</a>
      <a href="keuangan.php" class="btn btn-secondary">Kembali ke Beranda Keuangan</a>
    </div>
  </section>
<?php else: ?>
  <?php $nominalRaw = (string) ((int) $payment['nominal_bayar']); ?>
  <section class="card card-hero instruction-box" aria-labelledby="judul-detail-instruksi">
    <div class="hero-top">
      <div>
        <p class="hero-label"><?php echo e($payment['nama_kanal']); ?></p>
        <h2 id="judul-detail-instruksi"><?php echo e($payment['nama_tagihan']); ?></h2>
      </div>
      <span class="badge <?php echo $payment['status_pembayaran'] === 'tercatat' ? 'badge-success' : 'badge-warning'; ?>">
        Status: <?php echo e(ucfirst($payment['status_pembayaran'])); ?>
      </span>
    </div>

    <div class="alert alert-warning">
      <strong>Penting (Cegah Salah Nominal):</strong>
      Transfer <strong>harus sama persis</strong> dengan nominal di bawah ini. Jangan membulatkan atau mengubah nominal agar pembayaran dapat tercatat otomatis.
    </div>

    <!-- Nomor Tujuan / VA dengan tombol salin -->
    <div class="copy-field">
      <div class="copy-field-info">
        <span class="copy-field-label">
          <?php echo $payment['tipe_kanal'] === 'virtual_account' ? 'Nomor Virtual Account Tujuan' : 'Nomor Rekening Tujuan UMM'; ?>
        </span>
        <span id="nomor-bayar" class="copy-field-value" data-copy-value="<?php echo e($payment['nomor_bayar']); ?>">
          <?php echo e($payment['nomor_bayar']); ?>
        </span>
      </div>
      <div class="copy-control">
        <button
          type="button"
          class="btn btn-secondary copy-button"
          command="--copy"
          commandfor="nomor-bayar"
        >
          Salin Nomor
        </button>
        <span class="copy-tip" role="status"></span>
      </div>
    </div>

    <!-- FR-09 / UXR-07: Nominal pas yang bisa disalin -->
    <div class="copy-field" style="border-color:#e7b5b7; background:var(--primary-soft);">
      <div class="copy-field-info">
        <span class="copy-field-label">Nominal Tepat yang Harus Dibayar (Terkunci)</span>
        <span id="nominal-bayar" class="copy-field-value" data-copy-value="<?php echo e($nominalRaw); ?>">
          <?php echo e(formatRupiah((int) $payment['nominal_bayar'])); ?>
        </span>
        <span class="muted">
          Disalin sebagai angka bersih <code><?php echo e($nominalRaw); ?></code> agar siap ditempel ke aplikasi m-banking/ATM.
        </span>
      </div>
      <div class="copy-control">
        <button
          type="button"
          class="btn btn-primary copy-button"
          command="--copy"
          commandfor="nominal-bayar"
        >
          Salin Nominal
        </button>
        <span class="copy-tip" role="status"></span>
      </div>
    </div>

    <dl class="detail-list">
      <div>
        <dt>Kode Referensi</dt>
        <dd><code><?php echo e($payment['kode_referensi']); ?></code></dd>
      </div>
      <div>
        <dt>Kode &amp; Peruntukan Tagihan</dt>
        <dd><?php echo e($payment['kode_tagihan']); ?> &mdash; <?php echo e($payment['keterangan_peruntukan']); ?></dd>
      </div>
      <div>
        <dt>Batas Waktu Tagihan</dt>
        <dd><?php echo e(formatTanggalIndo($payment['tanggal_jatuh_tempo'])); ?></dd>
      </div>
      <div>
        <dt>Instruksi Dibuat</dt>
        <dd><?php echo e(formatWaktuWib($payment['waktu_dibuat'])); ?></dd>
      </div>
    </dl>

    <?php if (!empty($payment['petunjuk_singkat'])): ?>
      <div class="formula-box">
        <strong>Langkah Pembayaran (<?php echo e($payment['nama_kanal']); ?>):</strong><br>
        <?php echo e($payment['petunjuk_singkat']); ?>
      </div>
    <?php endif; ?>

    <div class="hero-actions">
      <a href="status.php?id=<?php echo e((string) $payment['id_pembayaran']); ?>" class="btn btn-primary">
        Sudah Bayar? Cek Status Pembayaran
      </a>
      <a href="keuangan.php" class="btn btn-secondary">Kembali ke Beranda Keuangan</a>
    </div>
  </section>
<?php endif; ?>

<?php
renderFooter();
