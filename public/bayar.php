<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/layout.php';

[$pdo, $mahasiswa] = initFinanceContext($appConfig);
$idMahasiswa = (int) $mahasiswa['id_mahasiswa'];

$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errorMessage = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } else {
        $selectedBillId = filter_input(INPUT_POST, 'id_tagihan', FILTER_VALIDATE_INT);
        $selectedChannelId = filter_input(INPUT_POST, 'id_kanal', FILTER_VALIDATE_INT);

        if (!$selectedBillId || !$selectedChannelId) {
            $errorMessage = 'Pilih satu tagihan dan satu kanal pembayaran terlebih dahulu.';
        } else {
            $result = createPaymentInstruction($pdo, $mahasiswa, $selectedBillId, $selectedChannelId);
            if ($result['ok']) {
                redirectTo('instruksi.php?id=' . (int) $result['id_pembayaran']);
            }
            $errorMessage = $result['error'];
        }
    }
}

$summary = getStudentFinanceSummary($pdo, $idMahasiswa);
$channels = getActivePaymentChannels($pdo);

$unpaidBills = array_values(array_filter($summary['bills'], static function (array $bill): bool {
    return !$bill['is_lunas'];
}));

$requestedBillId = filter_input(INPUT_GET, 'id_tagihan', FILTER_VALIDATE_INT)
    ?: filter_input(INPUT_POST, 'id_tagihan', FILTER_VALIDATE_INT);
$requestedChannelId = filter_input(INPUT_POST, 'id_kanal', FILTER_VALIDATE_INT);

// Default pilihan ke tagihan jatuh tempo / belum lunas pertama jika belum dipilih
$defaultBillId = 0;
if (!empty($unpaidBills)) {
    $defaultBillId = $unpaidBills[0]['id_tagihan'];
    foreach ($unpaidBills as $bill) {
        if ($requestedBillId && $bill['id_tagihan'] === $requestedBillId) {
            $defaultBillId = $bill['id_tagihan'];
            break;
        }
    }
}

$defaultChannelId = 0;
if (!empty($channels)) {
    $defaultChannelId = (int) $channels[0]['id_kanal'];
    foreach ($channels as $channel) {
        if ($requestedChannelId && (int) $channel['id_kanal'] === $requestedChannelId) {
            $defaultChannelId = (int) $channel['id_kanal'];
            break;
        }
    }
}

renderHeader('Bayar Tagihan', 'bayar', $mahasiswa);
?>

<div class="page-head">
  <div>
    <h1>Pembayaran Tagihan</h1>
    <p class="page-lead">
      Pilih tagihan yang akan dibayar dan kanal pembayaran. Nominal dikunci otomatis sesuai sisa tagihan.
    </p>
  </div>
</div>

<!-- FR-02: Ringkasan konsisten dengan Beranda Keuangan -->
<section class="card" aria-labelledby="judul-konsisten-bayar">
  <h2 id="judul-konsisten-bayar">Ringkasan Keuangan Anda</h2>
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

<?php if ($errorMessage !== ''): ?>
  <div class="alert alert-danger" role="alert">
    <?php echo e($errorMessage); ?>
  </div>
<?php endif; ?>

<?php if (empty($unpaidBills)): ?>
  <section class="card card-success">
    <h2>Tidak Ada Tagihan Aktif</h2>
    <p>Seluruh tagihan Anda sudah berstatus lunas. Anda dapat memeriksa riwayat transaksi atau kembali ke beranda keuangan.</p>
    <div class="hero-actions">
      <a href="keuangan.php" class="btn btn-primary">Kembali ke Beranda Keuangan</a>
      <a href="riwayat.php" class="btn btn-secondary">Lihat Riwayat Pembayaran</a>
    </div>
  </section>
<?php elseif (empty($channels)): ?>
  <section class="card card-warning">
    <h2>Kanal Pembayaran Belum Tersedia</h2>
    <p>Saat ini tidak ada kanal pembayaran yang aktif. Silakan hubungi Bagian Keuangan UMM.</p>
  </section>
