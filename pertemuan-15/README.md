# P15 - Laporan Lanjutan, Pencetakan, dan Penguatan Arsitektur MVC
## A. Validasi Baseline P14
| Komponen | Hasil Pemeriksaan | Status |
| ------------------------- | ----------------- | ------ |
| Sumber artefak P14 | Menggunakan hasil pengembangan aplikasi rental kendaraan dari praktikum P14 | Sesuai |
| Workspace dan konfigurasi | Workspace C:\laragon\www\dpwl-2522500035 dan konfigurasi aplikasi tersedia | Sesuai |
| Struktur aplikasi dan MVC | Struktur aplikasi menggunakan arsitektur MVC dengan pemisahan Model, View, dan Controller | Sesuai |
| Koneksi basis data | Koneksi MySQL menggunakan database db_dpwl_nama123 dapat digunakan | Sesuai |
| Route Laporan Sewa | Route admin/laporan/sewa telah didaftarkan untuk mengakses halaman Laporan Sewa | Sesuai |
| Controller Laporan Sewa | Laporan_controller memiliki method sewa() untuk menangani permintaan laporan dan filter periode | Sesuai |
| Model pengolahan laporan | Dasbor_model menyediakan pengolahan data transaksi, pembayaran, dan denda untuk kebutuhan laporan | Sesuai |
| View Laporan Sewa | application/views/admin/laporan_sewa.php digunakan untuk menampilkan hasil laporan sewa | Sesuai |
| Fitur P1–P14 | Fitur dari praktikum sebelumnya tetap dipertahankan dan menjadi bagian dari aplikasi | Sesuai |
| Pengujian kondisi awal | Struktur aplikasi, koneksi basis data, dan komponen utama P14 telah dikembangkan dan menjadi dasar pengerjaan P15 | Sesuai |

**Temuan dan perbaikan:** Tidak Ada

**Status Baseline P14:** Siap Digunakan 

**Catatan:**

- Pengerjaan P15 dilanjutkan menggunakan artefak rental kendaraan hasil praktikum P14.
- Struktur MVC dan konfigurasi aplikasi tetap menggunakan struktur yang telah dikembangkan sebelumnya.
- Fitur Dasbor Analitik dan Laporan Sewa pada P14 menjadi dasar pengembangan laporan lanjutan dan pencetakan pada P15.
- Pengembangan P15 dilakukan tanpa membuat ulang aplikasi dari awal.

## B. Analisis Kebutuhan Laporan Lanjutan dan Pencetakan

### B.1. Kebutuhan Laporan Lanjutan

Pengembangan P15 melanjutkan fitur Laporan Sewa P14 dengan
mempertahankan penyaringan berdasarkan periode.
Informasi yang disajikan meliputi:
1. Periode laporan.
2. Rincian transaksi penyewaan.
3. Jumlah transaksi.
4. Total pembayaran sewa.
5. Total denda.

### B.2. Kebutuhan Keluaran Cetak

Keluaran cetak dikembangkan dengan ketentuan:
1. Menggunakan parameter periode yang sama dengan laporan pada layar.
2. Menampilkan rincian dan rekapitulasi laporan.
3. Menggunakan CSS @media print.
4. Menggunakan JavaScript window.print().
5. Menyembunyikan elemen antarmuka yang tidak diperlukan.
6. Mempertahankan pengendalian akses admin.

### B.3. Pemetaan Kebutuhan ke Komponen MVC

| Komponen | Tanggung Jawab |
| ---------- | ----------------------------------------------------- |
| Model | Mengambil dan mengolah data Laporan Sewa. |
| Controller | Mengelola akses, parameter, data, dan alur penyajian. |
| View | Menampilkan laporan dan keluaran siap cetak. |

### B.4. Komponen yang Digunakan

| Komponen | File/Method | Rencana Penggunaan|
| ---------- | ------------------------------------------ | ----------------------------------------|
| Model | Dasbor_model::getLaporanTransaksi() | Digunakan kembali.|
| Controller | Laporan_controller::sewa() | Dipertahankan dan disesuaikan jika diperlukan.|
| Controller | Laporan_controller::cetakSewa() | Menangani keluaran cetak.|
| Controller | Laporan_controller::ambilDataLaporanSewa() | Menyiapkan data laporan dan rekapitulasi.|
| View | admin/laporan_sewa.php | Menampilkan laporan dan tombol cetak.|
| View | admin/laporan_sewa_cetak.php | Menampilkan keluaran siap cetak.|
| Route | admin/laporan/sewa/cetak | Mengakses method keluaran cetak.|

