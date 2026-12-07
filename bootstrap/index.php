
<?php
session_start(); // Memulai session

if (!isset($_SESSION['siswa'])) { // Mengecek apakah data siswa tersedia
    $_SESSION['siswa'] = []; // Membuat array kosong untuk data siswa
}

// $_SESSION['siswa'] = []; // Menghapus semua data siswa

if (isset($_POST['tambah'])) { // Mengecek apakah tombol tambah ditekan
    $nama = $_POST['nama']; // Mengambil nama siswa
    $mtk = (float) $_POST['mtk']; // Mengambil nilai matematika
    $bahasa = (float) $_POST['bahasa']; // Mengambil nilai bahasa
    $ipa = (float) $_POST['ipa']; // Mengambil nilai IPA
    $total = $mtk + $bahasa + $ipa; // Menghitung total nilai
    $rata = $total / 3; // Menghitung rata-rata nilai
    $status = $rata >= 70 ? 'Lulus' : 'Tidak Lulus'; // Menentukan status kelulusan

    $_SESSION['siswa'][] = [ // Menyimpan data siswa ke session
        'nama' => $nama, // Menyimpan nama siswa
        'mtk' => $mtk, // Menyimpan nilai matematika
        'bahasa' => $bahasa, // Menyimpan nilai bahasa
        'ipa' => $ipa, // Menyimpan nilai IPA
        'total' => $total, // Menyimpan total nilai
        'rata' => $rata, // Menyimpan rata-rata nilai
        'status' => $status // Menyimpan status kelulusan
    ]; // Mengakhiri penyimpanan data

    header("Location: index.php"); // Kembali ke halaman utama
    exit; // Menghentikan proses
}

$data = $_SESSION['siswa']; // Mengambil data seluruh siswa
$nilai = []; // Menyiapkan array untuk menyimpan semua nilai
$jumlahLulus = 0; // Menghitung jumlah siswa yang lulus

foreach ($data as $s) { // Mengulang setiap data siswa
    $nilai[] = $s['mtk']; // Menyimpan nilai matematika
    $nilai[] = $s['bahasa']; // Menyimpan nilai bahasa
    $nilai[] = $s['ipa']; // Menyimpan nilai IPA

    if ($s['status'] == 'Lulus') { // Mengecek status kelulusan
        $jumlahLulus++; // Menambah jumlah siswa yang lulus
    }
}

$terendah = count($nilai) > 0 ? min($nilai) : 0; // Mencari nilai terendah
$tertinggi = count($nilai) > 0 ? max($nilai) : 0; // Mencari nilai tertinggi
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Pengolahan Nilai Ujian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container-fluid px-4">

    <div class="text-center mt-3">
        <img src="logo.png" width="45" height="45" alt="Logo Sekolah">
        <h5 class="fw-bold mb-0 mt-1">Aplikasi Pengolahan Nilai Ujian</h5>
        <p class="fw-bold mb-0">SMK Negeri Tengaran</p>
        <small>Jl. Darun Na'im, Desa Karangduren, Kecamatan Tengaran, Kabupaten Semarang</small>
    </div>

    <hr class="border-dark border-2">

    <div class="row justify-content-center">
        <div class="col-md-3">
            <form method="POST">
                <label class="form-label small">Nama Siswa</label>
                <input type="text" name="nama" class="form-control form-control-sm mb-2" required>

                <label class="form-label small">Nilai Matematika</label>
                <input type="number" name="mtk" class="form-control form-control-sm mb-2" min="0" max="100" required>

                <label class="form-label small">Nilai Bahasa</label>
                <input type="number" name="bahasa" class="form-control form-control-sm mb-2" min="0" max="100" required>

                <label class="form-label small">Nilai IPA</label>
                <input type="number" name="ipa" class="form-control form-control-sm mb-2" min="0" max="100" required>

                <button type="submit" name="tambah" class="btn btn-success btn-sm mt-1">Tambah Data</button>
            </form>
        </div>
    </div>

    <h6 class="fw-bold mt-4">Daftar Nilai Siswa</h6>

    <div class="table-responsive">
        <table class="table table-bordered table-sm small text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Matematika</th>
                    <th>Bahasa</th>
                    <th>IPA</th>
                    <th>Total</th>
                    <th>Rata-rata</th>
                    <th>Keterangan</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $i => $s): // Mengulang data setiap siswa ?>
                <tr>
                    <td><?= $i + 1 // Menampilkan nomor siswa ?></td>
                    <td><?= htmlspecialchars($s['nama']) // Menampilkan nama siswa ?></td>
                    <td><?= $s['mtk'] // Menampilkan nilai matematika ?></td>
                    <td><?= $s['bahasa'] // Menampilkan nilai bahasa ?></td>
                    <td><?= $s['ipa'] // Menampilkan nilai IPA ?></td>
                    <td><?= $s['total'] // Menampilkan total nilai ?></td>
                    <td><?= number_format($s['rata'], 2) // Menampilkan rata-rata ?></td>
                    <td class="<?= $s['status'] == 'Lulus' ? 'text-success' : 'text-danger' // Menentukan warna status ?>">
                        <?= $s['status'] // Menampilkan status kelulusan ?>
                    </td>
                    <td>
                        <a href="detail.php?id=<?= $i // Mengirim nomor siswa ke halaman detail ?>">Detail</a>
                    </td>
                </tr>
                <?php endforeach; // Mengakhiri perulangan ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3 border rounded p-3 small">
        <p class="mb-1">Nilai Terendah: <b><?= $terendah // Menampilkan nilai terendah ?></b></p>
        <p class="mb-1">Nilai Tertinggi: <b><?= $tertinggi // Menampilkan nilai tertinggi ?></b></p>
        <p class="mb-0">Jumlah Siswa Lulus: <b><?= $jumlahLulus // Menampilkan jumlah siswa lulus ?> dari <?= count($data) // Menampilkan total siswa ?> orang</b></p>
    </div>

</body>
</html>
