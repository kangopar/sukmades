<?php

declare(strict_types=1);

namespace App\Domain\Identity;

final class PopulationContract
{
    /**
     * @param array<string, string|null> $fieldMap
     */
    public function __construct(
        public readonly string $endpoint,
        public readonly string $appName,
        public readonly string $apiKey,
        public readonly int $timeoutSeconds,
        public readonly bool $birthDateAllowed,
        public readonly ?string $httpMethod,
        public readonly ?string $nikPlacement,
        public readonly ?string $authPlacement,
        public readonly ?string $appNamePlacement,
        public readonly ?string $foundShape,
        public readonly ?string $notFoundShape,
        public readonly ?string $errorShape,
        public readonly ?string $rateLimit,
        public readonly array $fieldMap,
    ) {}

    /**
     * @param array<string, mixed> $config
     */
    public static function fromConfig(array $config): self
    {
        $fieldMap = [];
        foreach ($config['field_map'] ?? [] as $field => $path) {
            $fieldMap[(string) $field] = is_string($path) && $path !== '' ? $path : null;
        }

        return new self(
            endpoint: (string) ($config['endpoint'] ?? ''),
            appName: (string) ($config['app_name'] ?? ''),
            apiKey: (string) ($config['api_key'] ?? ''),
            timeoutSeconds: (int) ($config['timeout_seconds'] ?? 10),
            birthDateAllowed: (bool) ($config['birth_date_allowed'] ?? false),
            httpMethod: self::blankToNull($config['http_method'] ?? null),
            nikPlacement: self::blankToNull($config['nik_placement'] ?? null),
            authPlacement: self::blankToNull($config['auth_placement'] ?? null),
            appNamePlacement: self::blankToNull($config['app_name_placement'] ?? null),
            foundShape: self::blankToNull($config['found_shape'] ?? null),
            notFoundShape: self::blankToNull($config['not_found_shape'] ?? null),
            errorShape: self::blankToNull($config['error_shape'] ?? null),
            rateLimit: self::blankToNull($config['rate_limit'] ?? null),
            fieldMap: $fieldMap,
        );
    }

    /**
     * @return list<string>
     */
    public function missingWireFields(): array
    {
        $required = [
            'http_method' => $this->httpMethod,
            'nik_placement' => $this->nikPlacement,
            'auth_placement' => $this->authPlacement,
            'app_name_placement' => $this->appNamePlacement,
            'found_shape' => $this->foundShape,
            'not_found_shape' => $this->notFoundShape,
            'error_shape' => $this->errorShape,
            'rate_limit' => $this->rateLimit,
        ];

        $missing = [];
        foreach ($required as $name => $value) {
            if ($value === null) {
                $missing[] = $name;
            }
        }

        return $missing;
    }

    public function isWireConfirmed(): bool
    {
        return $this->missingWireFields() === [];
    }

    private static function blankToNull(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);

        return $value === '' ? null : $value;
    }
}
