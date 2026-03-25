<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Company;
use App\Models\User;

trait ResolvesHubCompanyId
{
    protected function resolveHubCompanyId(User $user): ?int
    {
        if ($user->company_id !== null) {
            return (int) $user->company_id;
        }

        $role = $user->role ?? '';
        if (! in_array($role, ['super_admin', 'moderator'], true)) {
            return null;
        }

        $configured = config('hub.platform_search_company_id');
        if ($configured !== null && $configured !== '') {
            return (int) $configured;
        }

        $first = Company::query()->orderBy('id')->value('id');

        return $first !== null ? (int) $first : null;
    }
}
