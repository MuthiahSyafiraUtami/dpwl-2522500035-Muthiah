# P14 - Dasbor Analitik dan Laporan Transaksi Berbasis MVC

## A. Validasi Baseline P13

| Komponen | Hasil Pemeriksaan | Status |
| --------------------------- | ----------------- | ------ |
| Sumber artefak P13 | Artefak P13 telah disiapkan dan digunakan sebagai dasar pengembangan P14. | Sesuai |
| Workspace dan konfigurasi | Workspace aplikasi telah diperiksa. Konfigurasi aplikasi, layanan Apache dan MySQL, serta akses aplikasi melalui browser berjalan dengan baik. | Sesuai |
| Struktur aplikasi dan MVC | Struktur direktori Model, View, Controller, konfigurasi, helper, template, serta berkas utama aplikasi telah tersedia sesuai kebutuhan proyek. | Sesuai |
| Koneksi basis data | Konfigurasi koneksi basis data menggunakan MySQLi dan aplikasi berhasil terhubung dengan database MySQL. | Sesuai |
| Tabel dan relasi basis data | Tabel t_sewa, t_pilih, t_mobil, t_penyewa, t_bayar, t_kembali, dan t_denda telah diperiksa beserta relasi antartabelnya. | Sesuai |
| Fitur P1–P13 | Fitur autentikasi admin dan penyewa, pengelolaan kendaraan, katalog, transaksi penyewaan, pembayaran, penyerahan, pengembalian, denda, serta riwayat transaksi telah diperiksa dan dapat digunakan. | Sesuai |

**Temuan dan perbaikan :**

- Tidak ditemukan kendala selama pemeriksaan.
- Seluruh komponen dan fitur berjalan dengan baik.

**Status Baseline P13 :** Siap Digunakan.

**Catatan :** Aplikasi P13 siap digunakan sebagai dasar pengembangan P14.

## B. Analisis Kebutuhan Dasbor Analitik dan Laporan Transaksi

### B.1. Kebutuhan Dasbor

Dasbor menyajikan enam indikator utama:
1. Total transaksi penyewaan.
2. Total kendaraan yang disewa.
3. Total pembayaran terverifikasi.
4. Total nominal pembayaran terverifikasi.
5. Total transaksi selesai.
6. Total denda tercatat.

Visualisasi menggunakan **Doughnut Chart** untuk menampilkan jumlah transaksi berdasarkan status.

### B.2. Kebutuhan Pengolahan Data

Pengolahan data menggunakan tabel transaksi, penyewa, kendaraan, pembayaran, pengembalian, dan denda
sesuai relasi basis data aplikasi.
Dasar periode disesuaikan dengan jenis informasi:
- Transaksi dan kendaraan: `t_sewa.tgl_mulai`.
- Transaksi selesai dan denda: `t_kembali.tgl_wkt_blk`.
- Pembayaran: `t_bayar.tgl_wkt_byr`.

Pengolahan menggunakan JOIN, prepared statement, dan fungsi agregasi dengan memperhatikan
kemungkinan penggandaan hasil akibat relasi antartabel.

### B.3. Kebutuhan Laporan

Laporan menyajikan informasi transaksi, penyewa, kendaraan, status transaksi, pembayaran, dan denda
sesuai ketersediaan data.

Penyaringan dilakukan berdasarkan periode yang dipilih. Hasil rincian dan rekapitulasi harus
konsisten dengan data sumber.

### B.4. Pembagian Tanggung Jawab MVC

- **Model:** mengambil dan mengolah data dasbor serta laporan.
- **Controller:** mengendalikan akses, memvalidasi parameter, dan menyiapkan data untuk View.
- **View:** menyajikan indikator, grafik donat, filter periode, dan laporan transaksi.

### B.5. Catatan Analisis

- Temuan atau keputusan khusus: Tidak ada.
- Hal yang perlu diperhatikan: Menjaga kesesuaian hasil pengolahan dengan relasi basis data.

