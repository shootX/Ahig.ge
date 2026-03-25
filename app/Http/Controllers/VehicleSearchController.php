<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesHubCompanyId;
use App\Models\Vehicle;
use App\Services\VehicleReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class VehicleSearchController extends Controller
{
    use ResolvesHubCompanyId;

    public function __construct(
        private VehicleReportService $vehicleReport
    ) {}

    #[OA\Post(
        path: '/api/v1/search/vehicle',
        operationId: 'searchVehicle',
        description: 'Returns a full vehicle report. Exactly one of `vin` or `plate_number` should be supplied (both may be sent; VIN is matched first). Requires `Authorization: Bearer {token}` or Sanctum session.',
        summary: 'Search vehicle by VIN or plate',
        tags: ['Vehicle'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'vin', type: 'string', nullable: true, example: 'WBA3A5C50EK123456'),
                    new OA\Property(property: 'plate_number', type: 'string', nullable: true, example: 'AB123CD'),
                    new OA\Property(property: 'current_odometer', type: 'integer', nullable: true, example: 150000),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Vehicle report JSON'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'User has no company'),
            new OA\Response(response: 404, description: 'Vehicle not found'),
            new OA\Response(response: 422, description: 'Missing vin and plate_number, or validation error'),
        ]
    )]
    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'vin' => ['nullable', 'string', 'max:64'],
            'plate_number' => ['nullable', 'string', 'max:32'],
            'current_odometer' => ['nullable', 'integer', 'min:0'],
        ]);

        if (empty($validated['vin']) && empty($validated['plate_number'])) {
            return response()->json([
                'message' => 'Provide vin or plate_number.',
            ], 422);
        }

        $user = $request->user();
        $companyId = $this->resolveHubCompanyId($user);
        if ($companyId === null) {
            return response()->json(['message' => 'User has no company.'], 403);
        }

        $vehicle = null;
        if (! empty($validated['vin'])) {
            $vehicle = Vehicle::query()->where('vin', $validated['vin'])->first();
        }
        if ($vehicle === null && ! empty($validated['plate_number'])) {
            $vehicle = Vehicle::query()->where('plate_number', $validated['plate_number'])->first();
        }

        if ($vehicle === null) {
            return response()->json(['message' => 'Vehicle not found.'], 404);
        }

        $payload = $this->vehicleReport->buildReport(
            $vehicle,
            $companyId,
            applySearchFee: true,
            currentOdometer: $validated['current_odometer'] ?? null
        );

        return response()->json($payload);
    }
}
