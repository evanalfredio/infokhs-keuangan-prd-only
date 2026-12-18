# INFOKHS UMM – Modul Keuangan (PRD)

**Versi Dokumen:** 0.1.0  
**Tanggal:** 18 Desember 2026  
**Produk:** INFOKHS Universitas Muhammadiyah Malang (UMM) – Modul Keuangan Mahasiswa  
**Status:** Draft PRD Awal  

---

## 1. Latar Belakang

INFOKHS UMM merupakan sistem informasi akademik yang digunakan mahasiswa Universitas Muhammadiyah Malang untuk mengakses layanan akademik, termasuk pengecekan status keuangan dan pembayaran sebelum pengisian Kartu Rencana Studi (KRS) maupun pelaksanaan ujian.

Pada praktiknya, mahasiswa yang sering mengakses sistem melalui ponsel menghadapi dua hambatan utama di modul keuangan:
1. **Kesulitan memahami sisa tagihan dan perhitungannya:** Angka tagihan, jumlah yang sudah dibayar, dan kekurangan pembayaran tidak selalu disajikan secara tunggal dan konsisten antarhalaman, tanpa penjelasan singkat mengenai bagaimana sisa dihitung.
2. **Ketidakpastian status pencatatan pembayaran:** Mahasiswa tidak yakin apakah pembayaran yang baru dilakukan sudah tercatat di sistem atau masih diproses, serta kapan data terakhir diperbarui, sehingga merasa ragu saat akan melanjutkan proses KRS atau khawatir melakukan pembayaran ganda.

Modul Keuangan INFOKHS UMM dirancang ulang untuk menghadirkan pengalaman pengecekan tagihan dan pembayaran yang jelas, konsisten, responsif di ponsel, serta memberikan kepastian status pembayaran dari awal hingga riwayat transaksi.

---

## 2. Tujuan

1. Menyajikan **satu angka acuan sisa tagihan** yang jelas, konsisten di seluruh halaman, dan dilengkapi penjelasan cara perhitungannya dengan bahasa sederhana.
2. Memberikan **kepastian status pembayaran** (`diproses` atau `tercatat`) beserta waktu pembaruan data terakhir dan tombol cek status terbaru.
3. Menyediakan **alur pembayaran mandiri** mulai dari pemilihan tagihan, pemilihan kanal pembayaran, penyalinan nominal instruksi pembayaran bebas salah ketik, hingga pencocokan riwayat pembayaran dan akses jalur bantuan.
4. Memastikan seluruh informasi inti keuangan terbaca nyaman di **layar ponsel** tanpa perlu memperbesar (*zoom*) atau menggulir secara horizontal.

---

## 3. Persona Pengguna

| Atribut | Detail |
| :--- | :--- |
| **Nama** | Raka Adiputra |
| **Profil** | Mahasiswa Program Studi Informatika, Semester 5, Universitas Muhammadiyah Malang |
| **Perangkat Utama** | Ponsel pintar (layar mobile portrait) |
| **Kebiasaan** | Sering mengecek status tagihan di sela kegiatan kuliah atau menjelang jadwal pengisian KRS |
| **Kebutuhan Utama** | Ingin langsung melihat sisa tagihan pasti, memahami perhitungannya, membayar lewat transfer/Virtual Account tanpa salah nominal, dan memastikan pembayaran sudah tercatat |
| **Frustrasi (*Pain Points*)** | Bingung membedakan angka di halaman Status Keuangan vs Pembayaran, takut salah nominal saat transfer, dan cemas apakah pembayaran sudah masuk sebelum KRS dibuka |

---

## 4. Kebutuhan Pengguna (UXR-01 s.d. UXR-10)

Daftar kebutuhan pengguna berikut diambil langsung dari hasil riset pengguna (Worksheet 8) sebagai dasar perancangan produk:

- **UXR-01 (Must):** Pengguna membutuhkan satu angka sisa yang harus dibayar yang jelas sebagai acuan, agar dapat mengetahui jumlah akhir tanpa menebak atau menghitung sendiri.
  - *Indikator:* minimal 4 dari 5 peserta menyebutkan jumlah sisa dengan benar dalam 30 detik setelah membuka menu Keuangan, tanpa menghitung sendiri.

- **UXR-02 (Must):** Pengguna membutuhkan informasi tagihan yang sama di halaman Pembayaran dan Status Keuangan, agar tidak perlu membandingkan dua halaman dan tidak ragu memilih angka acuan.
  - *Indikator:* total, jumlah dibayar, dan sisa bernilai sama di kedua halaman; tidak ada peserta yang bingung memilih angka acuan.

- **UXR-03 (Must):** Pengguna membutuhkan penjelasan singkat dengan bahasa sederhana tentang arti setiap angka (total tagihan, sudah dibayar, kekurangan) dan hubungan antarangka, agar memahami apa yang masih harus dibayar.
  - *Indikator:* minimal 4 dari 5 peserta dapat menjelaskan arti "kekurangan pembayaran" dengan benar setelah membaca tampilan.

- **UXR-04 (Must):** Pengguna membutuhkan kepastian apakah pembayaran terbarunya sudah tercatat dan kapan data terakhir diperbarui, agar tidak ragu atau khawatir salah bayar dan dapat melanjutkan proses KRS.
  - *Indikator:* minimal 4 dari 5 peserta dapat menyebutkan status pembayaran terakhir dan waktu pembaruan data dalam 20 detik.

- **UXR-05 (Should):** Pengguna membutuhkan informasi keuangan inti (total tagihan, sudah dibayar, sisa, status, batas waktu) dalam satu tampilan, agar dapat memastikan kewajibannya tanpa berpindah halaman.
  - *Indikator:* minimal 4 dari 5 peserta menyelesaikan tugas "cek apakah masih ada tagihan" tanpa berpindah halaman.

- **UXR-06 (Should):** Pengguna membutuhkan keterangan peruntukan setiap tagihan dan penanda tagihan yang sudah jatuh tempo, agar tahu tagihan mana yang harus dibayar sekarang.
  - *Indikator:* minimal 4 dari 5 peserta memilih tagihan yang benar untuk dibayar pada skenario dengan beberapa tagihan.

- **UXR-07 (Should):** Pengguna membutuhkan perlindungan dari kesalahan memasukkan nominal saat membayar lewat transfer atau virtual account, agar jumlah yang dibayar sama dengan tagihan.
  - *Indikator:* tidak ada kesalahan nominal pada simulasi pembayaran oleh 5 peserta.

- **UXR-08 (Should):** Pengguna membutuhkan riwayat pembayaran yang dapat dicocokkan dengan tagihan dan jalur bantuan yang jelas, agar dapat memverifikasi tanpa bergantung pada teman.
  - *Indikator:* minimal 4 dari 5 peserta menemukan riwayat pembayaran dan kontak bantuan dalam 30 detik.

