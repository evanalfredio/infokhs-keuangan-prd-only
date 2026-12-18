<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/layout.php';

[$pdo, $mahasiswa] = initFinanceContext($appConfig);
$idMahasiswa = (int) $mahasiswa['id_mahasiswa'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cek_status') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        redirectTo('keuangan.php?err=csrf');
    }
    refreshLatestPaymentStatus($pdo, $idMahasiswa);
    redirectTo('keuangan.php?checked=1');
}

$summary = getStudentFinanceSummary($pdo, $idMahasiswa);
$latestPayment = $summary['latest_payment'];

renderHeader('Beranda Keuangan', 'keuangan', $mahasiswa);
?>

<div class="page-head">
  <div>
    <h1>Beranda Keuangan Mahasiswa</h1>
    <p class="page-lead">
      Seluruh informasi tagihan inti, perhitungan sisa, dan status pembayaran dalam satu tampilan.
    </p>
  </div>
</div>

<?php if (isset($_GET['checked']) && $_GET['checked'] === '1'): ?>
  <div class="alert alert-info" role="status">
    Status terbaru berhasil diperiksa dari sistem pada <strong><?php echo e(formatWaktuWib($summary['last_updated_at'])); ?></strong>.
  </div>
<?php elseif (isset($_GET['err']) && $_GET['err'] === 'csrf'): ?>
  <div class="alert alert-danger" role="alert">
    Sesi formulir tidak valid. Silakan tekan kembali tombol Cek Status Terbaru.
  </div>
<?php endif; ?>

<!-- FR-01: Satu angka sisa tagihan paling menonjol -->
<section class="card card-hero" aria-labelledby="judul-sisa-utama">
  <div class="hero-top">
    <div>
      <p id="judul-sisa-utama" class="hero-label">Sisa Tagihan yang Harus Dibayar</p>
      <p class="hero-amount"><?php echo e(formatRupiah($summary['sisa'])); ?></p>
    </div>
    <div>
      <?php if ($summary['sisa'] === 0): ?>
        <span class="badge badge-success">Lunas &bull; Siap KRS</span>
      <?php elseif ($summary['ada_jatuh_tempo']): ?>
        <span class="badge badge-danger">Belum Lunas &bull; Ada Jatuh Tempo</span>
      <?php else: ?>
        <span class="badge badge-warning">Belum Lunas</span>
      <?php endif; ?>
    </div>
  </div>

  <div class="hero-meta">
    <span>
      <strong>Status KRS:</strong>
      <?php echo $summary['krs_ready'] ? 'Syarat keuangan terpenuhi' : 'Belum memenuhi (ada sisa tagihan)'; ?>
    </span>
    <span>
      <strong>Batas waktu terdekat:</strong>
      <?php echo $summary['batas_waktu_terdekat'] ? e(formatTanggalIndo($summary['batas_waktu_terdekat'])) : 'Tidak ada tagihan aktif'; ?>
    </span>
    <span>
      <strong>Data diperbarui:</strong>
      <?php echo e(formatWaktuWib($summary['last_updated_at'])); ?>
    </span>
  </div>

  <div class="hero-actions">
    <?php if ($summary['sisa'] > 0): ?>
      <a href="bayar.php" class="btn btn-primary">Bayar Tagihan Sekarang</a>
    <?php endif; ?>
    <form method="post" action="keuangan.php" class="inline-form">
      <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
      <input type="hidden" name="action" value="cek_status">
      <button type="submit" class="btn btn-secondary">Cek Status Terbaru</button>
    </form>
    <a href="riwayat.php" class="btn btn-secondary">Riwayat Pembayaran</a>
    <a href="#bantuan-keuangan" class="btn btn-secondary">Bantuan</a>
  </div>
</section>

<!-- FR-02 & FR-03 & FR-04: Ringkasan 3 angka & penjelasan sederhana cara sisa dihitung -->
<section class="card" aria-labelledby="judul-ringkasan-tagihan">
  <h2 id="judul-ringkasan-tagihan">Ringkasan Tagihan &amp; Cara Perhitungan</h2>

  <div class="summary-grid">
    <div class="metric-box">
      <p class="metric-label">Total Tagihan</p>
      <p class="metric-value"><?php echo e(formatRupiah($summary['total_tagihan'])); ?></p>
      <p class="metric-desc">Jumlah seluruh tagihan kuliah yang wajib dibayar pada periode aktif.</p>
    </div>

    <div class="metric-box">
      <p class="metric-label">Sudah Dibayar</p>
      <p class="metric-value"><?php echo e(formatRupiah($summary['sudah_dibayar'])); ?></p>
      <p class="metric-desc">Total pembayaran Anda yang sudah berstatus <strong>tercatat</strong> di sistem keuangan.</p>
    </div>

    <div class="metric-box is-highlight">
      <p class="metric-label">Sisa (Kekurangan Pembayaran)</p>
      <p class="metric-value"><?php echo e(formatRupiah($summary['sisa'])); ?></p>
      <p class="metric-desc">Jumlah akhir yang masih kurang dan harus Anda bayar sekarang.</p>
    </div>
  </div>

  <div class="formula-box">
    <strong>Penjelasan Perhitungan:</strong>
    Kekurangan pembayaran (Sisa) dihitung dari <strong>Total Tagihan dikurangi Sudah Dibayar</strong>:
    <br>
    <code><?php echo e(formatRupiah($summary['total_tagihan'])); ?> &minus; <?php echo e(formatRupiah($summary['sudah_dibayar'])); ?> = <?php echo e(formatRupiah($summary['sisa'])); ?></code>.
    Pembayaran yang masih berstatus <em>diproses</em> belum mengurangi sisa sampai berubah menjadi <em>tercatat</em>.
  </div>
