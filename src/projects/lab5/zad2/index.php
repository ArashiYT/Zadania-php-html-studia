<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zadanie 2 | Michał Książek 104566</title>
    <style>
        body {
            background-color: white;
        }
    </style>
</head>

<body>
    <?php

    $tydzien = [
        'pon' => 'Poniedziałek',
        'wt' => 'Wtorek',
        'sr' => 'Środa',
        'czw' => 'Czwartek',
        'pt' => 'Piątek',
        'sob' => 'Sobota',
        'nd' => 'Niedziela',
    ];

    $numer = 1;
    foreach ($tydzien as $skrot => $dzien) {
        echo $numer . '. ' . $dzien . ' (' . $skrot . ')<br>';
        $numer++;
    }

    ?>
</body>

</html>