- **UXR-09 (Should):** Pengguna membutuhkan informasi keuangan yang terbaca jelas di layar ponsel, agar dapat mengecek tagihan di sela kegiatan kuliah.
  - *Indikator:* semua angka utama terbaca di layar ponsel tanpa memperbesar atau menggeser layar ke samping; minimal 4 dari 5 peserta menilai tampilan mudah dibaca.

- **UXR-10 (Could):** Pengguna membutuhkan pemberitahuan tagihan aktif beserta batas waktunya, agar tidak bergantung pada pengumuman umum atau grup kelas.
  - *Indikator:* peserta mengetahui nominal dan batas waktu tagihan aktif dari halaman awal INFOKHS tanpa membuka menu lain.

---

## 5. User Story

| ID | Sebagai... | Saya ingin... | Agar... | Referensi UXR |
| :--- | :--- | :--- | :--- | :--- |
| **US-01** | Mahasiswa (Raka) | melihat pemberitahuan ringkas tagihan aktif beserta batas waktunya langsung di halaman awal INFOKHS | saya tidak ketinggalan tenggat pembayaran meski tidak memantau grup kelas | UXR-10 |
| **US-02** | Mahasiswa (Raka) | langsung melihat satu angka sisa tagihan paling menonjol beserta total, sudah dibayar, status, dan batas waktu dalam satu layar beranda keuangan | saya tahu apakah masih memiliki kewajiban tanpa menebak atau berpindah halaman | UXR-01, UXR-05, UXR-09 |
| **US-03** | Mahasiswa (Raka) | membaca penjelasan singkat cara sisa tagihan dihitung dengan bahasa sederhana | saya paham hubungan antara total tagihan, jumlah sudah dibayar, dan kekurangan pembayaran | UXR-03 |
| **US-04** | Mahasiswa (Raka) | melihat angka total, sudah dibayar, dan sisa yang persis sama antara halaman Status Keuangan dan Pembayaran | saya tidak ragu memilih angka acuan saat akan membayar | UXR-02 |
| **US-05** | Mahasiswa (Raka) | melihat daftar tagihan lengkap dengan peruntukan dan penanda jatuh tempo lalu memilih tagihan yang akan dibayar | saya dapat memprioritaskan tagihan yang mendesak untuk dibayar sekarang | UXR-06 |
| **US-06** | Mahasiswa (Raka) | memilih kanal pembayaran (Transfer Bank / Virtual Account) yang tersedia | saya bisa menyesuaikan cara bayar dengan layanan perbankan yang saya miliki | Fitur 4 |
| **US-07** | Mahasiswa (Raka) | mendapatkan instruksi pembayaran berisi nominal pas dan nomor tujuan yang dapat disalin dengan satu ketukan serta peringatan nominal | saya tidak salah ketik nominal saat mentransfer lewat ponsel | UXR-07 |
| **US-08** | Mahasiswa (Raka) | melihat status pembayaran terbaru (`diproses` atau `tercatat`) beserta waktu pembaruan terakhir dan menekan tombol cek status terbaru | saya yakin pembayaran sudah masuk dan aman melanjutkan proses KRS | UXR-04 |
| **US-09** | Mahasiswa (Raka) | melihat riwayat pembayaran yang terhubung dengan nama tagihan serta akses kontak bantuan keuangan yang jelas | saya bisa mencocokkan bukti bayar sendiri dan segera melapor jika ada kendala | UXR-08 |

---

## 6. Ruang Lingkup Fitur Wajib

Modul Keuangan INFOKHS UMM mencakup 7 fitur wajib berikut:

1. **Beranda Keuangan dengan Ringkasan Sisa Tagihan:** Tampilan utama menu Keuangan yang menonjolkan satu angka sisa yang harus dibayar beserta status dan batas waktu terdekat, ditambah *banner*/kartu pemberitahuan tagihan aktif di halaman awal INFOKHS.
2. **Ringkasan Tagihan (Total, Sudah Dibayar, Sisa) & Penjelasan Perhitungan:** Menampilkan rincian konsisten untuk total tagihan, jumlah sudah dibayar, dan sisa (kekurangan pembayaran) disertai penjelasan singkat rumus `Sisa = Total Tagihan - Sudah Dibayar` dalam bahasa sehari-hari.
3. **Pilih Tagihan yang Akan Dibayar:** Daftar tagihan mahasiswa beserta nama/peruntukan tagihan (mis. UKT Semester 5, Praktikum, KKN), nominal sisa per item, batas waktu, status jatuh tempo (lencana *Jatuh Tempo*), dan mekanisme memilih tagihan yang ingin dibayar.
4. **Pilih Kanal Pembayaran:** Antarmuka pemilihan kanal pembayaran aktif (misalnya Virtual Account Bank Mitra atau Transfer Bank) beserta informasi singkat biaya admin/ketentuan kanal sebelum membuat instruksi bayar.
5. **Instruksi Pembayaran dengan Nominal yang Bisa Disalin:** Halaman/panel instruksi pembayaran yang menampilkan nomor rekening/Virtual Account tujuan, nominal pembayaran **sama persis** dengan sisa tagihan terpilih, tombol **Salin Nominal** dan **Salin Nomor VA/Rekening** dengan umpan balik visual, batas waktu instruksi, serta pengingat agar nominal tidak dibulatkan atau diubah.
6. **Status Pembayaran dan Tombol Cek Status Terbaru:** Menampilkan status transaksi terbaru (`diproses` atau `tercatat`), stempel waktu terakhir data diperbarui (*Terakhir diperbarui: DD MMM YYYY HH:MM WIB*), serta tombol **Cek Status Terbaru** untuk memuat ulang status terkini langsung dari basis data.
7. **Riwayat Pembayaran:** Daftar transaksi pembayaran terdahulu dan yang sedang berjalan, memuat tanggal, nama/peruntukan tagihan yang dibayar, kanal pembayaran, nominal dibayar, kode referensi, status (`diproses`/`tercatat`), serta bagian/tautan **Pusat Bantuan Keuangan** yang mudah ditemukan.

---

## 7. Kebutuhan Fungsional (`FR`)

