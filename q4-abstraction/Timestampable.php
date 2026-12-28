<?php
// Name: [Akomaning Bismark] | Student ID: [22453277] 
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}
