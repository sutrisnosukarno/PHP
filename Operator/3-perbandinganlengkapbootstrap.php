<?php
// Data siswa
$nama = "Andi";
$nilai_rata = 85;
$pendapatan_orangtua = 3500000; // dalam rupiah
$status_aktif = true; // true = masih aktif sekolah, false = sudah lulus

// Keputusan beasiswa
$beasiswa = ($nilai_rata >= 75) && ($pendapatan_orangtua < 4000000) && ($status_aktif === true);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Studi Kasus Operator Perbandingan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h3>Studi Kasus: Operator Perbandingan di PHP</h3>
        </div>
        <div class="card-body">

            <!-- Data Siswa -->
            <h4>Data Siswa</h4>
            <table class="table table-bordered table-striped">
                <tr>
                    <th>Nama</th>
                    <td><?= $nama ?></td>
                </tr>
                <tr>
                    <th>Nilai Rata-rata</th>
                    <td><?= $nilai_rata ?></td>
                </tr>
                <tr>
                    <th>Pendapatan Orang Tua</th>
                    <td>Rp <?= number_format($pendapatan_orangtua, 0, ',', '.') ?></td>
                </tr>
                <tr>
                    <th>Status Aktif</th>
                    <td><?= $status_aktif ? "Aktif" : "Tidak Aktif" ?></td>
                </tr>
            </table>

            <!-- Hasil Perbandingan -->
            <h4>Hasil Perbandingan</h4>
            <ul class="list-group mb-3">
                <li class="list-group-item">Nilai >= 75 : <strong><?= var_export($nilai_rata >= 75, true) ?></strong></li>
                <li class="list-group-item">Pendapatan < 4 juta : <strong><?= var_export($pendapatan_orangtua < 4000000, true) ?></strong></li>
                <li class="list-group-item">Status aktif == true : <strong><?= var_export($status_aktif == true, true) ?></strong></li>
                <li class="list-group-item">Nilai === 85 : <strong><?= var_export($nilai_rata === 85, true) ?></strong></li>
                <li class="list-group-item">Pendapatan != 5000000 : <strong><?= var_export($pendapatan_orangtua != 5000000, true) ?></strong></li>
                <li class="list-group-item">Nilai > 90 : <strong><?= var_export($nilai_rata > 90, true) ?></strong></li>
                <li class="list-group-item">Nilai <= 85 : <strong><?= var_export($nilai_rata <= 85, true) ?></strong></li>
            </ul>

            <!-- Keputusan -->
            <h4>Keputusan</h4>
            <?php if ($beasiswa): ?>
                <div class="alert alert-success">
                    ✅ Selamat, Anda lulus beasiswa!
                </div>
            <?php else: ?>
                <div class="alert alert-danger">
                    ❌ Maaf, Anda belum memenuhi syarat beasiswa.
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

</body>
</html>
