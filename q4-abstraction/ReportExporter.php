<?php
declare(strict_types=1);

// Name: Asamoah Ebenezer Adjei
// Student ID: 22478408
// Question: 4

abstract class ReportExporter implements Exportable {
    public function __construct(private string $title, private string $date)
    {}

    use Timestampable;

    public abstract function formatHeader(array $columns): string;

    public abstract function formatRow(array $row): string;

    public function formatFooter(int $count): string 
    {
        return "Total Records: " . $count . "\n" . $this->stamp($this->date);
    }

    final public function export(array $rows): string 
    {
        $columns = array_keys($rows[0]);

        $output = $this->formatHeader($columns) . "\n";

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . "\n";
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }

    public function getTitle(): string
    {
        return $this->title;
    }
}