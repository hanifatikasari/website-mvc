<?php
require_once 'app/models/DetailPenjualan.php';
require_once 'app/models/Produk.php';
require_once 'app/models/Penjualan.php';

class DetailPenjualanController {

   public function detailPenjualan() 
   {
        if (empty($_GET['id_penjualan'])) {
            echo "<script>alert('ID Penjualan tidak ada. Buka detail harus lewat tombol Detail atau setelah simpan penjualan.'); window.location='index.php?action=penjualan';</script>";
            exit;
        }

        $id_penjualan = $_GET['id_penjualan'];

        $detailModel = new DetailPenjualan();
        $dataDetail = $detailModel->getByPenjualan($id_penjualan);
        $total = $detailModel->hitungTotal($id_penjualan);

        $penjualanModel = new Penjualan();
        $penjualan = $penjualanModel->getById($id_penjualan);

        if (!$penjualan) {
            echo "<script>alert('Data penjualan tidak ditemukan.'); window.location='index.php?action=penjualan';</script>";
            exit;
        }

        require 'app/views/DetailPenjualan_views.php';
 }


    public function tambahDetail() 
    {
        $id_penjualan = $_GET['id_penjualan'];

        $produkModel = new Produk();
        $listProduk = $produkModel->getProdukForKasir();

        require 'app/views/DetailPenjualan_tambah.php';
    }

    public function simpanDetail() 
    {
        $id_detail    = $_POST['id_detail'];
        $id_penjualan = $_POST['id_penjualan'];
        $id_produk    = $_POST['id_produk'];
        $qty          = (int)$_POST['qty'];

        // harga ambil dari DB biar gak bisa dimanipulasi
        $produkModel = new Produk();
        $produk = $produkModel->getProdukById($id_produk);
        if (!$produk) {
            echo "<script>alert('Produk tidak ditemukan'); history.back();</script>";
            exit;
        }
        $harga_satuan = (float)$produk['harga_satuan'];

        $detailModel = new DetailPenjualan();
        try {
            $detailModel->insertDetailKurangiStok($id_detail, $id_penjualan, $id_produk, $qty, $harga_satuan);

            // update total di penjualan
            $total = $detailModel->hitungTotal($id_penjualan);
            $penjualanModel = new Penjualan();
            $penjualanModel->updateTotal($id_penjualan, $total);

            header("Location: index.php?action=detail_penjualan&id_penjualan=$id_penjualan");
            exit;

        } catch (Throwable $e) {
            echo "<script>alert('Gagal: ".$e->getMessage()."'); history.back();</script>";
            exit;
        }
    }

    public function updateQty() 
    {
        $id_detail = $_POST['id_detail'];
        $id_penjualan = $_POST['id_penjualan'];
        $qty_baru = (int)$_POST['qty'];

        $detailModel = new DetailPenjualan();
        try {
            $detailModel->updateQtySesuaikanStok($id_detail, $qty_baru);

            $total = $detailModel->hitungTotal($id_penjualan);
            $penjualanModel = new Penjualan();
            $penjualanModel->updateTotal($id_penjualan, $total);

            header("Location: index.php?action=detail_penjualan&id_penjualan=$id_penjualan");
            exit;

        } catch (Throwable $e) {
            echo "<script>alert('Gagal: ".$e->getMessage()."'); history.back();</script>";
            exit;
        }
    }

    public function hapusDetail() 
    {
        $id_detail = $_GET['id_detail'];
        $id_penjualan = $_GET['id_penjualan'];

        $detailModel = new DetailPenjualan();
        try {
            $detailModel->hapusDetailKembalikanStok($id_detail);

            $total = $detailModel->hitungTotal($id_penjualan);
            $penjualanModel = new Penjualan();
            $penjualanModel->updateTotal($id_penjualan, $total);

            header("Location: index.php?action=detail_penjualan&id_penjualan=$id_penjualan");
            exit;

        } catch (Throwable $e) {
            echo "<script>alert('Gagal: ".$e->getMessage()."'); history.back();</script>";
            exit;
        }
    }


