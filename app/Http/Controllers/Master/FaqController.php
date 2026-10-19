<?php

namespace App\Http\Controllers\Master;

use App\Domain\Access\EffectiveAccess;
use App\Domain\Faq\FaqWorkflow;
use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\User;
use App\Support\PanelToast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FaqController extends Controller
{
    public function index(Request $request, EffectiveAccess $access): Response
    {
        $actor = $this->actor($request, $access, 'faqs.view');
        $size = in_array((int) $request->query('ukuran'), [15, 50, 100], true) ? (int) $request->query('ukuran') : 15;
        $status = $request->string('status')->toString();
        $category = $request->integer('kategori');
        $query = Faq::query()->with('category');

        if (in_array($status, ['draft', 'published', 'archived'], true)) {
            $query->where('status', $status);
        }

        if ($category > 0) {
            $query->where('faq_category_id', $category);
        }

        $term = trim($request->string('q')->toString());

        if ($term !== '' && ! preg_match('/^\d{16}$/', $term)) {
            $query->where('question', 'like', '%'.$term.'%');
        }

        $rows = $query->orderBy('position')->orderBy('id')->paginate($size, ['*'], 'halaman')->withQueryString();
        $rows->setCollection($rows->getCollection()->map(fn (Faq $faq): array => [
            'id' => (string) $faq->id,
            'question' => $faq->question,
            'category' => $faq->category?->name ?? 'Umum',
            'status' => $this->label($faq->status),
            'position' => (string) $faq->position,
        ]));

        return Inertia::render('master/Faqs', [
            'faqs' => $rows,
            'categories' => FaqCategory::query()->orderBy('position')->orderBy('id')->get(['id', 'name'])
                ->map(fn (FaqCategory $category): array => ['id' => (string) $category->id, 'label' => $category->name])
                ->values(),
            'filters' => [
                'q' => $term,
                'status' => in_array($status, ['draft', 'published', 'archived'], true) ? $status : '',
                'kategori' => $category > 0 ? (string) $category : '',
            ],
            'canManage' => $access->allows($actor, 'faqs.manage'),
            'canPublish' => $access->allows($actor, 'faqs.publish'),
        ]);
    }

    public function show(Request $request, EffectiveAccess $access, Faq $faq): Response
    {
        $actor = $this->actor($request, $access, 'faqs.view');
        $faq->load('category');

        return Inertia::render('master/FaqPreview', [
            'entry' => [
                'id' => $faq->id,
                'question' => $faq->question,
                'answer' => $faq->answer,
                'category_id' => $faq->faq_category_id === null ? '' : (string) $faq->faq_category_id,
                'position' => $faq->position,
                'status' => $this->label($faq->status),
                'raw_status' => $faq->status,
            ],
            'categories' => FaqCategory::query()->orderBy('position')->orderBy('id')->get(['id', 'name'])
                ->map(fn (FaqCategory $category): array => ['id' => (string) $category->id, 'label' => $category->name])
                ->values(),
            'canManage' => $access->allows($actor, 'faqs.manage'),
            'canPublish' => $access->allows($actor, 'faqs.publish'),
        ]);
    }

    public function storeCategory(Request $request, EffectiveAccess $access, FaqWorkflow $workflow): RedirectResponse
    {
        $actor = $this->actor($request, $access, 'faqs.manage');
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'position' => ['nullable', 'integer', 'min:0', 'max:10000'],
        ], [], [
            'name' => 'Nama kategori',
            'position' => 'Urutan',
        ]);
        $workflow->saveCategory($actor, $data['name'], (int) ($data['position'] ?? 0));
        PanelToast::success('Kategori FAQ disimpan.');

        return back();
    }

    public function store(Request $request, EffectiveAccess $access, FaqWorkflow $workflow): RedirectResponse
    {
        $actor = $this->actor($request, $access, 'faqs.manage');
        $workflow->save($actor, $this->fields($request));
        PanelToast::success('Draf FAQ disimpan.');

        return back();
    }

    public function update(Request $request, EffectiveAccess $access, FaqWorkflow $workflow, Faq $faq): RedirectResponse
    {
        $actor = $this->actor($request, $access, 'faqs.manage');
        $workflow->save($actor, $this->fields($request), $faq);
        PanelToast::success('FAQ disimpan.');

        return back();
    }

    public function publish(Request $request, EffectiveAccess $access, FaqWorkflow $workflow, Faq $faq): RedirectResponse
    {
        $actor = $this->actor($request, $access, 'faqs.publish');
        $workflow->publish($actor, $faq);
        PanelToast::success('FAQ diterbitkan.');

        return back();
    }

    public function unpublish(Request $request, EffectiveAccess $access, FaqWorkflow $workflow, Faq $faq): RedirectResponse
    {
        $actor = $this->actor($request, $access, 'faqs.publish');
        $workflow->unpublish($actor, $faq);
        PanelToast::success('FAQ dikembalikan ke draf.');

        return back();
    }

    public function archive(Request $request, EffectiveAccess $access, FaqWorkflow $workflow, Faq $faq): RedirectResponse
    {
        $actor = $this->actor($request, $access, 'faqs.publish');
        $workflow->archive($actor, $faq);
        PanelToast::success('FAQ diarsipkan.');

        return back();
    }

    /**
     * @return array{faq_category_id: int|null, question: string, answer: string, position: int}
     */
    private function fields(Request $request): array
    {
        $data = $request->validate([
            'faq_category_id' => ['nullable', 'integer', 'exists:faq_categories,id'],
            'question' => ['required', 'string', 'max:180'],
            'answer' => ['required', 'string', 'max:20000'],
            'position' => ['nullable', 'integer', 'min:0', 'max:10000'],
        ], [], [
            'faq_category_id' => 'Kategori',
            'question' => 'Pertanyaan',
            'answer' => 'Jawaban',
            'position' => 'Urutan',
        ]);

        return [
            'faq_category_id' => isset($data['faq_category_id']) ? (int) $data['faq_category_id'] : null,
            'question' => $data['question'],
            'answer' => $data['answer'],
            'position' => (int) ($data['position'] ?? 0),
        ];
    }

    private function actor(Request $request, EffectiveAccess $access, string $permission): User
    {
        $actor = $request->user();
        abort_unless($actor instanceof User && $access->allows($actor, $permission), 403);

        return $actor;
    }

    private function label(string $status): string
    {
        return match ($status) {
            'published' => 'Terbit',
            'archived' => 'Arsip',
            default => 'Draf',
        };
    }
}
