<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Concerns\ResolvesHubCompanyId;
use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Services\VehicleReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    use ResolvesHubCompanyId;

    public function __construct(
        private VehicleReportService $vehicleReport
    ) {}

    public function vehicle(Request $request, string $vin): View
    {
        $user = $request->user();
        $companyId = $this->resolveHubCompanyId($user);
        abort_if($companyId === null, 403);

        $vehicle = Vehicle::query()->where('vin', $vin)->first();
        abort_if($vehicle === null, 404);

        $report = $this->vehicleReport->buildReport(
            $vehicle,
            $companyId,
            applySearchFee: false,
            currentOdometer: null
        );

        return view('reports.vehicle', [
            'report' => $report,
        ]);
    }

    public function downloadPdf(Request $request, string $vin): Response
    {
        $user = $request->user();
        $companyId = $this->resolveHubCompanyId($user);
        abort_if($companyId === null, 403);

        $vehicle = Vehicle::query()->where('vin', $vin)->first();
        abort_if($vehicle === null, 404);

        $report = $this->vehicleReport->buildReport(
            $vehicle,
            $companyId,
            applySearchFee: false,
            currentOdometer: null
        );

        $companyName = $user->company?->name ?? '—';
        $safeVin = preg_replace('/[^A-Za-z0-9\-_]+/', '-', $vin) ?: 'vehicle';

        $pdf = Pdf::loadView('reports.pdf_template', [
            'report' => $report,
            'companyName' => $companyName,
            'generatedAt' => now(),
        ])->setPaper('a4');

        return $pdf->download("vehicle-report-{$safeVin}.pdf");
    }

    public function person(Driver $driver): View
    {
        $vehicles = $driver->incidents()
            ->with('vehicle')
            ->get()
            ->pluck('vehicle')
            ->filter()
            ->unique('id')
            ->values();

        return view('reports.person', [
            'driver' => $driver,
            'vehicles' => $vehicles,
        ]);
    }
}