**Status Analisis:** Selesai.

## C. Implementasi Model Dasbor Analitik dan Laporan Transaksi

### C.1. Implementasi Model Dasbor

Model Dasbor diimplementasikan pada `application/models/Dasbor_model.php` menggunakan PHP dan MySQLi
prepared statement.

Model ini menyediakan method untuk:

- `getRingkasan()` mengambil enam indikator dasbor berdasarkan periode dan kriteria pada kueri.
- `getTransaksiPerStatus()` menghitung transaksi berdasarkan status penyewaan.
- `getTransaksiPerPeriode()` mengelompokkan transaksi berdasarkan bulan tanggal mulai sewa.
- `getPembayaranPerPeriode()` mengelompokkan pembayaran valid berdasarkan bulan waktu pembayaran.
- `getLaporanTransaksi()` mengambil laporan transaksi beserta jumlah kendaraan, total pembayaran
valid, dan total denda.

Method `ambilSatuBaris()` dan `ambilSemuaBaris()` digunakan untuk menjalankan prepared statement dan
mengembalikan hasil kueri dalam bentuk array.

Pengolahan data menggunakan subquery dan fungsi agregasi. Pada laporan transaksi, agregasi
kendaraan, pembayaran, dan denda dilakukan secara terpisah agar relasi one-to-many tidak
menggandakan nilai agregat per transaksi.

Periode transaksi, kendaraan, transaksi selesai, dan denda mengikuti `t_sewa.tgl_mulai`. Periode
pembayaran mengikuti `t_bayar.tgl_wkt_byr` dengan status pembayaran `valid`.

### D.1. Pengembangan Controller Admin

Controller Dasbor dikembangkan pada `application/controllers/Admin.php` dengan mengintegrasikan
`Dasbor_model.php`.

Pengembangan meliputi:

- Penerapan autentikasi admin melalui `require_admin_login()`.
- Penentuan periode bawaan dari awal bulan sampai tanggal hari ini.
- Pengambilan parameter `tanggal_mulai` dan `tanggal_selesai`.
- Validasi format dan validitas tanggal serta urutan periode.
- Pemanggilan method Model untuk mengambil ringkasan indikator, transaksi berdasarkan status dan
periode, serta pembayaran berdasarkan periode.
- Pengiriman data dan pesan kesalahan ke View `admin/index`.
- Pembatasan metode permintaan menggunakan method `wajibMetode()`.

Validasi tanggal dilakukan melalui method `validasiTanggal()` dengan format `YYYY-MM-DD` dan zona
waktu `Asia/Jakarta`.

### D.2. Implementasi Controller Laporan Transaksi

Controller Laporan dibuat pada `application/controllers/Laporan_controller.php` untuk menangani
halaman laporan transaksi.

Implementasi meliputi:

- Integrasi dengan `Dasbor_model.php`.
- Penerapan autentikasi admin melalui `require_admin_login()`.
- Pembatasan permintaan menggunakan metode HTTP `GET`.
- Penentuan periode bawaan dari awal bulan sampai tanggal hari ini.
- Pengambilan dan validasi parameter `tanggal_mulai` dan `tanggal_selesai`.
- Pemanggilan method `getLaporanTransaksi()` untuk mengambil data laporan.
- Penghitungan rekapitulasi pembayaran dan denda dari baris laporan yang sama.
- Pengiriman data laporan, filter, rekapitulasi, dan pesan kesalahan ke View `admin/laporan_sewa`.
- Penanganan kesalahan pengambilan data dari Model.

Validasi periode memastikan tanggal menggunakan format `YYYY-MM-DD`, merupakan tanggal kalender yang valid, dan tanggal mulai tidak melebihi tanggal selesai.

### E.1. Penambahan Route Laporan Transaksi

Route laporan transaksi ditambahkan pada `application/config/routes.php` dengan pemetaan:

