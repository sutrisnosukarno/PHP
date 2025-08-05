<?php
// Perhitungan gaji
$gaji_pokok = 5000000;
$tunjangan = 0.2 * $gaji_pokok;
$total_gaji = $gaji_pokok + $tunjangan;
$pajak = 0.1 * $total_gaji;
$gaji_bersih = $total_gaji - $pajak;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perhitungan Gaji</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Perhitungan Gaji Karyawan</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>Gaji Pokok</th>
                        <td>Rp <?= number_format($gaji_pokok,0,',','.') ?></td>
                    </tr>
                    <tr>
                        <th>Tunjangan (20%)</th>
                        <td>Rp <?= number_format($tunjangan,0,',','.') ?></td>
                    </tr>
                    <tr>
                        <th>Total Gaji</th>
                        <td>Rp <?= number_format($total_gaji,0,',','.') ?></td>
                    </tr>
                    <tr>
                        <th>Pajak (10%)</th>
                        <td>Rp <?= number_format($pajak,0,',','.') ?></td>
                    </tr>
                    <tr class="table-success">
                        <th>Gaji Bersih</th>
                        <td><strong>Rp <?= number_format($gaji_bersih,0,',','.') ?></strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
