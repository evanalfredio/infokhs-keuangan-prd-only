# Changelog

Semua perubahan penting pada proyek **INFOKHS UMM – Modul Keuangan** akan didokumentasikan dalam berkas ini.

Format mengacu pada [Keep a Changelog](https://keepachangelog.com/id/1.0.0/),
dan proyek ini mengikuti [Semantic Versioning](https://semver.org/lang/id/).

## [0.2.2] - 2026-12-18

### Ditambahkan
- Tangkapan layar berdampingan (`docs/screenshots/prd-only.png` dan `docs/screenshots/prd-ux.png`) serta pembaruan tautan website live pada `README.md`.

## [0.2.1] - 2026-12-18

### Ditambahkan
- Bagian **16. Perbandingan PRD only vs PRD + UX Skill** pada `README.md` berdasarkan fakta langsung dari repositori `nfokhs-keuangan-prd-only` dan `infokhs-keuangan-prd-ux` (tabel metrik, slot 2 tangkapan layar berdampingan, kesimpulan 1 paragraf, dan keterbatasan perbandingan).

## [0.2.0] - 2026-12-18

### Ditambahkan
- Implementasi aplikasi web pertama **INFOKHS UMM – Modul Keuangan** berbasis PHP Native (PDO) dan MySQL tanpa framework.
- Lapisan inti di `/app`: `bootstrap.php`, `db.php`, `helpers.php`, `queries.php` (prepared statements dan perhitungan tunggal `Total - Sudah Dibayar = Sisa`), serta `layout.php`.
- Antarmuka responsif mobile-first di `/public`: `index.php` (beranda INFOKHS + notifikasi tagihan aktif), `keuangan.php` (beranda keuangan 1 layar), `bayar.php` (pilih tagihan & kanal), `instruksi.php` (instruksi bayar + tombol salin nominal/nomor VA), `status.php` (status `diproses`/`tercatat` + cek status terbaru), `riwayat.php` (riwayat pembayaran + jalur bantuan), serta `assets/style.css` dan `assets/app.js`.
- Berkas `/database/schema.sql`, `/database/seed.sql` (Total Rp 6.500.000, Sudah Dibayar Rp 4.000.000, Sisa Rp 2.500.000, 3 tagihan, 4 kanal pembayaran), `/config/config.example.php`, dan `.gitignore`.
- Bagian **Cara Menjalankan** dan **Link website: [isi nanti]** pada `README.md`.

## [0.1.0] - 2026-12-18

### Ditambahkan
- Dokumen PRD (Product Requirements Document) awal pada `README.md` untuk **INFOKHS UMM – Modul Keuangan**.
- Definisi latar belakang, tujuan, persona (Raka Adiputra), rumusan masalah, serta kebutuhan pengguna `UXR-01` hingga `UXR-10` beserta indikatornya.
- Penurunan *user story*, kebutuhan fungsional (`FR-01` s.d. `FR-13`), kebutuhan non-fungsional (`NFR-01` s.d. `NFR-06`), dan kriteria diterima untuk 7 fitur wajib.
- Spesifikasi batasan, stack teknologi (`PHP Native` + `MySQL`), skema database (`mahasiswa`, `tagihan`, `kanal_pembayaran`, `pembayaran`), alur utama pengguna, dan metrik keberhasilan.
