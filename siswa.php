
<?php
require_once "auth.php";
require_once "database.php";
require_once "header.php";

$edit = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM siswa WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

$data = $conn->query("SELECT * FROM siswa ORDER BY id DESC");
?>

<h2>Data Siswa</h2>

<div class="form-box">
    <h3><?= $edit ? "Edit Siswa" : "Tambah Siswa" ?></h3>

    <form action="proses.php" method="POST">
        <input type="hidden" name="aksi"
               value="<?= $edit ? 'edit_siswa' : 'tambah_siswa' ?>">

        <?php if ($edit): ?>
            <input type="hidden" name="id"
                   value="<?= $edit['id'] ?>">
        <?php endif; ?>

        <input type="text" name="nis"
               placeholder="NIS"
               value="<?= htmlspecialchars($edit['nis'] ?? '') ?>"
               required>

        <input type="text" name="nama"
               placeholder="Nama Siswa"
               value="<?= htmlspecialchars($edit['nama'] ?? '') ?>"
               required>

        <input type="text" name="kelas"
               placeholder="Kelas"
               value="<?= htmlspecialchars($edit['kelas'] ?? '') ?>"
               required>

        <input type="text" name="alamat"
               placeholder="Alamat"
               value="<?= htmlspecialchars($edit['alamat'] ?? '') ?>">

        <input type="text" name="no_hp"
               placeholder="Nomor HP"
               value="<?= htmlspecialchars($edit['no_hp'] ?? '') ?>">

        <button type="submit">
            <?= $edit ? "Simpan Perubahan" : "Tambah Siswa" ?>
        </button>

        <?php if ($edit): ?>
            <a href="siswa.php">Batal</a>
        <?php endif; ?>
    </form>
</div>

<h3>Daftar Siswa</h3>

<div class="table-wrap">
<table>
    <tr>
        <th>No</th>
        <th>NIS</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Alamat</th>
        <th>No HP</th>
        <th>Aksi</th>
    </tr>

    <?php $no=1; while ($row=$data->fetch_assoc()): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nis']) ?></td>
        <td><?= htmlspecialchars($row['nama']) ?></td>
        <td><?= htmlspecialchars($row['kelas']) ?></td>
        <td><?= htmlspecialchars($row['alamat']) ?></td>
        <td><?= htmlspecialchars($row['no_hp']) ?></td>
        <td>
            <a class="edit" href="siswa.php?edit=<?= $row['id'] ?>">Edit</a>

            <a class="hapus"
               onclick="return confirm('Hapus siswa ini?')"
               href="proses.php?aksi=hapus_siswa&id=<?= $row['id'] ?>">
               Hapus
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>

<?php require_once "footer.php"; ?>
