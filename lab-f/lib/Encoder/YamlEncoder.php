<?php
namespace App\Encoder;

class YamlEncoder implements EncoderInterface {
    public function supports(string $format): bool {
        return in_array($format, ['yml', 'yaml']);
    }

    public function decode(string $data, ?string $format = null): array {
        if (empty(trim($data))) return [];

        $decoded = @yaml_parse($data);

        if ($decoded === false) {
            throw new \Exception("Błąd: Podano zły typ danych");
        }

        if (!is_array($decoded)) {
            throw new \Exception("Błąd: Błędna struktura.");
        }

        return $decoded;
    }

    public function encode(array $data, ?string $format = null): string {
        if (empty($data)) return '';

        return yaml_emit($data);
    }
}
