<?php
require_once 'config/Database.php';

class Laporan {
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // JOIN terjadi DI SINI
    public function getPenjualan($tgl_awal, $tgl_akhir)
    {
        $sql = "
            SELECT 
                p.id_penjualan,
                p.tgl_transaksi,
                k.nama_kasir,
                p.metode_pembayaran,
                p.total
            FROM penjualan p
            JOIN kasir k ON p.id_kasir = k.id_kasir
            WHERE p.tgl_transaksi BETWEEN ? AND ?
            ORDER BY p.tgl_transaksi ASC
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $tgl_awal, $tgl_akhir);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getTotal($tgl_awal, $tgl_akhir)
    {
        $sql = "SELECT SUM(total) AS total FROM penjualan
                WHERE tgl_transaksi BETWEEN ? AND ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $tgl_awal, $tgl_akhir);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc()['total'] ?? 0;
    }
}
