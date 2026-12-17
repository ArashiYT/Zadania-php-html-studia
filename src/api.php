<?php
header('Content-Type: application/json; charset=utf-8');

$baseDir = realpath(__DIR__ . '/projects');
if ($baseDir === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Cannot find directory "projects"']);
    exit;
}

// Zwraca podfoldery (bez ukrytych), posortowane naturalnie: lab1, lab2, lab10
function listDirs(string $dir): array
{
    $dirs = [];
    foreach (scandir($dir) as $name) {
        if ($name[0] === '.') continue;
        if (is_dir($dir . DIRECTORY_SEPARATOR . $name)) {
            $dirs[] = $name;
        }
    }
    natsort($dirs);
    return array_values($dirs);
}

// Szuka index.php lub index.html w folderze zadania
function findEntryFile(string $dir): ?string
{
    foreach (['index.php', 'index.html'] as $name) {
        if (is_file($dir . DIRECTORY_SEPARATOR . $name)) {
            return $name;
        }
    }

     foreach (scandir($dir) as $file) {
            if ($file[0] === '.') continue; // pomija ukryte i . / ..
            if (is_file($dir . DIRECTORY_SEPARATOR . $file)) {
                return $file;
            }
        }
    
    return null;
}

// Buduje bezpieczny URL: projects/lab1/zad1/index.html
function toUrl(string ...$parts): string
{
    return 'projects/' . implode('/', array_map('rawurlencode', $parts));
}

$result = [];

foreach (listDirs($baseDir) as $lab) {
    $labPath = $baseDir . DIRECTORY_SEPARATOR . $lab;
    $file = findEntryFile($labPath . DIRECTORY_SEPARATOR);
    $tasks = [];


     if($file !== null) {
        $result[] = [
            'lab'   => $lab,
            'tasks' => [[
                'name' => 'index',
                'file' => $file,
                'url'  => toUrl($lab, $file),
            ]],
        ];

        continue;
    }

    foreach (listDirs($labPath) as $zad) {
        $entry = findEntryFile($labPath . DIRECTORY_SEPARATOR . $zad);


        $tasks[] = [
            'name' => $zad,
            'file' => $entry,
            'url'  => toUrl($lab, $zad, $entry ?? ''),
        ];
    }

      $result[] = [
            'lab'   => $lab,
            'tasks' => $tasks,
        ];

}

echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);