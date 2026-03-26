<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Concerns\ResolvesHubCompanyId;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Incident;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    use ResolvesHubCompanyId;

    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if ($user->isPlatformStaff()) {
            return redirect()->route('search.index');
        }

        $companyId = $this->resolveHubCompanyId($user);

        $monthlyLabels = [];
        $monthlyCounts = [];
        $severityDist = [
            'low' => 0,
            'mid' => 0,
            'high' => 0,
            'total' => 0,
        ];
        $totalRevenue = 0.0;

        if ($companyId !== null) {
            for ($i = 5; $i >= 0; $i--) {
                $monthStart = now()->subMonths($i)->startOfMonth();
                $monthEnd = $monthStart->copy()->endOfMonth();
                $monthlyLabels[] = $monthStart->translatedFormat('M Y');
                $monthlyCounts[] = (int) Incident::query()
                    ->where('company_id', $companyId)
                    ->whereBetween('incident_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
                    ->count();
            }

            $rows = Incident::query()
                ->where('company_id', $companyId)
                ->selectRaw('severity, COUNT(*) as c')
                ->groupBy('severity')
                ->pluck('c', 'severity');

            foreach (array_keys($severityDist) as $key) {
                $severityDist[$key] = (int) ($rows[$key] ?? 0);
            }

            $fixed = (float) config('hub.monthly_fixed_gel', 800);
            $company = Company::query()->find($companyId);
            $variable = $company ? (float) $company->balance : 0.0;
            $totalRevenue = $fixed + $variable;
        } else {
            for ($i = 5; $i >= 0; $i--) {
                $monthStart = now()->subMonths($i)->startOfMonth();
                $monthlyLabels[] = $monthStart->translatedFormat('M Y');
                $monthlyCounts[] = 0;
            }
        }

        $severityLabels = [
            __('hub.dashboard.sev_low'),
            __('hub.dashboard.sev_mid'),
            __('hub.dashboard.sev_high'),
            __('hub.dashboard.sev_total'),
        ];

        return view('dashboard', [
            'monthlyLabels' => $monthlyLabels,
            'monthlyCounts' => $monthlyCounts,
            'severityDist' => $severityDist,
            'severityLabels' => $severityLabels,
            'totalRevenue' => $totalRevenue,
        ]);
    }
}
