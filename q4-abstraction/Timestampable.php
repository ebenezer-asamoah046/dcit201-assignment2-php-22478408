<?php
declare(strict_types=1);

// Name: Asamoah Ebenezer Adjei
// Student ID: 22478408
// Question: 4

trait Timestampable {

    public function stamp(string $date): string 
    {
        return "Generated on " . $date;
    }
}