### B.5. Ketentuan Pengembangan

- Menggunakan kembali Model laporan P14.
- Mempertahankan fitur P1–P14 yang masih digunakan.
- Menggunakan parameter dan kriteria laporan yang konsisten.
- Mempertahankan pengendalian akses admin.
- Tidak menambahkan fitur laporan lain di luar ruang lingkup P15.
- Tidak mengubah struktur basis data tanpa kebutuhan yang terbukti.
**Catatan:** Implementasi dan hasil pengujian akan dicatat pada
bagian berikutnya sesuai tahapan pengembangan P15.

## C. Pengolahan Data Laporan untuk Keluaran Cetak

### C.1. Model yang Digunakan

Model pengolahan laporan menggunakan berkas:
`application/models/Dasbor_model.php`
Method yang digunakan:
`getLaporanTransaksi($tanggalMulai, $tanggalSelesai)`
Method tersebut digunakan kembali untuk memperoleh data laporan Sewa berdasarkan periode transaksi.

### C.2. Teknik Pengolahan Data

Pengolahan data laporan menerapkan:
1. MySQLi untuk koneksi dan interaksi dengan basis data.
2. Prepared statement untuk pemrosesan parameter periode.
3. INNER JOIN untuk menghubungkan transaksi dengan data penyewa.
4. Subquery untuk menghitung jumlah kendaraan, pembayaran valid, dan denda.
5. COUNT() dan SUM() untuk penghitungan data.
6. Filtering berdasarkan tanggal mulai transaksi.

### C.3. Hasil Pemeriksaan

- Periode yang diperiksa: Berdasarkan tanggal mulai dan tanggal selesai yang dipilih.

- Kondisi data: data tersedia.

- Kesesuaian data transaksi: Data transaksi dan penyewa dihubungkan menggunakan INNER JOIN.

- Kesesuaian jumlah kendaraan: Dihitung menggunakan COUNT() dari tabel t_pilih.

- Kesesuaian pembayaran dan denda: Dihitung menggunakan SUM() dari tabel t_bayar dan t_denda.

- Temuan atau perbaikan: Tidak ada.

### C.4. Kesimpulan

Model laporan Sewa dapat digunakan kembali untuk menyediakan data pada halaman laporan
dan keluaran cetak.

## D. Pengembangan Controller Laporan dan Keluaran Cetak

### D.1. Berkas dan Method

Berkas yang dikembangkan:
`application/controllers/Laporan_controller.php`
Method yang digunakan:
- `sewa()` untuk menampilkan halaman laporan.
- `cetakSewa()` untuk menampilkan keluaran siap cetak.
- `ambilDataLaporanSewa()` untuk menyiapkan filter, data, dan rekapitulasi.
- `validasiTanggal()` untuk memvalidasi parameter tanggal.
- `wajibMetode()` untuk membatasi metode HTTP.

### D.2. Pengendalian Permintaan

Controller menerapkan:
- Pemeriksaan hak akses admin.
- Pembatasan metode HTTP GET.
- Validasi format dan validitas tanggal.
- Pemeriksaan urutan tanggal mulai dan tanggal selesai.
- Penanganan kesalahan pengambilan data laporan.

### D.3. Pengolahan dan Penyajian Data

Data laporan diperoleh melalui:
`Dasbor_model::getLaporanTransaksi()`
Rekapitulasi yang disiapkan Controller meliputi:
- Total pembayaran sewa.
- Total denda.
Data yang sama digunakan untuk halaman laporan dan keluaran cetak.

### D.4. Hasil Pengujian

- Halaman Laporan Sewa: berhasil.
- Filter periode: berhasil.
- Validasi tanggal: berhasil.
- Periode tanpa transaksi: berhasil.
- Pengendalian akses halaman laporan: berhasil.
- Kesesuaian data dan rekapitulasi: berhasil.

Pengujian route dan keluaran cetak dilanjutkan pada Bagian E dan F.

Temuan atau perbaikan: Tidak ada

### D.5. Kesimpulan

Controller telah berhasil mengelola permintaan laporan dan keluaran cetak dengan menggunakan sumber data serta parameter periode yang sama.

### E.3. Pemeriksaan Route dan Navigasi

Pemeriksaan dilakukan untuk memastikan route laporan telah diarahkan ke Controller yang sesuai dan
navigasi P15 telah terintegrasi dengan struktur menu aplikasi.

Aspek pemeriksaan meliputi:

