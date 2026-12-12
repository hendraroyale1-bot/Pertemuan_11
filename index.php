<?php

require_once 'Database.php';
require_once 'BukuRepository.php';

$db = (new Database())->getConnection();
$repo = new BukuRepository($db);

// Proses tambah buku saat form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isbn = trim($_POST['isbn'] ?? '');
    $judul = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $tahun = (int) ($_POST['tahun'] ?? 0);

    if ($isbn !== '' && $judul !== '' && $penulis !== '' && $tahun > 0) {
        $repo->tambah($isbn, $judul, $penulis, $tahun);
        header('Location: index.php');
        exit;
    }
}

// Proses hapus buku jika ada parameter ?hapus=id
if (isset($_GET['hapus'])) {
    $repo->hapus((int) $_GET['hapus']);
    header('Location: index.php');
    exit;
}

$daftarBuku = $repo->semua();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Buku Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 750px; margin: 30px auto; padding: 0 15px; }
        form { background: #f4f4f4; padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        input { display: block; width: 100%; padding: 8px; margin: 6px 0 12px; box-sizing: border-box; }
        button { padding: 8px 16px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>

    <h2>Tambah Data Buku</h2>
    <form method="POST">
        <label>ISBN</label>
        <input type="text" name="isbn" placeholder="Contoh: 978-602-03-1234-5" required>

        <label>Judul Buku</label>
        <input type="text" name="judul" placeholder="Masukkan judul buku" required>

        <label>Penulis</label>
        <input type="text" name="penulis" placeholder="Masukkan nama penulis" required>

        <label>Tahun Terbit</label>
        <input type="number" name="tahun" placeholder="Contoh: 2023" required>

        <button type="submit">Simpan Buku</button>
    </form>

    <h2>Daftar Buku Perpustakaan</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ISBN</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Tahun</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftarBuku as $i => $b): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($b['isbn']) ?></td>
                <td><?= htmlspecialchars($b['judul']) ?></td>
                <td><?= htmlspecialchars($b['penulis']) ?></td>
                <td><?= htmlspecialchars($b['tahun']) ?></td>
                <td>
                    <a href="?hapus=<?= $b['id'] ?>" onclick="return confirm('Hapus buku ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>