<?php
// Data siswa
$nama = "Andi";
$nilai_rata = 85;
$pendapatan_orangtua = 3500000; // dalam rupiah
$status_aktif = true; // true = masih aktif sekolah, false = sudah lulus

echo "<h2>Data Siswa</h2>";
echo "Nama: $nama <br>";
echo "Nilai Rata-rata: $nilai_rata <br>";
echo "Pendapatan Orang Tua: Rp " . number_format($pendapatan_orangtua, 0, ',', '.') . "<br>";
echo "Status Aktif: " . ($status_aktif ? "Aktif" : "Tidak Aktif") . "<br><br>";

// Operator perbandingan
echo "<h2>Hasil Perbandingan</h2>";

// 1. Apakah nilai memenuhi standar kelulusan? (>= 75)
echo "1. Nilai >= 75 : " . var_export($nilai_rata >= 75, true) . "<br>";

// 2. Apakah pendapatan orang tua kurang dari 4 juta? (< 4000000)
echo "2. Pendapatan < 4 juta : " . var_export($pendapatan_orangtua < 4000000, true) . "<br>";

// 3. Apakah status siswa masih aktif? (== true)
echo "3. Status aktif == true : " . var_export($status_aktif == true, true) . "<br>";

// 4. Apakah nilai sama persis dengan 85? (===)
echo "4. Nilai === 85 : " . var_export($nilai_rata === 85, true) . "<br>";

// 5. Apakah pendapatan orang tua tidak sama dengan 5000000? (!=)
echo "5. Pendapatan != 5000000 : " . var_export($pendapatan_orangtua != 5000000, true) . "<br>";

// 6. Apakah nilai lebih besar dari 90? (>)
echo "6. Nilai > 90 : " . var_export($nilai_rata > 90, true) . "<br>";

// 7. Apakah nilai kurang dari atau sama dengan 85? (<=)
echo "7. Nilai <= 85 : " . var_export($nilai_rata <= 85, true) . "<br>";

// 8. Keputusan beasiswa (syarat: nilai >= 75 DAN pendapatan < 4 juta DAN status aktif)
$beasiswa = ($nilai_rata >= 75) && ($pendapatan_orangtua < 4000000) && ($status_aktif === true);

echo "<h2>Keputusan</h2>";
echo $beasiswa ? "✅ Selamat, Anda lulus beasiswa!" : "❌ Maaf, Anda belum memenuhi syarat.";
?>
