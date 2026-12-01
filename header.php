
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Pembayaran SPP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topbar">
    <h2>APLIKASI SPP</h2>
    <div>Admin: <?= htmlspecialchars($_SESSION['admin'] ?? '') ?></div>
</header>

<div class="container">
    <aside class="sidebar">
        <h3>MENU UTAMA</h3>
        <a href="dashboard.php">Dashboard</a>
        <a href="siswa.php">Data Siswa</a>
        <a href="pembayaran.php">Pembayaran SPP</a>
        <a href="pengeluaran.php">Pengeluaran</a>
        <a href="laporan.php">Laporan</a>
        <a href="logout.php"
           onclick="return confirm('Yakin ingin keluar?')">Logout</a>
    </aside>

    <main class="content">
