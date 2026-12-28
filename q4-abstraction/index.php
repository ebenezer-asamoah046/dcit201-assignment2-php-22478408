<?php
declare(strict_types=1);

// Name: Asamoah Ebenezer Adjei
// Student ID: 22478408
// Question: 4

require_once "Exportable.php";
require_once "Timestampable.php";
require_once "ReportExporter.php";
require_once "CsvExporter.php";
require_once "MarkdownExporter.php";
require_once "saveReport.php";


$rows = [
    [
        "Name" => "Ebenezer",
        "Mathematics" => 85,
        "Programming" => 90
    ],
    [
        "Name" => "Selorm",
        "Mathematics" => 78,
        "Programming" => 88
    ],
    [
        "Name" => "Dora",
        "Mathematics" => 92,
        "Programming" => 95
    ]
];


$csv = new CsvExporter("Student Scores", "2026-12-28");
$markdown = new MarkdownExporter("Student Scores", "2026-12-28");


echo "===== CSV REPORT =====\n";
echo $csv->export($rows);
echo "\n\n";


echo "===== MARKDOWN REPORT =====\n";
echo $markdown->export($rows);
echo "\n\n";


$csvFile = saveReport($csv, $rows, "student_scores");
$markdownFile = saveReport($markdown, $rows, "student_scores");

echo "CSV saved to: " . $csvFile . "\n";
echo "Markdown saved to: " . $markdownFile . "\n";


echo "\n===== ABSTRACT CLASS TEST =====\n";

try {
    $report = new ReportExporter("Test Report", "2026-12-28");
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}