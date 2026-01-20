<?php
require_once 'app/models/User.php';

class LoginController
{
    public function login()
    {
        require 'app/views/Login_views.php';
    }

    public function loginProcess()
    {
        // Hindari session_start ganda
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);


        $userModel = new User();
        $user = $userModel->getByUsername($username);

        if ($user && $password === $user['password']) {


            // Simpan session konsisten
            $_SESSION['logged_in']  = true;
            $_SESSION['user_id']    = $user['id_kasir'];
            $_SESSION['username']   = $user['username'];
            $_SESSION['nama_kasir'] = $user['nama_kasir'];
            $_SESSION['role']       = $user['role'];

            header("Location: index.php?action=home");
            exit;
        } else 
        {
            echo "<script>alert('Username atau password salah!'); history.back();</script>";
        }
    }

    public function register()
    {
        require 'app/views/Register_views.php';
    }

    public function registerProcess()
    {
        $nama_kasir = trim($_POST['nama_kasir']);
        $username   = trim($_POST['username']);
        $password   = trim($_POST['password']);
        $role       = $_POST['role']; // admin atau kasir

        $userModel = new User();
        $userModel->register($nama_kasir, $username, $password, $role);

        echo "<script>
                alert('Akun berhasil dibuat!');
                window.location='index.php?action=login';
            </script>";
    }


    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        header("Location: index.php?action=login");
    }
}
