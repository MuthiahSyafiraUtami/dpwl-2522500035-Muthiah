<?php

require_once APPPATH . 'models/Pembayaran_model.php';

class Pembayaran_controller extends Controller
{
    private Pembayaran_model $pembayaranModel;

    public function __construct()
    {
        require_once APPPATH . 'helpers/auth_helper.php';
        require_once APPPATH . 'helpers/flash_helper.php';
        $this->pembayaranModel = new Pembayaran_model();
    }

    // Halaman penyewa: daftar DP dan status bukti transfer.
    public function index(): void
    {
        $userPlg = $this->wajibLoginPenyewa();
        $this->wajibMetode('GET');

        try {
            $pembayaran = $this->pembayaranModel
                ->getDaftarPembayaranPenyewa($userPlg);
            $flash = $_SESSION['flash_pembayaran'] ?? null;
            unset($_SESSION['flash_pembayaran']);

            $this->view('pembayaran/penyewa', [
                'pembayaran' => $pembayaran,
                'flash' => $flash
            ]);
        } catch (Throwable $e) {
            error_log('Daftar pembayaran penyewa gagal: ' . $e->getMessage());
            http_response_code(500);
            exit('Daftar pembayaran belum dapat ditampilkan.');
        }
    }

    // Upload bukti transfer pada record DP yang sudah dibuat saat checkout.
    public function upload(): void
    {
        $userPlg = $this->wajibLoginPenyewa();
        $this->wajibMetode('POST');
        $kodeBayar = trim((string) ($_POST['kode_bayar'] ?? ''));

        if ($kodeBayar === '') {
            $this->redirectPenyewa('error', 'Kode pembayaran tidak ditemukan.');
        }

        $upload = $this->uploadBuktiTransfer();
        if (!$upload['success']) {
            $this->redirectPenyewa('error', $upload['error']);
        }

        $namaFile = $upload['filename'];
        $berhasil = false;

        try {
            $pembayaran = $this->pembayaranModel
                ->getPembayaranPenyewa($kodeBayar, $userPlg);

            if ($pembayaran === null) {
                throw new RuntimeException('Pembayaran tidak ditemukan atau bukan milik akun Anda.');
            }
            if (($pembayaran['sttus_byr'] ?? '') !== 'pending') {
                throw new RuntimeException('Pembayaran ini sudah diverifikasi.');
            }
            if (!empty($pembayaran['ft_byr'])) {
                throw new RuntimeException('Bukti transfer sudah pernah diunggah.');
            }

            $berhasil = $this->pembayaranModel->simpanBuktiPembayaran(
                $kodeBayar,
                $userPlg,
                $namaFile
            );
            if (!$berhasil) {
                throw new RuntimeException('Bukti transfer gagal disimpan. Muat ulang halaman dan coba kembali.');
            }

            $_SESSION['flash_pembayaran'] = [
                'type' => 'success',
                'message' => 'Bukti transfer berhasil diunggah dan menunggu verifikasi admin.'
            ];
        } catch (Throwable $e) {
            error_log('Upload bukti pembayaran gagal: ' . $e->getMessage());
            if (!$berhasil) {
                $this->hapusBuktiTransfer($namaFile);
            }
            $_SESSION['flash_pembayaran'] = [
                'type' => 'error',
                'message' => $e->getMessage()
            ];
        }

        header('Location: ' . site_url('pembayaran'));
        exit;
    }

    // Daftar pembayaran pending untuk admin.
    public function adminIndex(): void
    {
        require_admin_login();
        $this->wajibMetode('GET');

        try {
            $pembayaran = $this->pembayaranModel
                ->getDaftarMenungguVerifikasi();
            $flash = $_SESSION['flash_pembayaran_admin'] ?? null;
            unset($_SESSION['flash_pembayaran_admin']);

            $this->view('admin/pembayaran_view', [
                'username' => $_SESSION['admin_username'] ?? '',
                'pembayaran' => $pembayaran,
                'flash' => $flash
            ]);
        } catch (Throwable $e) {
            error_log('Daftar verifikasi pembayaran gagal: ' . $e->getMessage());
            http_response_code(500);
            exit('Daftar verifikasi pembayaran belum dapat ditampilkan.');
        }
    }

