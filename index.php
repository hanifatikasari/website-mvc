<?php
$homeView = 'app/views/Home.php';
session_start();
require_once 'config/Database.php';

 require_once 'app/controllers/DetailPenjualanController.php';
 require_once 'app/controllers/ProdukController.php';
 require_once 'app/controllers/LoginController.php';
 require_once 'app/controllers/KasirController.php';
 require_once 'app/controllers/PenjualanController.php';
 require_once 'app/controllers/LaporanController.php';
 require_once 'vendor/autoload.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'login';

// --- Routing utama ---
switch (true) {


   // ROUTING LOGIN
    case $action === 'login':
        $controller = new LoginController();
        $controller->login();
        break;

    case $action === 'login_process':
        $controller = new LoginController();
        $controller->loginProcess();
        break;

    case $action === 'register':
        $controller = new LoginController();
        $controller->register();
        break;

    case $action === 'register_process':
        $controller = new LoginController();
        $controller->registerProcess();
        break;

    case $action === 'logout':
        $controller = new LoginController();
        $controller->logout();
        break;




    // ==============================
    // ROUTING Produk
    // ==============================
    case str_contains($action, 'produk'):
        $controller = new ProdukController();

        switch ($action) {

            case 'produk':
                $controller->daftarProduk();
                break;

            case 'tambah_produk':
                $controller->tambahProduk();
                break;

            case 'simpan_produk':
                $controller->simpanProduk();
                break;

            case 'edit_produk':
                $controller->editProduk();
                break;

            case 'update_produk':
                $controller->updateProduk();
                break;

            case 'hapus_produk':
                $controller->hapusProduk();
                break;

            default:
                require $homeView;

                break;
        }
        break;

    // ==============================
    // ROUTING kasir
    // ==============================

case str_contains($action, 'kasir'):
    $controller = new KasirController();

    switch ($action) {
        case 'kasir':
            $controller->daftarKasir();
            break;

        case 'tambah_kasir':
            $controller->tambahKasir();
            break;

        case 'simpan_kasir':
            $controller->simpanKasir();
            break;

        case 'edit_kasir':
            $controller->editKasir();
            break;

        case 'update_kasir':
            $controller->updateKasir();
            break;

        case 'hapus_kasir':
            $controller->hapusKasir();
            break;

        default:
            require $homeView;

            break;
    }
    break;

//---------------------------------
// Detail Penjualan
//---------------------------------

case str_contains($action, 'detail'):
    $controller = new DetailPenjualanController();

    switch ($action) {
        case 'detail_penjualan':
            $controller->detailPenjualan();
            break;

        case 'tambah_detail':
            $controller->tambahDetail();
            break;

        case 'simpan_detail':
            $controller->simpanDetail();
            break;

        case 'update_qty_detail':
            $controller->updateQty();
            break;

        case 'hapus_detail':
            $controller->hapusDetail();
            break;

        case 'cetak_bukti':
            require_once 'app/controllers/DetailPenjualanController.php';
            $c = new DetailPenjualanController();
            $c->cetakBukti();
            break;

        case 'detail_kirim_bukti_email':
            require_once 'app/controllers/DetailPenjualanController.php';
            $c = new DetailPenjualanController();
            $c->kirimBuktiEmail();
            break;


        default:
            require $homeView;
            break;
    }
    break;

    //-------------------------------
    // Laporan Penjualan
    //-------------------------------
    case str_contains($action, 'laporan_penjualan'):
    $controller = new LaporanController();

    switch ($action) {
        case 'laporan_penjualan':
            $controller->index();
            break;

        case 'cetak_laporan_penjualan':
            $controller->cetak();
            break;

        case 'unduh_laporan_penjualan':
            $controller->unduh();
            break;


        default:
            require $homeView;
            break;
    }
    break;
    

    //-------------------------------
    // Penjualan
    //-------------------------------
    
    case str_contains($action, 'penjualan'):
        $controller = new PenjualanController();

        switch ($action) {
            case 'penjualan':
                $controller->daftarPenjualan();
                break;

            case 'tambah_penjualan':
                $controller->tambahPenjualan();
                break;

            case 'simpan_penjualan':
                $controller->simpanPenjualan();
                break;

            case 'edit_penjualan':
                $controller->editPenjualan();
                break;

            case 'update_penjualan':
                $controller->updatePenjualan();
                break;

            case 'hapus_penjualan':
                $controller->hapusPenjualan();
                break;


            default:
                require $homeView;

                break;
        }
        break;


    default:
        require $homeView;;
        break;
}
