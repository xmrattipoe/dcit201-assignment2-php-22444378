<?php
// Name: Attipoe Edmond Kojo
// Student ID: 22444378
// Question 4

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
