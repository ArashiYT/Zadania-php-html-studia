<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Zadanie 4 | Michał Książek 104566</title>
     <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 20px;
        }
    </style>
</head>
<body>
    <?php
        $a = rand(1, 100); $b = rand(1, 100); $c = rand(1, 100);

        $min = min($a, $b, $c);
        $max = max($a, $b, $c);
        $srodkowa = $a + $b + $c - $min - $max;


        echo "Wylosowane liczby: <b>$a</b>, <b>$b</b>, <b>$c</b><br/><br/>";
        echo "Najmniejsza liczba: <b>$min</b><br>";
        echo "Największa liczba: <b>$max</b><br>";
        echo "Środkowa liczba: <b>$srodkowa</b>";
    ?>
</body>
</html>