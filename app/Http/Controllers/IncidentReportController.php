<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesHubCompanyId;
use App\Models\Incident;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IncidentReportController extends Controller
{
    use ResolvesHubCompanyId;

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $companyId = $this->resolveHubCompanyId($user);
        if ($companyId === null) {
            return response()->json(['message' => 'User has no company.'], 403);
        }

        $validated = $request->validate([
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            'driver_id' => ['nullable', 'integer', 'exists:drivers,id'],
            'incident_date' => ['required', 'date'],
            'odometer' => ['nullable', 'integer', 'min:0'],
            'severity' => ['required', 'in:low,mid,high,total'],
            'payout_type' => ['required', 'in:cash,repair'],
            'description' => ['nullable', 'string'],
            'photos' => ['nullable', 'array'],
            'photos.*' => ['string'],
        ]);

        $incident = Incident::query()->create([
            'vehicle_id' => $validated['vehicle_id'],
            'company_id' => $companyId,
            'driver_id' => $validated['driver_id'] ?? null,
            'incident_date' => $validated['incident_date'],
            'odometer' => $validated['odometer'] ?? null,
            'severity' => $validated['severity'],
            'payout_type' => $validated['payout_type'],
            'description' => $validated['description'] ?? null,
            'photos' => $validated['photos'] ?? null,
        ]);

        return response()->json([
            'message' => 'Incident recorded.',
            'incident' => $incident->fresh(['vehicle', 'company', 'driver']),
        ], 201);
    }
}
