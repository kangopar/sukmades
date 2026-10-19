<?php

namespace App\Http\Controllers\Master;

use App\Domain\Access\EffectiveAccess;
use App\Domain\Instrument\InstrumentWorkflow;
use App\Http\Controllers\Controller;
use App\Models\InstrumentElement;
use App\Models\InstrumentQuestion;
use App\Models\InstrumentVersion;
use App\Models\User;
use App\Support\PanelToast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InstrumentController extends Controller
{
    public function index(Request $request, EffectiveAccess $access): Response
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'instruments.view'), 403);

        $size = (int) $request->query('ukuran', 15);

        if (! in_array($size, [15, 50, 100], true)) {
            $size = 15;
        }

        $term = trim((string) $request->query('q', ''));

        if (preg_match('/^\d{16}$/', $term) === 1) {
            $term = '';
        }

        $term = str_replace(['%', '_'], '', $term);
        $family = (string) $request->query('keluarga', '');
        $status = (string) $request->query('status', '');
        $query = InstrumentVersion::query()->with('instrument')->orderByDesc('id');

        if ($term !== '') {
            $query->where(function ($inner) use ($term): void {
                $inner->where('status', 'like', '%'.$term.'%')
                    ->orWhere('source_verification', 'like', '%'.$term.'%')
                    ->orWhereHas('instrument', function ($instrument) use ($term): void {
                        $instrument->where('name', 'like', '%'.$term.'%')
                            ->orWhere('family', 'like', '%'.$term.'%');
                    });
            });
        }

        if (in_array($family, ['spkp', 'spak'], true)) {
            $query->whereHas('instrument', fn ($instrument) => $instrument->where('family', $family));
        }

        if (in_array($status, ['draft', 'in_review', 'revision_requested', 'approved', 'frozen', 'archived'], true)) {
            $query->where('status', $status);
        }

        $rows = $query->paginate($size, ['*'], 'halaman')->withQueryString()->through(fn (InstrumentVersion $version): array => [
            'id' => (string) $version->id,
            'family' => strtoupper($version->instrument->family),
            'name' => $version->instrument->name,
            'number' => $version->number,
            'status' => $this->statusLabel($version->status),
            'source' => $this->sourceLabel($version->source_verification),
        ]);

        return Inertia::render('master/Instruments', [
            'versions' => $rows,
            'filters' => [
                'keluarga' => $family,
                'status' => $status,
            ],
            'weightsOpen' => true,
            'canCreate' => $access->allows($actor, 'instruments.create'),
        ]);
    }

    public function show(Request $request, InstrumentVersion $version, EffectiveAccess $access, InstrumentWorkflow $workflow): Response
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'instruments.view'), 403);
        $version->load('instrument', 'elements.questions.options');
        $comparison = null;
        $otherId = (int) $request->query('banding', 0);

        if ($otherId > 0 && $otherId !== $version->id) {
            $other = InstrumentVersion::query()->find($otherId);

            if ($other instanceof InstrumentVersion) {
                $comparison = $workflow->compare($version, $other);
            }
        }

        $peers = InstrumentVersion::query()
            ->where('instrument_id', $version->instrument_id)
            ->whereKeyNot($version->id)
            ->orderByDesc('number')
            ->get(['id', 'number', 'status'])
            ->map(fn (InstrumentVersion $peer): array => [
                'id' => (string) $peer->id,
                'label' => 'Versi '.$peer->number.' · '.$this->statusLabel($peer->status),
            ])
            ->values();

        return Inertia::render('master/InstrumentVersion', [
            'version' => $this->payload($version),
            'peers' => $peers,
            'comparison' => $comparison,
            'emotes' => collect(InstrumentWorkflow::EMOTES)->map(fn (string $label, string $icon): array => [
                'id' => $icon,
                'label' => $label,
            ])->values(),
            'canEdit' => $access->allows($actor, 'instruments.update') && $version->isEditable(),
            'canCreate' => $access->allows($actor, 'instruments.create'),
            'canReview' => $access->allows($actor, 'instruments.review') && $version->status === 'in_review',
            'canActivate' => $access->allows($actor, 'instruments.activate') && $version->status === 'approved',
            'canArchive' => $access->allows($actor, 'instruments.archive') && in_array($version->status, ['frozen', 'approved'], true),
            'canDelete' => $access->allows($actor, 'instruments.update') && $version->isEditable(),
        ]);
    }

    public function preview(Request $request, InstrumentVersion $version, EffectiveAccess $access, InstrumentWorkflow $workflow): Response
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'instruments.view'), 403);

        return Inertia::render('master/InstrumentPreviewSheet', [
            'preview' => $workflow->preview($version),
            'versionId' => (string) $version->id,
        ]);
    }

    public function storeDraft(Request $request, EffectiveAccess $access, InstrumentWorkflow $workflow): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'instruments.create'), 403);
        $data = $request->validate(['family' => ['required', 'in:spkp,spak']]);
        $version = $workflow->createDraft($actor, $data['family']);
        PanelToast::success('Draf instrumen dibuat. Pertanyaan masih kosong dan belum resmi.');

        return to_route('admin.instruments.show', $version);
    }

    public function cloneVersion(Request $request, InstrumentVersion $version, EffectiveAccess $access, InstrumentWorkflow $workflow): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'instruments.create'), 403);
        $copy = $workflow->cloneVersion($actor, $version);
        PanelToast::success('Revisi draf dibuat dari versi yang dipilih. Sumber tidak berubah.');

        return to_route('admin.instruments.show', $copy);
    }

    public function updateQuestion(Request $request, InstrumentQuestion $question, EffectiveAccess $access, InstrumentWorkflow $workflow): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'instruments.update'), 403);
        $data = $request->validate([
            'prompt' => ['present', 'string', 'max:1000'],
            'direction' => ['nullable', 'in:higher_is_better,lower_is_better'],
            'options' => ['required', 'array', 'min:2'],
            'options.*.label' => ['required', 'string', 'max:150'],
            'options.*.icon_key' => ['required', 'string', 'max:64'],
            'options.*.normalized_score' => ['nullable', 'numeric'],
            'options.*.is_not_applicable' => ['boolean'],
        ]);
        $data['direction'] ??= $question->direction;
        $workflow->saveQuestion($actor, $question, $data);
        PanelToast::success('Pertanyaan instrumen disimpan.');

        return back();
    }

    public function saveElements(Request $request, InstrumentVersion $version, EffectiveAccess $access, InstrumentWorkflow $workflow): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'instruments.update'), 403);
        $data = $request->validate([
            'elements' => ['required', 'array', 'min:1'],
            'elements.*.id' => ['required', 'integer'],
            'elements.*.label' => ['required', 'string', 'max:150'],
            'elements.*.weight' => ['nullable', 'numeric'],
        ]);
        $workflow->saveElements($actor, $version, $data['elements']);
        PanelToast::success('Unsur dan urutan disimpan.');

        return back();
    }

    public function addElement(Request $request, InstrumentVersion $version, EffectiveAccess $access, InstrumentWorkflow $workflow): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'instruments.update'), 403);
        $workflow->addElement($actor, $version);
        PanelToast::success('Unsur draf ditambahkan.');

        return back();
    }

    public function addQuestion(Request $request, InstrumentElement $element, EffectiveAccess $access, InstrumentWorkflow $workflow): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'instruments.update'), 403);
        $workflow->addQuestion($actor, $element);
        PanelToast::success('Pertanyaan draf ditambahkan. Struktur ini belum dapat diaktifkan.');

        return back();
    }

    public function savePolicy(Request $request, InstrumentVersion $version, EffectiveAccess $access, InstrumentWorkflow $workflow): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'instruments.update'), 403);
        $data = $request->validate([
            'lowest_score_requires_reason' => ['required', 'boolean'],
            'reason_max_length' => ['required', 'integer', 'between:20,1000'],
        ]);
        $workflow->savePolicy($actor, $version, (bool) $data['lowest_score_requires_reason'], (int) $data['reason_max_length']);
        PanelToast::success('Kebijakan alasan disimpan.');

        return back();
    }

    public function submit(Request $request, InstrumentVersion $version, EffectiveAccess $access, InstrumentWorkflow $workflow): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'instruments.update'), 403);
        $workflow->submit($actor, $version);
        PanelToast::success('Versi diajukan untuk ditinjau.');

        return back();
    }

    public function review(Request $request, InstrumentVersion $version, EffectiveAccess $access, InstrumentWorkflow $workflow): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'instruments.review'), 403);
        $data = $request->validate([
            'decision' => ['required', 'in:approved,revision'],
            'review_note' => ['nullable', 'string', 'max:5000'],
        ]);
        $workflow->review($actor, $version, $data['decision'], (string) ($data['review_note'] ?? ''));
        PanelToast::success($data['decision'] === 'approved' ? 'Versi disetujui. Sumber regulator tidak otomatis terverifikasi.' : 'Versi dikembalikan untuk revisi.');

        return back();
    }

    public function activate(Request $request, InstrumentVersion $version, EffectiveAccess $access, InstrumentWorkflow $workflow): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'instruments.activate'), 403);
        $workflow->activate($actor, $version);
        PanelToast::success('Versi menjadi rilis aktif. Konfigurasi lama tetap memakai paket lama.');

        return back();
    }

    public function archive(Request $request, InstrumentVersion $version, EffectiveAccess $access, InstrumentWorkflow $workflow): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'instruments.archive'), 403);
        $workflow->archive($actor, $version);
        PanelToast::success('Versi diarsipkan. Jawaban dan konfigurasi lama tetap menunjuk versi ini.');

        return back();
    }

    public function destroy(Request $request, InstrumentVersion $version, EffectiveAccess $access, InstrumentWorkflow $workflow): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'instruments.update'), 403);
        $workflow->destroyDraft($actor, $version);
        PanelToast::success('Draf yang belum terpakai dihapus.');

        return to_route('admin.instruments.index');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(InstrumentVersion $version): array
    {
        return [
            'id' => (string) $version->id,
            'number' => $version->number,
            'family' => strtoupper($version->instrument->family),
            'name' => $version->instrument->name,
            'status' => $version->status,
            'status_label' => $this->statusLabel($version->status),
            'verification' => $version->instrument->verification_status,
            'source_verification' => $version->source_verification,
            'source_label' => $this->sourceLabel($version->source_verification),
            'source_note' => $version->instrument->source_note,
            'review_note' => $version->review_note,
            'scoring_policy' => $version->scoring_policy,
            'cloned_from_id' => $version->cloned_from_id === null ? null : (string) $version->cloned_from_id,
            'lowest_score_requires_reason' => $version->lowest_score_requires_reason,
            'reason_max_length' => $version->reason_max_length,
            'irrelevant_policy' => $version->irrelevant_policy,
            'weight' => $version->weight,
            'elements' => $version->elements->map(fn (InstrumentElement $element): array => [
                'id' => (string) $element->id,
                'position' => $element->position,
                'label' => $element->label,
                'weight' => $element->weight,
                'questions' => $element->questions->map(fn (InstrumentQuestion $question): array => [
                    'id' => (string) $question->id,
                    'prompt' => $question->prompt,
                    'direction' => $question->direction,
                    'options' => $question->options->map(fn ($option): array => [
                        'position' => $option->position,
                        'label' => $option->label,
                        'icon_key' => $option->icon_key,
                        'normalized_score' => (string) $option->normalized_score,
                        'is_not_applicable' => (bool) $option->is_not_applicable,
                    ])->values(),
                ])->values(),
            ])->values(),
        ];
    }

    private function statusLabel(string $status): string
    {
        return match ($status) {
            'draft' => 'Draf',
            'in_review' => 'Ditinjau',
            'revision_requested' => 'Perlu revisi',
            'approved' => 'Disetujui',
            'frozen' => 'Aktif',
            'archived' => 'Diarsipkan',
            default => $status,
        };
    }

    private function sourceLabel(?string $source): string
    {
        return match ($source) {
            'owner_recorded' => 'Diterima pemilik',
            'regulator_matched' => 'Cocok naskah regulator',
            default => 'Belum dicocokkan',
        };
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
