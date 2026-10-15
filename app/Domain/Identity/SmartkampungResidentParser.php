<?php

declare(strict_types=1);

namespace App\Domain\Identity;

use App\Domain\Master\RespondentCatalog;
use App\Models\DomicileArea;
use Carbon\CarbonImmutable;

/**
 * Memetakan objek data penduduk Smartkampung ke kolom profil.
 * Tanggal lahir tidak disimpan. Kode jenis kelamin 1 dan 2 mengikuti D-028.
 */
final class SmartkampungResidentParser
{
    /**
     * @param  array<string, mixed>  $data
     * @return array<string, MappedPopulationField>
     */
    public function map(array $data): array
    {
        $fields = [];
        $this->text($fields, 'full_name', $data['nama_lengkap'] ?? null);
        $this->text($fields, 'address', $data['alamat'] ?? null);
        $this->text($fields, 'rt', $data['rt'] ?? null);
        $this->text($fields, 'rw', $data['rw'] ?? null);
        $this->catalog($fields, 'education', $data['pendidikan_akhir'] ?? null, RespondentCatalog::allowsEducation(...));
        $this->catalog($fields, 'occupation', $data['jenis_pekerjaan'] ?? null, RespondentCatalog::allowsOccupation(...));
        $this->sex($fields, $data['jenis_kelamin'] ?? null);
        $this->age($fields, $data['tanggal_lahir'] ?? null);
        $this->domicile($fields, $data);

        return $fields;
    }

    /**
     * @param  array<string, MappedPopulationField>  $fields
     */
    private function text(array &$fields, string $field, mixed $value): void
    {
        $text = $this->scalar($value);

        if ($text === null) {
            return;
        }

        $fields[$field] = new MappedPopulationField($text, 'smartkampung');
    }

    /**
     * @param  array<string, MappedPopulationField>  $fields
     * @param  callable(string): bool  $allows
     */
    private function catalog(array &$fields, string $field, mixed $value, callable $allows): void
    {
        $text = $this->scalar($value);

        if ($text === null || ! $allows($text)) {
            return;
        }

        $fields[$field] = new MappedPopulationField($text, 'smartkampung');
    }

    /**
     * @param  array<string, MappedPopulationField>  $fields
     */
    private function sex(array &$fields, mixed $value): void
    {
        $mapped = match ($this->scalar($value)) {
            '1' => 'laki-laki',
            '2' => 'perempuan',
            default => null,
        };

        if ($mapped === null) {
            return;
        }

        $fields['sex'] = new MappedPopulationField($mapped, 'smartkampung');
    }

    /**
     * @param  array<string, MappedPopulationField>  $fields
     */
    private function age(array &$fields, mixed $value): void
    {
        $text = $this->scalar($value);

        if ($text === null) {
            return;
        }

        $birth = CarbonImmutable::createFromFormat('!Y-m-d', $text, 'Asia/Jakarta');

        if (! $birth instanceof CarbonImmutable || $birth->format('Y-m-d') !== $text) {
            return;
        }

        $errors = CarbonImmutable::getLastErrors();

        if (is_array($errors) && (($errors['warning_count'] ?? 0) > 0 || ($errors['error_count'] ?? 0) > 0)) {
            return;
        }

        $today = CarbonImmutable::now('Asia/Jakarta')->startOfDay();
        $birth = $birth->startOfDay();

        if ($birth->greaterThan($today)) {
            return;
        }

        $years = $birth->diff($today)->y;

        if ($years < RespondentProfileRules::AGE_MIN || $years > RespondentProfileRules::AGE_MAX) {
            return;
        }

        $fields['age'] = new MappedPopulationField((string) $years, 'smartkampung');
    }

    /**
     * @param  array<string, MappedPopulationField>  $fields
     * @param  array<string, mixed>  $data
     */
    private function domicile(array &$fields, array $data): void
    {
        $province = $this->digits($data['no_prop'] ?? null);

        if ($province === null || ! $this->area($province, 'provinsi', null)) {
            return;
        }

        $fields['province_code'] = new MappedPopulationField($province, 'smartkampung');
        $regencyFragment = $this->pad($this->digits($data['no_kab'] ?? null), 2);
        $regency = $regencyFragment === null ? null : $province.$regencyFragment;

        if ($regency === null || ! $this->area($regency, 'kabupaten', $province)) {
            return;
        }

        $fields['regency_code'] = new MappedPopulationField($regency, 'smartkampung');
        $districtFragment = $this->pad($this->digits($data['no_kec'] ?? null), 2);
        $district = $districtFragment === null ? null : $regency.$districtFragment;

        if ($district === null || ! $this->area($district, 'kecamatan', $regency)) {
            return;
        }

        $fields['district_code'] = new MappedPopulationField($district, 'smartkampung');
        $villageFragment = $this->pad($this->digits($data['no_kel'] ?? null), 4);
        $village = $villageFragment === null ? null : $district.$villageFragment;

        if ($village === null || ! $this->area($village, 'desa', $district)) {
            return;
        }

        $fields['village_code'] = new MappedPopulationField($village, 'smartkampung');
    }

    private function area(string $code, string $kind, ?string $parent): bool
    {
        return DomicileArea::query()
            ->where('code', $code)
            ->where('kind', $kind)
            ->where('parent_code', $parent)
            ->exists();
    }

    private function digits(mixed $value): ?string
    {
        $text = $this->scalar($value);

        if ($text === null || preg_match('/^\d+$/', $text) !== 1) {
            return null;
        }

        return $text;
    }

    private function pad(?string $value, int $length): ?string
    {
        if ($value === null || strlen($value) > $length) {
            return null;
        }

        return str_pad($value, $length, '0', STR_PAD_LEFT);
    }

    private function scalar(mixed $value): ?string
    {
        if (is_int($value) || is_float($value)) {
            $value = (string) $value;
        }

        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);

        return $value === '' ? null : $value;
    }
}
