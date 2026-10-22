<?php

declare(strict_types=1);

namespace App\Domain\Identity;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Throwable;

final class SmartkampungPopulationProvider implements PopulationProvider
{
    public function __construct(
        private readonly PopulationContract $contract,
        private readonly PopulationFieldMapper $mapper,
        private readonly SmartkampungResidentParser $residents,
    ) {}

    public function lookup(string $nik): PopulationLookupResult
    {
        if (! $this->contract->isWireConfirmed()) {
            throw new PopulationContractUnconfirmed($this->contract->missingWireFields());
        }

        if ($this->contract->apiKey === '' || ! str_starts_with($this->contract->endpoint, 'https://')) {
            return new PopulationLookupResult(PopulationLookupStatus::Unavailable, [], 'smartkampung');
        }

        if (preg_match('/^\d{16}$/', $nik) !== 1) {
            return new PopulationLookupResult(PopulationLookupStatus::Unavailable, [], 'smartkampung');
        }

        try {
            $response = Http::withOptions(['allow_redirects' => false])
                ->withHeaders([
                    'Accept' => 'application/json',
                    'AppName' => $this->contract->appName,
                    'ApiKey' => $this->contract->apiKey,
                ])
                ->connectTimeout(min(5, $this->contract->timeoutSeconds))
                ->timeout($this->contract->timeoutSeconds)
                ->get(rtrim($this->contract->endpoint, '/').'/'.$nik);
        } catch (ConnectionException) {
            return new PopulationLookupResult(PopulationLookupStatus::Timeout, [], 'smartkampung');
        } catch (Throwable) {
            return new PopulationLookupResult(PopulationLookupStatus::Unavailable, [], 'smartkampung');
        }

        if ($response->status() === 401) {
            return new PopulationLookupResult(PopulationLookupStatus::Unauthorized, [], 'smartkampung');
        }

        $payload = $response->json();

        if (! is_array($payload)) {
            return new PopulationLookupResult(PopulationLookupStatus::InvalidResponse, [], 'smartkampung');
        }

        $status = $payload['status'] ?? null;

        if ($status === 'unauthorized') {
            return new PopulationLookupResult(PopulationLookupStatus::Unauthorized, [], 'smartkampung');
        }

        $data = $payload['data'] ?? null;

        if ($status === 'success' && is_array($data) && ! array_is_list($data)) {
            return new PopulationLookupResult(PopulationLookupStatus::Found, $this->residents->map($data), 'smartkampung');
        }

        if ($response->status() === 404 && $status === 'error' && $data === null) {
            return new PopulationLookupResult(PopulationLookupStatus::NotFound, [], 'smartkampung');
        }

        return new PopulationLookupResult(PopulationLookupStatus::Unavailable, [], 'smartkampung');
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, MappedPopulationField>
     */
    public function mapPayload(array $payload): array
    {
        return $this->mapper->map($payload, $this->contract->fieldMap);
    }
}
