<?php
declare(strict_types=1);
// Name: Ricky Bruce Amissah | Student ID: 22493150 | Question 4: Abstraction

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', $row);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}