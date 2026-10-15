<?php

namespace App\Console\Commands;

use App\Domain\Master\SurveyMasterImporter;
use Illuminate\Console\Command;

class ImportSurveyMasterCommand extends Command
{
    protected $signature = 'master:import-survey-catalog {path?}';

    protected $description = 'Memuat domisili, pendidikan, pekerjaan, dan kategori layanan dari berkas master.';

    public function handle(SurveyMasterImporter $importer): int
    {
        $path = (string) ($this->argument('path') ?: database_path('data/master_data_survey.sql'));

        if (! is_file($path)) {
            $this->error('Berkas master tidak ditemukan.');

            return self::FAILURE;
        }

        $counts = $importer->import((string) file_get_contents($path));

        foreach ($counts as $name => $count) {
            $this->line($name.'='.$count);
        }

        return self::SUCCESS;
    }
}
