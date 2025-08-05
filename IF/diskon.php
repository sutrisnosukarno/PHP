<?php
$totalBelanja = 250000;

if ($totalBelanja >= 500000) {
    $diskon = 0.2; // 20%
} elseif ($totalBelanja >= 250000) {
    $diskon = 0.1; // 10%
} else {
    $diskon = 0;
}

echo "Total Belanja: Rp$totalBelanja<br>";
echo "Diskon: " . ($diskon * 100) . "%<br>";
echo "Total Bayar: Rp" . ($totalBelanja - ($totalBelanja * $diskon));
?>
