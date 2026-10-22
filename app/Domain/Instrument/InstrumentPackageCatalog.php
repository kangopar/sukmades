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
    /**
     * @return Collection<int, InstrumentVersion>
     */
    public function officialVersions(): Collection
    {
        return InstrumentVersion::query()
            ->with('instrument')
            ->whereIn('release_slot', ['spkp', 'spak'])
            ->where('status', 'frozen')
            ->whereHas('instrument', fn ($query) => $query->where('verification_status', 'verified'))
            ->get()
            ->sortBy(fn (InstrumentVersion $version): int => $version->release_slot === 'spkp' ? 0 : 1)
            ->values();
    }

    public function freezeOfficialActive(): InstrumentPackage
    {
        $versions = $this->officialVersions();

        if ($versions->pluck('release_slot')->unique()->count() < 2) {
            PanelToast::reject('service_id', 'Belum ada instrumen resmi yang aktif.');
        }

        return $this->create($versions, 'official_active', 'complete');
    }

    /**
     * Konfigurasi yang paketnya hanya sebagian dari instrumen resmi memakai paket lengkap.
     * Jawaban lama tetap pada paket yang tersimpan di pengiriman.
     */
    public function widenAnchorPackages(): int
    {
        $versions = $this->officialVersions();

        if ($versions->pluck('release_slot')->unique()->count() < 2) {
            return 0;
        }

        $wanted = $versions->pluck('id')->map(fn ($id): int => (int) $id)->sort()->values()->all();
        $package = null;
        $updated = 0;

        SurveyConfiguration::query()->with('package.members')->orderBy('id')->each(function (SurveyConfiguration $configuration) use ($wanted, $versions, &$package, &$updated): void {
            $members = $configuration->package?->members;
            $current = $members === null
                ? []
                : $members->pluck('instrument_version_id')->map(fn ($id): int => (int) $id)->sort()->values()->all();

            if ($current === $wanted || ($current !== [] && array_diff($current, $wanted) !== [])) {
                return;
            }

            $package ??= $this->create($versions, 'official_active', 'complete');
            $configuration->forceFill([
                'instrument_package_id' => $package->id,
                'instrument_version_id' => (int) $versions->first()->id,
            ])->saveQuietly();
            $updated++;
        });

        return $updated;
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
