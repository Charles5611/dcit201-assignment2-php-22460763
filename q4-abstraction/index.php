<?php
// Name: Charles Kofi Akuffo | Student ID: 22460763| Question 4
declare(strict_types=1);

require_once __DIR__ . '/exporters.php';

$rows = [
    ["ID" => "11111111", "Name" => "Ama Mensah", "Score" => 85],
    ["ID" => "22222222", "Name" => "Kofi Boateng", "Score" => 72],
    ["ID" => "33333333", "Name" => "Efua Owusu", "Score" => 64],
];

$exporters = [
    new CsvExporter("Lab Scores", "2026-12-26"),
    new MarkdownExporter("Lab Scores", "2026-12-26"),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows);
    echo "Saved: " . saveReport($exporter, $rows, "lab-scores") . "\n\n";
}

try {
    new ReportExporter("Test", "2026-12-26");
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