| Kode FR | Deskripsi Kebutuhan Fungsional | Sumber UXR | Fitur Terkait |
| :--- | :--- | :--- | :--- |
| **FR-01** | Sistem menampilkan **angka sisa tagihan** sebagai elemen visual utama (*hero metric*) di Beranda Keuangan dengan format mata uang Rupiah yang jelas (`RpX.XXX.XXX`). | UXR-01 | Fitur 1 |
| **FR-02** | Sistem menghitung nilai `total_tagihan`, `sudah_dibayar`, dan `sisa` dari **satu sumber data dan fungsi perhitungan tunggal** (`SUM` tagihan aktif dan `SUM` pembayaran berstatus `tercatat`) sehingga nilainya identik di Beranda/Status Keuangan, daftar pilih tagihan, dan halaman Pembayaran. | UXR-02 | Fitur 1, 2, 3, 5 |
| **FR-03** | Sistem menampilkan blok ringkasan berisi 3 angka utama (`Total Tagihan`, `Sudah Dibayar`, `Sisa / Kekurangan Pembayaran`) beserta penjelasan teks sederhana mengenai arti tiap angka dan hubungan perhitungannya (`Sisa = Total Tagihan - Sudah Dibayar`). | UXR-03, UXR-05 | Fitur 2 |
| **FR-04** | Sistem menampilkan **informasi keuangan inti dalam satu tampilan** Beranda Keuangan tanpa harus berpindah halaman: total tagihan, sudah dibayar, sisa, status kewajiban, batas waktu pembayaran terdekat, dan status pembayaran terbaru. | UXR-05 | Fitur 1, 2, 6 |
| **FR-05** | Sistem menampilkan waktu pembaruan data terakhir (*timestamp* lokal WIB) secara eksplisit pada status keuangan dan status pembayaran terakhir (`diproses` atau `tercatat`), serta menyediakan tombol **Cek Status Terbaru** yang memperbarui status dan stempel waktu secara langsung. | UXR-04 | Fitur 1, 6 |
| **FR-06** | Sistem menampilkan daftar seluruh item tagihan dengan keterangan peruntukan yang spesifik, nominal masing-masing, batas waktu, status lunas/belum lunas, serta lencana/penanda visual **Jatuh Tempo** bagi tagihan yang melewati `tanggal_jatuh_tempo` dan masih memiliki sisa > 0. | UXR-06 | Fitur 3 |
| **FR-07** | Sistem memungkinkan mahasiswa memilih satu tagihan aktif (yang masih memiliki sisa > 0) untuk dibayar dan meneruskan nominal sisa tagihan tersebut secara otomatis (terkunci/tidak dapat diubah sembarangan) ke langkah pemilihan kanal dan instruksi pembayaran. | UXR-06, UXR-07 | Fitur 3, 4 |
| **FR-08** | Sistem menampilkan daftar `kanal_pembayaran` yang berstatus aktif (nama bank/kanal, tipe VA/transfer, keterangan singkat) agar mahasiswa dapat memilih satu kanal pembayaran sebelum menerbitkan transaksi `pembayaran`. | UXR-07 | Fitur 4 |
| **FR-09** | Sistem membuat entri transaksi `pembayaran` berstatus awal `diproses` dan menampilkan halaman Instruksi Pembayaran berisi nomor tujuan/VA, **nominal tagihan tepat hingga satuan Rupiah**, tombol **Salin Nominal** (menyalin angka numerik bersih atau sesuai format siap tempel di m-banking, serta konfirmasi teks *"Nominal disalin"*), tombol **Salin Nomor Tujuan**, dan peringatan perlindungan kesalahan nominal. | UXR-07 | Fitur 5 |
| **FR-10** | Sistem menampilkan halaman Status Pembayaran yang memuat status transaksi (`diproses` atau `tercatat`), indikasi kesiapan syarat keuangan KRS, waktu pembaruan terakhir, dan tombol **Cek Status Terbaru**. | UXR-04 | Fitur 6 |
| **FR-11** | Sistem menampilkan **Riwayat Pembayaran** yang diurutkan dari transaksi terbaru, dimana setiap baris menampilkan relasi langsung ke nama/peruntukan `tagihan`, tanggal bayar/buat, `kanal_pembayaran`, nominal, kode referensi, dan status (`diproses`/`tercatat`). | UXR-08 | Fitur 7 |
| **FR-12** | Sistem menyediakan informasi **Jalur Bantuan Keuangan** (kontak resmi Bagian Keuangan UMM, jam layanan, dan panduan singkat jika status masih `diproses`) yang dapat diakses dari Beranda Keuangan, halaman Status Pembayaran, dan halaman Riwayat Pembayaran. | UXR-08 | Fitur 1, 6, 7 |
| **FR-13** | Halaman awal INFOKHS (dashboard utama mahasiswa sebelum masuk ke menu Keuangan) menampilkan kartu/notifikasi **Tagihan Aktif** berisi ringkasan nominal sisa dan batas waktu terdekat beserta tautan langsung menuju menu Keuangan. | UXR-10 | Fitur 1 (Titik Masuk) |

---

## 8. Kebutuhan Non-Fungsional (`NFR`)

| Kode NFR | Kategori | Spesifikasi | Referensi UXR |
| :--- | :--- | :--- | :--- |
| **NFR-01** | **Responsivitas & Keterbacaan Mobile** | Tata letak *mobile-first* untuk lebar layar mulai `360px` ke atas. Seluruh angka utama menggunakan ukuran font minimum `18px`–`28px` dengan kontras warna minimal rasio WCAG AA (`4.5:1`), tanpa *horizontal overflow* atau kebutuhan *pinch-to-zoom*. | UXR-09 |
| **NFR-02** | **Konsistensi Data (*Single Source of Truth*)** | Perhitungan `total`, `sudah_dibayar`, dan `sisa` harus dievaluasi secara terpusat di sisi server (PHP/SQL) dan tidak boleh dihitung terpisah secara *hardcoded* di tampilan berbeda. | UXR-02 |
| **NFR-03** | **Performa** | Waktu muat halaman (*page load*) pada koneksi seluler 4G standar tidak melebihi 2 detik untuk setiap halaman modul keuangan; aksi **Cek Status Terbaru** merespons dalam ≤ 1 detik. | UXR-01, UXR-04 |
| **NFR-04** | **Kejelasan Bahasa** | Menggunakan Bahasa Indonesia baku namun sederhana dan bebas jargon akuntansi yang membingungkan (menjelaskan istilah *Total Tagihan*, *Sudah Dibayar*, dan *Sisa / Kekurangan Pembayaran* secara eksplisit). | UXR-03 |
| **NFR-05** | **Keamanan & Integritas Data** | Menggunakan *prepared statements* (PDO/MySQLi) untuk mencegah SQL Injection, *output escaping* (`htmlspecialchars`) untuk mencegah XSS, proteksi sesi mahasiswa agar mahasiswa hanya bisa mengakses tagihan miliknya sendiri (IDOR prevention), dan validasi server-side agar nominal pembayaran tidak melebihi sisa tagihan atau bernilai ≤ 0. | - |
| **NFR-06** | **Kompatibilitas Peramban** | Berfungsi penuh di peramban mobile modern (Chrome Android, Safari iOS) termasuk dukungan API `navigator.clipboard` dengan *fallback* penyalinan teks untuk tombol salin nominal. | UXR-07, UXR-09 |

