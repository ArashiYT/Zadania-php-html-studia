<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=300');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit;
}

define("APP_INIT", true);
require_once 'conection.php';

$posts_STML = $PDO->query('SELECT name FROM tags;');

$tags = array_map(
    static fn (mixed $name): string => (string) $name,
    $posts_STML->fetchAll(PDO::FETCH_COLUMN, 0)
);

$posts_STML->closeCursor();
echo json_encode(
    ['tags' => array_values($tags)],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
);