- URL: `admin/laporan/sewa`
- Controller: `Laporan_controller`
- Method: `sewa()`

Route tersebut digunakan untuk mengakses halaman laporan transaksi melalui Controller Laporan. Route yang telah tersedia dari P1–P13 tetap dipertahankan.

### E.2. Penambahan Menu Laporan Transaksi

Navigasi admin dikembangkan pada `application/views/templates/sidebar.php`.
Perubahan meliputi:

- Mengubah label Dashboard menjadi Dasbor Analitik.
- Menambahkan menu Laporan dengan submenu Laporan Sewa.
- Menghubungkan submenu dengan route `admin/laporan/sewa`.
- Menampilkan penanda aktif pada menu sesuai route yang sedang dibuka.
- Mempertahankan menu administrasi yang telah tersedia pada P1–P13.

Navigasi menggunakan struktur menu AdminLTE 2.4.18 dan URL yang dibentuk melalui `site_url()`.

### E.3. Pemeriksaan Route dan Navigasi

Pemeriksaan dilakukan untuk memastikan route laporan telah diarahkan ke Controller yang sesuai dan
navigasi P14 telah terintegrasi dengan struktur menu aplikasi.

Aspek pemeriksaan meliputi:

1. Route `admin/laporan/sewa` diarahkan ke `Laporan_controller/sewa`.
2. Pemanggilan URL laporan mencapai proses pada method `sewa()`.
3. Menu Laporan memiliki tautan menuju route `admin/laporan/sewa`.
4. Menu Dasbor Analitik memiliki tautan menuju route dashboard.
5. Route dan menu administrasi P1–P13 tetap dipertahankan.
6. Pengendalian akses admin tetap mengikuti mekanisme autentikasi aplikasi.
Pada tahap ini, pesan View tidak ditemukan dapat diterima apabila menunjukkan bahwa Controller telah mencapai proses pemanggilan View laporan. Kondisi tersebut belum menunjukkan bahwa halaman laporan berhasil ditampilkan. Pengujian tampilan dilanjutkan setelah View dibuat pada tahap F.

Catat hasil pemeriksaan aktual berikut:

| No. | Aspek Pemeriksaan | Hasil Aktual | Status |
| --- | ----------------------------------- | ------------ | ------ |
| 1 | Pemetaan route laporan | Route diarahkan ke Laporan_controller/sewa. | Sesuai |
| 2 | Pemanggilan method `sewa()` | Method sewa() berhasil dipanggil melalui URL laporan. | Sesuai |
| 3 | Tautan menu Laporan | Menu Laporan terhubung ke route admin/laporan/sewa. | Sesuai |
| 4 | Tautan menu Dasbor Analitik | Menu mengarah ke route dashboard. | Sesuai |
| 5 | Keberlanjutan route dan menu P1–P13 | Menu administrasi sebelumnya tetap dipertahankan. | Sesuai |
| 6 | Pengendalian akses admin | Mengikuti mekanisme autentikasi admin. | Sesuai |

**Catatan temuan dan perbaikan:**

- Pemanggilan View laporan belum menampilkan halaman laporan karena implementasi View baru dilakukan pada tahap F.
- Kondisi tersebut sesuai dengan tahapan pengembangan pada modul P14.

**Status Pemeriksaan E.3:** Sesuai.

### F.1. Pengembangan View Dasbor Admin

View dasbor admin dikembangkan pada `application/views/admin/index.php`.

Hasil implementasi meliputi:

1. Enam indikator utama dasbor.
2. Filter periode berdasarkan tanggal mulai dan tanggal selesai.
3. Informasi periode yang dipilih.
4. Satu grafik Doughnut berdasarkan status transaksi.
5. Keterangan status dan jumlah transaksi.
6. Integrasi Chart.js menggunakan aset lokal AdminLTE 2.4.18.
7. Penanganan kondisi data kosong.