---

## 9. Kriteria Diterima (*Acceptance Criteria*) per Fitur

Kriteria diterima berikut diturunkan langsung dari indikator keberhasilan `UXR-01` s.d. `UXR-10`:

### Fitur 1: Beranda Keuangan dengan Ringkasan Sisa Tagihan (dan Notifikasi Halaman Awal INFOKHS)
- **AC-1.1 (UXR-01):** Saat mahasiswa membuka Beranda Keuangan, satu angka sisa tagihan yang harus dibayar tampil paling menonjol di bagian atas layar; dalam uji usability, minimal 4 dari 5 peserta mampu menyebutkan jumlah sisa dengan benar dalam waktu ≤ 30 detik tanpa menghitung manual.
- **AC-1.2 (UXR-05):** Beranda Keuangan menampilkan total tagihan, sudah dibayar, sisa, status kewajiban, batas waktu terdekat, dan status pembayaran terbaru dalam satu halaman tanpa mengharuskan navigasi ke halaman lain (minimal 4 dari 5 peserta menyelesaikan tugas cek tagihan di satu halaman).
- **AC-1.3 (UXR-09):** Di layar ponsel (`360px`–`430px`), seluruh angka utama dan tombol aksi terbaca jelas tanpa *horizontal scroll* dan tanpa memperbesar layar (minimal 4 dari 5 peserta menilai tampilan mudah dibaca).
- **AC-1.4 (UXR-10):** Di halaman awal INFOKHS (sebelum membuka menu Keuangan), mahasiswa melihat pemberitahuan tagihan aktif lengkap dengan nominal sisa dan tanggal batas waktu terdekat.

### Fitur 2: Ringkasan Tagihan (Total, Sudah Dibayar, Sisa) & Penjelasan Perhitungan
- **AC-2.1 (UXR-02):** Nilai `Total Tagihan`, `Sudah Dibayar`, dan `Sisa` yang tampil pada halaman Beranda/Status Keuangan sama persis hingga ke satuan Rupiah dengan nilai yang tampil pada alur Pembayaran (0 peserta bingung memilih angka acuan).
- **AC-2.2 (UXR-03):** Terdapat blok penjelasan singkat dengan bahasa sederhana yang mengartikan *Total Tagihan*, *Sudah Dibayar*, dan *Kekurangan Pembayaran (Sisa)* beserta rumusnya; minimal 4 dari 5 peserta dapat menjelaskan arti "kekurangan pembayaran" dengan benar setelah membacanya.

### Fitur 3: Pilih Tagihan yang Akan Dibayar
- **AC-3.1 (UXR-06):** Setiap item tagihan menampilkan nama/peruntukan yang jelas, nominal total, sudah dibayar, sisa item, tanggal jatuh tempo, dan penanda visual **Jatuh Tempo** untuk tagihan lewat tanggal batas waktu yang belum lunas.
- **AC-3.2 (UXR-06):** Pada skenario beberapa tagihan aktif (mis. satu tagihan jatuh tempo dan satu belum jatuh tempo), minimal 4 dari 5 peserta mampu memilih tagihan yang tepat untuk dibayar terlebih dahulu.
- **AC-3.3:** Tagihan yang sudah lunas (`sisa = 0`) tidak dapat dipilih untuk pembayaran baru dan ditandai status `Lunas`.

### Fitur 4: Pilih Kanal Pembayaran
- **AC-4.1:** Mahasiswa hanya dapat memilih kanal pembayaran yang berstatus `aktif = 1` dari tabel `kanal_pembayaran`.
- **AC-4.2 (UXR-02):** Nominal tagihan yang terbawa ke ringkasan pilihan kanal pembayaran harus konsisten dengan sisa tagihan yang dipilih pada Fitur 3.

### Fitur 5: Instruksi Pembayaran dengan Nominal yang Bisa Disalin
- **AC-5.1 (UXR-07):** Halaman instruksi menampilkan nomor VA/rekening tujuan dan nominal sisa tagihan yang terkunci (tidak dapat diedit bebas oleh pengguna) disertai peringatan agar membayar sesuai nominal persis.
- **AC-5.2 (UXR-07):** Tersedia tombol **Salin Nominal** dan **Salin Nomor Tujuan** yang menyalin nilai secara akurat ke clipboard dan memunculkan indikator konfirmasi (mis. *"Tersalin"*). Pada simulasi pembayaran oleh 5 peserta, terjadi **0 kesalahan nominal**.
- **AC-5.3:** Mengonfirmasi lanjut/membuat instruksi menyimpan baris transaksi di tabel `pembayaran` dengan status awal `diproses` dan kode referensi unik.

### Fitur 6: Status Pembayaran dan Tombol Cek Status Terbaru
- **AC-6.1 (UXR-04):** Status pembayaran terakhir (`diproses` atau `tercatat`) dan stempel waktu pembaruan data terakhir tampil jelas di halaman Status Pembayaran maupun ringkasan beranda; minimal 4 dari 5 peserta dapat menyebutkan status terakhir dan waktu pembaruan data dalam ≤ 20 detik.
- **AC-6.2 (UXR-04):** Tombol **Cek Status Terbaru** mengambil kondisi terkini dari database, memperbarui tampilan status (`diproses` → `tercatat` jika sudah diverifikasi/diselesaikan di data pembayaran) serta memperbarui waktu pembaruan data terakhir.
- **AC-6.3:** Jika ada transaksi berstatus `diproses` untuk tagihan terkait, sistem memberi informasi jelas agar mahasiswa menunggu/cek berkala sehingga tidak melakukan transfer ganda.

### Fitur 7: Riwayat Pembayaran
- **AC-7.1 (UXR-08):** Halaman Riwayat Pembayaran menampilkan daftar transaksi lengkap dengan nama/peruntukan tagihan yang dibayar (`id_tagihan`), tanggal, kanal pembayaran, nominal, kode referensi, dan status (`diproses`/`tercatat`), sehingga dapat dicocokkan langsung dengan daftar tagihan.
- **AC-7.2 (UXR-08):** Kontak/jalur bantuan Bagian Keuangan UMM terlihat jelas dan mudah diakses dari halaman Riwayat Pembayaran dan Status Keuangan; minimal 4 dari 5 peserta menemukan riwayat pembayaran dan kontak bantuan dalam ≤ 30 detik.

---

## 10. Batasan (*Constraints & Scope*)

