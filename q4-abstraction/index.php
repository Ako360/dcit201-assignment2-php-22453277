<?php
// Name: [Akomaning Bismark] | Student ID: [22453277]
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['student' => 'Ama', 'score' => 88],
    ['student' => 'Kwame', 'score' => 76],
    ['student' => 'Esi', 'score' => 94],
];

$csv = new CsvExporter('Lab 1 Scores', '2026-12-28');
$md = new MarkdownExporter('Lab 1 Scores', '2026-12-28');

echo "--- CSV ---\n" . $csv->export($rows) . "\n\n";
echo "--- Markdown ---\n" . $md->export($rows) . "\n\n";

echo 'Saved CSV: ' . saveReport($csv, $rows, 'lab1-scores') . "\n";
echo 'Saved MD: ' . saveReport($md, $rows, 'lab1-scores') . "\n";

try {
    new ReportExporter('Test', '2026-12-28');
} catch (Throwable $e) {
    echo 'Cannot instantiate ReportExporter: ' . $e->getMessage() . "\n";
}
