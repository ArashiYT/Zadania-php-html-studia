<?php define('APP_INIT', true); ?>

<!DOCTYPE html>
<html lang="pl" >

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
     <link rel="preload" href="assets/css/blog.css" as="'style" />

    <link rel="stylesheet" href="assets/css/blog.css" />
    <script type="module" src="assets/js/blog.js" defer></script>
    <title>Blog Application | Michał Książek 104566</title>

    <?php include 'php/frontend/header.php'; ?>

</head>

<body>
    <?php include 'php/frontend/navigation.php'; ?>
    <?php include 'php/frontend/searchsheet.php'; ?>
</body>

</html>