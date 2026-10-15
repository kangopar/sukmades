<?php

declare(strict_types=1);

namespace App\Domain\Survey;

use App\Domain\Identity\NikVault;

final class ProfileContextStore
{
    public function put(NikVault $vault, int $configurationId, array $context): int
    {
        $current = $this->get($vault, $configurationId);
        $context['generation'] = ((int) ($current['generation'] ?? 0)) + 1;
        session()->put($this->key($configurationId), $vault->encrypt(json_encode($context, JSON_THROW_ON_ERROR)));

        return $context['generation'];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function get(NikVault $vault, int $configurationId): ?array
    {
        $payload = session($this->key($configurationId));

        if (! is_string($payload) || $payload === '') {
            return null;
        }

        $decoded = json_decode($vault->decrypt($payload), true);

        return is_array($decoded) ? $decoded : null;
    }

    private function key(int $configurationId): string
    {
        return 'survey-context-'.$configurationId;
    }
}
