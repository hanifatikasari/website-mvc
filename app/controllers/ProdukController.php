<?php
require_once 'app/models/Produk.php';

class ProdukController
{
    public function daftarProduk()
    {
        $produkModel = new Produk();
        $data = $produkModel->getAllProduk();
        require 'app/views/Produk_views.php';
    }

    public function tambahProduk()
    {
        $produkModel = new Produk();
        $listKategori = $produkModel->getKategori();
        $listWarna    = $produkModel->getWarna();
        $listUkuran   = $produkModel->getUkuran();

        require 'app/views/Produk_tambah.php';
    }

    public function simpanProduk()
    {
        $id_produk   = $_POST['id_produk'];
        $id_kategori = $_POST['id_kategori'];
        $id_warna    = $_POST['id_warna'];
        $id_ukuran   = $_POST['id_ukuran'];
        $nama_produk = $_POST['nama_produk'];
        $harga_satuan= $_POST['harga_satuan'];
        $stok        = $_POST['stok']; // boleh 0

        $produk = new Produk();
        $produk->insertProduk($id_produk, $id_kategori, $id_warna, $id_ukuran, $nama_produk, $harga_satuan, $stok);

        header("Location: index.php?action=produk");
        exit;
    }

    public function editProduk()
    {
        $id_produk = $_GET['id_produk'];

        $produkModel = new Produk();
        $data = $produkModel->getProdukById($id_produk);

        $listKategori = $produkModel->getKategori();
        $listWarna    = $produkModel->getWarna();
        $listUkuran   = $produkModel->getUkuran();

        require 'app/views/Produk_edit.php';
    }

    public function updateProduk()
    {
        $id_lama    = $_POST['id_lama'];
        $id_baru    = $_POST['id_produk'];
        $id_kategori= $_POST['id_kategori'];
        $id_warna   = $_POST['id_warna'];
        $id_ukuran  = $_POST['id_ukuran'];
        $nama_produk= $_POST['nama_produk'];
        $harga_satuan = $_POST['harga_satuan'];
        $stok       = $_POST['stok'];

        $produk = new Produk();
        $produk->updateProduk($id_lama, $id_baru, $id_kategori, $id_warna, $id_ukuran, $nama_produk, $harga_satuan, $stok);

        header("Location: index.php?action=produk");
        exit;
    }

    public function hapusProduk()
    {
        $id_produk = $_GET['id_produk'];

        $produk = new Produk();
        $ok = $produk->hapusProduk($id_produk);

        if (!$ok) {
            echo "<script>alert('Produk tidak bisa dihapus karena sudah pernah terjual.'); window.location='index.php?action=produk';</script>";
            exit;
        }

        echo "<script>alert('Produk berhasil dihapus.'); window.location='index.php?action=produk';</script>";
        exit;
    }


}
    