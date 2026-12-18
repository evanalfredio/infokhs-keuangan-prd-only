-- Data Contoh INFOKHS UMM - Modul Keuangan
-- Total Tagihan : Rp 6.500.000
-- Sudah Dibayar : Rp 4.000.000
-- Sisa Tagihan  : Rp 2.500.000
-- Minimal 3 tagihan dan 3 kanal pembayaran

SET NAMES utf8mb4;

INSERT INTO `mahasiswa` (
  `id_mahasiswa`, `nim`, `nama_lengkap`, `program_studi`, `semester`, `email`, `status_krs`
) VALUES (
  1,
  '202410370311001',
  'Raka Adiputra',
  'Informatika',
  5,
  'raka.adiputra@webmail.umm.ac.id',
  'belum_memenuhi'
);

INSERT INTO `tagihan` (
  `id_tagihan`, `id_mahasiswa`, `kode_tagihan`, `nama_tagihan`,
  `keterangan_peruntukan`, `periode_akademik`, `nominal_total`,
  `tanggal_jatuh_tempo`, `status_tagihan`
) VALUES
(
  1,
  1,
  'TGH-20261-001',
  'UKT Tahap 1 Semester 5',
  'Pembayaran pokok Uang Kuliah Tunggal (UKT) tahap 1 periode 2026/2027 Ganjil.',
  '2026/2027 Ganjil',
  4000000,
  DATE_SUB(CURDATE(), INTERVAL 75 DAY),
  'lunas'
),
(
  2,
  1,
  'TGH-20261-002',
  'UKT Tahap 2 Semester 5',
  'Pelunasan UKT tahap 2 sebagai syarat aktivasi pengisian Kartu Rencana Studi (KRS).',
  '2026/2027 Ganjil',
  2000000,
  DATE_SUB(CURDATE(), INTERVAL 8 DAY),
  'belum_lunas'
),
(
  3,
  1,
  'TGH-20261-003',
  'Biaya Praktikum Informatika',
  'Biaya modul dan penggunaan laboratorium mata kuliah Pemrograman Web & Basis Data.',
  '2026/2027 Ganjil',
  500000,
  DATE_ADD(CURDATE(), INTERVAL 14 DAY),
  'belum_lunas'
);

INSERT INTO `kanal_pembayaran` (
  `id_kanal`, `kode_kanal`, `nama_kanal`, `tipe_kanal`,
  `nomor_tujuan_template`, `petunjuk_singkat`, `is_aktif`
) VALUES
(
  1,
  'VA_BRI',
  'Virtual Account BRI',
  'virtual_account',
  '88810',
  'Buka BRImo > Pembayaran > BRIVA, masukkan nomor Virtual Account, pastikan nominal sesuai tagihan, lalu konfirmasi.',
  1
),
(
  2,
  'VA_BNI',
  'Virtual Account BNI',
  'virtual_account',
  '82410',
  'Buka BNI Mobile / wondr > Virtual Account Billing, tempel nomor VA, periksa nama & nominal tepat, lalu bayar.',
  1
),
(
  3,
  'VA_MANDIRI',
  'Virtual Account Mandiri',
  'virtual_account',
  '89010',
  'Buka Livin'' by Mandiri > Bayar > Cari Penyedia Jasa UMM (89010), masukkan nomor VA dan bayar sesuai nominal pas.',
  1
),
(
  4,
  'TF_BSI',
  'Transfer Bank Syariah Indonesia (BSI)',
  'transfer_bank',
  '7100228899',
  'Transfer ke rekening resmi Universitas Muhammadiyah Malang (BSI) dengan nominal persis hingga digit terakhir tanpa pembulatan.',
  1
);

INSERT INTO `pembayaran` (
  `id_pembayaran`, `id_tagihan`, `id_kanal`, `kode_referensi`,
  `nomor_bayar`, `nominal_bayar`, `status_pembayaran`,
  `waktu_dibuat`, `waktu_tercatat`, `terakhir_dicek`
) VALUES
(
  1,
  1,
  1,
  'PAY-20260915-0001',
  '888100311001',
  4000000,
  'tercatat',
  DATE_SUB(NOW(), INTERVAL 76 DAY),
  DATE_SUB(NOW(), INTERVAL 76 DAY),
  DATE_SUB(NOW(), INTERVAL 2 HOUR)
);
