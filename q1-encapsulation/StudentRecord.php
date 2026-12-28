<?php
declare(strict_types=1);

// Name: Asamoah Ebenezer Adjei
// Student ID: 22478408
// Question: 1

class StudentRecord{
    private array $scores = [];

    public function __construct(public readonly string $studentId, private string $name){
        if (!preg_match('/^[0-9]{8}$/', $studentId)) {
            throw new InvalidArgumentException("Invalid Student ID");
        }
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === ""){
            throw new InvalidArgumentException("Empty name field");
        }
        $this->name = $name;
        
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool 
    {
        if ($score < 0 || $score > 100 || !preg_match('/^[A-Z]{4} [0-9]{3}$/',$courseCode) || array_key_exists($courseCode, $this->scores)){
            return false;
        }
        else{
            $this->scores[$courseCode] = $score;
            return true;
        }
    }

    public function getScore(string $courseCode): ?float
    {
        if (array_key_exists($courseCode, $this->scores)){
            return $this->scores[$courseCode];
        }
        else{
            return null;
        }
    }

    public function getCourseCount(): int 
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if (!empty($this->scores)){
            $courseCount = $this->getCourseCount();
            $scoresTotal = array_sum($this->scores);
            return round(($scoresTotal / $courseCount),2);
        }
        return 0;
    }

    public function getGrade(string $courseCode): string 
    {
        $score = $this->getScore($courseCode);

        if ($score === null) {
        return "N/A";
    }
        
        $grade = match(true){
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            $score >= 0 => "F",
            default => "N/A"
        };
        return $grade;
    }

}
