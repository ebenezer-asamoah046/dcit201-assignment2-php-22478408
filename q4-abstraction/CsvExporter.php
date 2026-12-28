<?php
declare(strict_types=1);

// Name: Asamoah Ebenezer Adjei
// Student ID: 22478408
// Question: 4


class CsvExporter extends ReportExporter
{
    public function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    public function formatRow(array $row): string
    {
        return implode(",", $row);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}