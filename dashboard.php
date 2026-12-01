
<?php

require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/database.php";
require_once __DIR__ . "/header.php";


$siswa = $conn->query("SELECT COUNT(*) AS total FROM siswa")->fetch_assoc()['total'];

$pembayaran = $conn->query(
    "SELECT COALESCE(SUM(jumlah),0) AS total FROM pembayaran"
)->fetch_assoc()['total'];

$pengeluaran = $conn->query(
    "SELECT COALESCE(SUM(jumlah),0) AS total FROM pengeluaran"
)->fetch_assoc()['total'];

$saldo = $pembayaran - $pengeluaran;
?>

<h2>Dashboard</h2>
<p>Selamat datang di aplikasi pembayaran SPP.</p>

<div class="cards">
    <div class="card">
        <h3>Total Siswa</h3>
        <h2><?= $siswa ?></h2>
    </div>

    <div class="card">
        <h3>Total Pembayaran</h3>
        <h2>Rp <?= number_format($pembayaran,0,',','.') ?></h2>
    </div>

    <div class="card">
        <h3>Total Pengeluaran</h3>
        <h2>Rp <?= number_format($pengeluaran,0,',','.') ?></h2>
    </div>

    <div class="card">
        <h3>Saldo</h3>
        <h2>Rp <?= number_format($saldo,0,',','.') ?></h2>
    </div>
</div>

<h3>Menu Cepat</h3>
<div class="quick-menu">
    <a href="siswa.php">Kelola Data Siswa</a>
    <a href="pembayaran.php">Input Pembayaran</a>
    <a href="pengeluaran.php">Input Pengeluaran</a>
    <a href="laporan.php">Lihat Laporan</a>
</div>

<?php require_once "footer.php"; ?>
