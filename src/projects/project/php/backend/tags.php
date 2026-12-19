<?php
if (!defined('APP_INIT')) die('Access denied!');

declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once 'conection.php';

$posts_STML = $PDO->prepare('SELECT name FROM tasks;');
$posts_STML->execute();

$posts = $posts_STML->fetchAll(PDO::FETCH_ASSOC);
$posts_STML->closeCursor();

$tags = array_map(
    static fn (mixed $name): string => (string) $name,
    $stmt->fetchAll(PDO::FETCH_COLUMN, 0)
);

echo json_encode(
    ['tags' => array_values($tags)],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
);