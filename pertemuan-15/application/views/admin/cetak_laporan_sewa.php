
<?php
require APPPATH . '/views/templates/header.php';
require APPPATH . '/views/templates/sidebar.php';

$filter = $filter ?? [];
$laporan = $laporan ?? [];
$totalPembayaranSewa = (float) ($total_pembayaran_sewa ?? 0);
$totalDenda = (float) ($total_denda ?? 0);

$e = static fn($value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES,
    'UTF-8'
);

$urlKembali = site_url('admin/laporan/sewa') . '?' . http_build_query($filter);
?>

<style>
    .laporan-cetak {
        max-width: 1000px;
        margin: 0 auto;
    }

    .laporan-judul {
        text-align: center;
        margin-bottom: 25px;
    }

    .laporan-judul h2 {
        font-size: 22px;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .laporan-judul p {
        color: #777;
    }

    .laporan-periode {
        margin-bottom: 20px;
        font-size: 13px;
    }

    .rekap-box {
        border: 1px solid #ddd;
        background: #fff;
        padding: 12px;
        min-height: 75px;
        margin-bottom: 15px;
    }

    .rekap-box .rekap-label {
        font-size: 12px;
        color: #777;
    }

    .rekap-box .rekap-nilai {
        font-size: 17px;
        font-weight: bold;
        margin-top: 5px;
    }

    .tabel-laporan {
        width: 100%;
        font-size: 11px;
    }

    .tabel-laporan th,
    .tabel-laporan td {
        border: 1px solid #ccc !important;
        padding: 7px !important;
        vertical-align: middle !important;
    }

    .tabel-laporan th {
        background: #f4f4f4;
        text-align: center;
    }

    .aksi-cetak {
        text-align: center;
        margin-top: 25px;
        margin-bottom: 20px;
    }

    @media print {
        @page {
            size: landscape;
            margin: 10mm;
        }

        body {
            background: #fff !important;
        }

        .main-header,
        .main-sidebar,
        .main-footer,
        .content-header,
        .aksi-cetak {
            display: none !important;
        }

        .content-wrapper {
            margin-left: 0 !important;
            padding-top: 0 !important;
            min-height: 0 !important;
        }

        .laporan-cetak {
            max-width: 100% !important;
            width: 100% !important;
        }

        .box {
            border: none !important;
            box-shadow: none !important;
            margin: 0 !important;
        }

        .box-body {
            padding: 0 !important;
        }

        .rekap-box {
            border: 1px solid #ccc !important;
        }

        .tabel-laporan {
            font-size: 10px !important;
        }

        .tabel-laporan th {
            background: #eee !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

<div class="content-wrapper">

    <section class="content-header">
        <h1>Cetak Laporan Sewa
            <small>Rekapitulasi transaksi penyewaan kendaraan</small>
        </h1>
    </section>

    <section class="content">

        <div class="box box-primary laporan-cetak">

            <div class="box-body">

                <div class="laporan-judul">
                    <h2>LAPORAN SEWA KENDARAAN</h2>
                    <p>Rekapitulasi transaksi penyewaan kendaraan</p>
                </div>

                <div class="laporan-periode">
                    <strong>Periode:</strong>
                    <?= $e($filter['tanggal_mulai'] ?? '') ?>
                    s.d.
                    <?= $e($filter['tanggal_selesai'] ?? '') ?>
                </div>

                <div class="row">

                    <div class="col-md-4 col-sm-4">
                        <div class="rekap-box">
                            <div class="rekap-label">
                                Total Pembayaran Sewa (Valid)
                            </div>
                            <div class="rekap-nilai">
                                Rp <?= number_format($totalPembayaranSewa, 0, ',', '.') ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-4">
                        <div class="rekap-box">
                            <div class="rekap-label">
                                Total Denda
                            </div>
                            <div class="rekap-nilai">
                                Rp <?= number_format($totalDenda, 0, ',', '.') ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-4">
                        <div class="rekap-box">
                            <div class="rekap-label">
                                Jumlah Transaksi
                            </div>
                            <div class="rekap-nilai">
                                <?= number_format(count($laporan), 0, ',', '.') ?> transaksi
                            </div>
                        </div>
                    </div>

                </div>

                <h4>Data Laporan Sewa</h4>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped tabel-laporan">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode Sewa</th>
                                <th>Penyewa</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Waktu Ambil</th>
                                <th>Jumlah Kendaraan</th>
                                <th>Status</th>
                                <th>Pembayaran Valid</th>
                                <th>Total Denda</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if ($laporan): ?>

                                <?php foreach ($laporan as $i => $baris): ?>

                                    <tr>
                                        <td class="text-center">
                                            <?= $i + 1 ?>
                                        </td>

                                        <td>
                                            <?= $e($baris['kode_sewa'] ?? '') ?>
                                        </td>

                                        <td>
                                            <?= $e($baris['nm_lngkp'] ?? '') ?>
                                            <br>
                                            <small>
                                                <?= $e($baris['user_plg'] ?? '') ?>
                                            </small>
                                        </td>

                                        <td>
                                            <?= $e($baris['tgl_mulai'] ?? '') ?>
                                        </td>

                                        <td>
                                            <?= $e($baris['tgl_selesai'] ?? '') ?>
                                        </td>

                                        <td>
                                            <?= $e($baris['wkt_ambil'] ?? '') ?>
                                        </td>

                                        <td class="text-center">
                                            <?= number_format(
                                                (int) ($baris['jumlah_kendaraan'] ?? 0),
                                                0,
                                                ',',
                                                '.'
                                            ) ?>
                                        </td>

                                        <td>
                                            <?= $e($baris['status_sewa'] ?? '') ?>
                                        </td>

                                        <td class="text-right">
                                            Rp <?= number_format(
                                                (float) ($baris['total_pembayaran_valid'] ?? 0),
                                                0,
                                                ',',
                                                '.'
                                            ) ?>
                                        </td>

                                        <td class="text-right">
                                            Rp <?= number_format(
                                                (float) ($baris['total_denda'] ?? 0),
                                                0,
                                                ',',
                                                '.'
                                            ) ?>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="10" class="text-center">
                                        Tidak terdapat transaksi sewa pada periode yang dipilih.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>
                </div>

                <div class="aksi-cetak">

                    <button type="button"
                        class="btn btn-primary"
                        onclick="window.print()">
                        <i class="fa fa-print"></i>
                        Cetak / Simpan sebagai PDF
                    </button>

                    <a href="<?= $e($urlKembali) ?>"
                        class="btn btn-default">
                        <i class="fa fa-arrow-left"></i>
                        Kembali ke Laporan
                    </a>

                </div>

            </div>
        </div>

    </section>
</div>

<?php require APPPATH . '/views/templates/footer.php'; ?>
