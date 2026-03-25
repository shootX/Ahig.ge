<?php

namespace App\Exports;

use App\Exports\Sheets\CompaniesSheet;
use App\Exports\Sheets\DeletionRequestsSheet;
use App\Exports\Sheets\DriversSheet;
use App\Exports\Sheets\IncidentsSheet;
use App\Exports\Sheets\ServiceLogsSheet;
use App\Exports\Sheets\UsersSheet;
use App\Exports\Sheets\VehiclesSheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class HubMasterExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new CompaniesSheet,
            new UsersSheet,
            new DriversSheet,
            new VehiclesSheet,
            new IncidentsSheet,
            new ServiceLogsSheet,
            new DeletionRequestsSheet,
        ];
    }
}