1. **Stack & Lingkungan Teknis:** Pengembangan dibatasi menggunakan **PHP Native** (tanpa framework seperti Laravel/CodeIgniter) dan **MySQL/MariaDB**, serta HTML5, CSS3, dan JavaScript vanilla yang ringan agar sesuai lingkungan laboratorium/server akademik sederhana.
2. **Integrasi Payment Gateway Eksternal:** Pada fase awal (MVP) ini, modul tidak terhubung secara langsung (*real-time callback*) ke API perbankan/payment gateway eksternal. Perubahan status dari `diproses` menjadi `tercatat` disimulasikan/diperbarui melalui data di database MySQL (mis. pembaruan status transaksi oleh admin/skrip verifikasi atau simulasi rekonsiliasi) yang langsung terbaca oleh tombol **Cek Status Terbaru**.
3. **Lingkup Pengguna:** Fokus pada peran **Mahasiswa** (autentikasi/sesi mahasiswa aktif). Panel admin/petugas keuangan untuk input tagihan massal atau verifikasi manual berada di luar ruang lingkup modul antarmuka mahasiswa ini (data master disiapkan lewat skema database).
4. **Cakupan Fitur:** Tidak mencakup pengajuan cicilan/dispensasi online, cetak faktur pajak, atau pengembalian dana (*refund*).

---

## 11. Stack Teknologi

| Lapisan | Teknologi | Alasan Pemilihan |
| :--- | :--- | :--- |
| **Backend** | **PHP Native (PHP 8.x disarankan)** dengan **PDO (PHP Data Objects)** | Memenuhi syarat teknis tugas, ringan dijalankan di XAMPP/Laragon/Apache, dan PDO mendukung *prepared statements* serta transaksi database ACID untuk konsistensi nominal. |
| **Database** | **MySQL / MariaDB** | Relasional, mendukung foreign key (`InnoDB`), tipe `DECIMAL` untuk presisi nominal Rupiah, dan transaksi `BEGIN/COMMIT`. |
| **Frontend** | **HTML5, CSS3 (Flexbox/Grid Mobile-First), JavaScript Vanilla** | Ringan tanpa *build step*, cepat dimuat di ponsel, mendukung `navigator.clipboard.writeText()` untuk fitur salin nominal. |
| **Server Lokal / Deployment** | Apache / Nginx (via XAMPP, Laragon, atau PHP built-in server saat pengembangan) | Standar lingkungan pengembangan PHP Native + MySQL. |

---

## 12. Skema Database

Seluruh perhitungan tagihan dan pembayaran berpusat pada 4 tabel utama di MySQL (`InnoDB`, charset `utf8mb4`). Nilai nominal menggunakan `DECIMAL(12,0)` (satuan Rupiah bulat tanpa desimal mengambang agar tidak terjadi selisih pembulatan).

```mermaid
erDiagram
    mahasiswa ||--o{ tagihan : "memiliki"
    tagihan ||--o{ pembayaran : "dibayar_melalui"
    kanal_pembayaran ||--o{ pembayaran : "digunakan_pada"

    mahasiswa {
        INT id_mahasiswa PK
        VARCHAR nim UK
        VARCHAR nama_lengkap
        VARCHAR program_studi
        TINYINT semester
        VARCHAR email
        VARCHAR status_krs
        DATETIME created_at
    }

    tagihan {
        INT id_tagihan PK
        INT id_mahasiswa FK
        VARCHAR kode_tagihan UK
        VARCHAR nama_tagihan
        VARCHAR keterangan_peruntukan
        VARCHAR periode_akademik
        DECIMAL nominal_total
        DATE tanggal_jatuh_tempo
        ENUM status_tagihan
        DATETIME updated_at
    }

    kanal_pembayaran {
        INT id_kanal PK
        VARCHAR kode_kanal UK
        VARCHAR nama_kanal
        ENUM tipe_kanal
        VARCHAR nomor_tujuan_template
        TEXT petunjuk_singkat
        TINYINT is_aktif
    }

    pembayaran {
        INT id_pembayaran PK
        INT id_tagihan FK
        INT id_kanal FK
        VARCHAR kode_referensi UK
        VARCHAR nomor_bayar
        DECIMAL nominal_bayar
        ENUM status_pembayaran
        DATETIME waktu_dibuat
        DATETIME waktu_tercatat
        DATETIME terakhir_dicek
    }
```

### 12.1. Definisi Tabel

#### 1. Tabel `mahasiswa`
Menyimpan identitas mahasiswa pengguna modul keuangan.

| Kolom | Tipe Data | Keterangan / Constraint |
| :--- | :--- | :--- |
| `id_mahasiswa` | `INT AUTO_INCREMENT` | `PRIMARY KEY` |
| `nim` | `VARCHAR(20)` | `NOT NULL, UNIQUE` (Nomor Induk Mahasiswa UMM) |
| `nama_lengkap` | `VARCHAR(100)` | `NOT NULL` |
| `program_studi` | `VARCHAR(100)` | `NOT NULL` (contoh: Informatika) |
| `semester` | `TINYINT UNSIGNED` | `NOT NULL` |
| `email` | `VARCHAR(100)` | `NULL` |
| `status_krs` | `ENUM('belum_memenuhi','siap_krs','aktif')` | `NOT NULL DEFAULT 'belum_memenuhi'` |
| `created_at` | `DATETIME` | `NOT NULL DEFAULT CURRENT_TIMESTAMP` |

#### 2. Tabel `tagihan`
Menyimpan daftar kewajiban/tagihan akademik mahasiswa beserta peruntukan dan tanggal jatuh tempo.

| Kolom | Tipe Data | Keterangan / Constraint |
| :--- | :--- | :--- |
| `id_tagihan` | `INT AUTO_INCREMENT` | `PRIMARY KEY` |
| `id_mahasiswa` | `INT` | `NOT NULL, FOREIGN KEY REFERENCES mahasiswa(id_mahasiswa)` |
| `kode_tagihan` | `VARCHAR(30)` | `NOT NULL, UNIQUE` (contoh: `TGH-20261-001`) |
| `nama_tagihan` | `VARCHAR(120)` | `NOT NULL` (contoh: `UKT Semester 5`) |
| `keterangan_peruntukan` | `VARCHAR(255)` | `NOT NULL` (penjelasan spesifik peruntukan tagihan, UXR-06) |
| `periode_akademik` | `VARCHAR(20)` | `NOT NULL` (contoh: `2026/2027 Ganjil`) |
| `nominal_total` | `DECIMAL(12,0)` | `NOT NULL` (`>= 0`) |
| `tanggal_jatuh_tempo` | `DATE` | `NOT NULL` |
| `status_tagihan` | `ENUM('belum_lunas','lunas')` | `NOT NULL DEFAULT 'belum_lunas'` |
| `updated_at` | `DATETIME` | `NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` |

