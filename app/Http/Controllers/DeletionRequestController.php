<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesHubCompanyId;
use App\Models\DeletionRequest;
use App\Models\Incident;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeletionRequestController extends Controller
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
            'incident_id' => ['required', 'integer', 'exists:incidents,id'],
            'reason' => ['required', 'string', 'max:255'],
            'comment' => ['nullable', 'string', 'max:5000'],
        ]);

        $incident = Incident::query()->findOrFail($validated['incident_id']);

        if ((int) $incident->company_id !== $companyId) {
            return response()->json(['message' => 'Incident does not belong to your company.'], 403);
        }

        $deletionRequest = DeletionRequest::query()->create([
            'company_id' => $companyId,
            'incident_id' => $incident->id,
            'reason' => $validated['reason'],
            'comment' => $validated['comment'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Deletion request submitted.',
            'deletion_request' => $deletionRequest,
        ], 201);
    }
}