    // Detail bukti pembayaran untuk diperiksa admin.
    public function detailAdmin(string $kodeBayar): void
    {
        require_admin_login();
        $this->wajibMetode('GET');
        $kodeBayar = str_replace('-', '/', trim($kodeBayar));

        try {
            $pembayaran = $this->pembayaranModel
                ->getDetailPembayaranAdmin($kodeBayar);
            if ($pembayaran === null) {
                http_response_code(404);
                exit('Data pembayaran tidak ditemukan.');
            }

            $this->view('admin/pembayaran_detail', [
                'username' => $_SESSION['admin_username'] ?? '',
                'pembayaran' => $pembayaran
            ]);
        } catch (Throwable $e) {
            error_log('Detail pembayaran admin gagal: ' . $e->getMessage());
            http_response_code(500);
            exit('Detail pembayaran belum dapat ditampilkan.');
        }
    }

    // Admin menerima atau menolak pembayaran.
    public function verifikasi(): void
    {
        require_admin_login();
        $this->wajibMetode('POST');
        $kodeBayar = trim((string) ($_POST['kode_bayar'] ?? ''));
        $keputusan = trim((string) ($_POST['keputusan'] ?? ''));

        if ($kodeBayar === '' || !in_array($keputusan, ['valid', 'invalid'], true)) {
            $this->redirectAdmin('error', 'Data verifikasi tidak valid.');
        }

        try {
            $this->pembayaranModel->verifikasiPembayaran($kodeBayar, $keputusan);
            $pesan = $keputusan === 'valid'
                ? 'Pembayaran berhasil diverifikasi. Transaksi disetujui.'
                : 'Pembayaran ditolak. Transaksi ditandai ditolak.';
            $this->redirectAdmin('success', $pesan);
        } catch (Throwable $e) {
            error_log('Verifikasi pembayaran gagal: ' . $e->getMessage());
            $this->redirectAdmin('error', $e->getMessage());
        }
    }

    private function wajibLoginPenyewa(): string
    {
        $userPlg = trim((string) ($_SESSION['penyewa_user_plg'] ?? ''));
        if ($userPlg === '') {
            $_SESSION['flash_penyewa_nav'] =
                'Silakan login terlebih dahulu untuk mengakses pembayaran.';
            header('Location: ' . site_url('auth/login-penyewa'));
            exit;
        }
        return $userPlg;
    }

    private function wajibMetode(string $metodeDiizinkan): void
    {
        $metodeAktif = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
        if ($metodeAktif !== $metodeDiizinkan) {
            http_response_code(405);
            header('Allow: ' . $metodeDiizinkan);
            exit('Method Not Allowed');
        }
    }

    private function uploadBuktiTransfer(): array
    {
        if (
            !isset($_FILES['ft_byr']) ||
            ($_FILES['ft_byr']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE
        ) {
            return ['success' => false, 'filename' => null,
                'error' => 'Pilih foto bukti transfer terlebih dahulu.'];
        }

        $file = $_FILES['ft_byr'];
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['success' => false, 'filename' => null,
                'error' => 'Unggah bukti transfer gagal. Periksa ukuran file dan konfigurasi PHP.'];
        }

        if (
            !isset($file['tmp_name'], $file['size']) ||
            !is_uploaded_file($file['tmp_name']) ||
            (int) $file['size'] < 1 ||
            (int) $file['size'] > 5 * 1024 * 1024
        ) {
            return ['success' => false, 'filename' => null,
                'error' => 'Bukti transfer harus lebih dari 0 byte dan maksimal 5 MB.'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowed[$mime]) || @getimagesize($file['tmp_name']) === false) {
            return ['success' => false, 'filename' => null,
                'error' => 'Format bukti transfer harus JPEG, PNG, atau WEBP yang valid.'];
        }

        $uploadDir = dirname(APPPATH) . DIRECTORY_SEPARATOR . 'uploads'
            . DIRECTORY_SEPARATOR . 'bayar' . DIRECTORY_SEPARATOR;

        if (
            !is_dir($uploadDir) &&
            !mkdir($uploadDir, 0755, true) &&
            !is_dir($uploadDir)
        ) {
            return ['success' => false, 'filename' => null,
                'error' => 'Folder uploads/bayar tidak dapat dibuat.'];
        }
        if (!is_writable($uploadDir)) {
            return ['success' => false, 'filename' => null,
                'error' => 'Folder uploads/bayar tidak dapat ditulis.'];
        }

        try {
            $filename = 'bukti_' . date('YmdHis') . '_'
                . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
        } catch (Throwable $e) {
            return ['success' => false, 'filename' => null,
                'error' => 'Nama file bukti transfer gagal dibuat.'];
        }

        if (!move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            return ['success' => false, 'filename' => null,
                'error' => 'Bukti transfer gagal dipindahkan ke folder penyimpanan.'];
        }

        return ['success' => true, 'filename' => $filename, 'error' => null];
    }

