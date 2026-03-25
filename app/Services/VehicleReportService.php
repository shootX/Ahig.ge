<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Driver;
use App\Models\Incident;
use App\Models\Vehicle;
use Illuminate\Support\Collection;

class VehicleReportService
{
    public function __construct(
        private FederatedSearchService $federatedSearch
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function buildReport(Vehicle $vehicle, int $companyId, bool $applySearchFee, ?int $currentOdometer = null): array
    {
        $hasPriorIncident = Incident::query()
            ->where('company_id', $companyId)
            ->where('vehicle_id', $vehicle->id)
            ->exists();

        if ($applySearchFee && ! $hasPriorIncident) {
            Company::query()->whereKey($companyId)->increment('balance', 0.34);
        }

        $company = Company::query()->findOrFail($companyId);

        $incidents = $vehicle->incidents()
            ->with(['driver'])
            ->orderByDesc('incident_date')
            ->get();

        $serviceLogs = $vehicle->serviceLogs()
            ->orderByDesc('service_date')
            ->get();

        $odometerValues = $incidents->pluck('odometer')
            ->merge($serviceLogs->pluck('odometer'))
            ->filter(fn ($v) => $v !== null)
            ->map(fn ($v) => (int) $v);

        $maxHistoricalOdometer = $odometerValues->isEmpty() ? null : $odometerValues->max();

        $odometerFraud = null;
        if ($currentOdometer !== null && $maxHistoricalOdometer !== null) {
            $odometerFraud = $currentOdometer < (int) $maxHistoricalOdometer;
        }

        $anonymizedIncidents = $incidents->map(function (Incident $incident) {
            return [
                'id' => $incident->id,
                'provider_alias' => 'Provider_'.$incident->company_id,
                'incident_date' => $incident->incident_date?->toDateString(),
                'odometer' => $incident->odometer,
                'severity' => $incident->severity,
                'payout_type' => $incident->payout_type,
                'description' => $incident->description,
                'photos' => $incident->photos,
                'driver_id' => $incident->driver_id,
                'driver_name' => $incident->driver?->full_name,
            ];
        });

        $driverIds = $incidents->pluck('driver_id')->filter()->unique()->values();
        $drivers = Driver::query()->whereIn('id', $driverIds)->get()->keyBy('id');

        $driverHistory = $driverIds->map(function (int $driverId) use ($drivers, $incidents) {
            $driver = $drivers->get($driverId);
            if ($driver === null) {
                return null;
            }

            $driverIncidents = $incidents->where('driver_id', $driverId)->values()->map(function (Incident $incident) {
                return [
                    'id' => $incident->id,
                    'provider_alias' => 'Provider_'.$incident->company_id,
                    'vehicle_id' => $incident->vehicle_id,
                    'incident_date' => $incident->incident_date?->toDateString(),
                    'odometer' => $incident->odometer,
                    'severity' => $incident->severity,
                ];
            });

            return [
                'id' => $driver->id,
                'personal_id' => $driver->personal_id,
                'full_name' => $driver->full_name,
                'risk_score' => $driver->risk_score,
                'incidents' => $driverIncidents,
            ];
        })->filter()->values();

        $peerQuery = array_filter([
            'vin' => $vehicle->vin,
            'plate_number' => $vehicle->plate_number,
        ]);
        $peerRaw = $this->federatedSearch->fetchFromPeers($companyId, $peerQuery);
        $federatedMerged = $this->federatedSearch->mergePeerPayloads($peerRaw);

        $timeline = $this->buildTimeline($anonymizedIncidents, $serviceLogs);

        return [
            'vehicle' => [
                'id' => $vehicle->id,
                'vin' => $vehicle->vin,
                'plate_number' => $vehicle->plate_number,
                'first_registration_date' => $vehicle->first_registration_date?->toDateString(),
                'manufacture_year' => $vehicle->manufacture_year,
            ],
            'billing' => [
                'charged_search_fee' => $applySearchFee ? ! $hasPriorIncident : false,
                'fee_amount' => ($applySearchFee && ! $hasPriorIncident) ? 0.34 : 0,
            ],
            'badges' => [
                'odometer_fraud' => $odometerFraud,
                'max_historical_odometer' => $maxHistoricalOdometer,
            ],
            'incidents' => $anonymizedIncidents,
            'service_logs' => $serviceLogs,
            'driver_history' => $driverHistory,
            'timeline' => $timeline,
            'federated' => [
                'peers' => $peerRaw,
                'merged' => $federatedMerged,
            ],
            'balance_snapshot' => $this->balanceSnapshot($company->fresh()),
        ];
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $anonymizedIncidents
     */
    private function buildTimeline(Collection $anonymizedIncidents, Collection $serviceLogs): Collection
    {
        $items = collect();

        foreach ($anonymizedIncidents as $i) {
            $items->push([
                'kind' => 'incident',
                'sort_date' => $i['incident_date'],
                'payload' => $i,
            ]);
        }

        foreach ($serviceLogs as $log) {
            $items->push([
                'kind' => 'service',
                'sort_date' => $log->service_date?->toDateString(),
                'payload' => $log,
            ]);
        }

        return $items->sortByDesc(fn ($row) => $row['sort_date'] ?? '')->values();
    }

    /**
     * @return array{monthly_fixed_gel: float, variable_gel: float, live_total_gel: float}
     */
    private function balanceSnapshot(Company $company): array
    {
        $fixed = (float) config('hub.monthly_fixed_gel', 800);
        $variable = (float) $company->balance;

        return [
            'monthly_fixed_gel' => $fixed,
            'variable_gel' => $variable,
            'live_total_gel' => $fixed + $variable,
        ];
    }
}
