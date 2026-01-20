<?php
require_once 'config/Database.php';

class Kasir {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $sql = "SELECT id_kasir, nama_kasir, username, role FROM kasir ORDER BY id_kasir DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id_kasir) {
        $sql = "SELECT id_kasir, nama_kasir, username, role FROM kasir WHERE id_kasir=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_kasir);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insert($nama_kasir, $username, $password_plain, $role) {
        // cek username unik
        $cek = $this->conn->prepare("SELECT 1 FROM kasir WHERE username=?");
        $cek->bind_param("s", $username);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            echo "<script>alert('Username sudah digunakan!'); history.back();</script>";
            exit;
        }

        $password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

        $sql = "INSERT INTO kasir (nama_kasir, username, password, role) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $nama_kasir, $username, $password_hash, $role);
        return $stmt->execute();
    }

    public function update($id_kasir, $nama_kasir, $username, $role) {
        // cek username unik (kecuali dirinya sendiri)
        $cek = $this->conn->prepare("SELECT 1 FROM kasir WHERE username=? AND id_kasir != ?");
        $cek->bind_param("si", $username, $id_kasir);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            echo "<script>alert('Username sudah digunakan!'); history.back();</script>";
            exit;
        }

        $sql = "UPDATE kasir SET nama_kasir=?, username=?, role=? WHERE id_kasir=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssi", $nama_kasir, $username, $role, $id_kasir);
        return $stmt->execute();
    }

    public function updatePassword($id_kasir, $password_plain) {
        $password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

        $sql = "UPDATE kasir SET password=? WHERE id_kasir=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $password_hash, $id_kasir);
        return $stmt->execute();
    }

    public function delete($id_kasir) {
        $sql = "DELETE FROM kasir WHERE id_kasir=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_kasir);
        return $stmt->execute();
    }
}
