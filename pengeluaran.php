
<?php
require_once "auth.php";
require_once "database.php";
require_once "header.php";

$data = $conn->query("SELECT * FROM pengeluaran ORDER BY id DESC");
?>

<h2>Data Pengeluaran</h2>

<div class="form-box">
    <h3>Tambah Pengeluaran</h3>

    <form action="proses.php" method="POST">
        <input type="hidden" name="aksi" value="tambah_pengeluaran">

        <label>Keterangan</label>
        <input type="text" name="keterangan"
               placeholder="Contoh: Pembelian alat tulis"
               required>

        <label>Jumlah Pengeluaran</label>
        <input type="number" name="jumlah"
               min="1" placeholder="Jumlah uang" required>

        <label>Tanggal</label>
        <input type="date" name="tanggal"
               value="<?= date('Y-m-d') ?>" required>

        <button type="submit">Simpan Pengeluaran</button>
    </form>
</div>

<h3>Riwayat Pengeluaran</h3>

<div class="table-wrap">
<table>
    <tr>
        <th>No</th>
        <th>Keterangan</th>
        <th>Jumlah</th>
        <th>Tanggal</th>
        <th>Aksi</th>
    </tr>

    <?php $no=1; while($p=$data->fetch_assoc()): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($p['keterangan']) ?></td>
        <td>Rp <?= number_format($p['jumlah'],0,',','.') ?></td>
        <td><?= $p['tanggal'] ?></td>
        <td>
            <a class="hapus"
               onclick="return confirm('Hapus pengeluaran ini?')"
               href="proses.php?aksi=hapus_pengeluaran&id=<?= $p['id'] ?>">
               Hapus
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>

<?php require_once "footer.php"; ?>
