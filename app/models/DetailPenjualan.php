<?php
require_once 'config/Database.php';
require_once 'app/models/Produk.php';

class DetailPenjualan {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getByPenjualan($id_penjualan) {
        $sql = "
            SELECT d.*,
                   p.nama_produk,
                   k.nama_kategori,
                   w.nama_warna,
                   u.nama_ukuran
            FROM detail_penjualan d
            JOIN produk p ON d.id_produk = p.id_produk
            JOIN kategori k ON p.id_kategori = k.id_kategori
            JOIN warna w ON p.id_warna = w.id_warna
            JOIN ukuran u ON p.id_ukuran = u.id_ukuran
            WHERE d.id_penjualan = ?
            ORDER BY d.id_detail ASC
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $id_penjualan);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getByIdDetail($id_detail) {
        $sql = "SELECT * FROM detail_penjualan WHERE id_detail=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $id_detail);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function hitungTotal($id_penjualan) {
        $sql = "SELECT COALESCE(SUM(subtotal),0) AS total FROM detail_penjualan WHERE id_penjualan=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $id_penjualan);
        $stmt->execute();
        return (float)($stmt->get_result()->fetch_assoc()['total'] ?? 0);
    }

    public function insertDetailKurangiStok($id_detail, $id_penjualan, $id_produk, $qty, $harga_satuan) {
        $subtotal = $qty * $harga_satuan;

        $this->conn->begin_transaction();
        try {
            // cek id_detail unik
            $cek = $this->conn->prepare("SELECT 1 FROM detail_penjualan WHERE id_detail=?");
            $cek->bind_param("s", $id_detail);
            $cek->execute();
            if ($cek->get_result()->num_rows > 0) {
                throw new Exception("ID detail sudah dipakai.");
            }

            // kurangi stok harus cukup
            $sqlStok = "UPDATE produk SET stok = stok - ? WHERE id_produk=? AND stok >= ?";
            $st = $this->conn->prepare($sqlStok);
            $st->bind_param("isi", $qty, $id_produk, $qty);
            $st->execute();
            if ($st->affected_rows <= 0) {
                throw new Exception("Stok tidak cukup.");
            }

            // insert detail
            $sql = "INSERT INTO detail_penjualan
                    (id_detail, id_penjualan, id_produk, qty, harga_satuan, subtotal)
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sssidd", $id_detail, $id_penjualan, $id_produk, $qty, $harga_satuan, $subtotal);
            $stmt->execute();

            $this->conn->commit();
            return true;

        } catch (Throwable $e) {
            $this->conn->rollback();
            throw $e;
        }
    }

    public function hapusDetailKembalikanStok($id_detail) {
        $this->conn->begin_transaction();
        try {
            $detail = $this->getByIdDetail($id_detail);
            if (!$detail) throw new Exception("Detail tidak ditemukan.");

            $id_produk = $detail['id_produk'];
            $qty = (int)$detail['qty'];

            // hapus
            $del = $this->conn->prepare("DELETE FROM detail_penjualan WHERE id_detail=?");
            $del->bind_param("s", $id_detail);
            $del->execute();

            // stok balik
            $up = $this->conn->prepare("UPDATE produk SET stok = stok + ? WHERE id_produk=?");
            $up->bind_param("is", $qty, $id_produk);
            $up->execute();

            $this->conn->commit();
            return true;

        } catch (Throwable $e) {
            $this->conn->rollback();
            throw $e;
        }
    }

    public function updateQtySesuaikanStok($id_detail, $qty_baru) {
        $this->conn->begin_transaction();
        try {
            $detail = $this->getByIdDetail($id_detail);
            if (!$detail) throw new Exception("Detail tidak ditemukan.");

            $qty_lama = (int)$detail['qty'];
            $id_produk = $detail['id_produk'];
            $harga = (float)$detail['harga_satuan'];

            $selisih = $qty_baru - $qty_lama; // + nambah, - ngurang
            $subtotal_baru = $qty_baru * $harga;

            if ($selisih > 0) {
                // butuh stok tambahan
                $st = $this->conn->prepare("UPDATE produk SET stok = stok - ? WHERE id_produk=? AND stok >= ?");
                $st->bind_param("isi", $selisih, $id_produk, $selisih);
                $st->execute();
                if ($st->affected_rows <= 0) throw new Exception("Stok tidak cukup untuk menambah qty.");
            } elseif ($selisih < 0) {
                // qty turun, stok balik
                $balik = abs($selisih);
                $up = $this->conn->prepare("UPDATE produk SET stok = stok + ? WHERE id_produk=?");
                $up->bind_param("is", $balik, $id_produk);
                $up->execute();
            }

            $sql = "UPDATE detail_penjualan SET qty=?, subtotal=? WHERE id_detail=?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ids", $qty_baru, $subtotal_baru, $id_detail);
            $stmt->execute();

            $this->conn->commit();
            return true;

        } catch (Throwable $e) {
            $this->conn->rollback();
            throw $e;
        }
    }
}
