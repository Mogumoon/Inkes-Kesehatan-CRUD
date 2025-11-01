<?php
include 'config.php';

// Tambah dokter
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $spesialisasi = $_POST['spesialisasi'];
    $nomor_hp = $_POST['nomor_hp'];
    $stmt = $pdo->prepare("INSERT INTO doctors (nama, spesialisasi, nomor_hp) VALUES (?, ?, ?)");
    $stmt->execute([$nama, $spesialisasi, $nomor_hp]);
    header("Location: doctors.php");
}

// Edit dokter
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $spesialisasi = $_POST['spesialisasi'];
    $nomor_hp = $_POST['nomor_hp'];
    $stmt = $pdo->prepare("UPDATE doctors SET nama=?, spesialisasi=?, nomor_hp=? WHERE id=?");
    $stmt->execute([$nama, $spesialisasi, $nomor_hp, $id]);
    header("Location: doctors.php");
}

// Hapus dokter
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $pdo->prepare("DELETE FROM doctors WHERE id=?");
    $stmt->execute([$id]);
    header("Location: doctors.php");
}

// Ambil data dokter
$stmt = $pdo->query("SELECT * FROM doctors");
$doctors = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Dokter</title>
    <style> /* Sama seperti patients.php */ </style>
</head>
<body>
    <h1>Manajemen Dokter</h1>
    <a href="index.php">Kembali ke Dashboard</a>

    <!-- Form Tambah Dokter -->
    <h2>Tambah Dokter Baru</h2>
    <form method="POST">
        <input type="text" name="nama" placeholder="Nama Dokter" required><br>
        <input type="text" name="spesialisasi" placeholder="Spesialisasi" required><br>
        <input type="text" name="nomor_hp" placeholder="Nomor HP"><br>
        <button type="submit" name="tambah">Tambah</button>
    </form>

    <!-- Daftar Dokter -->
    <h2>Daftar Dokter</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Spesialisasi</th>
            <th>Nomor HP</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($doctors as $doctor): ?>
        <tr>
            <td><?= $doctor['id'] ?></td>
            <td><?= $doctor['nama'] ?></td>
            <td><?= $doctor['spesialisasi'] ?></td>
            <td><?= $doctor['nomor_hp'] ?></td>
            <td>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="id" value="<?= $doctor['id'] ?>">
                    <input type="text" name="nama" value="<?= $doctor['nama'] ?>" size="10">
                    <input type="text" name="spesialisasi" value="<?= $doctor['spesialisasi'] ?>" size="15">
                    <input type="text" name="nomor_hp" value="<?= $doctor['nomor_hp'] ?>" size="10">
                    <button type="submit" name="edit">Edit</button>
                </form>
                <a href="?hapus=<?= $doctor['id'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>