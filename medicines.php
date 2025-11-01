<?php
include 'config.php';

// Tambah obat
if (isset($_POST['tambah'])) {
    $nama_obat = $_POST['nama_obat'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $stmt = $pdo->prepare("INSERT INTO medicines (nama_obat, deskripsi, harga) VALUES (?, ?, ?)");
    $stmt->execute([$nama_obat, $deskripsi, $harga]);
    header("Location: medicines.php");
}

// Edit obat
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama_obat = $_POST['nama_obat'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $stmt = $pdo->prepare("UPDATE medicines SET nama_obat=?, deskripsi=?, harga=? WHERE id=?");
    $stmt->execute([$nama_obat, $deskripsi, $harga, $id]);
    header("Location: medicines.php");
}

// Hapus obat
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $pdo->prepare("DELETE FROM medicines WHERE id=?");
    $stmt->execute([$id]);
    header("Location: medicines.php");
}

// Ambil data obat
$stmt = $pdo->query("SELECT * FROM medicines");
$medicines = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Obat</title>
    <style> /* Sama seperti sebelumnya */ </style>
</head>
<body>
    <h1>Manajemen Obat</h1>
    <a href="index.php">Kembali ke Dashboard</a>

    <!-- Form Tambah Obat -->
    <h2>Tambah Obat Baru</h2>
    <form method="POST">
        <input type="text" name="nama_obat" placeholder="Nama Obat" required><br>
        <textarea name="deskripsi" placeholder="Deskripsi"></textarea><br>
        <input type="number" step="0.01" name="harga" placeholder="Harga" required><br>
        <button type="submit" name="tambah">Tambah</button>
    </form>

    <!-- Daftar Obat -->
    <h2>Daftar Obat</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama Obat</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($medicines as $medicine): ?>
        <tr>
            <td><?= $medicine['id'] ?></td>
            <td><?= $medicine['nama_obat'] ?></td>
            <td><?= $medicine['deskripsi'] ?></td>
            <td>Rp <?= number_format($medicine['harga'], 2) ?></td>
            <td>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="id" value="<?= $medicine['id'] ?>">
                    <input type="text" name="nama_obat" value="<?= $medicine['nama_obat'] ?>" size="10">
                    <textarea name="deskripsi" rows="1" cols="20"><?= $medicine['deskripsi'] ?></textarea>
                    <input type="number" step="0.01" name="harga" value="<?= $medicine['harga'] ?>" size="5">
                    <button type="submit" name="edit">Edit</button>
                </form>
                <a href="?hapus=<?= $medicine['id'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>