1. Route `admin/laporan/sewa` diarahkan ke `Laporan_controller/sewa`.
2. Pemanggilan URL laporan mencapai proses pada method `sewa()`.
3. Menu Laporan memiliki tautan menuju route `admin/laporan/sewa`.
4. Menu Dasbor Analitik memiliki tautan menuju route dashboard.
5. Route dan menu administrasi P1–P14 tetap dipertahankan.
6. Pengendalian akses admin tetap mengikuti mekanisme autentikasi aplikasi.

Pada tahap ini, pesan View tidak ditemukan dapat diterima apabila menunjukkan bahwa Controller telah
mencapai proses pemanggilan View laporan. Kondisi tersebut belum menunjukkan bahwa halaman laporan
berhasil ditampilkan. Pengujian tampilan dilanjutkan setelah View dibuat pada tahap F.

Catat hasil pemeriksaan aktual berikut:

| No. | Aspek Pemeriksaan | Hasil Aktual | Status |
| --- | ----------------------------------- | ------------ | ------ |
| 1 | Pemetaan route laporan | Route admin/laporan/sewa diarahkan ke Laporan_controller/sewa | Sesuai |
| 2 | Pemanggilan method `sewa()` | Method sewa() menjalankan autentikasi admin, memeriksa metode GET, lalu memanggil View laporan. | Sesuai |
| 3 | Tautan menu Laporan | Menu Laporan memiliki tautan menuju admin/laporan/sewa. | Sesuai |
| 4 | Tautan menu Dasbor Analitik | Menu Dasbor Analitik memiliki tautan menuju route admin. | Sesuai |
| 5 | Keberlanjutan route dan menu P1–P14 | Route administrasi P1–P14 tetap tercantum dalam konfigurasi routes.php. | Sesuai |
| 6 | Pengendalian akses admin | Method sewa() menjalankan require_admin_login() sebelum memproses laporan. | Sesuai |

**Catatan temuan dan perbaikan:** Tidak ada.

**Status Pemeriksaan E.3:** Sesuai.

## F. Pengembangan View Laporan dan Keluaran Cetak

### F.1. Perubahan View Laporan

Berkas yang diperbarui:
`application/views/admin/laporan_sewa.php`

Perubahan:

- Menambahkan tombol Cetak Laporan.
- Meneruskan parameter tanggal mulai dan tanggal selesai ke route cetak.
- Membuka keluaran cetak pada tab baru.

### F.2. View Keluaran Cetak

Berkas baru:
`application/views/admin/laporan_sewa_cetak.php`

Informasi yang disajikan:

- Judul dan periode laporan.
- Total pembayaran sewa valid.
- Total denda.
- Jumlah transaksi.
- Rincian transaksi penyewaan.

Teknik pencetakan:

- CSS @page untuk ukuran dan orientasi kertas.
- CSS @media print untuk mengatur elemen yang dicetak.
- window.print() untuk membuka fasilitas pencetakan browser.

### F.3. Hasil Pengujian

- Tombol Cetak Laporan: berhasil.
- Penerusan parameter periode: berhasil.
- Kesesuaian rekapitulasi: berhasil.
- Kesesuaian rincian transaksi: berhasil.
- Penanganan data kosong: berhasil.
- Tampilan pratinjau cetak: berhasil.
- Penyimpanan PDF: berhasil.
- Pengendalian akses route cetak: berhasil.

Temuan atau perbaikan: Tidak ada

### F.4. Kesimpulan

View laporan dan keluaran cetak telah berhasil menyajikan data berdasarkan periode
yang dipilih dengan rekapitulasi dan rincian transaksi yang konsisten.

## Penguatan Arsitektur MVC

### Alur Pemrosesan Aplikasi
Alur pemrosesan aplikasi menggunakan pola arsitektur Model-View-Controller (MVC), dimulai dari Front Controller hingga menghasilkan tampilan kepada pengguna.

Alur pemrosesan pada fitur Laporan Sewa P15 adalah sebagai berikut:

- Front Controller (index.php)
Menjadi titik awal masuknya permintaan pengguna ke aplikasi. Front Controller menyiapkan konfigurasi dan komponen dasar aplikasi sebelum proses routing dilakukan.

- Router (routes.php)
Membaca konfigurasi route dan mengarahkan permintaan berdasarkan URL. Contohnya, route admin/laporan/sewa diarahkan menuju Laporan_controller/sewa.

- Controller (Laporan_controller.php)
Menerima permintaan dari Router, memeriksa hak akses admin, memvalidasi metode HTTP, serta mengatur proses pengambilan dan penyajian data laporan.

- Model (Dasbor_model.php)
Mengelola proses pengambilan data dari basis data melalui method getLaporanTransaksi(), termasuk pengolahan data transaksi, jumlah kendaraan, pembayaran valid, dan denda.

