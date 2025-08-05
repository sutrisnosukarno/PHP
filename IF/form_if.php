<!DOCTYPE html>
<html>
<head>
    <title>Form Penilaian Siswa</title>
</head>
<body>
    <h2>Form Penilaian Siswa</h2>
    <form method="post" action="">
        <table>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" required></td>
            </tr>
            <tr>
                <td>Nilai</td>
                <td><input type="number" name="nilai" min="0" max="100" required></td>
            </tr>
            <tr>
                <td>Kehadiran</td>
                <td><input type="number" name="kehadiran" min="0" max="100" required></td>
            </tr>
            <tr>
                <td>
                    <input type="submit" name="submit" value="Cek Hasil">
                </td>
            </tr>
        </table>
    </form>
    <hr>

<?php
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $nilai = $_POST['nilai'];
    $kehadiran = $_POST['kehadiran'];

    echo "<h3>Hasil Penilaian</h3>";
    echo "Nama: $nama <br>";
    echo "Nilai: $nilai <br>";
    echo "Kehadiran: $kehadiran% <br>";

    // Nested IF
    if ($nilai >= 75) {
        if ($kehadiran >= 80) {
            echo "Status: <b>Lulus dengan kehadiran baik</b>";
        } else {
            echo "Status: <b>Lulus, tetapi kehadiran kurang</b>";
        }
    } else {
        echo "Status: <b>Tidak Lulus</b>";
    }
}
?>
</body>
</html>