#### 3. Tabel `kanal_pembayaran`
Menyimpan daftar metode/kanal pembayaran yang tersedia.

| Kolom | Tipe Data | Keterangan / Constraint |
| :--- | :--- | :--- |
| `id_kanal` | `INT AUTO_INCREMENT` | `PRIMARY KEY` |
| `kode_kanal` | `VARCHAR(30)` | `NOT NULL, UNIQUE` (contoh: `VA_BRI`, `VA_BNI`, `VA_MANDIRI`, `TF_BSI`) |
| `nama_kanal` | `VARCHAR(100)` | `NOT NULL` (contoh: `Virtual Account BRI`) |
| `tipe_kanal` | `ENUM('virtual_account','transfer_bank')` | `NOT NULL` |
| `nomor_tujuan_template` | `VARCHAR(50)` | `NOT NULL` (prefix VA atau nomor rekening UMM) |
| `petunjuk_singkat` | `TEXT` | `NULL` (langkah ringkas bayar via m-banking/ATM) |
| `is_aktif` | `TINYINT(1)` | `NOT NULL DEFAULT 1` |

#### 4. Tabel `pembayaran`
Menyimpan setiap transaksi pembayaran (baik yang masih `diproses` maupun yang sudah `tercatat`), terhubung ke `tagihan` dan `kanal_pembayaran`.

| Kolom | Tipe Data | Keterangan / Constraint |
| :--- | :--- | :--- |
| `id_pembayaran` | `INT AUTO_INCREMENT` | `PRIMARY KEY` |
| `id_tagihan` | `INT` | `NOT NULL, FOREIGN KEY REFERENCES tagihan(id_tagihan)` |
| `id_kanal` | `INT` | `NOT NULL, FOREIGN KEY REFERENCES kanal_pembayaran(id_kanal)` |
| `kode_referensi` | `VARCHAR(40)` | `NOT NULL, UNIQUE` (kode unik transaksi untuk pencocokan & bantuan) |
| `nomor_bayar` | `VARCHAR(50)` | `NOT NULL` (nomor VA/rekening spesifik yang ditampilkan di instruksi) |
| `nominal_bayar` | `DECIMAL(12,0)` | `NOT NULL` (`> 0`) |
| `status_pembayaran` | `ENUM('diproses','tercatat')` | `NOT NULL DEFAULT 'diproses'` |
| `waktu_dibuat` | `DATETIME` | `NOT NULL DEFAULT CURRENT_TIMESTAMP` |
| `waktu_tercatat` | `DATETIME` | `NULL` (terisi saat status berubah menjadi `tercatat`) |
| `terakhir_dicek` | `DATETIME` | `NOT NULL DEFAULT CURRENT_TIMESTAMP` (diperbarui saat tombol Cek Status Terbaru ditekan) |

### 12.2. Aturan Konsistensi Perhitungan (Menjamin UXR-02)
Agar angka **Total Tagihan**, **Sudah Dibayar**, dan **Sisa** selalu identik di seluruh halaman:
- **`sudah_dibayar` per tagihan** = `COALESCE(SUM(pembayaran.nominal_bayar), 0)` di mana `pembayaran.id_tagihan = tagihan.id_tagihan` **dan** `pembayaran.status_pembayaran = 'tercatat'`. Transaksi berstatus `diproses` **belum** mengurangi `sisa`, tetapi ditampilkan sebagai informasi transaksi yang sedang diproses agar pengguna tidak membayar dua kali.
- **`sisa` per tagihan** = `GREATEST(tagihan.nominal_total - sudah_dibayar, 0)`.
- **Ringkasan Keuangan Mahasiswa (Aggregate)**:
  - `total_tagihan` = `SUM(tagihan.nominal_total)` untuk mahasiswa terkait.
  - `total_sudah_dibayar` = `SUM(sudah_dibayar)` dari seluruh tagihan mahasiswa terkait.
  - `total_sisa` = `total_tagihan - total_sudah_dibayar`.
- **Penanda Jatuh Tempo (UXR-06)**: Tagihan ditandai **Jatuh Tempo** jika `CURDATE() > tagihan.tanggal_jatuh_tempo` dan `sisa > 0`.

---

## 13. Alur Utama (*Main User Flow*)

```mermaid
flowchart TD
    A["Halaman Awal INFOKHS\n(Tampil Notifikasi Tagihan Aktif & Batas Waktu - UXR-10)"] --> B["Buka Menu Keuangan / Beranda Keuangan"]
    B --> C["Lihat Ringkasan Keuangan Inti dalam 1 Layar:\n- Angka Utama Sisa Tagihan (UXR-01)\n- Total, Sudah Dibayar, Sisa + Penjelasan Rumus (UXR-03, UXR-05)\n- Status Pembayaran Terakhir & Waktu Update (UXR-04)"]
    C --> D{"Ingin bayar tagihan?"}
    D -- "Cek status saja" --> E["Klik Tombol 'Cek Status Terbaru'\natau Buka Riwayat & Bantuan (UXR-04, UXR-08)"]
    D -- "Ya, bayar" --> F["Pilih Tagihan dari Daftar\n(Lihat peruntukan & lencana Jatuh Tempo - UXR-06)"]
    F --> G["Pilih Kanal Pembayaran\n(VA / Transfer Bank aktif)"]
    G --> H["Terbitkan Instruksi Pembayaran\n(Catat pembayaran status: 'diproses')"]
    H --> I["Halaman Instruksi Pembayaran:\n- Salin Nominal Persis (UXR-07)\n- Salin Nomor VA/Rekening"]
    I --> J["Lakukan Pembayaran di m-Banking / ATM"]
    J --> K["Halaman Status Pembayaran:\nKlik 'Cek Status Terbaru' (UXR-04)"]
    K --> L{"Status berubah 'tercatat'?"}
    L -- "Masih 'diproses'" --> M["Tampilkan waktu cek terakhir &\nAkses Bantuan jika melebihi batas waktu (UXR-08)"]
    L -- "Sudah 'tercatat'" --> N["Sisa Tagihan berkurang otomatis,\nTercatat di Riwayat Pembayaran & Siap KRS"]
```

