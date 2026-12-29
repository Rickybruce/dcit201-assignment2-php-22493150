<?php
declare(strict_types=1);
// Name: Ricky Bruce Amissah | Student ID: 22493150 | Question 4: Abstraction

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = 'output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $path = $dir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return $path;
}

$rows = [
    ['Student ID' => '22493150', 'Name' => 'Ricky Bruce Amissah', 'Score' => 89, 'Grade' => 'A'],
    ['Student ID' => '22493151', 'Name' => 'Ama Mensah', 'Score' => 76, 'Grade' => 'B+'],
    ['Student ID' => '22493152', 'Name' => 'Kofi Antwi', 'Score' => 64, 'Grade' => 'C'],
];

$csvExporter = new CsvExporter('DCIT 201 Lab Scores', '2026-12-29');
$mdExporter = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-29');

echo "--- CSV Export ---\n";
echo $csvExporter->export($rows) . "\n\n";

echo "--- Markdown Export ---\n";
echo $mdExporter->export($rows) . "\n\n";

$csvPath = saveReport($csvExporter, $rows, 'lab_scores');
$mdPath = saveReport($mdExporter, $rows, 'lab_scores');

echo "Saved CSV report to: {$csvPath}\n";
echo "Saved Markdown report to: {$mdPath}\n\n";

// Show that abstract class ReportExporter cannot be instantiated
try {
    $exporter = new ReportExporter('Test', '2026-12-29');
} catch (Error $e) {
    echo "Abstract class error: " . $e->getMessage() . "\n";
}