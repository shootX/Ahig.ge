<?php

namespace App\Exports\Sheets;

use App\Models\Incident;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class IncidentsSheet implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        return Incident::query()->withTrashed()->orderBy('id')->get()->map(fn (Incident $i) => [
            $i->id,
            $i->vehicle_id,
            $i->company_id,
            $i->driver_id,
            $i->incident_date?->toDateString(),
            $i->odometer,
            $i->severity,
            $i->payout_type,
            $i->description,
            $i->photos ? json_encode($i->photos, JSON_UNESCAPED_UNICODE) : null,
            $i->deleted_at?->toDateTimeString(),
            $i->created_at?->toDateTimeString(),
        ]);
    }

    public function headings(): array
    {
        return [
            'id', 'vehicle_id', 'company_id', 'driver_id', 'incident_date',
            'odometer', 'severity', 'payout_type', 'description', 'photos_json',
            'deleted_at', 'created_at',
        ];
    }

    public function title(): string
    {
        return 'Incidents';
    }
}
