<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zadanie 1 | Michał Książek 104566</title>
    <style> 
        body {background-color: white;}
    </style>
</head>

<body>
    <?php

    // Define 10 random numbers between 1 and 100
    define("SIZE", 10);
    $arr = array();
    for ($i = 0; $i < SIZE; $i++)
        $arr[$i] = rand(1, 100);

    # Wyświetla tablicę z losowymi liczbami
    echo "<span>Random numbers: [ ";
    for ($i = 0; $i < SIZE; $i++) {
        echo $arr[$i];
        
        if($i < SIZE - 1) echo ", ";

    }


    echo " ]</span><br />";

    $min = $arr[0];
    $max = $arr[0];
    $sum = 0;

    for ($i = 0; $i < SIZE; $i++) {
        $sum += $arr[$i];

        if ($arr[$i] < $min)
            $min = $arr[$i];
        if ($arr[$i] > $max)
            $max = $arr[$i];
    }

    echo <<<EOF
        <span>Sum: $sum</span><br />
        <span>Min: $min</span><br />
        <span>Max: $max</span><br />
    EOF;

?>
</body>
</html>