<?php
declare(strict_types=1);

/**
 * Merender header HTML, skip link, identitas mahasiswa, dan navigasi utama.
 */
function renderHeader(string $pageTitle, string $activeNav, array $mahasiswa): void
{
    $navItems = [
        'index' => ['href' => 'index.php', 'label' => 'Beranda INFOKHS'],
        'keuangan' => ['href' => 'keuangan.php', 'label' => 'Keuangan'],
        'bayar' => ['href' => 'bayar.php', 'label' => 'Bayar Tagihan'],
        'status' => ['href' => 'status.php', 'label' => 'Status Bayar'],
        'riwayat' => ['href' => 'riwayat.php', 'label' => 'Riwayat'],
    ];
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title><?php echo e($pageTitle); ?> | INFOKHS UMM</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <a href="#konten-utama" class="skip-link visually-hidden">Langsung ke konten utama</a>

  <header class="site-header">
    <div class="container header-inner">
      <div class="brand-row">
        <a href="index.php" class="brand">
          <span class="brand-badge" aria-hidden="true">UMM</span>
          <span class="brand-text">
            <strong>INFOKHS UMM</strong>
            <span class="brand-sub">Portal Akademik &amp; Keuangan Mahasiswa</span>
          </span>
        </a>
        <div class="student-pill" aria-label="Mahasiswa aktif">
          <strong><?php echo e($mahasiswa['nama_lengkap']); ?></strong>
          <span><?php echo e($mahasiswa['nim']); ?> &bull; <?php echo e($mahasiswa['program_studi']); ?> Sem <?php echo e((string) $mahasiswa['semester']); ?></span>
        </div>
      </div>

      <nav class="main-nav" aria-label="Navigasi Utama">
        <ul>
          <?php foreach ($navItems as $key => $item): ?>
            <li>
              <a
                href="<?php echo e($item['href']); ?>"
                class="nav-link<?php echo $activeNav === $key ? ' is-active' : ''; ?>"
                <?php echo $activeNav === $key ? 'aria-current="page"' : ''; ?>
              >
                <?php echo e($item['label']); ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>
    </div>
  </header>

  <main id="konten-utama" class="container page-main" tabindex="-1">
    <?php
}

/**
 * Merender blok Jalur Bantuan Keuangan resmi UMM (FR-12 / UXR-08).
 */
function renderFinanceHelpSection(): void
{
    $help = getFinanceHelpInfo();
    ?>
    <section id="bantuan-keuangan" class="card help-card" aria-labelledby="judul-bantuan-keuangan">
      <h2 id="judul-bantuan-keuangan">Bantuan &amp; Konfirmasi Keuangan UMM</h2>
      <p class="help-intro">
        Jika status pembayaran masih <strong>diproses</strong> melewati batas wajar atau ada ketidaksesuaian data,
        hubungi langsung layanan resmi berikut tanpa perlu bertanya ke grup kelas:
      </p>
      <dl class="help-list">
        <div class="help-item">
          <dt>Unit Layanan</dt>
          <dd><?php echo e($help['unit']); ?></dd>
        </div>
        <div class="help-item">
          <dt>Loket Tatap Muka</dt>
          <dd><?php echo e($help['loket']); ?></dd>
        </div>
        <div class="help-item">
          <dt>Jam Operasional</dt>
          <dd><?php echo e($help['jam_layanan']); ?></dd>
        </div>
        <div class="help-item">
          <dt>WhatsApp Resmi</dt>
          <dd><strong><?php echo e($help['whatsapp']); ?></strong></dd>
        </div>
        <div class="help-item">
          <dt>Telepon &amp; Email</dt>
          <dd><?php echo e($help['telepon']); ?> &bull; <a href="mailto:<?php echo e($help['email']); ?>"><?php echo e($help['email']); ?></a></dd>
        </div>
      </dl>
      <p class="help-note"><?php echo e($help['catatan']); ?></p>
    </section>
    <?php
}

/**
 * Merender bagian footer HTML dan skrip aplikasi.
 */
function renderFooter(): void
{
    ?>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <p>INFOKHS Universitas Muhammadiyah Malang &bull; Modul Keuangan Mahasiswa</p>
      <p class="muted">Seluruh waktu ditampilkan dalam Waktu Indonesia Barat (WIB).</p>
    </div>
  </footer>

  <script src="assets/app.js" defer></script>
</body>
</html>
    <?php
}
