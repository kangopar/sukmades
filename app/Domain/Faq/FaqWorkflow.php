<?php

declare(strict_types=1);

namespace App\Domain\Faq;

use App\Domain\Master\OperationalAuditor;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class FaqWorkflow
{
    public function __construct(
        private readonly FaqHtml $html,
        private readonly FaqBoard $board,
        private readonly OperationalAuditor $auditor,
    ) {}

    public function saveCategory(User $actor, string $name, int $position, ?FaqCategory $category = null): FaqCategory
    {
        $category ??= new FaqCategory;
        $category->fill(['name' => $name, 'position' => $position])->save();
        $this->auditor->record($actor, 'faq.category_saved', null, 'faq_category', $category->id, [
            'after' => ['status' => 'draft'],
        ]);
        $this->board->forget();

        return $category;
    }

    /**
     * @param  array{faq_category_id: int|null, question: string, answer: string, position: int}  $input
     */
    public function save(User $actor, array $input, ?Faq $faq = null): Faq
    {
        $answer = $this->html->clean($input['answer']);

        if ($this->html->plain($answer) === '') {
            throw ValidationException::withMessages([
                'answer' => 'Jawaban harus berisi teks yang aman.',
            ]);
        }

        $faq ??= new Faq;
        $wasPublished = $faq->exists && $faq->status === 'published';
        $faq->fill([
            'faq_category_id' => $input['faq_category_id'],
            'question' => $input['question'],
            'answer' => $answer,
            'position' => $input['position'],
        ]);

        if (! $faq->exists) {
            $faq->status = 'draft';
        }

        $faq->save();
        $this->auditor->record($actor, 'faq.saved', null, 'faq', $faq->id, [
            'before' => ['status' => $wasPublished ? 'published' : 'draft'],
            'after' => ['status' => $faq->status],
        ]);

        if ($wasPublished || $faq->status === 'published') {
            $this->board->forget();
        }

        return $faq;
    }

    public function publish(User $actor, Faq $faq): void
    {
        $from = $faq->status;
        DB::transaction(function () use ($actor, $faq, $from): void {
            $faq->forceFill([
                'status' => 'published',
                'published_at' => now(),
                'archived_at' => null,
            ])->save();
            $this->auditor->record($actor, 'faq.published', null, 'faq', $faq->id, [
                'before' => ['status' => $from],
                'after' => ['status' => 'published'],
            ]);
        });
        $this->board->forget();
    }

    public function unpublish(User $actor, Faq $faq): void
    {
        $from = $faq->status;
        DB::transaction(function () use ($actor, $faq, $from): void {
            $faq->forceFill([
                'status' => 'draft',
                'published_at' => null,
                'archived_at' => null,
            ])->save();
            $this->auditor->record($actor, 'faq.unpublished', null, 'faq', $faq->id, [
                'before' => ['status' => $from],
                'after' => ['status' => 'draft'],
            ]);
        });
        $this->board->forget();
    }

    public function archive(User $actor, Faq $faq): void
    {
        $from = $faq->status;
        DB::transaction(function () use ($actor, $faq, $from): void {
            $faq->forceFill([
                'status' => 'archived',
                'archived_at' => now(),
            ])->save();
            $this->auditor->record($actor, 'faq.archived', null, 'faq', $faq->id, [
                'before' => ['status' => $from],
                'after' => ['status' => 'archived'],
            ]);
        });
        $this->board->forget();
    }
}
