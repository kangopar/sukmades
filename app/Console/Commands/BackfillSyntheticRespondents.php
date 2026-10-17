<?php

namespace App\Console\Commands;

use App\Domain\Identity\NikVault;
use Illuminate\Console\Command;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BackfillSyntheticRespondents extends Command
{
    protected $signature = 'survey:backfill-profiles';

    protected $description = 'Mengisi NIK 16 digit dan profil 1:1 untuk responden sintetis, tanpa menghapus baris lama.';

    public function handle(): int
    {
        $this->guard();
        $vault = NikVault::fromConfig();
        $places = $this->places();
        $educations = DB::table('respondent_educations')->pluck('code')->all();
        $occupations = DB::table('respondent_occupations')->pluck('code')->all();
        $educationSet = array_fill_keys($educations, true);
        $occupationSet = array_fill_keys($occupations, true);
        $educationFallback = (string) ($educations[0] ?? '1');
        $occupationFallback = (string) ($occupations[0] ?? '1');
        $sealed = 0;
        $retries = 0;

        while (true) {
            $rows = DB::table('respondents')
                ->where('nik_ciphertext', 'sintetis')
                ->orderBy('id')
                ->limit(200)
                ->get(['id']);

            if ($rows->isEmpty()) {
                break;
            }

            $ids = $rows->pluck('id')->map(fn ($id): int => (int) $id)->all();
            $snapshots = $this->snapshots($ids);
            $already = array_fill_keys(
                DB::table('respondent_profiles')->whereIn('respondent_id', $ids)->pluck('respondent_id')->map(fn ($id): int => (int) $id)->all(),
                true,
            );

            try {
                DB::transaction(function () use ($rows, $vault, $snapshots, $places, $already, $educationSet, $occupationSet, $educationFallback, $occupationFallback): void {
                    $profiles = [];
                    $now = now()->toDateTimeString();

                    foreach ($rows as $row) {
                        $id = (int) $row->id;
                        [$lookup, $cipher] = $this->seal($vault);
                        DB::table('respondents')->where('id', $id)->where('nik_ciphertext', 'sintetis')->update([
                            'lookup_key' => $lookup,
                            'nik_ciphertext' => $cipher,
                            'proof_status' => 'proven',
                            'updated_at' => $now,
                        ]);

                        if (! isset($already[$id])) {
                            $profiles[] = $this->profile(
                                $id,
                                $snapshots[$id] ?? null,
                                $vault,
                                $places,
                                $educationSet,
                                $occupationSet,
                                $educationFallback,
                                $occupationFallback,
                                $now,
                            );
                        }
                    }

                    if ($profiles !== []) {
                        DB::table('respondent_profiles')->insert($profiles);
                    }
                });
            } catch (UniqueConstraintViolationException) {
                $retries++;

                if ($retries > 5) {
                    throw new RuntimeException('Kunci pencarian bentrok berulang. Batch dihentikan.');
                }

                $this->warn('Bentrok kunci pencarian. Batch diulang.');

                continue;
            }

            $retries = 0;
            $sealed += $rows->count();

            if ($sealed % 5000 === 0) {
                $this->info('NIK dan profil diproses: '.$sealed);
            }
        }

        $this->fillMissingProfiles($vault, $places, $educationSet, $occupationSet, $educationFallback, $occupationFallback);
        DB::table('respondents')
            ->where('nik_ciphertext', '!=', 'sintetis')
            ->where('proof_status', '!=', 'proven')
            ->update(['proof_status' => 'proven', 'updated_at' => now()]);
        $this->report();

        return self::SUCCESS;
    }

    private function guard(): void
    {
        if (is_file(base_path('bootstrap/cache/config.php'))) {
            throw new RuntimeException('Cache konfigurasi aktif. Perintah ditolak.');
        }

        $name = (string) (DB::selectOne('select database() as name')->name ?? '');

        if ($name !== 'sukmades') {
            throw new RuntimeException('Perintah hanya untuk basis aplikasi.');
        }
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function seal(NikVault $vault): array
    {
        $nik = '00'.str_pad((string) random_int(0, 99999999999999), 14, '0', STR_PAD_LEFT);
        $lookup = $vault->lookupKey($nik);
        $cipher = $vault->encrypt($nik);

        return [$lookup, $cipher];
    }

    /**
     * @param  list<int>  $ids
     * @return array<int, object>
     */
    private function snapshots(array $ids): array
    {
        $rows = DB::table('survey_submissions as s')
            ->join('survey_configurations as c', 'c.id', '=', 's.survey_configuration_id')
            ->whereIn('s.respondent_id', $ids)
            ->orderBy('s.id')
            ->get([
                's.respondent_id',
                's.sex_snapshot',
                's.age_snapshot',
                's.education_snapshot',
                's.occupation_snapshot',
                'c.territory_id',
            ]);
        $map = [];

        foreach ($rows as $row) {
            $id = (int) $row->respondent_id;

            if (! isset($map[$id])) {
                $map[$id] = $row;
            }
        }

        return $map;
    }

    /**
     * @param  array<int, array<string, string>>  $places
     * @param  array<string, true>  $educationSet
     * @param  array<string, true>  $occupationSet
     * @return array<string, mixed>
     */
    private function profile(
        int $id,
        ?object $snapshot,
        NikVault $vault,
        array $places,
        array $educationSet,
        array $occupationSet,
        string $educationFallback,
        string $occupationFallback,
        string $now,
    ): array {
        $education = (string) ($snapshot->education_snapshot ?? $educationFallback);
        $occupation = (string) ($snapshot->occupation_snapshot ?? $occupationFallback);
        $sex = (string) ($snapshot->sex_snapshot ?? 'laki-laki');
        $age = (int) ($snapshot->age_snapshot ?? 30);
        $territoryId = (int) ($snapshot->territory_id ?? 0);
        $place = $places[$territoryId] ?? $places[0];
        $rt = sprintf('%03d', ($id % 13) + 1);
        $rw = sprintf('%03d', (($id >> 3) % 13) + 1);

        if (! isset($educationSet[$education])) {
            $education = $educationFallback;
        }

        if (! isset($occupationSet[$occupation])) {
            $occupation = $occupationFallback;
        }

        if (! in_array($sex, ['laki-laki', 'perempuan'], true)) {
            $sex = 'laki-laki';
        }

        $age = max(17, min(120, $age));

        return [
            'respondent_id' => $id,
            'full_name_ciphertext' => $vault->encrypt('Warga Sintetis '.str_pad((string) $id, 6, '0', STR_PAD_LEFT)),
            'phone_ciphertext' => $vault->encrypt('0800'.str_pad((string) ($id % 100000000), 8, '0', STR_PAD_LEFT)),
            'address_ciphertext' => $vault->encrypt('Alamat sintetis RT '.$rt.' RW '.$rw),
            'education' => $education,
            'occupation' => $occupation,
            'sex' => $sex,
            'age' => $age,
            'rt' => $rt,
            'rw' => $rw,
            'province_code' => $place['province_code'],
            'province_name' => $place['province_name'],
            'regency_code' => $place['regency_code'],
            'regency_name' => $place['regency_name'],
            'district_code' => $place['district_code'],
            'district_name' => $place['district_name'],
            'village_code' => $place['village_code'],
            'village_name' => $place['village_name'],
            'field_sources' => json_encode([
                'full_name' => 'manual',
                'phone' => 'manual',
                'address' => 'manual',
                'education' => 'catalog',
                'occupation' => 'catalog',
                'sex' => 'manual',
                'age' => 'manual',
                'rt' => 'manual',
                'rw' => 'manual',
                'province_code' => 'catalog',
                'regency_code' => 'catalog',
                'district_code' => 'catalog',
                'village_code' => 'catalog',
            ], JSON_THROW_ON_ERROR),
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function places(): array
    {
        $province = DB::table('domicile_areas')->where('kind', 'provinsi')->whereRaw('lower(name) = ?', ['jawa timur'])->first();
        $regency = $province === null
            ? null
            : DB::table('domicile_areas')->where('kind', 'kabupaten')->where('parent_code', $province->code)->whereRaw('lower(name) like ?', ['%banyuwangi%'])->first();
        $districts = $regency === null
            ? collect()
            : DB::table('domicile_areas')->where('kind', 'kecamatan')->where('parent_code', $regency->code)->get();
        $villages = $districts->isEmpty()
            ? collect()
            : DB::table('domicile_areas')->where('kind', 'desa')->whereIn('parent_code', $districts->pluck('code')->all())->get();
        $districtByName = [];

        foreach ($districts as $district) {
            $districtByName[$this->normalize((string) $district->name)] = $district;
        }

        $villageByParent = [];

        foreach ($villages as $village) {
            $villageByParent[$village->parent_code][$this->normalize((string) $village->name)] = $village;
        }

        $fallbackVillage = $villages->first();
        $fallbackDistrict = $fallbackVillage === null ? null : $districts->firstWhere('code', $fallbackVillage->parent_code);
        $fallback = [
            'province_code' => $this->clip((string) ($province->code ?? '35'), 16),
            'province_name' => $this->clip((string) ($province->name ?? 'Jawa Timur'), 120),
            'regency_code' => $this->clip((string) ($regency->code ?? '3510'), 16),
            'regency_name' => $this->clip((string) ($regency->name ?? 'Banyuwangi'), 120),
            'district_code' => $this->clip((string) ($fallbackDistrict->code ?? '351000'), 16),
            'district_name' => $this->clip((string) ($fallbackDistrict->name ?? 'Kecamatan'), 120),
            'village_code' => $this->clip((string) ($fallbackVillage->code ?? '3510000001'), 16),
            'village_name' => $this->clip((string) ($fallbackVillage->name ?? 'Desa'), 120),
        ];
        $territories = DB::table('territories as v')
            ->leftJoin('territories as d', 'd.id', '=', 'v.parent_id')
            ->whereIn('v.kind', ['desa', 'kelurahan'])
            ->get(['v.id', 'v.name as village', 'd.name as district']);
        $map = [0 => $fallback];
        $matched = 0;

        foreach ($territories as $territory) {
            $district = $districtByName[$this->normalize((string) $territory->district)] ?? $fallbackDistrict;
            $village = null;

            if ($district !== null) {
                $village = $villageByParent[$district->code][$this->normalize((string) $territory->village)] ?? null;
            }

            if ($village === null || $district === null) {
                $map[(int) $territory->id] = $fallback;

                continue;
            }

            $matched++;
            $map[(int) $territory->id] = [
                'province_code' => $fallback['province_code'],
                'province_name' => $fallback['province_name'],
                'regency_code' => $fallback['regency_code'],
                'regency_name' => $fallback['regency_name'],
                'district_code' => $this->clip((string) $district->code, 16),
                'district_name' => $this->clip((string) $district->name, 120),
                'village_code' => $this->clip((string) $village->code, 16),
                'village_name' => $this->clip((string) $village->name, 120),
            ];
        }

        $this->info('Desa wilayah cocok dengan katalog: '.$matched.' dari '.$territories->count());

        return $map;
    }

    private function normalize(string $name): string
    {
        $name = mb_strtolower(trim($name));
        $name = preg_replace('/^(desa|kelurahan|kecamatan|kabupaten|kota)\s+/', '', $name) ?? $name;

        $key = preg_replace('/[^a-z0-9]+/', '', $name) ?? '';
        $aliases = [
            'stail' => 'setail',
            'kemendung' => 'kumendung',
            'pengantigan' => 'pengatigan',
            'seneporejo' => 'sineporejo',
            'sumberbuluh' => 'sumberbulu',
            'kalipahit' => 'kalipait',
        ];

        return $aliases[$key] ?? $key;
    }

    private function clip(string $value, int $length): string
    {
        return mb_substr($value, 0, $length);
    }

    /**
     * @param  array<int, array<string, string>>  $places
     * @param  array<string, true>  $educationSet
     * @param  array<string, true>  $occupationSet
     */
    private function fillMissingProfiles(
        NikVault $vault,
        array $places,
        array $educationSet,
        array $occupationSet,
        string $educationFallback,
        string $occupationFallback,
    ): void {
        while (true) {
            $ids = DB::table('respondents as r')
                ->join('survey_submissions as s', function ($join): void {
                    $join->on('s.respondent_id', '=', 'r.id')->where('s.receipt', 'like', 'SYN%');
                })
                ->leftJoin('respondent_profiles as p', 'p.respondent_id', '=', 'r.id')
                ->whereNull('p.id')
                ->orderBy('r.id')
                ->limit(200)
                ->distinct()
                ->pluck('r.id')
                ->map(fn ($id): int => (int) $id)
                ->all();

            if ($ids === []) {
                break;
            }

            $snapshots = $this->snapshots($ids);
            $now = now()->toDateTimeString();
            $profiles = [];

            foreach ($ids as $id) {
                $profiles[] = $this->profile($id, $snapshots[$id] ?? null, $vault, $places, $educationSet, $occupationSet, $educationFallback, $occupationFallback, $now);
            }

            DB::table('respondent_profiles')->insert($profiles);
        }
    }

    private function report(): void
    {
        $respondents = (int) DB::table('respondents')->count();
        $profiles = (int) DB::table('respondent_profiles')->count();
        $placeholder = (int) DB::table('respondents')->where('nik_ciphertext', 'sintetis')->count();
        $unproven = (int) DB::table('respondents')->where('nik_ciphertext', '!=', 'sintetis')->where('proof_status', '!=', 'proven')->count();
        $shortKey = (int) DB::table('respondents')->whereRaw('char_length(lookup_key) <> 64')->count();
        $empty = (int) DB::table('respondent_profiles as p')
            ->whereExists(function ($query): void {
                $query->selectRaw('1')
                    ->from('survey_submissions as s')
                    ->whereColumn('s.respondent_id', 'p.respondent_id')
                    ->where('s.receipt', 'like', 'SYN%');
            })
            ->where(function ($query): void {
                foreach ([
                    'full_name_ciphertext', 'phone_ciphertext', 'address_ciphertext', 'education', 'occupation', 'sex',
                    'rt', 'rw', 'province_code', 'province_name', 'regency_code', 'regency_name',
                    'district_code', 'district_name', 'village_code', 'village_name', 'field_sources',
                ] as $column) {
                    $query->orWhereNull('p.'.$column)->orWhere('p.'.$column, '');
                }

                $query->orWhereNull('p.age');
            })->count();

        $this->info('Responden: '.$respondents);
        $this->info('Profil: '.$profiles);
        $this->info('Penanda NIK tersisa: '.$placeholder);
        $this->info('Bukan proven: '.$unproven);
        $this->info('Kunci pencarian bukan 64: '.$shortKey);
        $this->info('Profil belum lengkap: '.$empty);

        if ($profiles !== $respondents || $placeholder !== 0 || $unproven !== 0 || $shortKey !== 0 || $empty !== 0) {
            throw new RuntimeException('Profil atau NIK sintetis belum lengkap.');
        }
    }
}
