<?php
declare(strict_types=1);
// Name: Joseph Adu Mensah | Student ID: 22462233 | Question 4

require 'exporters.php';

$rows = [
    ['Student ID' => '11012345', 'Name' => 'Ama Mensah', 'Lab Score' => 18],
    ['Student ID' => '11012346', 'Name' => 'Kofi Owusu', 'Lab Score' => 15],
    ['Student ID' => '11012347', 'Name' => 'Esi Boateng', 'Lab Score' => 19],
];
$exporters = [
    new CsvExporter('Lab Scores', '2026-12-28'),
    new MarkdownExporter('Lab Scores', '2026-12-28'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo 'Saved: ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try { new ReportExporter('Lab Scores', '2026-12-28'); }
catch (Error $e) { echo "Caught: {$e->getMessage()}\n"; }
