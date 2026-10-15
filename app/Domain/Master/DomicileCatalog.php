<?php

declare(strict_types=1);

namespace App\Domain\Master;

use App\Models\DomicileArea;

final class DomicileCatalog
{
    /**
     * @return list<array{id: string, label: string}>
     */
    public static function children(?string $parentCode): array
    {
        $query = DomicileArea::query()->orderBy('name');

        if ($parentCode === null || $parentCode === '') {
            $query->where('kind', 'provinsi');
        } else {
            $query->where('parent_code', $parentCode);
        }

        return $query->get(['code', 'name'])
            ->map(fn (DomicileArea $area): array => [
                'id' => $area->code,
                'label' => $area->name,
            ])
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $input
     * @return list<string>
     */
    public static function errors(array $input): array
    {
        $selected = [
            'province_code' => self::text($input['province_code'] ?? null),
            'regency_code' => self::text($input['regency_code'] ?? null),
            'district_code' => self::text($input['district_code'] ?? null),
            'village_code' => self::text($input['village_code'] ?? null),
        ];

        if ($selected === ['province_code' => null, 'regency_code' => null, 'district_code' => null, 'village_code' => null]) {
            return [];
        }

        $chain = [
            'province_code' => ['parent' => null, 'kind' => 'provinsi'],
            'regency_code' => ['parent' => 'province_code', 'kind' => 'kabupaten'],
            'district_code' => ['parent' => 'regency_code', 'kind' => 'kecamatan'],
            'village_code' => ['parent' => 'district_code', 'kind' => 'desa'],
        ];
        $errors = [];
        $seenDeeper = false;

        foreach (array_reverse($chain) as $field => $rule) {
            if ($selected[$field] !== null) {
                $seenDeeper = true;
            }

            if ($seenDeeper && $selected[$field] === null) {
                $errors[] = $field;
            }
        }

        foreach ($chain as $field => $rule) {
            $code = $selected[$field];

            if ($code === null) {
                continue;
            }

            $area = DomicileArea::query()->where('code', $code)->where('kind', $rule['kind'])->first();
            $parentCode = $rule['parent'] === null ? null : $selected[$rule['parent']];

            if ($area === null || $area->parent_code !== $parentCode) {
                $errors[] = $field;
            }
        }

        return array_values(array_unique($errors));
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array{province_name: ?string, regency_name: ?string, district_name: ?string, village_name: ?string}
     */
    public static function names(array $input): array
    {
        $map = [
            'province_code' => 'province_name',
            'regency_code' => 'regency_name',
            'district_code' => 'district_name',
            'village_code' => 'village_name',
        ];
        $names = [
            'province_name' => null,
            'regency_name' => null,
            'district_name' => null,
            'village_name' => null,
        ];

        foreach ($map as $codeField => $nameField) {
            $code = self::text($input[$codeField] ?? null);
            $names[$nameField] = $code === null
                ? null
                : DomicileArea::query()->where('code', $code)->value('name');
        }

        return $names;
    }

    private static function text(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);

        return $value === '' ? null : $value;
    }
}
