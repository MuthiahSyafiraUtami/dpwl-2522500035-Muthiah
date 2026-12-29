
<?php
require APPPATH . 'views/katalog/header.php';

$e = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$detail = $detailPembayaran;

$namaBukti = trim((string) ($detail['ft_byr'] ?? ''));
$status = strtolower(trim((string) ($detail['sttus_byr'] ?? '')));
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Detail Pembayaran</h3>
        <a href="<?= $e(site_url('pembayaran')) ?>"
           class="btn btn-secondary btn-sm">
            Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            Informasi Pembayaran
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Kode Pembayaran</th>
                    <td><?= $e($detail['kode_bayar']) ?></td>
                </tr>
                <tr>
                    <th>Kode Sewa</th>
                    <td><?= $e($detail['kode_sewa']) ?></td>
                </tr>
                <tr>
                    <th>Tanggal Pembayaran</th>
                    <td><?= $e($detail['tgl_wkt_byr']) ?></td>
                </tr>
                <tr>
                    <th>Jenis Pembayaran</th>
                    <td><?= $e($detail['jns_byr']) ?></td>
                </tr>
                <tr>
                    <th>Metode Pembayaran</th>
                    <td><?= $e($detail['mtode_byr']) ?></td>
                </tr>
                <tr>
                    <th>Nominal</th>
                    <td>
                        Rp <?= number_format((int) $detail['nominal'], 0, ',', '.') ?>
                    </td>
                </tr>
                <tr>
                    <th>Status Pembayaran</th>
                    <td><?= $e($detail['sttus_byr']) ?></td>
                </tr>
                <tr>
                    <th>Tanggal Verifikasi</th>
                    <td><?= $e($detail['tgl_wkt_ver'] ?: '-') ?></td>
                </tr>
                <tr>
                    <th>Periode Sewa</th>
                    <td>
                        <?= $e($detail['tgl_mulai']) ?>
                        s.d.
                        <?= $e($detail['tgl_selesai']) ?>
                    </td>
                </tr>
                <tr>
                    <th>Status Sewa</th>
                    <td><?= $e($detail['status_sewa']) ?></td>
                </tr>
            </table>

            <hr>

            <h5>Bukti Pembayaran</h5>

            <?php if ($namaBukti !== ''): ?>
                <p>
                    <a href="<?= $e(base_url('uploads/bayar/' . rawurlencode($namaBukti))) ?>"
                       target="_blank" rel="noopener">
                        Lihat Bukti Pembayaran
                    </a>
                </p>
            <?php else: ?>
                <p class="text-muted">Belum ada bukti pembayaran yang diunggah.</p>
            <?php endif; ?>

            <?php if ($status === 'pending'): ?>
                <form
                    action="<?= $e(site_url('transaksi/upload-bukti-pembayaran')) ?>"
                    method="POST"
                    enctype="multipart/form-data">

                    <input type="hidden"
                           name="kode_bayar"
                           value="<?= $e($detail['kode_bayar']) ?>">

                    <div class="mb-3">
                        <label for="ft_byr" class="form-label">
                            Unggah Bukti Transfer
                        </label>
                        <input
                            type="file"
                            name="ft_byr"
                            id="ft_byr"
                            class="form-control"
                            accept="image/jpeg,image/png,image/webp"
                            required>
                        <small class="text-muted">
                            Ukuran maksimal 5 MB.
                        </small>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Unggah Bukti
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
