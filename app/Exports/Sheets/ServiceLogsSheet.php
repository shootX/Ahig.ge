<?php

namespace App\Exports\Sheets;

use App\Models\ServiceLog;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class ServiceLogsSheet implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        return ServiceLog::query()->orderBy('id')->get()->map(fn (ServiceLog $s) => [
            $s->id,
            $s->vehicle_id,
            $s->service_name,
            $s->service_date?->toDateString(),
            $s->description,
            $s->odometer,
            $s->created_at?->toDateTimeString(),
        ]);
    }

    public function headings(): array
    {
        return ['id', 'vehicle_id', 'service_name', 'service_date', 'description', 'odometer', 'created_at'];
    }

    public function title(): string
    {
        return 'ServiceLogs';
    }
}
