<?php

$route = [];

// $route['default_controller'] = 'Home'; // dimatikan pada P6 karena penulisan index.php dihilangkan pada URL aplikasi
$route['default_controller'] = 'Katalog_controller';
$route['info/(:any)'] = 'home/info/$1';

// Route autentikasi P3
$route['login'] = 'auth/login';
$route['auth/login'] = 'auth/login';
$route['auth/logout'] = 'auth/logout';

// Route halaman administrasi
$route['admin'] = 'admin/index';

// P4: BARU - semua proses CRUD admin dipindahkan di bawah /admin/madmin.
$route['admin/madmin'] = 'madmin_controller/index';
$route['admin/madmin/tambah'] = 'madmin_controller/tambah';
$route['admin/madmin/ubah/(:any)'] = 'madmin_controller/ubah/$1';
$route['admin/madmin/hapus/(:any)'] = 'madmin_controller/hapus/$1';


$route['admin/mobil'] = 'Mobil_controller/index';
$route['admin/mobil/tambah'] = 'Mobil_controller/tambah';
$route['admin/mobil/ubah/(:any)'] = 'Mobil_controller/ubah/$1';
$route['admin/mobil/hapus/(:any)'] = 'Mobil_controller/hapus/$1';
$route['admin/penyewa'] = 'Penyewa_controller/index';
$route['admin/penyewa/tambah'] = 'Penyewa_controller/tambah';
$route['admin/penyewa/ubah/(:any)'] = 'Penyewa_controller/ubah/$1';
$route['admin/penyewa/hapus/(:any)'] = 'Penyewa_controller/hapus/$1';

// Route P6
$route['katalog'] = 'Katalog_controller/index';
$route['katalog/detail/(:any)'] = 'Katalog_controller/detail/$1';
$route['auth/register'] = 'Auth/register';
$route['auth/login-penyewa'] = 'Auth/loginPenyewa';
$route['auth/logout-penyewa'] = 'Auth/logoutPenyewa';
$route['penyewa/profil'] = 'Penyewa_controller/profil';

// Route P7 - Transaksi dan Keranjang

/* Route P7 - Transaksi, Keranjang, dan Checkout */
$route['transaksi/tambah'] = 'Transaksi_controller/tambah';
$route['transaksi/keranjang'] = 'Transaksi_controller/keranjang';
$route['transaksi/perbarui-periode'] = 'Transaksi_controller/perbaruiPeriode';
$route['transaksi/hapus'] = 'Transaksi_controller/hapus';
$route['transaksi/hapus/(:any)'] = 'Transaksi_controller/hapus/$1';
$route['transaksi/checkout'] = 'Transaksi_controller/checkout';


// Route P9 - Pembayaran DP dan verifikasi admin
$route['pembayaran'] = 'Pembayaran_controller/index';
$route['pembayaran/upload'] = 'Pembayaran_controller/upload';
$route['admin/pembayaran'] = 'Pembayaran_controller/adminIndex';
$route['admin/pembayaran/detail/(:any)'] = 'Pembayaran_controller/detailAdmin/$1';
$route['admin/pembayaran/verifikasi'] = 'Pembayaran_controller/verifikasi';

// P10
$route['admin/pembayaran/pelunasan'] = 'Pembayaran_controller/pelunasanIndex';
$route['admin/pembayaran/pelunasan/proses/(:any)'] = 'Pembayaran_controller/prosesPelunasan/$1';
$route['admin/pembayaran/dokumen/(:any)'] = 'Pembayaran_controller/dokumenTransaksi/$1';
$route['admin/pembayaran/pelunasan/(:any)'] = 'Pembayaran_controller/pelunasanDetail/$1';

// Route P11 - Pemenuhan dan Serah Terima Kendaraan
$route['admin/serah-terima'] = 'SerahTerima_controller/index';
$route['admin/serah-terima/detail/(:any)'] = 'SerahTerima_controller/detail/$1';
$route['admin/serah-terima/proses/(:any)'] = 'SerahTerima_controller/proses/$1';

// Route P12 - Penyelesaian dan Pengembalian Kendaraan
$route['admin/pengembalian'] = 'Pengembalian_controller/index';
$route['admin/pengembalian/detail/(:any)'] = 'Pengembalian_controller/detail/$1';
$route['admin/pengembalian/proses/(:any)'] = 'Pengembalian_controller/proses/$1';

// Route P13 - Denda/Biaya Keterlambatan
$route['admin/denda'] = 'Denda_controller/index';
$route['admin/denda/detail/(:any)'] = 'Denda_controller/detail/$1';
$route['admin/denda/proses/(:any)'] = 'Denda_controller/proses/$1';
$route['admin/denda/cetak/(:any)'] = 'Denda_controller/cetak/$1';
$route['penyewa/riwayat-transaksi'] = 'Penyewa_controller/riwayatTransaksi';

// Route P14 - Dasbor dan Laporan Transaksi
// Dasbor menggunakan $route['admin'] = 'Admin/index';
$route['admin/laporan/sewa'] = 'Laporan_controller/sewa';

// Route P15 - Keluaran Cetak Laporan Sewa
$route['admin/laporan/sewa/cetak'] = 'Laporan_controller/cetakSewa';