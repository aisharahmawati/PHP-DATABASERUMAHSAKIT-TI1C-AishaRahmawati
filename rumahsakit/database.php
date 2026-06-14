<?php
class Database {
    // Properti untuk menyimpan kredensial database
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "db_rumahsakit";
    public $conn;

    // Constructor otomatis berjalan saat objek dibuat
    public function __construct() {
        // Membuat koneksi menggunakan objek MySQLi (OOP)
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->dbname);

        // Memeriksa apakah terjadi kesalahan koneksi
        if ($this->conn->connect_error) {
            die("Koneksi database gagal: " . $this->conn->connect_error);
        }

        // Pesan sukses jika berhasil terhubung
        echo "Koneksi Berhasil! Sukses terhubung ke database: " . $this->dbname . "<br>";
    }
}

// Contoh Cara Penggunaan / Pengujian:
// Untuk mengetes apakah kode ini berjalan, cukup hapus tanda komentar (//) di bawah ini:
$db = new Database();
?>