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
