<?php
require_once 'app/models/Kasir.php';

class KasirController {

    public function daftarKasir() {
        $kasirModel = new Kasir();
        $data = $kasirModel->getAll();
        require 'app/views/Kasir_views.php';
    }

    public function tambahKasir() {
        require 'app/views/Kasir_tambah.php';
    }

    public function simpanKasir() {
        $nama_kasir = $_POST['nama_kasir'];
        $username   = $_POST['username'];
        $password   = $_POST['password'];
        $role       = $_POST['role'];

        $kasirModel = new Kasir();
        $kasirModel->insert($nama_kasir, $username, $password, $role);

        header("Location: index.php?action=kasir");
        exit;
    }

    public function editKasir() {
        $id_kasir = (int)$_GET['id_kasir'];

        $kasirModel = new Kasir();
        $data = $kasirModel->getById($id_kasir);

        require 'app/views/Kasir_edit.php';
    }

    public function updateKasir() {
        $id_kasir   = (int)$_POST['id_kasir'];
        $nama_kasir = $_POST['nama_kasir'];
        $username   = $_POST['username'];
        $role       = $_POST['role'];

        $kasirModel = new Kasir();
        $kasirModel->update($id_kasir, $nama_kasir, $username, $role);

        // kalau admin isi password baru, update password
        if (!empty($_POST['password'])) {
            $kasirModel->updatePassword($id_kasir, $_POST['password']);
        }

        header("Location: index.php?action=kasir");
        exit;
    }

    public function hapusKasir() {
        $id_kasir = (int)$_GET['id_kasir'];

        $kasirModel = new Kasir();
        $kasirModel->delete($id_kasir);

        header("Location: index.php?action=kasir");
        exit;
    }
}
