<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesHubCompanyId;
use App\Models\Company;
use App\Models\Driver;
use App\Models\Incident;
use App\Services\FederatedSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PersonSearchController extends Controller
{
    use ResolvesHubCompanyId;

    public function __construct(
        private FederatedSearchService $federatedSearch
    ) {}

    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'personal_id' => ['required', 'string', 'max:64'],
        ]);

        $user = $request->user();
        $companyId = $this->resolveHubCompanyId($user);
        if ($companyId === null) {
            return response()->json(['message' => 'User has no company.'], 403);
        }

        $driver = Driver::query()->where('personal_id', $validated['personal_id'])->first();
        if ($driver === null) {
            return response()->json(['message' => 'Driver not found.'], 404);
        }

        $hasPriorIncident = Incident::query()
            ->where('company_id', $companyId)
            ->where('driver_id', $driver->id)
            ->exists();

        if (! $hasPriorIncident) {
            Company::query()->whereKey($companyId)->increment('balance', 0.34);
        }

        $incidents = Incident::query()
            ->where('driver_id', $driver->id)
            ->with(['vehicle'])
            ->orderByDesc('incident_date')
            ->get();

        $anonymizedIncidents = $incidents->map(function (Incident $incident) {
            return [
                'id' => $incident->id,
                'provider_alias' => 'Provider_'.$incident->company_id,
                'vehicle_id' => $incident->vehicle_id,
                'incident_date' => $incident->incident_date?->toDateString(),
                'odometer' => $incident->odometer,
                'severity' => $incident->severity,
                'payout_type' => $incident->payout_type,
                'description' => $incident->description,
                'photos' => $incident->photos,
            ];
        });

        $peerQuery = ['personal_id' => $driver->personal_id];
        $peerRaw = $this->federatedSearch->fetchFromPeers($companyId, $peerQuery);
        $federatedMerged = $this->federatedSearch->mergePeerPayloads($peerRaw);

        $company = Company::query()->findOrFail($companyId);
        $company->refresh();
        $fixed = (float) config('hub.monthly_fixed_gel', 800);
        $variable = (float) $company->balance;

        return response()->json([
            'driver' => [
                'id' => $driver->id,
                'personal_id' => $driver->personal_id,
                'full_name' => $driver->full_name,
                'risk_score' => $driver->risk_score,
            ],
            'billing' => [
                'charged_search_fee' => ! $hasPriorIncident,
                'fee_amount' => ! $hasPriorIncident ? 0.34 : 0,
            ],
            'incidents' => $anonymizedIncidents,
            'vehicles_touched' => $incidents->pluck('vehicle')->filter()->unique('id')->values(),
            'federated' => [
                'peers' => $peerRaw,
                'merged' => $federatedMerged,
            ],
            'balance_snapshot' => [
                'monthly_fixed_gel' => $fixed,
                'variable_gel' => $variable,
                'live_total_gel' => $fixed + $variable,
            ],
        ]);
    }
}