### Rincian Langkah Alur Utama
1. **Titik Masuk (Halaman Awal INFOKHS):** Mahasiswa (Raka) membuka INFOKHS di ponsel dan melihat kartu pemberitahuan tagihan aktif beserta nominal sisa dan batas waktu terdekat.
2. **Beranda Keuangan:** Raka mengetuk menu Keuangan. Ia langsung melihat angka **Sisa yang Harus Dibayar**, kartu ringkasan **Total – Sudah Dibayar = Sisa** beserta penjelasan bahasa sederhana, status pembayaran terakhir dengan waktu pembaruan terakhir, serta daftar tagihan.
3. **Pilih Tagihan:** Raka melihat beberapa item tagihan lengkap dengan peruntukan dan penanda **Jatuh Tempo**, lalu memilih tagihan prioritas yang masih memiliki sisa > 0.
4. **Pilih Kanal Pembayaran:** Raka memilih kanal yang diinginkan (misalnya `Virtual Account BRI`) dan memastikan nominal yang tertera sama dengan sisa tagihan yang dipilih.
5. **Instruksi & Salin Nominal:** Sistem membuat data `pembayaran` berstatus `diproses` dan menampilkan nomor VA serta nominal tepat. Raka mengetuk **Salin Nominal** dan **Salin Nomor VA** untuk meminimalkan risiko salah ketik di aplikasi perbankan.
6. **Cek Status Terbaru:** Setelah mentransfer, Raka kembali ke INFOKHS dan menekan **Cek Status Terbaru**. Sistem memperbarui waktu pengecekan dan menampilkan status terkini (`diproses` atau `tercatat`).
7. **Riwayat & Bantuan:** Setelah `tercatat`, sisa tagihan otomatis berkurang secara konsisten di semua halaman, transaksi tampil di **Riwayat Pembayaran** yang terhubung ke nama tagihan, dan kontak Bagian Keuangan UMM selalu tersedia jika dibutuhkan.

---

## 14. Metrik Keberhasilan (*Success Metrics*)

Keberhasilan Modul Keuangan diukur melalui evaluasi *usability testing* (berbasis indikator UXR-01 s.d. UXR-10) dan metrik operasional pasca-rilis:

| Kategori | Metrik | Target Keberhasilan | Referensi UXR |
| :--- | :--- | :--- | :--- |
| **Kejelasan Angka Acuan** | Keberhasilan pengguna menyebutkan sisa tagihan yang benar tanpa menghitung manual | **≥ 80%** (minimal 4 dari 5 peserta) dalam **≤ 30 detik** | UXR-01 |
| **Konsistensi Informasi** | Kesesuaian nilai Total, Sudah Dibayar, dan Sisa antara halaman Status Keuangan dan Pembayaran | **100% identik**; 0 peserta bingung memilih angka acuan | UXR-02 |
| **Pemahaman Perhitungan** | Kemampuan pengguna menjelaskan arti "kekurangan pembayaran" dengan benar | **≥ 80%** (minimal 4 dari 5 peserta) | UXR-03 |
| **Kepastian Status** | Kecepatan pengguna menyebutkan status pembayaran terakhir dan waktu pembaruan data | **≥ 80%** (minimal 4 dari 5 peserta) dalam **≤ 20 detik** | UXR-04 |
| **Efisiensi Tampilan Inti** | Penyelesaian tugas "cek apakah masih ada tagihan" dalam satu tampilan tanpa pindah halaman | **≥ 80%** (minimal 4 dari 5 peserta) | UXR-05 |
| **Ketepatan Memilih Tagihan** | Ketepatan memilih tagihan jatuh tempo pada skenario multi-tagihan | **≥ 80%** (minimal 4 dari 5 peserta) | UXR-06 |
| **Akurasi Nominal Bayar** | Tingkat kesalahan input nominal pada simulasi pembayaran | **0 kesalahan nominal** pada 5 peserta | UXR-07 |
| **Aksesibilitas Riwayat & Bantuan** | Kecepatan menemukan riwayat pembayaran yang cocok dengan tagihan dan kontak bantuan | **≥ 80%** (minimal 4 dari 5 peserta) dalam **≤ 30 detik** | UXR-08 |
| **Keterbacaan Mobile** | Penilaian kemudahan baca di layar ponsel tanpa *zoom* atau *horizontal scroll* | **100%** angka utama bebas scroll samping; **≥ 80%** menilai mudah dibaca | UXR-09 |
| **Kesadaran Tagihan Awal** | Pengguna mengetahui nominal & batas waktu tagihan aktif dari halaman awal INFOKHS | Peserta dapat menyebutkan nominal & batas waktu tanpa membuka menu lain | UXR-10 |

---

## 15. Cara Menjalankan

### A. Menjalankan Secara Lokal (XAMPP / Laragon / PHP Built-in Server)
1. Pastikan **PHP 7.4+** (disarankan PHP 8.x) dengan ekstensi `pdo_mysql` aktif serta **MySQL / MariaDB** sudah berjalan.
2. Buat database baru bernama `infokhs_keuangan` (atau nama lain sesuai konfigurasi):
   ```sql
   CREATE DATABASE IF NOT EXISTS infokhs_keuangan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Impor skema dan data contoh ke database tersebut:
   - Impor `database/schema.sql`
   - Impor `database/seed.sql`
   *(Data contoh berisi profil Raka Adiputra dengan Total Tagihan Rp 6.500.000, Sudah Dibayar Rp 4.000.000, Sisa Rp 2.500.000, 3 tagihan, dan 4 kanal pembayaran.)*
4. Salin `config/config.example.php` menjadi `config/config.php`, lalu sesuaikan nilai `host`, `port`, `name`, `user`, dan `pass`. Jangan melakukan commit `config/config.php` ke repositori.
5. Jalankan server PHP mengarah ke direktori `public/`:
   ```bash
   php -S localhost:8000 -t public
   ```
   Lalu buka `http://localhost:8000/` di peramban (atau arahkan DocumentRoot Apache/Nginx ke folder `public/`).

### B. Menjalankan di Hosting PHP Gratis (InfinityFree, 000webhost, HelioHost, dll.)
1. Buat database MySQL baru melalui panel kontrol hosting dan catat host, nama database, username, serta password-nya.
2. Buka **phpMyAdmin** pada database tersebut, lalu impor `database/schema.sql` diikuti `database/seed.sql`.
3. Unggah folder `app/`, `config/`, dan `public/` ke hosting (jika web root hosting adalah `htdocs/`, letakkan `app/` dan `config/` satu tingkat di atas `htdocs/` atau sejajar sesuai struktur proyek; pastikan `public/` dapat diakses sebagai root web atau melalui `/public/`).
4. Salin `config/config.example.php` menjadi `config/config.php` langsung di server/file manager dengan kredensial MySQL dari panel hosting.
5. Akses halaman awal melalui URL hosting Anda.

### C. Simulasi Verifikasi Pembayaran (`diproses` → `tercatat`)
Sesuai batasan PRD (tanpa integrasi payment gateway riil), transaksi baru berstatus awal `diproses`. Untuk menguji perubahan status menjadi `tercatat` lewat tombol **Cek Status Terbaru**:
```sql
UPDATE pembayaran
SET status_pembayaran = 'tercatat', waktu_tercatat = NOW()
WHERE kode_referensi = 'PAY-...';
```
Setelah itu tekan tombol **Cek Status Terbaru** pada halaman Beranda Keuangan atau Status Pembayaran.

