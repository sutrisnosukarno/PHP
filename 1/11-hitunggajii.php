<?php
$gaji_pokok = 5000000;
$tunjangan = 0.2 * $gaji_pokok;
$total_gaji = $gaji_pokok + $tunjangan;
$pajak = 0.1 * $total_gaji;
$gaji_bersih = $total_gaji - $pajak;

echo "Gaji Pokok: Rp " . number_format($gaji_pokok,0,',','.') . "<br>";
echo "Tunjangan: Rp " . number_format($tunjangan,0,',','.') . "<br>";
echo "Total Gaji: Rp " . number_format($total_gaji,0,',','.') . "<br>";
echo "Pajak: Rp " . number_format($pajak,0,',','.') . "<br>";
echo "Gaji Bersih: Rp " . number_format($gaji_bersih,0,',','.') . "<br>";
?>
