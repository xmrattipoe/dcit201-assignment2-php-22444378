<?php
// Name: Attipoe Edmond Kojo
// Student ID: 22444378
// Question 4

declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
