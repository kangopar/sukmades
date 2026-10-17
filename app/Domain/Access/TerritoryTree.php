<?php

declare(strict_types=1);

namespace App\Domain\Access;

use App\Models\Territory;

/**
 * Hierarki wilayah sekali per proses aplikasi, bukan satu query per desa.
 */
final class TerritoryTree
{
    /** @var array<int, list<int>>|null */
    private ?array $children = null;

    private ?string $revision = null;

    /**
     * @return list<int>
     */
    public function descendantIds(int $id): array
    {
        $this->ensureFresh();
        $ids = [];
        $stack = [$id];

        while ($stack !== []) {
            $current = array_pop($stack);
            $ids[] = $current;

            foreach ($this->children[$current] ?? [] as $child) {
                $stack[] = $child;
            }
        }

        return $ids;
    }

    public function revision(): string
    {
        $this->ensureFresh();

        return $this->revision ?? '0';
    }

    public function forget(): void
    {
        $this->children = null;
        $this->revision = null;
    }

    private function ensureFresh(): void
    {
        $stamp = Territory::query()->selectRaw('COUNT(*) as total, COALESCE(MAX(updated_at), "") as latest')->first();
        $token = ((int) $stamp?->total).':'.((string) $stamp?->latest);

        if ($this->children !== null && $this->revision === $token) {
            return;
        }

        $this->children = null;
        $this->revision = $token;
        $this->load();
    }

    private function load(): void
    {
        $rows = Territory::query()->get(['id', 'parent_id']);
        $children = [];

        foreach ($rows as $row) {
            $parent = (int) ($row->parent_id ?? 0);
            $children[$parent][] = (int) $row->id;
        }

        $this->children = $children;
    }
}
