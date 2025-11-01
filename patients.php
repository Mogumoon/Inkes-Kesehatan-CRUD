<?php
include 'config.php';

// Tambah pasien
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $umur = $_POST['umur'];
    $alamat = $_POST['alamat'];
    $stmt = $pdo->prepare("INSERT INTO patients (nama, umur, alamat) VALUES (?, ?, ?)");
    $stmt->execute([$nama, $umur, $alamat]);
    header("Location: patients.php");
}

// Edit pasien
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $umur = $_POST['umur'];
    $alamat = $_POST['alamat'];
    $stmt = $pdo->prepare("UPDATE patients SET nama=?, umur=?, alamat=? WHERE id=?");
    $stmt->execute([$nama, $umur, $alamat, $id]);
    header("Location: patients.php");
}

// Hapus pasien
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $pdo->prepare("DELETE FROM patients WHERE id=?");
    $stmt->execute([$id]);
    header("Location: patients.php");
}

// Ambil data pasien
$stmt = $pdo->query("SELECT * FROM patients");
$patients = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Pasien</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        form { margin-bottom: 20px; }
        input, textarea { margin: 5px; padding: 5px; }
        button { padding: 5px 10px; background: #4CAF50; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Manajemen Pasien</h1>
    <a href="index.php">Kembali ke Dashboard</a>

    <!-- Form Tambah Pasien -->
    <h2>Tambah Pasien Baru</h2>
    <form method="POST">
        <input type="text" name="nama" placeholder="Nama Pasien" required><br>
        <input type="number" name="umur" placeholder="Umur" required><br>
        <textarea name="alamat" placeholder="Alamat"></textarea><br>
        <button type="submit" name="tambah">Tambah</button>
    </form>

    <!-- Daftar Pasien -->
    <h2>Daftar Pasien</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Umur</th>
            <th>Alamat</th>
            <th>Tanggal Daftar</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($patients as $patient): ?>
        <tr>
            <td><?= $patient['id'] ?></td>
            <td><?= $patient['nama'] ?></td>
            <td><?= $patient['umur'] ?></td>
            <td><?= $patient['alamat'] ?></td>
            <td><?= $patient['tanggal_daftar'] ?></td>
            <td>
                <!-- Form Edit (inline sederhana) -->
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="id" value="<?= $patient['id'] ?>">
                    <input type="text" name="nama" value="<?= $patient['nama'] ?>" size="10">
                    <input type="number" name="umur" value="<?= $patient['umur'] ?>" size="5">
                    <textarea name="alamat" rows="1" cols="20"><?= $patient['alamat'] ?></textarea>
                    <button type="submit" name="edit">Edit</button>
                </form>
                <a href="?hapus=<?= $patient['id'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>