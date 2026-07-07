<?php
namespace App\Encoder;

class JsonEncoder implements EncoderInterface {
    public function supports(string $format): bool {
        return $format === 'json';
    }

    public function decode(string $data, ?string $format = null): array {
        $decoded = json_decode($data, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception("Błąd: Podano zły typ danych");
        }

        return is_array($decoded) ? $decoded : [];
    }

    public function encode(array $data, ?string $format = null): string {
        return json_encode($data, JSON_PRETTY_PRINT);
    }
}
