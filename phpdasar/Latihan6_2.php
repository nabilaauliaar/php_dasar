<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan6_2 - Variabel dan Operator Penugasan</title>
</head>
<body>
    <h2>Latihan6_2 - Variabel dan Operator Penugasan</h2>

    <?php
    $b = 4 != 4;
    $c = 3 + 7 == 10;

    $a = ($b and $c);
    echo "\$a = $a <br>";

    $a = ($b or $c);
    echo "\$a = $a <br>";

    $a = ($b xor $c);
    echo "\$a = $a <br>";

    $a = (!$b or $c);
    echo "\$a = $a <br>";

    $a = ($b && $c);
    echo "\$a = $a <br>";

    $a = ($b || $c);
    echo "\$a = $a <br>";
    ?>
</body>
</html>
