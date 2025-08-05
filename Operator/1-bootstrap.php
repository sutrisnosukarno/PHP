<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator Aritmatika PHP</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white text-center">
            <h3>Hasil Perhitungan Aritmatika</h3>
        </div>
        <div class="card-body">
            <?php
            $a = 5;
            $b = 3;

            $hasil = [
                "Penjumlahan" => $a + $b,
                "Pengurangan" => $a - $b,
                "Perkalian"   => $a * $b,
                "Pembagian"   => $a / $b,
                "Modulus"     => $a % $b,
                "Pangkat"     => $a ** $b
            ];
            ?>

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Operasi</th>
                        <th>Hasil</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($hasil as $operasi => $nilai): ?>
                        <tr>
                            <td><?= $operasi; ?></td>
                            <td><?= $nilai; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer text-muted text-center">
            Dibuat dengan PHP & Bootstrap
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