- Basis Data (MySQL)
Menyediakan data yang diperlukan oleh Model melalui tabel transaksi, penyewa, kendaraan, pembayaran, pengembalian, dan denda sesuai kebutuhan query laporan.

- View (laporan_sewa.php dan laporan_sewa_cetak.php)
Menampilkan hasil pengolahan data kepada pengguna. View laporan_sewa.php digunakan untuk menampilkan halaman laporan, sedangkan laporan_sewa_cetak.php digunakan untuk menampilkan keluaran laporan yang siap dicetak atau disimpan sebagai PDF.

Dengan alur tersebut, setiap permintaan diproses melalui komponen MVC secara terstruktur hingga menghasilkan tampilan sesuai kebutuhan pengguna.

### Pemisahan Tanggung Jawab
Penerapan arsitektur MVC pada aplikasi Homemade MVC memiliki pembagian tanggung jawab sebagai berikut:

| Komponen | Tanggung Jawab | 
| ------------------------- | ----------------- |
| Front Controller | Menjadi pintu masuk utama aplikasi dan menyiapkan komponen dasar sebelum permintaan diproses. | 
| Router | Memetakan URL ke Controller dan method yang sesuai berdasarkan konfigurasi route. | 
| Controller | Mengatur alur permintaan, pemeriksaan akses, validasi input, pemanggilan Model, dan pemilihan View. | 
| Model | Mengelola komunikasi dengan basis data serta menjalankan proses pengambilan dan pengolahan data. | 
| View | Menampilkan data yang telah disiapkan Controller kepada pengguna tanpa menangani proses query basis data. | 

Pemisahan tanggung jawab tersebut diterapkan pada fitur Laporan Sewa P15. Controller tidak menjalankan query SQL secara langsung, melainkan menggunakan Model untuk memperoleh data. Sementara itu, View berfokus pada penyajian laporan dan keluaran cetak.

Dengan demikian, setiap komponen memiliki fungsi yang berbeda dan saling berhubungan dalam menjalankan aplikasi.


### Pemetaan Homemade MVC dengan Framework Web
Homemade MVC yang dikembangkan pada praktikum memiliki konsep dasar yang serupa dengan arsitektur MVC pada CodeIgniter 3. Pemetaan komponen dilakukan sebagai berikut:

| Komponen Homemade MVC | Komponen Codelgniter 3 | Keterangan|
| --------------------- | ---------------------- | -----------|
| index.php | index.php | Menjadi titik masuk utama aplikasi.|
| routes.php | application/config/routes.php | Mengatur pemetaan URL menuju Controller.|
| Controller.php | CI_Controller | Menjadi kelas dasar bagi Controller.|
| Laporan_controller.php | Controller pada folder application/controllers | Mengatur alur permintaan dan menghubungkan Model dengan View.|
| Dasbor_model.php | Model pada folder application/models | Mengelola pengambilan dan pengolahan data.|
| Laporan_sewa.php | View pada folder application/views | Menampilkan halaman laporan kepada pengguna.|
| laporan_sewa_cetak.php | View pada folder application/views | Menampilkan keluaran laporan untuk proses pencetakan.|

Pemetaan tersebut menunjukkan bahwa komponen Homemade MVC telah menerapkan konsep dasar yang juga digunakan pada CodeIgniter 3. Perbedaannya terletak pada mekanisme internal dan fasilitas yang disediakan framework. Pada Homemade MVC, beberapa proses dasar seperti routing dan pemanggilan komponen diatur melalui kode yang dikembangkan sendiri, sedangkan CodeIgniter 3 menyediakan struktur dan mekanisme bawaan untuk mendukung proses tersebut.

### Kesimpulan
Pengembangan fitur P15 memperkuat pemahaman mengenai penerapan arsitektur Model-View-Controller (MVC), khususnya dalam pemisahan tanggung jawab setiap komponen aplikasi. Proses permintaan dimulai dari Front Controller, diteruskan melalui Router menuju Controller, kemudian Controller menggunakan Model untuk memperoleh data dari basis data dan menyajikannya melalui View.

Selain itu, pemetaan Homemade MVC dengan CodeIgniter 3 memberikan pemahaman mengenai kesamaan konsep dasar antara arsitektur MVC yang dikembangkan secara mandiri dengan framework web. Pemahaman tersebut menjadi bekal untuk mempelajari framework web, karena konsep routing, Controller, Model, dan View telah diterapkan secara langsung dalam pengembangan aplikasi DPWL.
