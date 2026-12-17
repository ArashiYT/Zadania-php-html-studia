<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zadanie 3 | Michał Książek 104566</title>
    <style>
        body {
            background-color: white;
        }
    </style>
</head>
<body>
    <?php 
        function przeliczTemperatury($tempC) {
            $tempF = ($tempC * 9/5) + 32;
            return $tempF;
        }

        define("SIZE", 10);
        $temperaturyF = [];

        for( $i = 0; $i < SIZE; $i++ ) {
            $rand = rand(-30, 50);
            $temperaturyF[$rand] = przeliczTemperatury($rand);
        }

        foreach( $temperaturyF as $key => $value ) {
            echo "<span>Temperatura w C: <strong>$key °C</strong>, Temperatura w F: <strong>$value °F</strong></span><br />";
        }
    ?>
</body>
</html>