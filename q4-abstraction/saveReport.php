<?php
// Name: [Akomaning Bismark] | Student ID: [22453277]
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }

    $ext = $e->getFileExtension();
    $path = $dir . '/' . $basename . '.' . $ext;
    file_put_contents($path, $e->export($rows) . "\n");

    return 'output/' . $basename . '.' . $ext;
}
