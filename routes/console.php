<?php

use App\Domain\Reporting\ExportCleaner;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('exports:purge', function (ExportCleaner $cleaner): void {
    $count = $cleaner->purge();
    $this->info('Berkas kedaluwarsa dibersihkan: '.$count);
})->purpose('Menghapus berkas ekspor yang melewati masa berlaku tujuh hari');

Schedule::command('survey:aggregate-pending')->everyMinute()->withoutOverlapping();
Schedule::command('analytics:aggregate')->everyMinute()->withoutOverlapping();
Schedule::command('analytics:prune')->daily();
Schedule::command('exports:purge')->daily();
