<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/layout.php';

[$pdo, $mahasiswa] = initFinanceContext($appConfig);
$summary = getStudentFinanceSummary($pdo, (int) $mahasiswa['id_mahasiswa']);

renderHeader('Beranda INFOKHS', 'index', $mahasiswa);
?>

<div class="page-head">
  <div>
    <h1>Selamat Datang, <?php echo e($mahasiswa['nama_lengkap']); ?></h1>
    <p class="page-lead">
      Semester <?php echo e((string) $mahasiswa['semester']); ?> &bull; Program Studi <?php echo e($mahasiswa['program_studi']); ?> &bull; NIM <?php echo e($mahasiswa['nim']); ?>
    </p>
  </div>
</div>

<!-- Pemberitahuan Tagihan Aktif pada Halaman Awal INFOKHS (FR-13 / UXR-10) -->
<?php if ($summary['sisa'] > 0): ?>
  <section
    class="card <?php echo $summary['ada_jatuh_tempo'] ? 'card-warning' : 'card-hero'; ?>"
    aria-labelledby="judul-notif-tagihan"
  >
    <div class="hero-top">
      <div>
        <p class="hero-label">Pemberitahuan Tagihan Aktif</p>
        <h2 id="judul-notif-tagihan">
          Sisa Tagihan Anda: <?php echo e(formatRupiah($summary['sisa'])); ?>
        </h2>
      </div>
      <?php if ($summary['ada_jatuh_tempo']): ?>
        <span class="badge badge-danger">Ada Tagihan Jatuh Tempo</span>
      <?php else: ?>
        <span class="badge badge-warning">Menunggu Pembayaran</span>
      <?php endif; ?>
    </div>

    <p>
      Anda memiliki <strong><?php echo e((string) $summary['unpaid_count']); ?> tagihan aktif</strong>
      yang perlu diselesaikan sebagai syarat administrasi akademik/KRS.
      Batas waktu terdekat:
      <strong><?php echo e(formatTanggalIndo($summary['batas_waktu_terdekat'])); ?></strong>.
    </p>

    <div class="hero-actions">
      <a href="keuangan.php" class="btn btn-primary">Buka Menu Keuangan</a>
      <a href="bayar.php" class="btn btn-secondary">Pilih Tagihan &amp; Bayar</a>
    </div>
  </section>
<?php else: ?>
  <section class="card card-success" aria-labelledby="judul-notif-lunas">
    <div class="hero-top">
      <div>
        <p class="hero-label">Status Keuangan Akademik</p>
        <h2 id="judul-notif-lunas">Seluruh Tagihan Lunas (Sisa Rp 0)</h2>
      </div>
      <span class="badge badge-success">Siap KRS</span>
    </div>
    <p>
      Tidak ada sisa tagihan aktif. Syarat keuangan untuk pengisian Kartu Rencana Studi (KRS) telah terpenuhi.
    </p>
    <div class="hero-actions">
      <a href="keuangan.php" class="btn btn-secondary">Lihat Ringkasan Keuangan</a>
      <a href="riwayat.php" class="btn btn-secondary">Riwayat Pembayaran</a>
    </div>
  </section>
<?php endif; ?>

<section class="card" aria-labelledby="judul-ringkas-akademik">
  <h2 id="judul-ringkas-akademik">Layanan Akademik &amp; Keuangan INFOKHS</h2>
  <div class="portal-grid">
    <article class="portal-tile is-primary">
      <div>
        <h3>Modul Keuangan Mahasiswa</h3>
        <p class="muted">
          Cek sisa tagihan, cara perhitungan, instruksi bayar, status tercatat, dan riwayat pembayaran.
        </p>
      </div>
      <a href="keuangan.php" class="btn btn-primary btn-sm">Buka Keuangan</a>
    </article>

    <article class="portal-tile">
      <div>
        <h3>Status Pembayaran Terakhir</h3>
        <?php if ($summary['latest_payment'] !== null): ?>
          <p class="muted">
            <?php echo e($summary['latest_payment']['nama_tagihan']); ?> &mdash;
            <strong><?php echo e(ucfirst($summary['latest_payment']['status_pembayaran'])); ?></strong>
            (<?php echo e(formatWaktuWib($summary['last_updated_at'])); ?>)
          </p>
        <?php else: ?>
          <p class="muted">Belum ada transaksi pembayaran tercatat.</p>
        <?php endif; ?>
      </div>
      <a href="status.php" class="btn btn-secondary btn-sm">Cek Status Terbaru</a>
    </article>

    <article class="portal-tile">
      <div>
        <h3>Syarat Keuangan KRS</h3>
        <p class="muted">
          <?php if ($summary['krs_ready']): ?>
            Memenuhi syarat keuangan untuk pengisian KRS semester <?php echo e((string) $mahasiswa['semester']); ?>.
          <?php else: ?>
            Menunggu pelunasan sisa tagihan sebesar <?php echo e(formatRupiah($summary['sisa'])); ?>.
          <?php endif; ?>
        </p>
      </div>
      <a href="riwayat.php" class="btn btn-secondary btn-sm">Lihat Riwayat &amp; Bantuan</a>
    </article>
  </div>
</section>

<?php
renderFooter();
