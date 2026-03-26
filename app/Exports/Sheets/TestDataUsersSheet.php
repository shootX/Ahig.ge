<?php

namespace App\Exports\Sheets;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class TestDataUsersSheet implements FromCollection, WithHeadings, WithTitle
{
    /** @see DatabaseSeeder — ყველა სიდერის იუზერი იყენებს ამ პაროლს */
    public const SEEDER_DEFAULT_PASSWORD = 'password';

    public function collection()
    {
        return User::query()
            ->withTrashed()
            ->with('company:id,name')
            ->orderBy('id')
            ->get()
            ->map(fn (User $u) => [
                $u->id,
                $u->name,
                $u->email,
                $u->contact_email ?? '',
                $u->role ?? '',
                $u->company_id ?? '',
                $u->company?->name ?? '',
                $u->is_active ? '1' : '0',
                $u->trashed() ? '1' : '0',
                self::SEEDER_DEFAULT_PASSWORD,
                $u->created_at?->toDateTimeString(),
            ]);
    }

    public function headings(): array
    {
        return [
            'id',
            'სახელი',
            'email (ლოგინი)',
            'საკონტაქტო email',
            'როლი',
            'company_id',
            'კომპანია',
            'აქტიური',
            'წაშლილი (soft)',
            'ტესტის პაროლი (სიდერი)',
            'შექმნა',
        ];
    }

    public function title(): string
    {
        return 'მომხმარებლები';
    }
}
