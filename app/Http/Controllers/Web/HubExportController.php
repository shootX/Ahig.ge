<?php

namespace App\Http\Controllers\Web;

use App\Exports\HubMasterExport;
use App\Exports\HubTestDataExport;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class HubExportController extends Controller
{
    /**
     * Generate a fresh workbook and send it as a download (does not rely on a pre-saved file).
     */
    public function downloadMaster(): BinaryFileResponse
    {
        $name = 'autohub-master-'.now()->format('Y-m-d_His').'.xlsx';

        return Excel::download(new HubMasterExport, $name);
    }

    /**
     * QA: companies, users (login + seeder default password note), vehicles — see README sheet.
     */
    public function downloadTestData(): BinaryFileResponse
    {
        $name = 'autohub-test-data-'.now()->format('Y-m-d_His').'.xlsx';

        return Excel::download(new HubTestDataExport, $name);
    }
}
