<?php

namespace App\Console\Commands;

use App\Domain\Master\BanyuwangiAccountImporter;
use Illuminate\Console\Command;

class ImportBanyuwangiUnitsCommand extends Command
{
    protected $signature = 'master:import-banyuwangi {--password=}';

    protected $description = 'Membuat wilayah dan akun kecamatan serta desa Kabupaten Banyuwangi.';

    public function handle(BanyuwangiAccountImporter $importer): int
    {
        $password = $this->option('password');

        if (! is_string($password) || $password === '') {
            $this->error('Password akun wajib diisi lewat opsi dan tidak dibaca dari repository.');

            return self::FAILURE;
        }

        $path = database_path('data/banyuwangi-units.json');
        $districts = json_decode((string) file_get_contents($path), true);

        if (! is_array($districts)) {
            $this->error('Daftar kecamatan Banyuwangi tidak dapat dibaca.');

            return self::FAILURE;
        }

        $counts = $importer->import($districts, $password);

        foreach ($counts as $name => $count) {
            $this->line($name.'='.$count);
        }

        return self::SUCCESS;
    }
}
