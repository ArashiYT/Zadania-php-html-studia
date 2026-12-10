<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Zadanie 3 | Michał Książek 104566</title>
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
        // Definicje stałych
        define("MAX_INDEX", 33);
        define("JUMP", 2);

        $arr = array();
        $index = 1;

        while($index <= MAX_INDEX) {
            $arr[] = $index;
            $index += JUMP;
        }

        echo "Wygenerowany ciąg liczb: ";
        echo "<b>".implode(", ", $arr)."</b>.";
    ?>
</body>
</html>