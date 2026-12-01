
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_spp";

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS $db");
$conn->select_db($db);
$conn->set_charset("utf8mb4");

// Tabel admin
$conn->query("CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)");

// Tabel siswa
$conn->query("CREATE TABLE IF NOT EXISTS siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(50) NOT NULL,
    alamat TEXT,
    no_hp VARCHAR(20)
)");

// Tabel pembayaran
$conn->query("CREATE TABLE IF NOT EXISTS pembayaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT NOT NULL,
    bulan VARCHAR(20) NOT NULL,
    tahun INT NOT NULL,
    jumlah DECIMAL(12,2) NOT NULL,
    tanggal DATE NOT NULL,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id)
        ON DELETE RESTRICT
)");

// Tabel pengeluaran
$conn->query("CREATE TABLE IF NOT EXISTS pengeluaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    keterangan VARCHAR(255) NOT NULL,
    jumlah DECIMAL(12,2) NOT NULL,
    tanggal DATE NOT NULL
)");

// Admin default
$username = "admin";
$cek = $conn->prepare("SELECT id FROM admin WHERE username = ?");
$cek->bind_param("s", $username);
$cek->execute();
$result = $cek->get_result();

if ($result->num_rows == 0) {
    $password = password_hash("admin123", PASSWORD_DEFAULT);
    $stmt = $conn->prepare(
        "INSERT INTO admin (username, password) VALUES (?, ?)"
    );
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
}
?>
