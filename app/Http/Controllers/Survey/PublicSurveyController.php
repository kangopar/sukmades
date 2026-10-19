<?php

namespace App\Http\Controllers\Survey;

use App\Domain\Identity\PopulationContract;
use App\Domain\Identity\RespondentProfileRules;
use App\Domain\Instrument\PublicQuestionnaire;
use App\Domain\Master\DomicileCatalog;
use App\Domain\Master\RespondentCatalog;
use App\Domain\Survey\RespondentLookup;
use App\Domain\Survey\SubmissionWriter;
use App\Domain\Survey\SurveyRejected;
use App\Http\Controllers\Controller;
use App\Models\SurveyConfiguration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PublicSurveyController extends Controller
{
    public function show(string $token): Response
    {
        $configuration = $this->configuration($token);
        $configuration->load('territory.parent.parent', 'services.service');
        abort_if($configuration->instrument_version_id === null, 404);
        $place = $configuration->territory;
        $district = $place->parent;
        $regency = $district?->parent;

        return Inertia::render('public/LiveSurvey', [
            'token' => $configuration->public_token,
            'title' => $configuration->name,
            'unit' => $place->name,
            'unitCode' => str_starts_with(strtoupper($place->code), 'DEMO') ? null : $place->code,
            'unitKind' => $place->kind,
            'district' => $district?->name ?? '',
            'regency' => $regency?->name ?? '',
            'availability' => $this->availability($configuration),
            'integrationReady' => PopulationContract::fromConfig(config('smartkampung'))->isWireConfirmed(),
            'services' => $configuration->services
                ->filter(fn ($link) => $link->service->status === 'active')
                ->map(fn ($link) => [
                    'id' => (string) $link->service_id,
                    'label' => $link->service->name,
                ])->values(),
            'questions' => PublicQuestionnaire::payload($configuration),
            'catalogs' => [
                'education' => $this->options(RespondentCatalog::educationOptions()),
                'occupation' => $this->options(RespondentCatalog::occupationOptions()),
                'sex' => $this->options(RespondentProfileRules::SEX_OPTIONS),
                'provinces' => DomicileCatalog::children(null),
            ],
            'proof' => 'tidak_dibuktikan',
        ]);
    }

    public function lookup(Request $request, string $token, RespondentLookup $lookup): JsonResponse
    {
        $configuration = $this->configuration($token);
        $nik = (string) $request->input('nik', '');

        return response()->json($lookup->lookup($configuration, $nik));
    }

    public function store(Request $request, string $token, SubmissionWriter $writer): JsonResponse
    {
        $configuration = $this->configuration($token);

        try {
            $receipt = $writer->submit($configuration, $request->only([
                'nik', 'generation', 'service_id', 'answers', 'comment', 'profile', 'idempotency_key',
            ]));
        } catch (SurveyRejected $rejected) {
            return response()->json([
                'error' => $rejected->error,
                'message' => $this->message($rejected->error, (int) $configuration->cooldown_hours),
            ], $rejected->status);
        }

        return response()->json(['receipt' => $receipt]);
    }

    private function configuration(string $token): SurveyConfiguration
    {
        $configuration = SurveyConfiguration::query()->where('public_token', $token)->firstOrFail();
        abort_unless($configuration->status === 'published', 404);

        return $configuration;
    }

    private function availability(SurveyConfiguration $configuration): string
    {
        if ($configuration->paused_at !== null) {
            return 'paused';
        }

        $now = now();

        if ($now->lt($configuration->starts_at) || $now->gte($configuration->ends_exclusive_at)) {
            return 'closed';
        }

        return 'open';
    }

    /**
     * @param  array<string, string>  $options
     * @return list<array{id: string, label: string}>
     */
    private function options(array $options): array
    {
        $rows = [];

        foreach ($options as $id => $label) {
            $rows[] = ['id' => (string) $id, 'label' => $label];
        }

        return $rows;
    }

    private function message(string $error, int $hours): string
    {
        return match ($error) {
            'cooldown' => 'Pengiriman berikutnya dapat dilakukan setelah '.$hours.' jam.',
            'paused' => 'Survei sedang dijeda.',
            'closed' => 'Survei berada di luar periode aktif.',
            'quota' => 'Kuota responden unik sudah penuh. Pengiriman ulang setelah jeda tetap dapat dicoba oleh peserta yang sudah terhitung.',
            'unavailable' => 'Layanan kependudukan belum dapat dipakai. Integrasi produksi belum siap.',
            'timeout' => 'Lookup kependudukan melebihi waktu. Jawaban di halaman ini tidak dikirim.',
            'stale_lookup' => 'Hasil pencarian sudah tidak berlaku. Ulangi pencarian sebelum mengirim.',
            'idempotency_conflict' => 'Kunci pengiriman yang sama dipakai untuk data yang berbeda.',
            'service' => 'Layanan tidak termasuk konfigurasi ini.',
            default => 'Pengiriman tidak dapat disimpan.',
        };
    }
}
