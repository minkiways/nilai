
<?php
session_start(); // Memulai session

$id = (int) ($_GET['id'] ?? -1); // Mengambil nomor siswa dari URL

if (!isset($_SESSION['siswa'][$id])) { // Mengecek apakah data siswa tersedia
    header("Location: index.php"); // Kembali ke halaman utama
    exit; // Menghentikan proses
}

$s = $_SESSION['siswa'][$id]; // Mengambil data siswa berdasarkan nomor
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Nilai Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h3>Detail Nilai Siswa</h3>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Matematika</th>
                <th>Bahasa</th>
                <th>IPA</th>
                <th>Total</th>
                <th>Rata-rata</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= htmlspecialchars($s['nama']) // Menampilkan nama siswa ?></td>
                <td><?= $s['mtk'] // Menampilkan nilai matematika ?></td>
                <td><?= $s['bahasa'] // Menampilkan nilai bahasa ?></td>
                <td><?= $s['ipa'] // Menampilkan nilai IPA ?></td>
                <td><?= $s['total'] // Menampilkan total nilai ?></td>
                <td><?= number_format($s['rata'], 2) // Menampilkan rata-rata ?></td>
                <td class="<?= $s['status'] == 'Lulus' ? 'lulus' : 'tidak-lulus' // Menentukan warna status ?>">
                    <?= $s['status'] // Menampilkan status kelulusan ?>
                </td>
            </tr>
        </tbody>
    </table>

    <p><a href="index.php">Kembali</a></p>

</body>
</html>