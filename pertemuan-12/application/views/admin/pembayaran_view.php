<?php
require APPPATH . 'views/templates/header.php';
require APPPATH . 'views/templates/sidebar.php';

$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$formatRupiah = static fn($value): string => 'Rp ' . number_format((float) $value, 0, ',', '.');
$pembayaran = is_array($pembayaran ?? null) ? $pembayaran : [];
$flash = is_array($flash ?? null) ? $flash : null;
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>Verifikasi Pembayaran <small>Daftar pembayaran DP menunggu pemeriksaan</small></h1>
        <ol class="breadcrumb">
            <li><a href="<?= $e(site_url('admin')) ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Verifikasi Pembayaran</li>
        </ol>
    </section>

    <section class="content">
        <?php if ($flash && !empty($flash['message'])): ?>
            <div class="alert alert-<?= ($flash['type'] ?? '') === 'success' ? 'success' : 'danger' ?>">
                <?= $e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">Pembayaran Menunggu Verifikasi</h3>
            </div>
            <div class="box-body table-responsive">
                <?php if (!$pembayaran): ?>
                    <div class="alert alert-info mb-0">Tidak ada pembayaran yang menunggu verifikasi.</div>
                <?php else: ?>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Kode Bayar</th>
                                <th>Kode Sewa</th>
                                <th>Nama Penyewa</th>
                                <th>Username</th>
                                <th>Nominal DP</th>
                                <th>Waktu Upload</th>
                                <th>Bukti</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($pembayaran as $item): ?>
                            <tr>
                                <td><?= $e($item['kode_bayar'] ?? '-') ?></td>
                                <td><?= $e($item['kode_sewa'] ?? '-') ?></td>
                                <td><?= $e($item['nm_lngkp'] ?? '-') ?></td>
                                <td><?= $e($item['user_plg'] ?? '-') ?></td>
                                <td><?= $e($formatRupiah($item['nominal'] ?? 0)) ?></td>
                                <td><?= $e($item['tgl_wkt_byr'] ?? '-') ?></td>
                                <td>
                                    <?php if (!empty($item['ft_byr'])): ?>
                                        <a href="<?= $e(base_url('uploads/bayar/' . rawurlencode($item['ft_byr']))) ?>"
                                           target="_blank" rel="noopener">Lihat bukti</a>
                                    <?php else: ?>
                                        <span class="text-muted">Belum ada</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a class="btn btn-primary btn-sm"
                                       href="<?= $e(site_url('admin/pembayaran/detail/' . str_replace('/', '-', (string) $item['kode_bayar']))) ?>">
                                        Periksa
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>
<?php require APPPATH . 'views/templates/footer.php'; ?>
