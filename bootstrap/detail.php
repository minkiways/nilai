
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container-fluid px-4">

    <h6 class="fw-bold mt-4">Detail Nilai Siswa</h6>

    <div class="table-responsive">
        <table class="table table-bordered table-sm small text-center align-middle">
            <thead class="table-light">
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
                    <td class="<?= $s['status'] == 'Lulus' ? 'text-success' : 'text-danger' // Menentukan warna status ?>">
                        <?= $s['status'] // Menampilkan status kelulusan ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>

</body>
</html>
