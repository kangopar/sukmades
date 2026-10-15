<?php

namespace App\Http\Controllers;

use App\Models\InstrumentVersion;
use Inertia\Inertia;
use Inertia\Response;

class DemoInstrumentPreviewController extends Controller
{
    public function __invoke(InstrumentVersion $version): Response
    {
        $version->load('instrument', 'elements.questions.options');
        abort_unless($version->instrument->verification_status === 'draft', 404);

        return Inertia::render('admin/InstrumentPreview', [
            'draftPreview' => [
                'family' => strtoupper($version->instrument->family),
                'note' => $version->instrument->source_note,
                'questions' => $version->elements->flatMap(fn ($element) => $element->questions->map(fn ($question) => [
                    'prompt' => $question->prompt,
                    'options' => $question->options->map(fn ($option) => [
                        'label' => $option->label,
                        'icon' => $option->icon_key,
                        'score' => rtrim(rtrim(number_format((float) $option->normalized_score, 2, '.', ''), '0'), '.'),
                    ])->values(),
                ]))->values(),
            ],
        ]);
    }
}
