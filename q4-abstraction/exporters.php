<?php
declare(strict_types=1);
// Name: Joseph Adu Mensah | Student ID: 22462233 | Question 4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date) {}

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count. " . $this->stamp($this->date) . "\n";
    }

    final public function export(array $rows): string
    {
        if ($rows === []) {
            throw new InvalidArgumentException('There are no rows to export.');
        }
        $output = $this->formatHeader(array_keys($rows[0]));
        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }
        return $output . $this->formatFooter(count($rows));
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string { return $this->line($columns); }
    protected function formatRow(array $row): string { return $this->line($row); }
    public function getFileExtension(): string { return 'csv'; }

    // Quote a value that contains a comma, quote or line break.
    private function line(array $values): string
    {
        $cells = [];
        foreach ($values as $value) {
            $text = (string) $value;
            if (preg_match('/[",\r\n]/', $text)) {
                $text = '"' . str_replace('"', '""', $text) . '"';
            }
            $cells[] = $text;
        }
        return implode(',', $cells) . "\n";
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return "# {$this->title}\n\n" . $this->formatRow($columns)
            . $this->formatRow(array_fill(0, count($columns), '---'));
    }

    protected function formatRow(array $row): string
    {
        $cells = [];
        foreach ($row as $value) {
            $cells[] = str_replace('|', '\|', (string) $value);
        }
        return '| ' . implode(' | ', $cells) . " |\n";
    }

    // A blank line keeps the footer outside the table.
    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string { return 'md'; }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir('output')) {
        mkdir('output');
    }
    $path = "output/$basename." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}
