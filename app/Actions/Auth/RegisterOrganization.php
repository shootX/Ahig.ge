<?php

namespace App\Actions\Auth;

use App\Models\Company;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RegisterOrganization
{
    /**
     * @param  array{
     *   legal_name: string,
     *   identification_code: string,
     *   brand_name: string,
     *   legal_address: string,
     *   contact_person_name: string,
     *   phone: string,
     *   email: string,
     *   contact_email?: string|null,
     *   password: string,
     * }  $data
     * @return array{user: User, company: Company}
     */
    public function execute(array $data): array
    {
        return DB::transaction(function () use ($data) {
            $company = Company::query()->create([
                'name' => $data['brand_name'],
                'legal_name' => $data['legal_name'],
                'identification_code' => $data['identification_code'],
                'brand_name' => $data['brand_name'],
                'legal_address' => $data['legal_address'],
                'phone' => $data['phone'],
                'api_token' => Str::lower(Str::random(48)).'-'.Str::random(8),
                'api_endpoint' => config('hub.default_company_api_endpoint', 'https://pending.local/hub/ingest'),
                'status' => true,
                'balance' => '0.00',
            ]);

            $user = User::query()->create([
                'name' => $data['contact_person_name'],
                'email' => $data['email'],
                'contact_email' => $data['contact_email'] ?? null,
                'password' => $data['password'],
                'company_id' => $company->id,
                'role' => 'company_admin',
            ]);

            event(new Registered($user));

            return ['user' => $user, 'company' => $company];
        });
    }
}
