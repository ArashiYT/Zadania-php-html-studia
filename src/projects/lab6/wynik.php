<?php
if (!isset($_POST['submit'])) {
    header("Location: index.php");
    exit();
}

//Pobieranie danych z 'bazy'
define('APP_INIT', true);
require_once('menu-details.php');

//==================== Proces validacji danych ==================================
$imie = trim($_POST['imie'] ?? '');
$nazwisko = trim($_POST['nazwisko'] ?? '');
$email = trim($_POST['email'] ?? '');

$errors = [];

// Walidacja imienia, nazwiska i emaila
$nameRegex = '/^\p{L}+(?:[ \-]\p{L}+)*$/u';
if (!preg_match($nameRegex, $imie) || mb_strlen($imie) < 2 || mb_strlen($imie) > 50) $errors[] = 'Nieprawidłowe imię.';
if (!preg_match($nameRegex, $nazwisko) || mb_strlen($nazwisko) < 2 || mb_strlen($nazwisko) > 50) $errors[] = 'Nieprawidłowe nazwisko.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)|| !preg_match('/^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}$/', $email)) {
    $errors[] = 'Nieprawidłowy email.';
}

// Walidacja produktów
$products = $_POST['products'] ?? [];
if (!is_array($products) || count($products) === 0) {
    $errors[] = 'Brak produktów.';
} 

else {
     foreach ($products as $name => $qty) {
        // Sprawdzenie, czy produkt istnieje w MENU i czy ilość jest liczbą całkowitą większą od zera
        if (!isset(MENU[$name]) || !ctype_digit((string)$qty) || (int)$qty <= 0) {
            $errors[] = 'Nieprawidłowy produkt: ' . htmlspecialchars($name);
        }
    }
}

?>

<!-- Strona -->
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Podsumowanie zamówienia | Michał Książek 104566</title>
    <style>
         * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f0f0f0;  
        }

        .container {
            display: grid;
            gap:20px
        }

        .content {
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        p {
            width: 100%;
            height: 30px;
            border: 1px solid #000;
            padding: 4px;
        }

        ul {
            list-style-type: none;
            padding-left: 13px;
            padding-top: 5px;
        }

        li {
            font-size: large;
        }

        li::before {
            content: "• ";
            color: #000;
        }

        .info {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        button {
             padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            font-size: large;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="content">
            
            <?php if (!empty($errors)): ?>
                <div style="color: red;">
                    <h2>Błędy:</h2>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php else: ?>
                <h1>Podsumowanie zamówienia</h1>
                <div class="info">
                    <p><strong>Imię:</strong> <?= htmlspecialchars($imie) ?></p>
                    <p><strong>Nazwisko:</strong> <?= htmlspecialchars($nazwisko) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
                </div>

                <div>
                    <h2>Zamówione produkty:</h2>
                    <ul>
                        <?php foreach ($products as $name => $qty): ?>
                            <li><?= htmlspecialchars($name) . ' [' . htmlspecialchars(MENU[$name]) . ' zl]' ?> - Ilość: <?= (int)$qty ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div>
                    <h2>Łączna kwota:</h2>
                    <p>
                        <?php
                            $total = 0;
                            foreach ($products as $name => $qty) {
                                $total += MENU[$name] * (int)$qty;
                            }
                            echo htmlspecialchars($total) . ' zł';
                        ?>
                    </p>
                </div>
                <button onclick="window.location.href='index.php'">Powrót do formularza</button>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
