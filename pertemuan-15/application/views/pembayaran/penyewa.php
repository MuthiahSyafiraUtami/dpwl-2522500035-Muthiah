<?php
require APPPATH . 'views/katalog/header.php';

$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$formatRupiah = static fn($value): string => 'Rp ' . number_format((float) $value, 0, ',', '.');

require APPPATH . 'views/katalog/navbar.php';

$pembayaran = is_array($pembayaran ?? null) ? $pembayaran : [];
$flash = is_array($flash ?? null) ? $flash : null;
?>
<section class="bg-success py-4">
    <div class="container">
        <h1 class="h2 text-white mt-3">Pembayaran DP</h1>
        <p class="text-white mb-0">Unggah bukti transfer sesuai nominal DP yang tercatat pada transaksi.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if ($flash && !empty($flash['message'])): ?>
            <div class="alert alert-<?= ($flash['type'] ?? '') === 'success' ? 'success' : 'danger' ?>">
                <?= $e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <?php if (!$pembayaran): ?>
            <div class="alert alert-info">
                Belum ada transaksi dengan pembayaran DP. Silakan lakukan checkout terlebih dahulu.
            </div>
        <?php else: ?>
            <?php foreach ($pembayaran as $item): ?>
                <?php
                $status = (string) ($item['sttus_byr'] ?? 'pending');
                $punyaBukti = !empty($item['ft_byr']);
                ?>
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap">
                        <strong>Kode pembayaran: <?= $e($item['kode_bayar'] ?? '-') ?></strong>
                        <span class="badge bg-<?= $status === 'valid' ? 'success' : ($status === 'invalid' ? 'danger' : 'warning') ?>">
                            <?= $e(strtoupper($status)) ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <dl class="row mb-0">
                                    <dt class="col-sm-5">Kode transaksi</dt>
                                    <dd class="col-sm-7"><?= $e($item['kode_sewa'] ?? '-') ?></dd>
                                    <dt class="col-sm-5">Tanggal mulai</dt>
                                    <dd class="col-sm-7"><?= $e($item['tgl_mulai'] ?? '-') ?></dd>
                                    <dt class="col-sm-5">Tanggal selesai</dt>
                                    <dd class="col-sm-7"><?= $e($item['tgl_selesai'] ?? '-') ?></dd>
                                    <dt class="col-sm-5">Metode</dt>
                                    <dd class="col-sm-7">Transfer</dd>
                                    <dt class="col-sm-5">Nominal DP</dt>
                                    <dd class="col-sm-7 fw-bold text-success"><?= $e($formatRupiah($item['nominal'] ?? 0)) ?></dd>
                                    <dt class="col-sm-5">Status transaksi</dt>
                                    <dd class="col-sm-7"><?= $e($item['status_sewa'] ?? '-') ?></dd>
                                </dl>
                            </div>
                            <div class="col-md-6">
                                <?php if ($punyaBukti): ?>
                                    <p class="mb-2"><strong>Bukti transfer yang diunggah</strong></p>
                                    <a href="<?= $e(base_url('uploads/bayar/' . rawurlencode($item['ft_byr']))) ?>" target="_blank" rel="noopener">
                                        <img src="<?= $e(base_url('uploads/bayar/' . rawurlencode($item['ft_byr']))) ?>"
                                             alt="Bukti transfer"
                                             class="img-fluid rounded border"
                                             style="max-height:260px">
                                    </a>
                                <?php elseif ($status === 'pending'): ?>
                                    <form method="post"
                                          action="<?= $e(site_url('pembayaran/upload')) ?>"
                                          enctype="multipart/form-data">
                                        <input type="hidden" name="kode_bayar" value="<?= $e($item['kode_bayar']) ?>">
                                        <div class="mb-3">
                                            <label class="form-label" for="ft_byr_<?= $e($item['kode_bayar']) ?>">Upload bukti transfer</label>
                                            <input class="form-control" type="file"
                                                   id="ft_byr_<?= $e($item['kode_bayar']) ?>"
                                                   name="ft_byr" accept="image/jpeg,image/png,image/webp" required>
                                            <small class="text-muted">Format JPEG, PNG, WEBP. Maksimal 5 MB.</small>
                                        </div>
                                        <button type="submit" class="btn btn-success">
                                            <i class="fa fa-upload"></i> Unggah Bukti
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <div class="alert alert-secondary mb-0">
                                        Pembayaran ini telah diproses.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require APPPATH . 'views/katalog/footer.php'; ?>
