<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domain\Instrument\InstrumentPackageCatalog;
use Illuminate\Console\Command;

class AttachOfficialSurveyPackage extends Command
{
    protected $signature = 'survey:attach-official-package';

    protected $description = 'Memasang paket SPKP dan SPAK yang aktif pada konfigurasi yang paketnya kosong atau separuh.';

    public function handle(InstrumentPackageCatalog $packages): int
    {
        $updated = $packages->widenAnchorPackages();
        $this->info('Konfigurasi yang dipasangi paket resmi: '.$updated);

        return self::SUCCESS;
    }
}
