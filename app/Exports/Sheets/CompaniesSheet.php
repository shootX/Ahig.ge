<?php

namespace App\Exports\Sheets;

use App\Models\Company;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class CompaniesSheet implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        return Company::query()->orderBy('id')->get()->map(fn (Company $c) => [
            $c->id,
            $c->name,
            $c->legal_name,
            $c->identification_code,
            $c->brand_name,
            $c->legal_address,
            $c->phone,
            $c->api_token,
            $c->api_endpoint,
            $c->status ? 'yes' : 'no',
            $c->balance,
            $c->created_at?->toDateTimeString(),
        ]);
    }

    public function headings(): array
    {
        return ['id', 'name', 'legal_name', 'identification_code', 'brand_name', 'legal_address', 'phone', 'api_token', 'api_endpoint', 'status', 'balance', 'created_at'];
    }

    public function title(): string
    {
        return 'Companies';
    }
}
