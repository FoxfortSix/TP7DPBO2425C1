<?php
/**
 * File: config/database.php
 * Kelas untuk mengatur koneksi database menggunakan PDO.
 * Digunakan oleh semua class di folder /class.
 */

class Database {
    private $host = "localhost";      // Host database
    private $db_name = "toko_elektronik_db"; // Nama database
    private $username = "root";       // Username default XAMPP
    private $password = "";           // Password (kosong untuk default XAMPP)
    public $conn;                     // Menyimpan objek koneksi PDO

    // Fungsi koneksi database
    public function getConnection() {
        $this->conn = null;

        try {
            // Membuat koneksi PDO
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );

            // Mengatur mode error PDO
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $exception) {
            echo "Koneksi gagal: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>