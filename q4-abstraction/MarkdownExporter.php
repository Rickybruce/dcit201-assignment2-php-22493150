<?php
declare(strict_types=1);
// Name: Ricky Bruce Amissah | Student ID: 22493150 | Question 4: Abstraction

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $titleLine = "# {$this->title}\n\n";
        $headerLine = "| " . implode(" | ", $columns) . " |";
        $separator = "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";

        return $titleLine . $headerLine . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    protected function formatFooter(int $count): string
    {
        return "\n*" . parent::formatFooter($count) . "*";
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}