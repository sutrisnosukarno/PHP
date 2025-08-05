<?php
// Nilai awal untuk contoh
$a = 10; $b = 3;
$x = 5;
$p = 7; $q = "7";

// Untuk increment & decrement, harus dipisah karena tidak bisa langsung di array
$tmp = 5; $preInc = ++$tmp;
$tmp = 5; $postInc = $tmp++; $postIncAfter = $tmp;
$tmp = 5; $preDec = --$tmp;
$tmp = 5; $postDec = $tmp--; $postDecAfter = $tmp;

// Untuk string .=
$tmpStr = "Hello"; $concatEqual = ($tmpStr .= " PHP");

// Data operator dalam array
$operators = [
    // Aritmatika
    ["Aritmatika", "+", "Penjumlahan", "\$a + \$b", ($a + $b)],
    ["Aritmatika", "-", "Pengurangan", "\$a - \$b", ($a - $b)],
    ["Aritmatika", "*", "Perkalian", "\$a * \$b", ($a * $b)],
    ["Aritmatika", "/", "Pembagian", "\$a / \$b", ($a / $b)],
    ["Aritmatika", "%", "Sisa Bagi", "\$a % \$b", ($a % $b)],
    ["Aritmatika", "**", "Pangkat", "\$a ** \$b", ($a ** $b)],

    // Penugasan
    ["Penugasan", "=", "Memberi nilai", "\$x = 5", ($x = 5)],
    ["Penugasan", "+=", "Menambah nilai", "\$x += 3", ($x += 3)],
    ["Penugasan", "-=", "Mengurangi nilai", "\$x -= 2", ($x -= 2)],
    ["Penugasan", "*=", "Mengalikan nilai", "\$x *= 2", ($x *= 2)],
    ["Penugasan", "/=", "Membagi nilai", "\$x /= 3", ($x /= 3)],
    ["Penugasan", "%=", "Sisa bagi nilai", "\$x %= 2", ($x %= 2)],

    // Perbandingan
    ["Perbandingan", "==", "Sama nilai", "\$p == \$q", var_export($p == $q, true)],
    ["Perbandingan", "===", "Sama nilai & tipe", "\$p === \$q", var_export($p === $q, true)],
    ["Perbandingan", "!=", "Tidak sama nilai", "\$p != \$q", var_export($p != $q, true)],
    ["Perbandingan", "<>", "Tidak sama nilai", "\$p <> \$q", var_export($p <> $q, true)],
    ["Perbandingan", "!==", "Tidak sama nilai & tipe", "\$p !== \$q", var_export($p !== $q, true)],
    ["Perbandingan", ">", "Lebih besar", "\$p > 5", var_export($p > 5, true)],
    ["Perbandingan", "<", "Lebih kecil", "\$p < 10", var_export($p < 10, true)],
    ["Perbandingan", ">=", "Lebih besar/sama", "\$p >= 7", var_export($p >= 7, true)],
    ["Perbandingan", "<=", "Lebih kecil/sama", "\$p <= 8", var_export($p <= 8, true)],

    // Logika
    ["Logika", "&&", "AND - benar jika keduanya benar", "true && false", var_export(true && false, true)],
    ["Logika", "||", "OR - benar jika salah satu benar", "true || false", var_export(true || false, true)],
    ["Logika", "!", "NOT - membalik logika", "!true", var_export(!true, true)],
    ["Logika", "xor", "XOR - benar jika salah satunya benar", "true xor false", var_export(true xor false, true)],

    // Increment & Decrement
    ["Increment", "++\$a", "Pre-Increment", "\$a=5; ++\$a", $preInc],
    ["Increment", "\$a++", "Post-Increment", "\$a=5; \$a++", "$postInc (setelahnya: $postIncAfter)"],
    ["Decrement", "--\$a", "Pre-Decrement", "\$a=5; --\$a", $preDec],
    ["Decrement", "\$a--", "Post-Decrement", "\$a=5; \$a--", "$postDec (setelahnya: $postDecAfter)"],

    // String
    ["String", ".", "Menggabungkan string", "'Hello' . ' World'", ("Hello" . " World")],
    ["String", ".=", "Menambahkan string", "\$str='Hello'; \$str .= ' PHP'", $concatEqual],

    // Bitwise
    ["Bitwise", "&", "AND bit", "6 & 3", (6 & 3)],
    ["Bitwise", "|", "OR bit", "6 | 3", (6 | 3)],
    ["Bitwise", "^", "XOR bit", "6 ^ 3", (6 ^ 3)],
    ["Bitwise", "~", "NOT bit", "~6", (~6)],
    ["Bitwise", "<<", "Geser kiri", "6 << 1", (6 << 1)],
    ["Bitwise", ">>", "Geser kanan", "6 >> 1", (6 >> 1)],

    // Ternary
    ["Ternary", "?:", "Singkat if-else", "(\$n>=70)?'Lulus':'Tidak'", ((75 >= 70) ? "Lulus" : "Tidak")],

    // Null Coalescing
    ["Null Coalescing", "??", "Nilai default jika null", "\$x ?? 'Kosong'", (null ?? "Kosong")]
];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tabel Operator PHP Lengkap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h1 class="mb-4">Tabel Lengkap Semua Operator PHP</h1>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Kategori</th>
                <th>Operator</th>
                <th>Keterangan</th>
                <th>Contoh</th>
                <th>Hasil</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($operators as $op): ?>
                <tr>
                    <td><?= $op[0] ?></td>
                    <td><code><?= htmlspecialchars($op[1]) ?></code></td>
                    <td><?= $op[2] ?></td>
                    <td><code><?= htmlspecialchars($op[3]) ?></code></td>
                    <td><?= is_bool($op[4]) ? var_export($op[4], true) : $op[4] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
