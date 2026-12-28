<?php
// Name: [Akomaning Bismark] | Student ID: [22453277]
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $header = '# ' . $this->title . "\n\n";
        $tableHeader = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
        return $header . $tableHeader . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(static fn($v): string => (string) $v, $row);
        return '| ' . implode(' | ', $cells) . ' |';
    }
}
