<?php
// controllers/auth.php

// Cek jika session belum dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/user.php';
require_once __DIR__ . '/../utils/email_helper.php';

class auth {
    private $db;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
    }

    public function login($email, $password) {
        try {
            $this->user->email = $email;
            $this->user->password = $password;

            if($this->user->login()) {
                $_SESSION['user_id'] = $this->user->id;
                $_SESSION['user_email'] = $this->user->email;
                $_SESSION['user_name'] = $this->user->name;
                $_SESSION['user_role'] = $this->user->role;
                
                return array("success" => true, "message" => "Login berhasil.");
            } else {
                return array("success" => false, "message" => "Email atau password salah, atau akun belum aktif.");
            }
        } catch (Exception $e) {
            return array("success" => false, "message" => "Error: " . $e->getMessage());
        }
    }

    public function register($email, $password, $name) {
        $this->user->email = $email;
        $this->user->password = $password;
        $this->user->name = $name;

        // Cek apakah email sudah terdaftar
        if($this->user->emailExists()) {
            return array("success" => false, "message" => "Email sudah terdaftar.");
        }

        // Registrasi pengguna
        if($this->user->register()) {
            return array("success" => true, "message" => "Registrasi berhasil! Silakan cek email untuk aktivasi.");
        } else {
            return array("success" => false, "message" => "Registrasi gagal.");
        }
    }

    public function logout() {
        session_destroy();
        return array("success" => true, "message" => "Logout berhasil.");
    }

    public function requestPasswordReset($email) {
        $this->user->email = $email;

        if($this->user->requestPasswordReset()) {
            return array("success" => true, "message" => "Tautan reset password telah dikirim ke email Anda.");
        } else {
            return array("success" => false, "message" => "Email tidak ditemukan atau akun tidak aktif.");
        }
    }

    public function resetPassword($token, $new_password) {
        if($this->user->resetPassword($token, $new_password)) {
            return array("success" => true, "message" => "Password berhasil direset. Silakan login dengan password baru.");
        } else {
            return array("success" => false, "message" => "Token tidak valid atau sudah kadaluarsa.");
        }
    }

    public function activateAccount($token) {
        if($this->user->activateAccount($token)) {
            return array("success" => true, "message" => "Akun berhasil diaktifkan. Silakan login.");
        } else {
            return array("success" => false, "message" => "Token tidak valid atau sudah kadaluarsa.");
        }
    }
}
?>