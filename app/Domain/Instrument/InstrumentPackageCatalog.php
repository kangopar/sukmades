<?php

declare(strict_types=1);

namespace App\Domain\Instrument;

use App\Models\InstrumentPackage;
use App\Models\InstrumentQuestion;
use App\Models\InstrumentVersion;
use App\Models\SurveyConfiguration;
use App\Support\PanelToast;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final class InstrumentPackageCatalog
{
    public function freezeOfficialActive(): InstrumentPackage
    {
        $versions = InstrumentVersion::query()
            ->with('instrument')
            ->whereIn('release_slot', ['spkp', 'spak'])
            ->where('status', '!=', 'draft')
            ->whereHas('instrument', fn ($query) => $query->where('verification_status', 'verified'))
            ->get()
            ->sortBy(fn (InstrumentVersion $version): int => $version->release_slot === 'spkp' ? 0 : 1)
            ->values();

        if ($versions->pluck('release_slot')->unique()->count() < 2) {
            PanelToast::reject('service_id', 'Belum ada instrumen resmi yang aktif.');
        }

        return $this->create($versions, 'official_active', 'complete');
    }

    public function attachAnchor(SurveyConfiguration $configuration): void
    {
        $version = InstrumentVersion::query()->find($configuration->instrument_version_id);

        if (! $version instanceof InstrumentVersion) {
            return;
        }

        $package = $this->create(collect([$version]), 'anchor', 'uncertain');
        $configuration->forceFill(['instrument_package_id' => $package->id])->save();
    }

    /**
     * @param  Collection<int, InstrumentVersion>  $versions
     */
    public function create(Collection $versions, string $basis, string $coverage): InstrumentPackage
    {
        return DB::transaction(function () use ($versions, $basis, $coverage): InstrumentPackage {
            $package = InstrumentPackage::query()->create([
                'coverage_status' => $coverage,
                'membership_basis' => $basis,
            ]);

            foreach ($versions->values() as $index => $version) {
                $package->members()->create([
                    'instrument_version_id' => $version->id,
                    'position' => $index + 1,
                ]);
            }

            return $package->load('members.version.instrument', 'members.version.elements.questions.options');
        });
    }

    /**
     * @return Collection<int, InstrumentQuestion>
     */
    public function questions(SurveyConfiguration $configuration): Collection
    {
        $configuration->loadMissing('package.members.version.elements.questions.options', 'package.members.version.instrument');
        $questions = collect();

        foreach ($configuration->package?->members ?? [] as $member) {
            foreach ($member->version->elements as $element) {
                $element->setRelation('version', $member->version);

                foreach ($element->questions as $question) {
                    $question->setRelation('element', $element);
                    $questions->put($question->id, $question);
                }
            }
        }

        return $questions;
    }

    public function anchorId(InstrumentPackage $package): int
    {
        $package->loadMissing('members');

        return (int) $package->members->sortBy('position')->first()->instrument_version_id;
    }
}
