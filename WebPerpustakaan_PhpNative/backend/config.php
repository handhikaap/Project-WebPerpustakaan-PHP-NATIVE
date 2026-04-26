<?php
// backend/config.php

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Ganti dengan username database Anda
define('DB_PASSWORD', ''); // Ganti dengan password database Anda
define('DB_NAME', 'db_perpustakaan'); // Ganti dengan nama database Anda

// Gunakan OOP untuk koneksi (sesuai permintaan)
class Database {
    public $conn;

    public function __construct() {
        // Gunakan mysqli
        $this->conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

        // Penanganan error koneksi database
        if ($this->conn->connect_error) {
            die("Koneksi Gagal: " . $this->conn->connect_error);
        }
    }

    // Fungsi untuk mendapatkan koneksi
    public function getConnection() {
        return $this->conn;
    }
}
?>