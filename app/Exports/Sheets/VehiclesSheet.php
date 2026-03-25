<?php

namespace App\Exports\Sheets;

use App\Models\Vehicle;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class VehiclesSheet implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        return Vehicle::query()->orderBy('id')->get()->map(fn (Vehicle $v) => [
            $v->id,
            $v->vin,
            $v->plate_number,
            $v->first_registration_date?->toDateString(),
            $v->manufacture_year,
            $v->created_at?->toDateTimeString(),
        ]);
    }

    public function headings(): array
    {
        return ['id', 'vin', 'plate_number', 'first_registration_date', 'manufacture_year', 'created_at'];
    }

    public function title(): string
    {
        return 'Vehicles';
    }
}
