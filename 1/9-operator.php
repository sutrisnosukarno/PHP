<?php
echo "<h2>1. Operator Aritmatika</h2>";
$a = 10;
$b = 3;
echo "a = $a, b = $b<br>";
echo "Penjumlahan: a + b = " . ($a + $b) . "<br>";
echo "Pengurangan: a - b = " . ($a - $b) . "<br>";
echo "Perkalian: a * b = " . ($a * $b) . "<br>";
echo "Pembagian: a / b = " . ($a / $b) . "<br>";
echo "Modulus: a % b = " . ($a % $b) . "<br>";
echo "Pangkat: a ** b = " . ($a ** $b) . "<br>";

echo "<h2>2. Operator Penugasan</h2>";
$x = 5;
echo "x = $x<br>";
$x += 2; echo "x += 2 → $x<br>";
$x -= 1; echo "x -= 1 → $x<br>";
$x *= 3; echo "x *= 3 → $x<br>";
$x /= 2; echo "x /= 2 → $x<br>";
$x %= 3; echo "x %= 3 → $x<br>";

echo "<h2>3. Operator Perbandingan</h2>";
$p = 7; $q = "7";
echo "p = $p, q = \"$q\"<br>";
var_dump($p == $q); echo " (p == q)<br>";
var_dump($p === $q); echo " (p === q)<br>";
var_dump($p != $q); echo " (p != q)<br>";
var_dump($p <> $q); echo " (p <> q)<br>";
var_dump($p !== $q); echo " (p !== q)<br>";
var_dump($p > 5); echo " (p > 5)<br>";
var_dump($p < 10); echo " (p < 10)<br>";
var_dump($p >= 7); echo " (p >= 7)<br>";
var_dump($p <= 8); echo " (p <= 8)<br>";

echo "<h2>4. Operator Logika</h2>";
$val1 = true; $val2 = false;
var_dump($val1 && $val2); echo " (AND)<br>";
var_dump($val1 || $val2); echo " (OR)<br>";
var_dump(!$val1); echo " (NOT)<br>";
var_dump($val1 xor $val2); echo " (XOR)<br>";

echo "<h2>5. Operator Increment & Decrement</h2>";
$num = 5;
echo "Awal: $num<br>";
echo "Pre-Increment: " . (++$num) . "<br>";
echo "Post-Increment: " . ($num++) . " (setelahnya: $num)<br>";
echo "Pre-Decrement: " . (--$num) . "<br>";
echo "Post-Decrement: " . ($num--) . " (setelahnya: $num)<br>";

echo "<h2>6. Operator String</h2>";
$str1 = "Hello";
$str2 = "World";
echo "Gabung: " . ($str1 . " " . $str2) . "<br>";
$str1 .= " PHP";
echo "Setelah .= : $str1<br>";

echo "<h2>7. Operator Array</h2>";
$arr1 = array("a" => "apel", "b" => "jeruk");
$arr2 = array("c" => "mangga", "d" => "pisang");
print_r($arr1 + $arr2); echo " (Union)<br>";
var_dump($arr1 == $arr2); echo " (Sama nilai)<br>";
var_dump($arr1 === $arr2); echo " (Sama nilai & tipe)<br>";
var_dump($arr1 != $arr2); echo " (Tidak sama nilai)<br>";
var_dump($arr1 <> $arr2); echo " (Tidak sama nilai)<br>";
var_dump($arr1 !== $arr2); echo " (Tidak sama nilai & tipe)<br>";

echo "<h2>8. Operator Bitwise</h2>";
$m = 6; // 110
$n = 3; // 011
echo "m = $m, n = $n<br>";
echo "AND: " . ($m & $n) . "<br>";
echo "OR: " . ($m | $n) . "<br>";
echo "XOR: " . ($m ^ $n) . "<br>";
echo "NOT m: " . (~$m) . "<br>";
echo "Shift Left m<<1: " . ($m << 1) . "<br>";
echo "Shift Right m>>1: " . ($m >> 1) . "<br>";

echo "<h2>9. Operator Ternary</h2>";
$nilai = 75;
echo ($nilai >= 70) ? "Lulus" : "Tidak Lulus";

echo "<h2>10. Operator Null Coalescing</h2>";
$test = null;
echo $test ?? "Data tidak ada";
?>
