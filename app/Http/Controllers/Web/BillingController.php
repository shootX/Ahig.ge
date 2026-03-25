<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BillingController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $company = $user->company;
        $variableBalance = $company ? (float) $company->balance : 0.0;
        $callsApprox = $variableBalance > 0 ? (int) round($variableBalance / 0.34) : 0;
        $monthlyFixed = (float) config('hub.monthly_fixed_gel', 800);

        $invoiceRows = collect(Storage::disk('local')->allFiles('invoices'))
            ->filter(fn (string $path) => str_ends_with($path, '.pdf'))
            ->map(function (string $path) {
                if (preg_match('#^invoices/(\d{4}-\d{2})/company-(\d+)\.pdf$#', $path, $m)) {
                    return [
                        'path' => $path,
                        'month' => $m[1],
                        'company_id' => (int) $m[2],
                    ];
                }

                return null;
            })
            ->filter()
            ->filter(fn ($row) => $row['company_id'] === (int) auth()->user()->company_id)
            ->sortByDesc('month')
            ->values();

        return view('billing.index', [
            'monthlyFixed' => $monthlyFixed,
            'variableBalance' => $variableBalance,
            'callsApprox' => $callsApprox,
            'invoiceRows' => $invoiceRows,
        ]);
    }

    public function download(string $month): StreamedResponse
    {
        $user = auth()->user();
        if ($user->company_id === null) {
            abort(403);
        }

        if (! preg_match('/^\d{4}-\d{2}$/', $month)) {
            abort(404);
        }

        $path = "invoices/{$month}/company-{$user->company_id}.pdf";

        if (! Storage::disk('local')->exists($path)) {
            abort(404);
        }

        return Storage::disk('local')->download($path);
    }
}