<?php else: ?>
  <form method="post" action="bayar.php" class="bill-list">
    <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">

    <!-- FR-07: Pilih Tagihan yang Akan Dibayar -->
    <section class="card">
      <fieldset class="choice-fieldset">
        <legend class="choice-legend">1. Pilih Tagihan yang Akan Dibayar</legend>
        <div class="choice-list">
          <?php foreach ($unpaidBills as $bill): ?>
            <?php $billInputId = 'tagihan-' . $bill['id_tagihan']; ?>
            <label for="<?php echo e($billInputId); ?>" class="choice-option">
              <input
                type="radio"
                id="<?php echo e($billInputId); ?>"
                name="id_tagihan"
                value="<?php echo e((string) $bill['id_tagihan']); ?>"
                <?php echo $bill['id_tagihan'] === $defaultBillId ? 'checked' : ''; ?>
                required
              >
              <span class="choice-body">
                <span class="choice-title-row">
                  <strong><?php echo e($bill['nama_tagihan']); ?></strong>
                  <strong><?php echo e(formatRupiah($bill['sisa'])); ?></strong>
                </span>
                <span class="bill-badges" style="margin-block-end:0.3rem;">
                  <?php if ($bill['is_jatuh_tempo']): ?>
                    <span class="badge badge-danger">Jatuh Tempo (<?php echo e(formatTanggalIndo($bill['tanggal_jatuh_tempo'])); ?>)</span>
                  <?php else: ?>
                    <span class="badge badge-neutral">Batas: <?php echo e(formatTanggalIndo($bill['tanggal_jatuh_tempo'])); ?></span>
                  <?php endif; ?>
                  <?php if ($bill['jumlah_diproses'] > 0): ?>
                    <span class="badge badge-info">Sudah Ada Transaksi Diproses</span>
                  <?php endif; ?>
                </span>
                <span class="muted" style="display:block;">
                  <?php echo e($bill['keterangan_peruntukan']); ?>
                </span>
                <?php if ($bill['jumlah_diproses'] > 0 && $bill['latest_diproses_id'] !== null): ?>
                  <span class="muted" style="display:block; margin-block-start:0.25rem; color:var(--warning);">
                    Perhatian: tagihan ini memiliki pembayaran yang masih <strong>diproses</strong>. Pastikan tidak membayar ganda.
                  </span>
                <?php endif; ?>
              </span>
            </label>
          <?php endforeach; ?>
        </div>
      </fieldset>
    </section>

    <!-- FR-08: Pilih Kanal Pembayaran -->
    <section class="card">
      <fieldset class="choice-fieldset">
        <legend class="choice-legend">2. Pilih Kanal Pembayaran</legend>
        <div class="choice-list">
          <?php foreach ($channels as $channel): ?>
            <?php $channelId = (int) $channel['id_kanal']; ?>
            <?php $channelInputId = 'kanal-' . $channelId; ?>
            <label for="<?php echo e($channelInputId); ?>" class="choice-option">
              <input
                type="radio"
                id="<?php echo e($channelInputId); ?>"
                name="id_kanal"
                value="<?php echo e((string) $channelId); ?>"
                <?php echo $channelId === $defaultChannelId ? 'checked' : ''; ?>
                required
              >
              <span class="choice-body">
                <span class="choice-title-row">
                  <strong><?php echo e($channel['nama_kanal']); ?></strong>
                  <span class="badge badge-neutral">
                    <?php echo $channel['tipe_kanal'] === 'virtual_account' ? 'Virtual Account' : 'Transfer Bank'; ?>
                  </span>
                </span>
                <?php if (!empty($channel['petunjuk_singkat'])): ?>
                  <span class="muted" style="display:block;">
                    <?php echo e($channel['petunjuk_singkat']); ?>
                  </span>
                <?php endif; ?>
              </span>
            </label>
          <?php endforeach; ?>
        </div>
      </fieldset>
    </section>

    <div class="alert alert-info">
      <strong>Perlindungan Nominal:</strong> Jumlah yang harus Anda bayar pada halaman instruksi dikunci otomatis sesuai sisa tagihan terpilih untuk mencegah kesalahan ketik nominal saat transfer.
    </div>

    <div class="hero-actions">
      <button type="submit" class="btn btn-primary">Lanjutkan ke Instruksi Pembayaran</button>
      <a href="keuangan.php" class="btn btn-secondary">Kembali ke Beranda Keuangan</a>
    </div>
  </form>
<?php endif; ?>

<?php
renderFooter();
