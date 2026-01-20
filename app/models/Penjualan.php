<?php
require_once 'config/Database.php';

class Penjualan {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // LIST: tampil nama kasir + total
    public function getAll() {
        $sql = "
            SELECT 
                p.id_penjualan,
                p.tgl_transaksi,
                p.metode_pembayaran,
                p.total,
                k.nama_kasir
            FROM penjualan p
            JOIN kasir k ON p.id_kasir = k.id_kasir
            ORDER BY p.tgl_transaksi DESC, p.id_penjualan DESC
        ";
        $res = $this->conn->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id_penjualan) {
        $sql = "SELECT * FROM penjualan WHERE id_penjualan=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $id_penjualan);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insert($id_penjualan, $tgl_transaksi, $id_kasir, $metode_pembayaran) {
        // cek ID unik
        $cek = $this->conn->prepare("SELECT 1 FROM penjualan WHERE id_penjualan=?");
        $cek->bind_param("s", $id_penjualan);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            echo "<script>alert('ID Penjualan sudah digunakan!'); history.back();</script>";
            exit;
        }

        $total = 0; // awal
        $sql = "INSERT INTO penjualan (id_penjualan, tgl_transaksi, id_kasir, metode_pembayaran, total)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssisd", $id_penjualan, $tgl_transaksi, $id_kasir, $metode_pembayaran, $total);
        return $stmt->execute();
    }

    public function updateTotal($id_penjualan, $total) {
        $sql = "UPDATE penjualan SET total=? WHERE id_penjualan=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ds", $total, $id_penjualan);
        return $stmt->execute();
    }

    public function updateHeader($id_penjualan, $tgl_transaksi, $metode_pembayaran) 
    {
        $sql = "UPDATE penjualan SET tgl_transaksi=?, metode_pembayaran=? WHERE id_penjualan=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sss", $tgl_transaksi, $metode_pembayaran, $id_penjualan);
        return $stmt->execute();
    }


    // Cek apakah penjualan punya detail
    public function hasDetail($id_penjualan) {
        $sql = "SELECT 1 FROM detail_penjualan WHERE id_penjualan=? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $id_penjualan);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function delete($id_penjualan) {
        $sql = "DELETE FROM penjualan WHERE id_penjualan=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $id_penjualan);
        return $stmt->execute();
    }
}
