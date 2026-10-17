<?php

declare(strict_types=1);

namespace App\Domain\Reporting;

use App\Models\ExportFile;
use Illuminate\Support\Facades\Storage;

final class ExportCleaner
{
    public function purge(): int
    {
        $expired = ExportFile::query()
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->get();

        foreach ($expired as $export) {
            if (is_string($export->storage_path) && $export->storage_path !== '') {
                Storage::disk('exports')->delete($export->storage_path);
            }

            $export->update([
                'status' => 'expired',
                'storage_path' => null,
            ]);
        }

        return $expired->count();
    }
}