    public function kirimBuktiEmail()
{

    // pastikan session aktif dulu
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // baru cek login
    if (empty($_SESSION['logged_in'])) {
        echo "<script>alert('Silakan login dulu.'); window.location='index.php?action=login';</script>";
        exit;
    }


    // autoload dari composer
    require_once __DIR__ . '/../../vendor/autoload.php';

    $id_penjualan = $_POST['id_penjualan'] ?? '';
    $email = trim($_POST['email'] ?? '');

    if (!$id_penjualan || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('ID penjualan / Email tidak valid'); history.back();</script>";
        exit;
    }

    // cek file secret ada
    $secretPath = __DIR__ . '/../../config/MailSecret.php';
    if (!file_exists($secretPath)) {
        echo "<script>
            alert('MailSecret.php belum ada. Buat config/MailSecret.php dulu (akun dummy pengirim).');
            window.location='index.php?action=detail_penjualan&id_penjualan={$id_penjualan}';
        </script>";
        exit;
    }

    $mailConfig = require $secretPath;

    // Ambil data
    $detailModel = new DetailPenjualan();
    $dataDetail = $detailModel->getByPenjualan($id_penjualan);
    $total = $detailModel->hitungTotal($id_penjualan);

    $penjualanModel = new Penjualan();
    $penjualan = $penjualanModel->getById($id_penjualan);

    if (!$penjualan) {
        echo "<script>alert('Data penjualan tidak ditemukan'); history.back();</script>";
        exit;
    }

    try {
        $namaKasir = $_SESSION['nama_kasir'] ?? 'Kasir';
$usernameKasir = $_SESSION['username'] ?? '';

        // 1) Render HTML jadi string (untuk PDF)
        ob_start();
        require __DIR__ . '/../views/receipt/penjualan_receipt_pdf.php';
        $html = ob_get_clean();

        // 2) Convert ke PDF
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // simpan sementara
        $tmpDir = __DIR__ . '/../../storage/receipts';
        if (!is_dir($tmpDir)) mkdir($tmpDir, 0777, true);

        $filename = 'bukti_penjualan_' . preg_replace('/[^a-zA-Z0-9_\-]/', '_', $id_penjualan) . '.pdf';
        $pdfPath = $tmpDir . '/' . $filename;
        file_put_contents($pdfPath, $dompdf->output());

        // 3) Kirim email pakai SMTP dari config rahasia
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $mailConfig['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $mailConfig['username'];
        $mail->Password = $mailConfig['password'];
        $mail->SMTPSecure = $mailConfig['encryption'];
        $mail->Port = (int)$mailConfig['port'];

        $mail->setFrom($mailConfig['from_email'], $mailConfig['from_name']);
        $mail->addAddress($email);

        $mail->Subject = "Bukti Penjualan #{$id_penjualan}";
        $mail->isHTML(true);
        $mail->Body = "<p>Halo pelanggan yang terhormat,</p><p>Kami kirimkan bukti nota penjualan dengan nomor nota: <b>{$id_penjualan}</b>.</p><p>Terima kasih atas transaksi yang telah anda lakukan di toko kami.</p> <p>Salam hangat dari kami</p>";

        $mail->addAttachment($pdfPath, $filename);
        $mail->SMTPDebug = 2;
        $mail->Debugoutput = 'html';

        $mail->send();

        @unlink($pdfPath);

        echo "<script>
            alert('Bukti berhasil dikirim ke: {$email}');
            window.location='index.php?action=detail_penjualan&id_penjualan={$id_penjualan}';
        </script>";
        exit;

    } catch (Throwable $e) {
        echo "<script>
            alert('Gagal kirim email: ".addslashes($e->getMessage())."');
            window.location='index.php?action=detail_penjualan&id_penjualan={$id_penjualan}';
        </script>";
        exit;
    }
}



}
