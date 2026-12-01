
<?php
require_once "auth.php";
require_once "database.php";
require_once "header.php";

$siswa = $conn->query("SELECT * FROM siswa ORDER BY nama ASC");

$data = $conn->query("
    SELECT pembayaran.*, siswa.nama, siswa.nis, siswa.kelas
    FROM pembayaran
    JOIN siswa ON pembayaran.siswa_id=siswa.id
    ORDER BY pembayaran.id DESC
");
?>

<h2>Pembayaran SPP</h2>

<div class="form-box">
    <h3>Input Pembayaran</h3>

    <form action="proses.php" method="POST">
        <input type="hidden" name="aksi" value="bayar">

        <label>Nama Siswa</label>
        <select name="siswa_id" required>
            <option value="">-- Pilih Siswa --</option>
            <?php while($s=$siswa->fetch_assoc()): ?>
            <option value="<?= $s['id'] ?>">
                <?= htmlspecialchars($s['nis']." - ".$s['nama']) ?>
            </option>
            <?php endwhile; ?>
        </select>

        <label>Bulan</label>
        <select name="bulan" required>
            <option value="">-- Pilih Bulan --</option>
            <?php
            $bulan = [
                'Januari','Februari','Maret','April',
                'Mei','Juni','Juli','Agustus',
                'September','Oktober','November','Desember'
            ];
            foreach($bulan as $b):
            ?>
                <option value="<?= $b ?>"><?= $b ?></option>
            <?php endforeach; ?>
        </select>

        <label>Tahun</label>
        <input type="number" name="tahun"
               value="<?= date('Y') ?>" required>

        <label>Jumlah Pembayaran</label>
        <input type="number" name="jumlah"
               min="1" placeholder="Contoh: 150000" required>

        <label>Tanggal Pembayaran</label>
        <input type="date" name="tanggal"
               value="<?= date('Y-m-d') ?>" required>

        <button type="submit">Simpan Pembayaran</button>
    </form>
</div>

<h3>Riwayat Pembayaran</h3>

<div class="table-wrap">
<table>
    <tr>
        <th>No</th>
        <th>NIS</th>
        <th>Nama Siswa</th>
        <th>Kelas</th>
        <th>Bulan</th>
        <th>Tahun</th>
        <th>Jumlah</th>
        <th>Tanggal</th>
    </tr>

    <?php $no=1; while($p=$data->fetch_assoc()): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($p['nis']) ?></td>
        <td><?= htmlspecialchars($p['nama']) ?></td>
        <td><?= htmlspecialchars($p['kelas']) ?></td>
        <td><?= htmlspecialchars($p['bulan']) ?></td>
        <td><?= $p['tahun'] ?></td>
        <td>Rp <?= number_format($p['jumlah'],0,',','.') ?></td>
        <td><?= $p['tanggal'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>
</div>

<?php require_once "footer.php"; ?>
