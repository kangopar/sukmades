<?php

declare(strict_types=1);

require __DIR__.'/../../app/Domain/Identity/PopulationLookupStatus.php';
require __DIR__.'/../../app/Domain/Identity/MappedPopulationField.php';
require __DIR__.'/../../app/Domain/Identity/PopulationLookupResult.php';
require __DIR__.'/../../app/Domain/Identity/PopulationProvider.php';
require __DIR__.'/../../app/Domain/Identity/PopulationContract.php';
require __DIR__.'/../../app/Domain/Identity/PopulationContractUnconfirmed.php';
require __DIR__.'/../../app/Domain/Identity/PopulationFieldMapper.php';
require __DIR__.'/../../app/Domain/Identity/MockPopulationProvider.php';
require __DIR__.'/../../app/Domain/Identity/SmartkampungPopulationProvider.php';
require __DIR__.'/../../app/Domain/Identity/SmartkampungResidentParser.php';
require __DIR__.'/../../app/Domain/Identity/RespondentProfileRules.php';

use App\Domain\Identity\MappedPopulationField;
use App\Domain\Identity\MockPopulationProvider;
use App\Domain\Identity\PopulationContract;
use App\Domain\Identity\PopulationFieldMapper;
use App\Domain\Identity\PopulationLookupResult;
use App\Domain\Identity\PopulationLookupStatus;
use App\Domain\Identity\RespondentProfileRules;
use App\Domain\Identity\SmartkampungPopulationProvider;
use App\Domain\Identity\SmartkampungResidentParser;

$failures = [];

$check = function (bool $condition, string $message) use (&$failures): void {
    if (! $condition) {
        $failures[] = $message;
    }
};

$mapper = new PopulationFieldMapper;
$payload = [
    'nama' => 'Seseorang',
    'jenis_kelamin' => 'laki-laki',
    'tanggal_lahir' => '1990-01-01',
    'nik' => '0000000000000001',
];
$check($mapper->map($payload, ['full_name' => null, 'sex' => null]) === [], 'mapper mengabaikan payload saat peta field kosong');

$mapped = $mapper->map($payload, ['full_name' => 'nama']);
$check(isset($mapped['full_name']) && $mapped['full_name']->source === 'smartkampung', 'field yang dipetakan menyimpan sumber smartkampung');
$check(! isset($mapped['sex']), 'jenis kelamin tidak diisi dari digit atau kunci yang tidak dipetakan');
$check(! isset($mapped['age']), 'tanggal lahir tidak diubah menjadi usia tanpa kontrak');

$mock = new MockPopulationProvider([
    '0000000000000001' => new PopulationLookupResult(
        PopulationLookupStatus::Found,
        ['full_name' => new MappedPopulationField('Seseorang', 'smartkampung')],
        'mock',
    ),
    '0000000000000002' => new PopulationLookupResult(PopulationLookupStatus::Timeout, [], 'mock'),
]);
$found = $mock->lookup('0000000000000001');
$check($found->allowsManualCompletion(), 'data sebagian masih dapat dilengkapi');
$check(! isset($found->fields['phone']), 'field yang tidak tersedia tidak dikarang');
$check(! $mock->lookup('0000000000000002')->allowsManualCompletion(), 'timeout bukan not_found');
$check($mock->lookup('0000000000000003')->status === PopulationLookupStatus::NotFound, 'mock tanpa skrip menyatakan tidak ditemukan');

if (! function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        return $default;
    }
}

$config = require __DIR__.'/../../config/smartkampung.php';
$check(($config['api_key'] ?? null) === '', 'config tidak memuat api key');
$check(($config['field_map']['full_name'] ?? null) === 'nama_lengkap', 'nama lengkap memakai kunci nama_lengkap');
$check(($config['field_map']['sex'] ?? null) === null, 'kode jenis kelamin tidak dipetakan');
$check(($config['http_method'] ?? null) === 'GET', 'method penduduk adalah GET');
$check(($config['nik_placement'] ?? null) === 'path', 'NIK berada pada path');
$contract = PopulationContract::fromConfig($config);
$check($contract->isWireConfirmed(), 'bentuk respons yang diketahui membuat kontrak wire terisi');
new SmartkampungPopulationProvider($contract, $mapper, new SmartkampungResidentParser);

$profile = [
    'nik' => '0000000000000001',
    'full_name' => 'Seseorang',
    'education' => 'sma',
    'occupation' => 'swasta',
    'sex' => 'perempuan',
    'age' => 34,
    'phone' => '081234567890',
    'rt' => '007',
    'rw' => '001',
];
$check(RespondentProfileRules::validate($profile) === [], 'profil minimum yang sah lolos');
$check(RespondentProfileRules::validPhone(81234567890) === false, 'telepon integer ditolak');
$check(RespondentProfileRules::validPhone('0812-3456-7890') === false, 'telepon dengan tanda pisah ditolak');
$check(RespondentProfileRules::validPhone('081234567890') === true, 'telepon 12 digit diawali 08 diterima');
$check(RespondentProfileRules::validate([
    'nik' => '0000000000000001',
    'full_name' => 'Seseorang',
    'education' => 'sma',
    'occupation' => 'swasta',
    'sex' => 'laki-laki',
    'age' => 14,
]) !== [], 'usia di bawah 15 ditolak');
$check(RespondentProfileRules::validAreaCode('007'), 'RT mempertahankan nol awal');
$check(RespondentProfileRules::validate(['nik' => '123', 'full_name' => 'A', 'education' => 'sma', 'occupation' => 'swasta', 'sex' => 'laki-laki', 'age' => 200]) !== [], 'usia di luar rentang ditolak');
$check(RespondentProfileRules::validate([
    'nik' => '0000000000000001',
    'full_name' => 'Seseorang',
    'education' => 'sma',
    'occupation' => 'swasta',
    'sex' => 'laki-laki',
    'age' => 30,
    'village_id' => 'desa-domisili',
], ['village_district_id' => null]) !== [], 'kode wilayah tanpa parent tidak dipaksakan lewat nama');
$parameterNames = array_map(
    static fn (ReflectionParameter $parameter): string => $parameter->getName(),
    (new ReflectionMethod(RespondentProfileRules::class, 'validate'))->getParameters(),
);
$check(! in_array('service_unit_id', $parameterNames, true), 'validasi profil tidak mengikat unit layanan');

if ($failures !== []) {
    fwrite(STDERR, implode(PHP_EOL, $failures).PHP_EOL);
    exit(1);
}

echo 'identity-rules-ok'.PHP_EOL;
