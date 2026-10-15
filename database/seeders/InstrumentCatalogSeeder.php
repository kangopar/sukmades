<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Instrument\InstrumentCatalog;
use Illuminate\Database\Seeder;

/**
 * Menghapus seluruh instrumen beserta unsur dan pertanyaannya, lalu mengisi SPKP id 1 dan SPAK id 2.
 */
class InstrumentCatalogSeeder extends Seeder
{
    public function run(): void
    {
        InstrumentCatalog::replace();
    }
}
