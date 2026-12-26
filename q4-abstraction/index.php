<?php
// Name: Attipoe Edmond Kojo
// Student ID: 22444378
// Question 4

declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['ID' => '10000003', 'Name' => 'Efua Ansah', 'Score' => 64],
];

$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', '2026-12-26'),
    new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-26'),
];

foreach ($exporters as $exporter) {
    echo '--- .' . $exporter->getFileExtension() . ' ---' . PHP_EOL;
    echo $exporter->export($rows);
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL;
}

try {
    new ReportExporter('Test', '2026-12-26');
} catch (Error $e) {
    echo 'Cannot create ReportExporter: ' . $e->getMessage() . PHP_EOL;
}
