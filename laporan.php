
<?php
require_once "auth.php";
require_once "database.php";
require_once "header.php";

$pembayaran = $conn->query("
    SELECT p.*, s.nama, s.nis
    FROM pembayaran p
    JOIN siswa s ON p.siswa_id=s.id
    ORDER BY p.tanggal DESC
");

$pengeluaran = $conn->query("
    SELECT * FROM pengeluaran
    ORDER BY tanggal DESC
");

$total_bayar = $conn->query(
    "SELECT COALESCE(SUM(jumlah),0) AS total FROM pembayaran"
)->fetch_assoc()['total'];

$total_keluar = $conn->query(
    "SELECT COALESCE(SUM(jumlah),0) AS total FROM pengeluaran"
)->fetch_assoc()['total'];

$saldo = $total_bayar - $total_keluar;
?>

<h2>Laporan Keuangan</h2>

<div class="cards">
    <div class="card">
        <h3>Total Pemasukan</h3>
        <h2>Rp <?= number_format($total_bayar,0,',','.') ?></h2>
    </div>

    <div class="card">
        <h3>Total Pengeluaran</h3>
        <h2>Rp <?= number_format($total_keluar,0,',','.') ?></h2>
    </div>

    <div class="card">
        <h3>Saldo Akhir</h3>
        <h2>Rp <?= number_format($saldo,0,',','.') ?></h2>
    </div>
</div>

<button onclick="window.print()" class="print-button">
    Cetak Laporan
</button>

<h3>Laporan Pembayaran SPP</h3>

<div class="table-wrap">
<table>
    <tr>
        <th>No</th>
        <th>NIS</th>
        <th>Nama Siswa</th>
        <th>Bulan</th>
        <th>Tahun</th>
        <th>Jumlah</th>
        <th>Tanggal</th>
    </tr>

    <?php $no=1; while($p=$pembayaran->fetch_assoc()): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($p['nis']) ?></td>
        <td><?= htmlspecialchars($p['nama']) ?></td>
        <td><?= htmlspecialchars($p['bulan']) ?></td>
        <td><?= $p['tahun'] ?></td>
        <td>Rp <?= number_format($p['jumlah'],0,',','.') ?></td>
        <td><?= $p['tanggal'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>
</div>

<h3>Laporan Pengeluaran</h3>

<div class="table-wrap">
<table>
    <tr>
        <th>No</th>
        <th>Keterangan</th>
        <th>Jumlah</th>
        <th>Tanggal</th>
    </tr>

    <?php $no=1; while($p=$pengeluaran->fetch_assoc()): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($p['keterangan']) ?></td>
        <td>Rp <?= number_format($p['jumlah'],0,',','.') ?></td>
        <td><?= $p['tanggal'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>
</div>

<?php require_once "footer.php"; ?>
