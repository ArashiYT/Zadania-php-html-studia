<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Zadanie 1 | Michał Książek 104566</title>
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
        // Definicje stałych, by zapobiec magicznym liczbom
        define("MIN_YEAR", 1900);
        define("MAX_YEAR", intval(date("Y")));
        define("ADULT_AGE", 18);
        
        $inputYear = 2004;

        if($inputYear < MIN_YEAR || $inputYear > MAX_YEAR) {
            echo "Rok musi być w przedziale od " . MIN_YEAR . " do " . MAX_YEAR . ".";
            die();
        } 

        $age = MAX_YEAR - $inputYear;
        echo "Wiek: " . $age . " lat.";
        if($age < ADULT_AGE) {
            echo " Osoba jest <b>niepełnoletnia</b>.";
        } else {
            echo " Osoba jest <b>pełnoletnia</b>.";
        }
    ?>
</body>
</html>