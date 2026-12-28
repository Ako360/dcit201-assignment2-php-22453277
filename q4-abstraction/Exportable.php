<?php
// Name: [Akomaning Bismark] | Student ID: [22453277]
declare(strict_types=1);

interface Exportable
{
    /** @param array<int, array<string, mixed>> $rows */
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
