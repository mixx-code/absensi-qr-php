<?php
session_start();

class Database
{
    private $host = "localhost";
    private $db_name = "smkp_aero_dirgantara";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection()
    {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $exception) {
            error_log("Database connection error: " . $exception->getMessage());
        }
        return $this->conn;
    }
}

// Konfigurasi QR Code
define('QR_CODE_DIR', 'qrcodes/');
define('QR_CODE_VALIDITY', 300); // 5 menit dalam detik

// Tambahkan di config.php setelah definisi QR_CODE_VALIDITY
define('MAX_FILE_SIZE', 2 * 1024 * 1024); // 2MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif']);


// Buat folder qrcodes jika belum ada
if (!is_dir(QR_CODE_DIR)) {
    mkdir(QR_CODE_DIR, 0777, true);
}

// Fungsi untuk mendapatkan koneksi database
function getDBConnection()
{
    $database = new Database();
    return $database->getConnection();
}
