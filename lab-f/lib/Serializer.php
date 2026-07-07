<?php
namespace App;

use App\Encoder\EncoderInterface;

class Serializer {
    private array $encoders = [];

    public function addEncoder(EncoderInterface $encoder): void {
        $this->encoders[] = $encoder;
    }

    private function getEncoder(string $format): EncoderInterface {
        foreach ($this->encoders as $encoder) {
            if ($encoder->supports($format)) {
                return $encoder;
            }
        }
        throw new \Exception("Nieobsługiwany format: $format");
    }

    public function deserialize(string $data, string $format): array {
        if (empty(trim($data))) return [];
        return $this->getEncoder($format)->decode($data, $format);
    }

    public function serialize(array $data, string $format): string {
        if (empty($data)) return "";
        return $this->getEncoder($format)->encode($data, $format);
    }
}
