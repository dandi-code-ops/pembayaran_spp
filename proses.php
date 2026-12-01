
<?php
require_once "auth.php";
require_once "database.php";

// Tambah siswa
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['aksi'] ?? '') === 'tambah_siswa') {

    $nis = trim($_POST['nis']);
    $nama = trim($_POST['nama']);
    $kelas = trim($_POST['kelas']);
    $alamat = trim($_POST['alamat']);
    $no_hp = trim($_POST['no_hp']);

    $stmt = $conn->prepare(
        "INSERT INTO siswa (nis,nama,kelas,alamat,no_hp)
         VALUES (?,?,?,?,?)"
    );
    $stmt->bind_param("sssss", $nis,$nama,$kelas,$alamat,$no_hp);

    if (!$stmt->execute()) {
        die("Gagal menambahkan siswa. Pastikan NIS belum digunakan.");
    }

    header("Location: siswa.php");
    exit;
}

// Edit siswa
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['aksi'] ?? '') === 'edit_siswa') {

    $id = (int) $_POST['id'];
    $nis = trim($_POST['nis']);
    $nama = trim($_POST['nama']);
    $kelas = trim($_POST['kelas']);
    $alamat = trim($_POST['alamat']);
    $no_hp = trim($_POST['no_hp']);

    $stmt = $conn->prepare(
        "UPDATE siswa SET nis=?,nama=?,kelas=?,alamat=?,no_hp=?
         WHERE id=?"
    );
    $stmt->bind_param("sssssi",
        $nis,$nama,$kelas,$alamat,$no_hp,$id
    );
    $stmt->execute();

    header("Location: siswa.php");
    exit;
}

// Hapus siswa
if (isset($_GET['aksi']) &&
    $_GET['aksi'] === 'hapus_siswa') {

    $id = (int) $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM siswa WHERE id=?");
    $stmt->bind_param("i",$id);

    if (!$stmt->execute()) {
        die("Siswa tidak dapat dihapus karena memiliki riwayat pembayaran.");
    }

    header("Location: siswa.php");
    exit;
}

// Pembayaran SPP
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['aksi'] ?? '') === 'bayar') {

    $siswa_id = (int) $_POST['siswa_id'];
    $bulan = $_POST['bulan'];
    $tahun = (int) $_POST['tahun'];
    $jumlah = (float) $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    $stmt = $conn->prepare(
        "INSERT INTO pembayaran
        (siswa_id,bulan,tahun,jumlah,tanggal)
        VALUES (?,?,?,?,?)"
    );

    $stmt->bind_param(
        "isids",
        $siswa_id,$bulan,$tahun,$jumlah,$tanggal
    );

    if (!$stmt->execute()) {
        die("Pembayaran gagal disimpan.");
    }

    header("Location: pembayaran.php");
    exit;
}

// Tambah pengeluaran
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['aksi'] ?? '') === 'tambah_pengeluaran') {

    $keterangan = trim($_POST['keterangan']);
    $jumlah = (float) $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    $stmt = $conn->prepare(
        "INSERT INTO pengeluaran (keterangan,jumlah,tanggal)
         VALUES (?,?,?)"
    );

    $stmt->bind_param("sds",
        $keterangan,$jumlah,$tanggal
    );
    $stmt->execute();

    header("Location: pengeluaran.php");
    exit;
}

// Hapus pengeluaran
if (isset($_GET['aksi']) &&
    $_GET['aksi'] === 'hapus_pengeluaran') {

    $id = (int) $_GET['id'];

    $stmt = $conn->prepare(
        "DELETE FROM pengeluaran WHERE id=?"
    );
    $stmt->bind_param("i",$id);
    $stmt->execute();

    header("Location: pengeluaran.php");
    exit;
}

header("Location: dashboard.php");
exit;
?>