**Catatan temuan dan perbaikan:**

- Ditemukan kesalahan penulisan pada beberapa bagian kode HTML, CSS, dan JavaScript yang berpotensi menyebabkan struktur tampilan dan grafik tidak berjalan dengan baik.
- Dilakukan perbaikan pada penutup elemen HTML, sintaks pembentukan grafik Doughnut, penulisan ikon, serta properti CSS font-size.
- Struktur pemanggilan header, sidebar, dan footer tetap dipertahankan sesuai templat AdminLTE 2.4.18.
- Implementasi View tetap mengikuti struktur dan ketentuan Modul P14 halaman 26–30.

**Status Implementasi:** Selesai.

### F.2. Pengembangan View Laporan Transaksi

View laporan transaksi dibuat pada `application/views/admin/laporan_sewa.php`.

Hasil implementasi meliputi:

1. Filter laporan berdasarkan tanggal mulai dan tanggal selesai.
2. Informasi periode laporan.
3. Rekapitulasi total pembayaran valid dan total denda.
4. Tabel rincian transaksi dan identitas penyewa.
5. Informasi periode sewa, kendaraan, dan status transaksi.
6. Total pembayaran valid dan total denda per transaksi.
7. Penanganan kondisi laporan tanpa data.

**Catatan temuan dan perbaikan:**
- Dilakukan perapian penulisan fungsi `$e` untuk menangani proses sanitasi output menggunakan `htmlspecialchars()`.
- Pemanggilan fungsi `$e` diterapkan pada data yang ditampilkan agar karakter khusus tidak ditafsirkan sebagai kode HTML.
- Struktur filter tanggal, informasi rekapitulasi pembayaran dan denda, serta tabel rincian transaksi dipertahankan sesuai kebutuhan Modul P14.
- Penanganan kondisi laporan kosong dan pesan kesalahan tetap disediakan agar informasi ditampilkan sesuai kondisi data.

**Status Implementasi:** Selesai.


### F.3. Pengujian View Dasbor dan Laporan Sewa

| No. | Skenario | Hasil Aktual | Status |
| --- | ----------------------------------------------- | ------------ | ------ |
| 1 | Menampilkan dasbor analitik | Dasbor admin menampilkan ringkasan informasi dan indikator transaksi | Sesuai |
| 2 | Filter periode dasbor | Dasbor menampilkan data sesuai rentang tanggal yang dipilih | Sesuai |
| 3 | Menampilkan grafik transaksi berdasarkan status | Grafik Doughnut menampilkan jumlah transaksi berdasarkan status | Sesuai |
| 4 | Menampilkan halaman Laporan Sewa | Halaman Laporan Sewa berhasil ditampilkan beserta komponen filter dan rekapitulasi | Sesuai |
| 5 | Filter periode laporan | Data laporan berubah sesuai tanggal mulai dan tanggal selesai yang dipilih | Sesuai |
| 6 | Menampilkan ringkasan pembayaran dan denda | Total pembayaran valid dan total denda ditampilkan sesuai data periode | Sesuai |
| 7 | Menampilkan tabel laporan transaksi | Tabel menampilkan rincian transaksi dan identitas penyewa | Sesuai |
| 8 | Pengujian regresi menu dan fitur P1–P13 | Menu dan fitur dari tahap sebelumnya tetap dapat digunakan | Sesuai |

Catatan pengujian:

- Tanggal pengujian : 17 Desember 2026
- Data uji : Data transaksi penyewaan, pembayaran, pengembalian, dan denda yang tersedia pada basis data.
- Temuan : Pengujian dilakukan untuk memastikan tampilan dasbor analitik dan laporan sewa berjalan sesuai kebutuhan Modul P14.
- Perbaikan : Penyesuaian dilakukan pada bagian kode View yang ditemukan memiliki kesalahan penulisan agar struktur tampilan dan fungsi dapat berjalan sebagaimana mestinya.
