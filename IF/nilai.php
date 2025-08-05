<?php
$nilai = 82;
$kehadiran = 70;

if ($nilai >= 75 && $kehadiran >= 80) {
    echo "Lulus";
} elseif ($nilai >= 75 && $kehadiran < 80) {
    echo "Lulus Bersyarat (Kehadiran kurang)";
} else {
    echo "Tidak Lulus";
}
?>
