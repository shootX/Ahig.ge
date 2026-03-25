<?php

namespace App\Exports\Sheets;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class UsersSheet implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        return User::query()->orderBy('id')->get()->map(fn (User $u) => [
            $u->id,
            $u->name,
            $u->email,
            $u->company_id,
            $u->role,
            $u->created_at?->toDateTimeString(),
        ]);
    }

    public function headings(): array
    {
        return ['id', 'name', 'email', 'company_id', 'role', 'created_at'];
    }

    public function title(): string
    {
        return 'Users';
    }
}
