<?php

declare(strict_types=1);

namespace App\Domain\Faq;

use App\Models\Faq;
use Illuminate\Support\Facades\Cache;

final class FaqBoard
{
    public const KEY = 'public.faq.published';

    public function __construct(private readonly FaqHtml $html) {}

    /**
     * @return list<array{id: int, category: string, question: string, answer: string}>
     */
    public function published(): array
    {
        /** @var list<array{id: int, category: string, question: string, answer: string}> $rows */
        $rows = Cache::remember(self::KEY, 3600, function (): array {
            return Faq::query()
                ->with('category')
                ->where('status', 'published')
                ->orderBy('position')
                ->orderBy('id')
                ->get()
                ->map(fn (Faq $faq): array => [
                    'id' => $faq->id,
                    'category' => $faq->category?->name ?? 'Umum',
                    'question' => $faq->question,
                    'answer' => $this->html->clean($faq->answer),
                ])
                ->values()
                ->all();
        });

        return $rows;
    }

    public function forget(): void
    {
        Cache::forget(self::KEY);
    }
}
