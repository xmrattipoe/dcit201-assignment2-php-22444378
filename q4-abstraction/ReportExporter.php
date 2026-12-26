<?php
// Name: Attipoe Edmond Kojo
// Student ID: 22444378
// Question 4

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date)
    {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count" . PHP_EOL . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        // the column names are the keys of the first row
        $columns = $rows === [] ? [] : array_keys($rows[array_key_first($rows)]);

        $lines = [$this->formatHeader($columns)];
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $lines) . PHP_EOL;
    }
}
