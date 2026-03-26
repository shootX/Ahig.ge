<?php

namespace App\Http\Controllers\Api;

use App\Actions\Auth\RegisterOrganization;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterUserRequest;
use Illuminate\Http\JsonResponse;

class RegisterController extends Controller
{
    public function __invoke(RegisterUserRequest $request, RegisterOrganization $registerOrganization): JsonResponse
    {
        $validated = $request->validated();
        $result = $registerOrganization->execute($validated);

        $user = $result['user']->fresh(['company']);
        $token = $user->createToken('register')->plainTextToken;

        return response()->json([
            'message' => __('hub.register.api_success'),
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'contact_email' => $user->contact_email,
                'email_verified_at' => $user->email_verified_at?->toIso8601String(),
                'role' => $user->role,
                'company_id' => $user->company_id,
            ],
            'company' => $user->company ? [
                'id' => $user->company->id,
                'name' => $user->company->name,
                'legal_name' => $user->company->legal_name,
                'identification_code' => $user->company->identification_code,
                'brand_name' => $user->company->brand_name,
                'legal_address' => $user->company->legal_address,
                'phone' => $user->company->phone,
            ] : null,
        ], 201);
    }
}
