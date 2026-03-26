<?php

namespace App\Exports\Sheets;

use App\Models\Incident;
use App\Models\Vehicle;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class TestDataVehiclesSheet implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        return Vehicle::query()
            ->orderBy('id')
            ->get()
            ->map(function (Vehicle $v) {
                $companyIds = Incident::query()
                    ->where('vehicle_id', $v->id)
                    ->distinct()
                    ->orderBy('company_id')
                    ->pluck('company_id')
                    ->implode(', ');

                return [
                    $v->id,
                    $v->vin,
                    $v->plate_number,
                    $v->first_registration_date?->toDateString() ?? '',
                    $v->manufacture_year ?? '',
                    $companyIds !== '' ? $companyIds : '—',
                    $v->created_at?->toDateTimeString(),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'id',
            'VIN',
            'სანომრე',
            'პირველი რეგისტრაცია',
            'წელი',
            'company_ids (ინციდენტებით)',
            'შექმნა',
        ];
    }

    public function title(): string
    {
        return 'ავტომობილები';
    }
}