</section>

<!-- FR-05: Status pembayaran terakhir dalam satu tampilan -->
<section class="card" aria-labelledby="judul-status-terakhir">
  <div class="status-row">
    <div class="status-meta">
      <h2 id="judul-status-terakhir">Status Pembayaran Terakhir</h2>
      <?php if ($latestPayment !== null): ?>
        <p>
          <strong><?php echo e($latestPayment['nama_tagihan']); ?></strong>
          melalui <?php echo e($latestPayment['nama_kanal']); ?>
          sebesar <strong><?php echo e(formatRupiah((int) $latestPayment['nominal_bayar'])); ?></strong>
          <span class="badge <?php echo $latestPayment['status_pembayaran'] === 'tercatat' ? 'badge-success' : 'badge-warning'; ?>">
            <?php echo e(ucfirst($latestPayment['status_pembayaran'])); ?>
          </span>
        </p>
        <p class="timestamp-text">
          Kode Referensi: <code><?php echo e($latestPayment['kode_referensi']); ?></code> &bull;
          Terakhir diperbarui: <strong><?php echo e(formatWaktuWib($summary['last_updated_at'])); ?></strong>
        </p>
      <?php else: ?>
        <p class="muted">Belum ada transaksi pembayaran yang dibuat.</p>
      <?php endif; ?>
    </div>

    <div class="hero-actions">
      <?php if ($latestPayment !== null): ?>
        <a href="status.php?id=<?php echo e((string) $latestPayment['id_pembayaran']); ?>" class="btn btn-secondary btn-sm">
          Detail Status
        </a>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- FR-06: Daftar Tagihan dengan peruntukan dan penanda jatuh tempo -->
<section class="card" aria-labelledby="judul-daftar-tagihan">
  <h2 id="judul-daftar-tagihan">Rincian Daftar Tagihan</h2>
  <p class="muted">
    Pilih tagihan yang ingin dibayar berdasarkan peruntukan dan penanda jatuh tempo di bawah ini.
  </p>

  <div class="bill-list">
    <?php foreach ($summary['bills'] as $bill): ?>
      <article class="bill-card <?php echo $bill['is_jatuh_tempo'] ? 'is-overdue' : ($bill['is_lunas'] ? 'is-paid' : ''); ?>">
        <div class="bill-head">
          <div>
            <h3 class="bill-title"><?php echo e($bill['nama_tagihan']); ?></h3>
            <span class="bill-code">
              <?php echo e($bill['kode_tagihan']); ?> &bull; <?php echo e($bill['periode_akademik']); ?>
            </span>
          </div>
          <div class="bill-badges">
            <?php if ($bill['is_lunas']): ?>
              <span class="badge badge-success">Lunas</span>
            <?php else: ?>
              <?php if ($bill['is_jatuh_tempo']): ?>
                <span class="badge badge-danger">Jatuh Tempo</span>
              <?php endif; ?>
              <span class="badge badge-warning">Belum Lunas</span>
            <?php endif; ?>
            <?php if ($bill['jumlah_diproses'] > 0): ?>
              <span class="badge badge-info">Pembayaran Diproses</span>
            <?php endif; ?>
          </div>
        </div>

        <p class="bill-purpose"><?php echo e($bill['keterangan_peruntukan']); ?></p>

        <dl class="bill-numbers">
          <div>
            <dt>Total Item</dt>
            <dd><?php echo e(formatRupiah($bill['nominal_total'])); ?></dd>
          </div>
          <div>
            <dt>Sudah Dibayar</dt>
            <dd><?php echo e(formatRupiah($bill['sudah_dibayar'])); ?></dd>
          </div>
          <div>
            <dt>Sisa Item</dt>
            <dd><?php echo e(formatRupiah($bill['sisa'])); ?></dd>
          </div>
          <div>
            <dt>Batas Waktu</dt>
            <dd><?php echo e(formatTanggalIndo($bill['tanggal_jatuh_tempo'])); ?></dd>
          </div>
        </dl>

        <div class="bill-footer">
          <?php if ($bill['jumlah_diproses'] > 0 && $bill['latest_diproses_id'] !== null): ?>
            <span class="muted">
              Ada transaksi berstatus <strong>diproses</strong> (<?php echo e(formatRupiah($bill['sedang_diproses'])); ?>).
              <a href="status.php?id=<?php echo e((string) $bill['latest_diproses_id']); ?>">Cek status sebelum membayar ulang</a>.
            </span>
          <?php else: ?>
            <span class="muted">
              <?php echo $bill['is_lunas'] ? 'Kewajiban tagihan ini telah lunas.' : 'Siap dibayar sesuai nominal sisa.'; ?>
            </span>
          <?php endif; ?>

          <?php if (!$bill['is_lunas']): ?>
            <a href="bayar.php?id_tagihan=<?php echo e((string) $bill['id_tagihan']); ?>" class="btn btn-primary btn-sm">
              Bayar Tagihan Ini
            </a>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<?php
renderFinanceHelpSection();
renderFooter();
