<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan6_4 - Percabangan</title>
</head>
<body>
    <h2>Latihan6_4 - Percabangan</h2>

    <?php
    $a = 5;
    $b = 7;

    echo "\$a = $a <br>";
    echo "\$b = $b <br><br>";

    if ($a == $b) {
        echo "$a sama dengan $b";
    } elseif ($a > $b) {
        echo "$a lebih besar dari $b";
    } else {
        echo "$a lebih kecil dari $b";
    }
    ?>
</body>
</html>