---

## 16. Perbandingan PRD only vs PRD + UX Skill

Perbandingan berikut disusun berdasarkan fakta yang diamati langsung pada kedua repositori (`nfokhs-keuangan-prd-only` dan `infokhs-keuangan-prd-ux`). Aspek yang datanya tidak tersedia atau belum diukur ditulis **tidak diukur**.

| Aspek Perbandingan | PRD only (`nfokhs-keuangan-prd-only`) | PRD + UX Skill (`infokhs-keuangan-prd-ux`) |
| :--- | :--- | :--- |
| **Jumlah file spesifikasi** | 1 file (`README.md`) | 6 file (`README.md`, `UX-SPEC.md`, `DESIGN-SYSTEM.md`, `INTERACTION-SPEC.md`, `ACCEPTANCE-CRITERIA.md`, `AGENTS.md`) |
| **Jumlah layar (`public/*.php`)** | 6 layar (`index.php`, `keuangan.php`, `bayar.php`, `instruksi.php`, `status.php`, `riwayat.php`) | 6 layar (`index.php`, `keuangan.php`, `bayar.php`, `instruksi.php`, `status.php`, `riwayat.php`) |
| **Konsistensi warna dan tipografi** | Menggunakan CSS custom properties pada `:root` (mode terang saja) dan `tabular-nums` di `public/assets/style.css`, namun masih terdapat beberapa nilai warna hex *hardcoded* pada aturan komponen (`#ffffff`, `#f87171`, `#fffafa`, `#e7b5b7`, dll.); target sentuh `36px` (desktop) dan `44px` (`pointer: coarse`) | Mengacu pada `DESIGN-SYSTEM.md` dengan token `:root` dan `[data-theme="dark"]` (0 warna hex/rgb *hardcoded* di luar blok token pada `public/assets/style.css` sesuai audit kode di `README.md`), `tabular-nums`, dan target sentuh `>= 44px` |
| **Penanganan state kosong dan galat** | Menangani state kosong pada `bayar.php`, `instruksi.php`, `status.php`, `riwayat.php`, serta galat CSRF, validasi input, dan konfigurasi/koneksi DB pada `app/bootstrap.php`; belum memiliki state loading tombol JS atau penguncian tombol lanjut sebelum pilihan terisi | Seluruh 6 layar memiliki penanganan state kosong, memuat (*loading* via `data-refresh-form`), berhasil, dan galat dengan teks baku mengacu pada `INTERACTION-SPEC.md`, termasuk tombol `#lanjutBtn` nonaktif di `bayar.php` sebelum tagihan & kanal dipilih |
| **Keterbacaan penjelasan sisa tagihan** | Menampilkan 3 kartu angka (`Total Tagihan`, `Sudah Dibayar`, `Sisa / Kekurangan Pembayaran`) beserta deskripsi singkat tiap angka dan kotak formula `Total Tagihan − Sudah Dibayar = Sisa` di `keuangan.php` | Menampilkan 3 baris ringkasan (`Total Tagihan`, `Sudah Dibayar (Tercatat)`, `Sisa / Kekurangan Pembayaran`), penjelasan rumus singkat, serta tombol *"Cara hitung & arti angka"* yang membuka *Bottom Sheet Info* di `keuangan.php` |
| **Kepatuhan terhadap acceptance criteria** | 13 kebutuhan fungsional (`FR-01` s.d. `FR-13`) terimplementasi di kode PHP/SQL/CSS/JS, namun belum diuji *runtime* PHP/MySQL maupun uji *usability* ke 5 peserta (`AC-1.1` s.d. `AC-7.2` belum diuji *runtime*) | 15 kriteria fungsional (`AC-1.1` s.d. `AC-7.2`) tercatat lulus audit statis kode pada `README.md` repo tersebut, sedangkan uji *usability* (`UT-01` s.d. `UT-10`) dan eksekusi *runtime* PHP/MySQL ditandai **Belum Diuji Runtime** |
| **Jumlah iterasi atau perbaikan yang dibutuhkan** | tidak diukur (1 commit awal `cc410d5` tanpa catatan jumlah iterasi perbaikan) | tidak diukur (tidak ada riwayat commit atau catatan jumlah iterasi perbaikan) |
| **Waktu pengerjaan** | tidak diukur | tidak diukur |

### Tangkapan Layar Berdampingan

| PRD only (`nfokhs-keuangan-prd-only`) | PRD + UX Skill (`infokhs-keuangan-prd-ux`) |
| :---: | :---: |
| *Tangkapan layar belum tersedia (belum ada berkas gambar di repositori dan PHP/MySQL tidak terpasang di lingkungan lokal untuk menjalankan aplikasi).* | *Tangkapan layar belum tersedia (belum ada berkas gambar di repositori dan PHP/MySQL tidak terpasang di lingkungan lokal untuk menjalankan aplikasi).* |

### Kesimpulan

Berdasarkan fakta pada kedua repositori, baik pendekatan **PRD only** maupun **PRD + UX Skill** menghasilkan aplikasi PHP native dengan jumlah layar yang sama (6 halaman) dan perhitungan keuangan terpusat, namun pendekatan **PRD + UX Skill** menghasilkan 5 dokumen spesifikasi tambahan yang merinci token desain mode terang/gelap, perilaku state interaksi (termasuk *loading* dan tombol nonaktif), serta daftar pemeriksaan *acceptance criteria* yang terdokumentasi sehingga lebih mudah diaudit secara konsisten sebelum pengujian *runtime*.

### Keterbatasan Perbandingan

1. **Belum ada eksekusi *runtime* dan tangkapan layar:** Biner PHP dan MySQL tidak terpasang pada lingkungan lokal saat perbandingan ini ditulis, sehingga kedua aplikasi belum dapat dijalankan di peramban untuk mengambil tangkapan layar maupun menguji alur SQL secara langsung.
2. **Belum ada hasil uji *usability* dengan pengguna:** Pengujian kepada minimal 3–5 peserta (`UXR-01` s.d. `UXR-10` / `UT-01` s.d. `UT-10`) belum dilakukan, sehingga aspek keterbacaan dan kepatuhan baru dibandingkan berdasarkan inspeksi struktur kode dan dokumen spesifikasi.
3. **Metrik proses tidak tercatat:** Jumlah iterasi perbaikan dan waktu pengerjaan tidak dicatat selama pembuatan kedua repositori sehingga ditulis **tidak diukur**.

---

**Link website:** http://infokhs-keuangan-prd-only.free.nf/public/
