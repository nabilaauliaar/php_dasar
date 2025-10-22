<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas PHP Dasar – Deret Angka</title>
</head>
<body>
    <h2>Tugas: Deret Angka dengan PHP</h2>

<h3>Deret a: 4 6 9 13 18 ? ?</h3>
<?php
$deretA = [4, 6, 9, 13, 18];
$selisih = 2;
for ($i = 0; $i < 2; $i++) {
    $selisih++;
    $deretA[] = end($deretA) + $selisih;
}
echo implode(" ", $deretA);
?>

<h3>Deret b: 2 2 3 3 4 ? ?</h3>
<?php
$deretB = [2, 2, 3, 3, 4, 4];
$deretB[] = 5;
$deretB[] = 5;
echo implode(" ", $deretB);
?>

<h3>Deret c: 1 9 2 10 3 ? ?</h3>
<?php
$angka1 = 1;
$angka2 = 9;
$deretC = [];
for ($i = 0; $i < 7; $i++) {
    $deretC[] = $angka1++;
    $deretC[] = $angka2++;
}
echo implode(" ", array_slice($deretC, 0, 7));
?>

</body>
</html>
