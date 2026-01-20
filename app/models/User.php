<?php
require_once 'config/Database.php';

class User
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Ambil user berdasarkan username
    public function getByUsername($username)
    {
        $sql = "SELECT * FROM kasir WHERE username=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Register akun baru
    public function register($nama_kasir, $username, $password, $role )
    {
        // Cek username
        $cek = $this->conn->prepare("SELECT * FROM kasir WHERE username=?");
        $cek->bind_param("s", $username);
        $cek->execute();

        if ($cek->get_result()->num_rows > 0) {
            echo "<script>alert('Username sudah digunakan!'); history.back();</script>";
            exit;
        }

        // tanpa Hash password
        $password_hash =  $password;

        $sql = "INSERT INTO kasir (nama_kasir, username, password, role) 
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $nama_kasir, $username, $password_hash, $role);

        return $stmt->execute();
    }

    public function updatePassword($id_kasir, $password_plain)
    {
        $sql = "UPDATE kasir SET password=? WHERE id_kasir=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $password_plain, $id_kasir);
        return $stmt->execute();
    }

}
