<?php

declare(strict_types=1);

namespace App\Domain\Audit;

use App\Domain\Access\EffectiveAccess;
use App\Models\FeedbackCase;
use App\Models\Territory;
use App\Models\User;

final class AuditObjectLink
{
    public function href(?string $type, ?int $id, ?Territory $territory, User $actor, EffectiveAccess $access): ?string
    {
        if ($type === null || $id === null || $id < 1) {
            return null;
        }

        [$permission, $url] = match ($type) {
            'follow_up' => ['followups.view', '/admin/tindak-lanjut/'.$id],
            'service' => ['services.view', '/admin/layanan/'.$id],
            'survey_configuration' => ['survey_configs.view', '/admin/konfigurasi/'.$id],
            'instrument_version' => ['instruments.view', '/admin/instrumen/'.$id],
            'feedback_case' => ['feedback.view', $this->feedbackUrl($id)],
            default => [null, null],
        };

        if ($permission === null || $url === null || ! $access->allows($actor, $permission, $territory)) {
            return null;
        }

        return $url;
    }

    private function feedbackUrl(int $id): ?string
    {
        $kind = FeedbackCase::query()->whereKey($id)->value('kind');
        if ($kind === 'comment') {
            return '/admin/kritik-saran/'.$id;
        }
        if ($kind === 'reason') {
            return '/admin/alasan-nilai-rendah/'.$id;
        }

        return null;
    }
}
