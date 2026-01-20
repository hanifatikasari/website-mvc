<?php
require_once 'config/Database.php';

class Produk
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function isProdukDipakaiDetail($id_produk): bool
    {
        $sql = "SELECT 1 FROM detail_penjualan WHERE id_produk = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $id_produk);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }


    // LIST PRODUK (JOIN ke master biar tampil nama, bukan ID)
    public function getAllProduk()
    {
        $sql = "
            SELECT 
                p.id_produk,
                p.nama_produk,
                p.harga_satuan,
                p.stok,
                k.nama_kategori,
                w.nama_warna,
                u.nama_ukuran
            FROM produk p
            JOIN kategori k ON p.id_kategori = k.id_kategori
            JOIN warna w ON p.id_warna = w.id_warna
            JOIN ukuran u ON p.id_ukuran = u.id_ukuran
            ORDER BY p.id_produk ASC
        ";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

   public function getProdukForKasir() 
   {
        $sql = "
            SELECT p.id_produk, p.nama_produk, p.harga_satuan, p.stok,
                k.nama_kategori, w.nama_warna, u.nama_ukuran
            FROM produk p
            JOIN kategori k ON p.id_kategori = k.id_kategori
            JOIN warna w ON p.id_warna = w.id_warna
            JOIN ukuran u ON p.id_ukuran = u.id_ukuran
            WHERE p.stok > 0
            ORDER BY p.nama_produk ASC
        ";
        $res = $this->conn->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function kurangiStok($id_produk, $qty) {
        $sql = "UPDATE produk SET stok = stok - ? WHERE id_produk=? AND stok >= ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isi", $qty, $id_produk, $qty);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    public function tambahStok($id_produk, $qty) {
        $sql = "UPDATE produk SET stok = stok + ? WHERE id_produk=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("is", $qty, $id_produk);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }


    public function getProdukById($id_produk)
    {
        $sql = "SELECT * FROM produk WHERE id_produk=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $id_produk);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Untuk form dropdown
    public function getKategori()
    {
        $result = $this->conn->query("SELECT * FROM kategori ORDER BY id_kategori");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getWarna()
    {
        $result = $this->conn->query("SELECT * FROM warna ORDER BY id_warna");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getUkuran()
    {
        $result = $this->conn->query("SELECT * FROM ukuran ORDER BY id_ukuran");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertProduk($id_produk, $id_kategori, $id_warna, $id_ukuran, $nama_produk, $harga_satuan, $stok)
{
    // cek id_produk
    $cek = $this->conn->prepare("SELECT 1 FROM produk WHERE id_produk=?");
    $cek->bind_param("s", $id_produk);
    $cek->execute();
    if ($cek->get_result()->num_rows > 0) {
        echo "<script>alert('ID Produk sudah terdaftar!'); history.back();</script>";
        exit;
    }

    $sql = "INSERT INTO produk (id_produk, id_kategori, id_warna, id_ukuran, nama_produk, harga_satuan, stok)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("sssssdi", $id_produk, $id_kategori, $id_warna, $id_ukuran, $nama_produk, $harga_satuan, $stok);

    try {
        $stmt->execute();
        return true;

    } catch (mysqli_sql_exception $e) {

        // 1062 = duplicate key (kena UNIQUE constraint)
        if ($e->getCode() == 1062) {
            echo "<script>alert('produk dengan nama/varian ini sudah ada! (Nama + warna + ukuran tidak boleh sama)'); history.back();</script>";
            exit;
        }

        // selain itu, lempar lagi biar ketahuan error apa
        throw $e;
    }
}


    public function updateProduk($id_lama, $id_baru, $id_kategori, $id_warna, $id_ukuran, $nama_produk, $harga_satuan, $stok)
    {
        // cek id baru dipakai data lain
        $cek = $this->conn->prepare("SELECT 1 FROM produk WHERE id_produk=? AND id_produk != ?");
        $cek->bind_param("ss", $id_baru, $id_lama);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            echo "<script>alert('ID Produk sudah digunakan!'); history.back();</script>";
            exit;
        }

        $sql = "UPDATE produk
                SET id_produk=?, id_kategori=?, id_warna=?, id_ukuran=?, nama_produk=?, harga_satuan=?, stok=?
                WHERE id_produk=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssdis", $id_baru, $id_kategori, $id_warna, $id_ukuran, $nama_produk, $harga_satuan, $stok, $id_lama);

        try {
                $stmt->execute();
                return true;
            } catch (mysqli_sql_exception $e) {
                if ($e->getCode() == 1062) {
                    echo "<script>alert('produk dengan nama/varian ini sudah ada! (Nama + warna + ukuran tidak boleh sama)'); history.back();</script>";
                    exit;
                }
                throw $e;
            }

    }

    public function hapusProduk($id_produk)
    {
        $sql = "DELETE FROM produk WHERE id_produk=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $id_produk);

        try {
            $stmt->execute();
            return true;
        } catch (mysqli_sql_exception $e) {
            // 1451 = Cannot delete or update a parent row (FK restrict)
            if ((int)$e->getCode() === 1451) {
                return false;
            }
            throw $e; // selain itu, lempar lagi biar ketahuan error lain
        }
    }

    
}
