<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Zadanie 2 | Michał Książek 104566</title>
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
        $a = 5; $b = 10;
        $dzialanie = "+"; 

        switch($dzialanie) {
            case "+":
                $wynik = $a + $b;
                break;
            case "-":
                $wynik = $a - $b;
                break;
            case "*":
                $wynik = $a * $b;
                break;
            case "/":
                if($b != 0) $wynik = $a / $b;
                else {
                    echo "Nie można dzielić przez zero.";
                    die();
                }
                break;
            default:
                echo "Nieznane działanie.";
                die();
        }

        echo "Wynik $a $dzialanie $b = <b>$wynik</b>";
    ?>
</body>
</html>