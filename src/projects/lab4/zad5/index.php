<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Zadanie 5 | Michał Książek 104566</title>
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
        define("MIN_YEAR", strtotime("1900-01-01"));
        define("MAX_YEAR", strtotime(date("Y-m-d")));
        define("ADULT_AGE", 18);
        
        $inputYear = strtotime("2008-11-27");

        if($inputYear < MIN_YEAR || $inputYear > MAX_YEAR) {
            echo "Data urodzenia musi być w przedziale od " . date("Y-m-d", MIN_YEAR) . " do " . date("Y-m-d", MAX_YEAR) . ".";
            die();
        } 

        // Wyliczenie wieku osoby na podstawie daty urodzenia i aktualnej daty, z uwzglenieniem od momentu daty 0.00
        $birthDate = (new DateTimeImmutable("@$inputYear"))->setTime(0, 0);
        $checkDate = (new DateTimeImmutable("@" . MAX_YEAR))->setTime(0, 0);
        $age = $birthDate->diff($checkDate)->y;

        echo "Wiek: " . $age . " lat.", " Urodzony: " . date("Y-m-d", $inputYear) . ".<br /><br />";
        if($age < ADULT_AGE) {
            echo " Osoba jest <b>niepełnoletnia</b>.";
        } else {
            echo " Osoba jest <b>pełnoletnia</b>.";
        }
    ?>
</body>
</html>