    private function hapusBuktiTransfer(string $filename): void
    {
        if (!preg_match('/^bukti_\d{14}_[a-f0-9]{16}\.(jpg|png|webp)$/', $filename)) {
            return;
        }
        $path = dirname(APPPATH) . DIRECTORY_SEPARATOR . 'uploads'
            . DIRECTORY_SEPARATOR . 'bayar' . DIRECTORY_SEPARATOR . $filename;
        if (is_file($path)) {
            @unlink($path);
        }
    }

    private function redirectPenyewa(string $jenis, string $pesan): never
    {
        $_SESSION['flash_pembayaran'] = ['type' => $jenis, 'message' => $pesan];
        header('Location: ' . site_url('pembayaran'));
        exit;
    }

    private function redirectAdmin(string $jenis, string $pesan): never
    {
        $_SESSION['flash_pembayaran_admin'] = ['type' => $jenis, 'message' => $pesan];
        header('Location: ' . site_url('admin/pembayaran'));
        exit;
    }

    /**
* P10: Menampilkan daftar transaksi yang masih memiliki kewajiban pelunasan.
*/
public function pelunasanIndex(): void
{
require_admin_login();
$this->wajibMetode('GET');
try {
$daftarPelunasan = $this->pembayaranModel
->getDaftarPelunasan();
$flash = $_SESSION['flash_pembayaran'] ?? null;
unset($_SESSION['flash_pembayaran']);
$this->view('admin/pelunasan', [
'username' => $_SESSION['admin_username'],
'daftarPelunasan' => $daftarPelunasan,
'flash' => $flash
]);
} catch (Throwable $e) {
error_log(
'Daftar pelunasan gagal ditampilkan: ' . $e->getMessage()
);
http_response_code(500);
exit('Daftar transaksi pelunasan belum dapat ditampilkan. '
. 'Silakan coba kembali.');
}
}

/**
* P10: Menampilkan detail transaksi, riwayat pembayaran, dan sisa kewajiban.
*/
public function pelunasanDetail(string $kodeSewa = ''): void
{
require_admin_login();
$this->wajibMetode('GET');
$kodeSewa = trim(str_replace('~', '/', $kodeSewa));
if ($kodeSewa === '') {
http_response_code(400);
exit('Kode transaksi sewa wajib tersedia.');
}
try {
$detailPelunasan = $this->pembayaranModel
->getDetailPelunasan($kodeSewa);
if ($detailPelunasan === null) {
http_response_code(404);
exit('Transaksi sewa tidak ditemukan.');
}
$flash = $_SESSION['flash_pembayaran'] ?? null;
unset($_SESSION['flash_pembayaran']);
$this->view('admin/pelunasan_detail', [
'username' => $_SESSION['admin_username'],
'detailPelunasan' => $detailPelunasan,
'flash' => $flash
]);
} catch (Throwable $e) {
error_log(
'Detail pelunasan gagal ditampilkan: ' . $e->getMessage()
);
http_response_code(500);
exit('Detail transaksi pelunasan belum dapat ditampilkan. '
. 'Silakan coba kembali.');
}
}
/**
* P10: Mencatat pelunasan yang diterima langsung oleh admin.
*
* Tunai: tidak memerlukan unggahan bukti.
* Transfer: admin mengunggah bukti yang diterima dari penyewa.
* Model menghitung nominal sisa kewajiban dan menyimpan pembayaran
* dengan status valid dalam satu transaksi database.
*/
public function prosesPelunasan(string $kodeSewa = ''): void
{
require_admin_login();
$this->wajibMetode('POST');
$kodeSewa = trim(str_replace('~', '/', $kodeSewa));
$metodeBayar = trim((string) ($_POST['mtode_byr'] ?? ''));
if ($kodeSewa === '') {
http_response_code(400);
exit('Kode transaksi sewa wajib tersedia.');
}
if (!in_array($metodeBayar, ['tunai', 'transfer'], true)) {
$this->redirectDenganPesan(
'admin/pembayaran/pelunasan/' . str_replace('/', '~', $kodeSewa),
'error',
'Metode pembayaran harus tunai atau transfer.'
);
}
$namaFileBukti = null;
if ($metodeBayar === 'transfer') {
$hasilUpload = $this->simpanFileBukti('ft_byr');
if (!$hasilUpload['success']) {
$this->redirectDenganPesan(
'admin/pembayaran/pelunasan/' . str_replace('/', '~', $kodeSewa),
'error',
$hasilUpload['error']
);
}
$namaFileBukti = (string) $hasilUpload['filename'];
}
try {
$kodeBayar = $this->pembayaranModel->simpanPelunasan(
$kodeSewa,
$metodeBayar,
$namaFileBukti
);
$this->redirectDenganPesan(
'admin/pembayaran/pelunasan/' . str_replace('/', '~', $kodeSewa),
'success',
'Pelunasan berhasil dicatat dengan kode pembayaran ' . $kodeBayar
. '. Status pembayaran: valid; status transaksi: lunas.'
);
} catch (InvalidArgumentException $e) {
if ($namaFileBukti !== null) {
$this->hapusBuktiBaru($namaFileBukti);
}
$this->redirectDenganPesan(
'admin/pembayaran/pelunasan/' . str_replace('/', '~', $kodeSewa),
'error',
$e->getMessage()
);
} catch (Throwable $e) {
error_log(
'Proses pelunasan gagal: ' . $e->getMessage()
);
if ($namaFileBukti !== null) {
$this->hapusBuktiBaru($namaFileBukti);
}
$this->redirectDenganPesan(
'admin/pembayaran/pelunasan/' . str_replace('/', '~', $kodeSewa),
'error',
'Pelunasan belum berhasil dicatat. Pastikan transaksi masih memiliki '
. 'sisa kewajiban dan belum pernah dilunasi.'
);
}
}
/**
* P10: Menampilkan dokumen transaksi yang siap dicetak.
* Data disusun Model dari t_sewa, t_penyewa, t_pilih, t_mobil,
* dan t_bayar. Method ini hanya menyajikan data.
*/
public function dokumenTransaksi(string $kodeSewa = ''): void
{
require_admin_login();
$this->wajibMetode('GET');
$kodeSewa = trim(str_replace('~', '/', $kodeSewa));
if ($kodeSewa === '') {
http_response_code(400);
exit('Kode transaksi sewa wajib tersedia.');
}
try {
$detailPelunasan = $this->pembayaranModel
->getDetailPelunasan($kodeSewa);
if ($detailPelunasan === null) {
http_response_code(404);
exit('Data transaksi tidak ditemukan.');
}
$this->view('admin/dokumen_transaksi', [
'detailPelunasan' => $detailPelunasan
]);
} catch (Throwable $e) {
error_log(
'Dokumen transaksi gagal ditampilkan: ' . $e->getMessage()
);
http_response_code(500);
exit('Dokumen transaksi belum dapat ditampilkan. '
. 'Silakan coba kembali.');
}
}
}