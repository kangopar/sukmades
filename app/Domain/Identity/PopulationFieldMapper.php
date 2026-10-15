<?php

declare(strict_types=1);

namespace App\Domain\Identity;

final class PopulationFieldMapper
{
    /**
     * @param array<string, mixed> $payload
     * @param array<string, string|null> $fieldMap
     * @return array<string, MappedPopulationField>
     */
    public function map(array $payload, array $fieldMap): array
    {
        $fields = [];

        foreach ($fieldMap as $internal => $path) {
            if (! is_string($path) || $path === '' || ! array_key_exists($path, $payload)) {
                continue;
            }

            $value = $payload[$path];
            if (! is_scalar($value) || $value === '') {
                continue;
            }

            $fields[$internal] = new MappedPopulationField((string) $value, 'smartkampung');
        }

        return $fields;
    }
}
