<?php

declare(strict_types=1);

namespace App\Domain\Identity;

final class RespondentProfileRules
{
    public const AGE_MIN = 15;

    public const AGE_MAX = 122;

    public const RT_RW_MAX_LENGTH = 3;

    public const NAME_MAX_LENGTH = 150;

    public const ADDRESS_MAX_LENGTH = 255;

    public const PHONE_MIN_DIGITS = 10;

    public const PHONE_MAX_DIGITS = 12;

    /**
     * @var array<string, string>
     */
    public const SEX_OPTIONS = [
        'laki-laki' => 'Laki-laki',
        'perempuan' => 'Perempuan',
    ];

    /**
     * Master awal aplikasi. Bukan daftar resmi dari lampiran kuesioner.
     *
     * @var array<string, string>
     */
    public const EDUCATION_OPTIONS = [
        'tidak_sekolah' => 'Tidak sekolah',
        'sd' => 'SD',
        'smp' => 'SMP',
        'sma' => 'SMA',
        'diploma' => 'Diploma',
        'sarjana' => 'Sarjana',
        'pascasarjana' => 'Pascasarjana',
    ];

    /**
     * Master awal aplikasi. Bukan daftar resmi dari lampiran kuesioner.
     *
     * @var array<string, string>
     */
    public const OCCUPATION_OPTIONS = [
        'pns' => 'PNS',
        'tni_polri' => 'TNI/Polri',
        'swasta' => 'Swasta',
        'wiraswasta' => 'Wiraswasta',
        'pelajar_mahasiswa' => 'Pelajar/Mahasiswa',
        'tidak_bekerja' => 'Tidak bekerja',
        'lainnya' => 'Lainnya',
    ];

    /**
     * @param  array<string, mixed>  $input
     * @param  array<string, string|null>  $territoryParents
     * @param  array<string, array<string, string>>  $catalogs
     * @return list<string>
     */
    public static function validate(array $input, array $territoryParents = [], array $catalogs = []): array
    {
        $errors = [];

        $nik = $input['nik'] ?? null;
        if (! is_string($nik) || preg_match('/^\d{16}$/', $nik) !== 1) {
            $errors[] = 'nik';
        }

        $name = $input['full_name'] ?? null;
        if (! is_string($name) || trim($name) === '' || mb_strlen(trim($name)) > self::NAME_MAX_LENGTH) {
            $errors[] = 'full_name';
        }

        foreach (['education' => self::EDUCATION_OPTIONS, 'occupation' => self::OCCUPATION_OPTIONS, 'sex' => self::SEX_OPTIONS] as $field => $options) {
            $value = $input[$field] ?? null;
            $allowed = $field === 'sex' ? $options : $options + ($catalogs[$field] ?? []);
            if (! is_string($value) || ! array_key_exists($value, $allowed)) {
                $errors[] = $field;
            }
        }

        $age = $input['age'] ?? null;
        if (! is_int($age) || $age < self::AGE_MIN || $age > self::AGE_MAX) {
            $errors[] = 'age';
        }

        if (self::present($input['phone'] ?? null) && ! self::validPhone($input['phone'])) {
            $errors[] = 'phone';
        }

        if (self::present($input['address'] ?? null)) {
            $address = $input['address'];
            if (! is_string($address) || mb_strlen(trim($address)) > self::ADDRESS_MAX_LENGTH) {
                $errors[] = 'address';
            }
        }

        foreach (['rt', 'rw'] as $field) {
            if (self::present($input[$field] ?? null) && ! self::validAreaCode($input[$field])) {
                $errors[] = $field;
            }
        }

        $errors = array_merge($errors, self::territoryErrors($input, $territoryParents));

        return $errors;
    }

    public static function normalizePhone(string $phone): string
    {
        return trim($phone);
    }

    public static function validPhone(mixed $phone): bool
    {
        if (! is_string($phone)) {
            return false;
        }

        $phone = trim($phone);

        return preg_match('/^08\d+$/', $phone) === 1
            && strlen($phone) >= self::PHONE_MIN_DIGITS
            && strlen($phone) <= self::PHONE_MAX_DIGITS;
    }

    public static function validAreaCode(mixed $value): bool
    {
        if (! is_string($value)) {
            return false;
        }

        return preg_match('/^\d{1,'.self::RT_RW_MAX_LENGTH.'}$/', $value) === 1;
    }

    /**
     * @param  array<string, mixed>  $input
     * @param  array<string, string|null>  $territoryParents
     * @return list<string>
     */
    private static function territoryErrors(array $input, array $territoryParents): array
    {
        $errors = [];
        $chain = [
            'regency_id' => 'regency_province_id',
            'district_id' => 'district_regency_id',
            'village_id' => 'village_district_id',
        ];
        $parentSelected = [
            'regency_id' => 'province_id',
            'district_id' => 'regency_id',
            'village_id' => 'district_id',
        ];

        foreach ($chain as $child => $parentKey) {
            if (! self::present($input[$child] ?? null)) {
                continue;
            }

            $parentId = $territoryParents[$parentKey] ?? null;
            $selectedParent = $input[$parentSelected[$child]] ?? null;
            if (! is_string($parentId) || $parentId === '' || $parentId !== $selectedParent) {
                $errors[] = $child;
            }
        }

        return $errors;
    }

    private static function present(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '';
    }
}
