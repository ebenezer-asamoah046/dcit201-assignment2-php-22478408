<?php
declare(strict_types=1);

// Name: Asamoah Ebenezer Adjei
// Student ID: 22478408
// Question: 4

interface Exportable {
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

