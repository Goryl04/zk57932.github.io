<?php
namespace App\Encoder;

class CsvEncoder implements EncoderInterface {
    public function supports(string $format): bool {
        return in_array($format, ['csv', 'ssv', 'tsv']);
    }

    private function getDelimiter(string $format): string {
        return match($format) {
            'ssv' => ';',
            'tsv' => "\t",
            default => ','
        };
    }

    public function decode(string $data, ?string $format = null): array {
        $data = trim($data);
        if (empty($data)) return [];

        if (preg_match('/^(\{|\[|\-\-\-|\-\s)/', $data)) {
            throw new \Exception("Błąd: Podano zły typ danych");
        }

        $delimiter = $this->getDelimiter($format);
        $lines = explode("\n", $data);
        $firstLine = trim($lines[0]);

        $commaCount = substr_count($firstLine, ',');
        $semicolonCount = substr_count($firstLine, ';');
        $tabCount = substr_count($firstLine, "\t");

        $expectedCount = match($format) {
            'ssv' => $semicolonCount,
            'tsv' => $tabCount,
            default => $commaCount
        };

        if ($expectedCount === 0 && ($commaCount > 0 || $semicolonCount > 0 || $tabCount > 0)) {
            throw new \Exception("Błąd: Podano zły typ danych");
        }

        $result = [];
        $headers = [];

        foreach ($lines as $index => $line) {
            $row = str_getcsv(trim($line), $delimiter, '"', '\\');
            if ($index === 0) {
                $headers = $row;
            } else {
                $item = [];
                foreach ($headers as $i => $header) {
                    $item[$header] = $row[$i] ?? '';
                }
                $result[] = $item;
            }
        }
        return $result;
    }

    public function encode(array $data, ?string $format = null): string {
        if (empty($data)) return '';

        $delimiter = $this->getDelimiter($format);
        $output = fopen('php://temp', 'r+');
        $firstRow = (array)reset($data);
        $headers = array_keys($firstRow);

        fputcsv($output, $headers, $delimiter, '"', '\\');

        foreach ($data as $row) {
            $flatRow = array_values((array)$row);
            fputcsv($output, $flatRow, $delimiter, '"', '\\');
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return trim($csv);
    }
}