<?php
require_once 'app/models/Penjualan.php';

class PenjualanController {

    public function daftarPenjualan() {
        $model = new Penjualan();
        $data = $model->getAll();
        require 'app/views/Penjualan_views.php';
    }

    public function tambahPenjualan() 
    {
        $tanggal_default = date('Y-m-d');
        require 'app/views/Penjualan_tambah.php';
    }


    public function simpanPenjualan() 
    {
        if (empty($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }

        $id_penjualan  = trim($_POST['id_penjualan']);
        $tgl_transaksi = !empty($_POST['tgl_transaksi']) ? $_POST['tgl_transaksi'] : date('Y-m-d');
        $id_kasir      = (int)$_SESSION['user_id'];
        $metode        = $_POST['metode_pembayaran'];

        $model = new Penjualan();
        $model->insert($id_penjualan, $tgl_transaksi, $id_kasir, $metode);

        header("Location: index.php?action=detail_penjualan&id_penjualan=$id_penjualan");
        exit;
    }

    public function editPenjualan() 
    {
        $id_penjualan = $_GET['id_penjualan'];

        $model = new Penjualan();
        $data = $model->getById($id_penjualan);

        if (!$data) {
            echo "<script>alert('Data penjualan tidak ditemukan'); history.back();</script>";
            exit;
        }

        require 'app/views/Penjualan_edit.php';
    }

    public function updatePenjualan() 
    {
        $id_penjualan  = $_POST['id_penjualan'];
        $tgl_transaksi = $_POST['tgl_transaksi'];
        $metode        = $_POST['metode_pembayaran'];

        // optional: validasi metode biar aman
        $allowed = ['cash','qris','transfer'];
        if (!in_array($metode, $allowed, true)) {
            echo "<script>alert('Metode pembayaran tidak valid'); history.back();</script>";
            exit;
        }

        $model = new Penjualan();
        $model->updateHeader($id_penjualan, $tgl_transaksi, $metode);

        header("Location: index.php?action=penjualan");
        exit;
    }


    public function hapusPenjualan() {
        $id_penjualan = $_GET['id_penjualan'];

        $model = new Penjualan();

        if ($model->hasDetail($id_penjualan)) {
            echo "<script>alert('Tidak bisa hapus! Penjualan sudah punya detail item. Hapus detail dulu.'); history.back();</script>";
            exit;
        }

        $model->delete($id_penjualan);
        header("Location: index.php?action=penjualan");
        exit;
    }
}
