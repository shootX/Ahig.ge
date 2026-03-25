<?php

namespace App\Exports\Sheets;

use App\Models\DeletionRequest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class DeletionRequestsSheet implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        return DeletionRequest::query()->orderBy('id')->get()->map(fn (DeletionRequest $r) => [
            $r->id,
            $r->company_id,
            $r->incident_id,
            $r->reason,
            $r->comment,
            $r->status,
            $r->created_at?->toDateTimeString(),
        ]);
    }

    public function headings(): array
    {
        return ['id', 'company_id', 'incident_id', 'reason', 'comment', 'status', 'created_at'];
    }

    public function title(): string
    {
        return 'DeletionRequests';
    }
}
