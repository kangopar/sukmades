<?php

namespace App\Http\Controllers\Master;

use App\Domain\Access\EffectiveAccess;
use App\Domain\Master\OperationalAuditor;
use App\Http\Controllers\Controller;
use App\Models\Instrument;
use App\Models\InstrumentOption;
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
        abort_unless(
            $access->allows($actor, 'standards.view')
            || $access->allows($actor, 'integrations.manage'),
            403,
        );

        $instruments = Instrument::query()->with('versions')->orderBy('family')->orderBy('id')->get()
            ->map(fn (Instrument $instrument) => [
                'id' => (string) ($instrument->versions->sortByDesc('number')->first()?->id ?? $instrument->id),
                'family' => strtoupper($instrument->family),
                'name' => $instrument->name,
                'status' => $instrument->verification_status === 'verified' ? 'Diverifikasi' : 'Draf',
                'source_note' => $instrument->source_note,
            ]);

        return Inertia::render('master/Instruments', [
            'instruments' => $instruments,
            'weightsOpen' => true,
        ]);
    }

    public function show(Request $request, InstrumentVersion $version, EffectiveAccess $access): Response
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'standards.view') || $access->allows($actor, 'integrations.manage'), 403);

        $version->load('instrument', 'elements.questions.options');

        return Inertia::render('master/InstrumentVersion', [
            'version' => [
                'id' => (string) $version->id,
                'family' => strtoupper($version->instrument->family),
                'status' => $version->status,
                'verification' => $version->instrument->verification_status,
                'source_note' => $version->instrument->source_note,
                'lowest_score_requires_reason' => $version->lowest_score_requires_reason,
                'reason_max_length' => $version->reason_max_length,
                'weight' => $version->weight,
                'elements' => $version->elements->map(fn ($element) => [
                    'label' => $element->label,
                    'weight' => $element->weight,
                    'questions' => $element->questions->map(fn ($question) => [
                        'id' => (string) $question->id,
                        'prompt' => $question->prompt,
                        'direction' => $question->direction,
                        'options' => $question->options->map(fn ($option) => [
                            'position' => $option->position,
                            'label' => $option->label,
                            'icon_key' => $option->icon_key,
                            'normalized_score' => rtrim(rtrim(number_format((float) $option->normalized_score, 2, '.', ''), '0'), '.'),
                        ])->values(),
                    ])->values(),
                ])->values(),
            ],
            'canEdit' => $access->allows($actor, 'integrations.manage') && ! $version->isFrozen(),
        ]);
    }

    public function updateQuestion(Request $request, InstrumentQuestion $question, EffectiveAccess $access, OperationalAuditor $auditor): RedirectResponse
    {
        $actor = $this->actor($request);
        abort_unless($access->allows($actor, 'integrations.manage'), 403);

        $question->load('element.version');

        if ($question->element->version->isFrozen()) {
            PanelToast::reject('prompt', 'Versi instrumen yang sudah dibekukan tidak dapat diubah.');
        }

        $data = $request->validate([
            'prompt' => ['required', 'string', 'max:1000'],
            'options' => ['required', 'array', 'min:2'],
            'options.*.label' => ['required', 'string', 'max:150'],
            'options.*.icon_key' => ['required', 'string', 'max:64'],
            'options.*.normalized_score' => ['required', 'numeric', 'between:1,4'],
        ]);

        $question->update(['prompt' => $data['prompt']]);
        $question->options()->delete();

        foreach (array_values($data['options']) as $position => $option) {
            InstrumentOption::query()->create([
                'instrument_question_id' => $question->id,
                'position' => $position + 1,
                'label' => $option['label'],
                'icon_key' => $option['icon_key'],
                'normalized_score' => $option['normalized_score'],
            ]);
        }

        $auditor->record($actor, 'instrument.question_updated', null, 'instrument_question', $question->id, []);
        PanelToast::success('Pertanyaan instrumen disimpan.');

        return back();
    }

    private function actor(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
