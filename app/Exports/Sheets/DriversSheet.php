<?php

namespace App\Exports\Sheets;

use App\Models\Driver;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class DriversSheet implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        return Driver::query()->orderBy('id')->get()->map(fn (Driver $d) => [
            $d->id,
            $d->personal_id,
            $d->full_name,
            $d->risk_score,
            $d->created_at?->toDateTimeString(),
        ]);
    }

    public function headings(): array
    {
        return ['id', 'personal_id', 'full_name', 'risk_score', 'created_at'];
    }

    public function title(): string
    {
        return 'Drivers';
    }
}
