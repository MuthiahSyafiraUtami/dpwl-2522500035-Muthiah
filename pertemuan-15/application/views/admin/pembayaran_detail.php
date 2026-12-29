<?php
require APPPATH . 'views/templates/header.php';
require APPPATH . 'views/templates/sidebar.php';

$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$formatRupiah = static fn($value): string => 'Rp ' . number_format((float) $value, 0, ',', '.');
$pembayaran = is_array($pembayaran ?? null) ? $pembayaran : [];
$buktiUrl = base_url('uploads/bayar/' . rawurlencode((string) ($pembayaran['ft_byr'] ?? '')));
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>Detail Verifikasi Pembayaran <small>Periksa bukti transfer penyewa</small></h1>
        <ol class="breadcrumb">
            <li><a href="<?= $e(site_url('admin')) ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li><a href="<?= $e(site_url('admin/pembayaran')) ?>">Verifikasi Pembayaran</a></li>
            <li class="active">Detail</li>
        </ol>
    </section>

    <section class="content">
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">Informasi Pembayaran</h3>
            </div>
            <div class="box-body">
                <dl class="dl-horizontal">
                    <dt>Kode pembayaran</dt><dd><?= $e($pembayaran['kode_bayar'] ?? '-') ?></dd>
                    <dt>Kode transaksi</dt><dd><?= $e($pembayaran['kode_sewa'] ?? '-') ?></dd>
                    <dt>Nama penyewa</dt><dd><?= $e($pembayaran['nm_lngkp'] ?? '-') ?></dd>
                    <dt>Username</dt><dd><?= $e($pembayaran['user_plg'] ?? '-') ?></dd>
                    <dt>Nomor HP</dt><dd><?= $e($pembayaran['no_hp'] ?? '-') ?></dd>
                    <dt>Tanggal mulai</dt><dd><?= $e($pembayaran['tgl_mulai'] ?? '-') ?></dd>
                    <dt>Tanggal selesai</dt><dd><?= $e($pembayaran['tgl_selesai'] ?? '-') ?></dd>
                    <dt>Metode pembayaran</dt><dd><?= $e($pembayaran['mtode_byr'] ?? '-') ?></dd>
                    <dt>Jenis pembayaran</dt><dd><?= $e($pembayaran['jns_byr'] ?? '-') ?></dd>
                    <dt>Nominal DP</dt><dd><strong><?= $e($formatRupiah($pembayaran['nominal'] ?? 0)) ?></strong></dd>
                    <dt>Waktu unggah</dt><dd><?= $e($pembayaran['tgl_wkt_byr'] ?? '-') ?></dd>
                    <dt>Status pembayaran</dt><dd><?= $e($pembayaran['sttus_byr'] ?? '-') ?></dd>
                </dl>

                <?php if (!empty($pembayaran['ft_byr'])): ?>
                    <h4>Bukti Transfer</h4>
                    <a href="<?= $e($buktiUrl) ?>" target="_blank" rel="noopener">
                        <img src="<?= $e($buktiUrl) ?>" alt="Bukti transfer"
                             class="img-responsive img-thumbnail" style="max-height:420px">
                    </a>
                <?php else: ?>
                    <div class="alert alert-warning">Bukti transfer belum diunggah. Pembayaran tidak dapat diverifikasi.</div>
                <?php endif; ?>
            </div>
            <div class="box-footer">
                <?php if (($pembayaran['sttus_byr'] ?? '') === 'pending' && !empty($pembayaran['ft_byr'])): ?>
                    <form method="post" action="<?= $e(site_url('admin/pembayaran/verifikasi')) ?>" class="form-inline">
                        <input type="hidden" name="kode_bayar" value="<?= $e($pembayaran['kode_bayar']) ?>">
                        <button type="submit" name="keputusan" value="valid"
                                class="btn btn-success"
                                onclick="return confirm('Terima pembayaran ini dan setujui transaksi?')">
                            <i class="fa fa-check"></i> Terima Pembayaran
                        </button>
                        <button type="submit" name="keputusan" value="invalid"
                                class="btn btn-danger"
                                onclick="return confirm('Tolak pembayaran ini dan tolak transaksi?')">
                            <i class="fa fa-times"></i> Tolak Pembayaran
                        </button>
                    </form>
                <?php else: ?>
                    <span class="text-muted">Pembayaran ini sudah diverifikasi atau belum memiliki bukti transfer.</span>
                <?php endif; ?>
                <a href="<?= $e(site_url('admin/pembayaran')) ?>" class="btn btn-default pull-right">Kembali</a>
            </div>
        </div>
    </section>
</div>
<?php require APPPATH . 'views/templates/footer.php'; ?>
