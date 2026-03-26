<?php

namespace App\Exports;

use App\Exports\Sheets\TestDataCompaniesSheet;
use App\Exports\Sheets\TestDataUsersSheet;
use App\Exports\Sheets\TestDataVehiclesSheet;
use App\Exports\Sheets\TestReadmeSheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class HubTestDataExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new TestReadmeSheet,
            new TestDataCompaniesSheet,
            new TestDataUsersSheet,
            new TestDataVehiclesSheet,
        ];
    }
}
