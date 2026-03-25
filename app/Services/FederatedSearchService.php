<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Calls peer company hubs for real-time vehicle/person data.
 *
 * Expected peer POST body: { "vin": "...", "plate_number": "..." } (optional fields).
 * Expected peer JSON response (flexible): { "incidents": [], "service_logs": [], "drivers": [] } or raw array payloads.
 */
class FederatedSearchService
{
    public function fetchFromPeers(int $excludeCompanyId, array $query, int $timeoutSeconds = 8): array
    {
        $peers = Company::query()
            ->where('status', true)
            ->where('id', '!=', $excludeCompanyId)
            ->whereNotNull('api_endpoint')
            ->where('api_endpoint', '!=', '')
            ->get();

        $results = [];

        foreach ($peers as $company) {
            try {
                $response = Http::withToken($company->api_token)
                    ->timeout($timeoutSeconds)
                    ->acceptJson()
                    ->asJson()
                    ->post($company->api_endpoint, $query);

                if (! $response->successful()) {
                    Log::warning('FederatedSearchService: peer HTTP error', [
                        'peer_company_id' => $company->id,
                        'status' => $response->status(),
                    ]);
                    $results[] = [
                        'peer_company_id' => $company->id,
                        'ok' => false,
                        'status' => $response->status(),
                        'body' => $response->json() ?? $response->body(),
                    ];

                    continue;
                }

                $results[] = [
                    'peer_company_id' => $company->id,
                    'ok' => true,
                    'data' => $response->json(),
                ];
            } catch (\Throwable $e) {
                Log::warning('FederatedSearchService: peer request failed', [
                    'peer_company_id' => $company->id,
                    'message' => $e->getMessage(),
                ]);
                $results[] = [
                    'peer_company_id' => $company->id,
                    'ok' => false,
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $results;
    }

    /**
     * @param  array<int, array<string, mixed>>  $peerResults
     */
    public function mergePeerPayloads(array $peerResults): array
    {
        $merged = [
            'incidents' => [],
            'service_logs' => [],
            'drivers' => [],
        ];

        foreach ($peerResults as $row) {
            if (($row['ok'] ?? false) !== true || ! isset($row['data']) || ! is_array($row['data'])) {
                continue;
            }

            $data = $row['data'];
            $merged['incidents'] = array_merge($merged['incidents'], $this->extractList($data, 'incidents'));
            $merged['service_logs'] = array_merge($merged['service_logs'], $this->extractList($data, 'service_logs'));
            $merged['drivers'] = array_merge($merged['drivers'], $this->extractList($data, 'drivers'));
        }

        return $merged;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return list<mixed>
     */
    private function extractList(array $data, string $key): array
    {
        $value = $data[$key] ?? [];

        if ($value instanceof Collection) {
            return $value->values()->all();
        }

        return is_array($value) ? array_values($value) : [];
    }
}
