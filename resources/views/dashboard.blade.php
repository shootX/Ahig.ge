@extends('layouts.app')

@section('title', __('hub.dashboard.page_title'))

@section('content')
@php
    $incidentsSixMo = array_sum($monthlyCounts);
    $sev = $severityDist;
@endphp
    <div class="mx-auto max-w-[1600px] min-h-[calc(100vh-8rem)]">
            <header class="mb-8 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ __('hub.dashboard.heading') }}</h1>
                    <p class="mt-1 text-sm text-slate-500">{{ __('hub.dashboard.subtitle') }}</p>
                </div>
            </header>

            <div class="grid gap-5 xl:grid-cols-12 xl:gap-6">
                {{-- Left: metric stack (photo-inspired ~10%: icons + big numbers + spark strips) --}}
                <div class="flex flex-col gap-4 xl:col-span-3">
                    <div class="hub-card group relative overflow-hidden p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-blue-600 text-white shadow-lg shadow-blue-600/25">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">{{ __('hub.dashboard.total_revenue_est') }}</span>
                        </div>
                        <p class="mt-4 text-3xl font-bold tabular-nums tracking-tight text-slate-900">
                            {{ number_format($totalRevenue, 2) }} <span class="text-lg font-semibold text-blue-600">GEL</span>
                        </p>
                        <div class="mt-4 h-10 w-full">
                            <canvas id="hubSparkRevenue" class="max-h-10 w-full" aria-hidden="true"></canvas>
                        </div>
                    </div>

                    <div class="hub-card hub-card--neutral-ring relative overflow-hidden p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-slate-800 text-white shadow-lg shadow-slate-900/20">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            </div>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ __('hub.dashboard.metric_incidents_badge') }}</span>
                        </div>
                        <p class="mt-4 text-3xl font-bold tabular-nums text-slate-900">{{ number_format($incidentsSixMo) }}</p>
                        <div class="mt-4 h-10 w-full">
                            <canvas id="hubSparkMonthly" class="max-h-10 w-full" aria-hidden="true"></canvas>
                        </div>
                    </div>

                    <div class="hub-card hub-card--alert-ring relative overflow-hidden p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-orange-500 to-red-600 text-white shadow-lg shadow-red-500/25">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            </div>
                            <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">{{ __('hub.dashboard.sev_high') }}</span>
                        </div>
                        <p class="mt-4 text-3xl font-bold tabular-nums text-slate-900">{{ number_format($sev['high'] ?? 0) }}</p>
                        <div class="mt-3 flex gap-2 text-xs">
                            <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 font-medium text-emerald-700">{{ __('hub.dashboard.sev_low') }}: {{ $sev['low'] ?? 0 }}</span>
                            <span class="rounded-full bg-amber-50 px-2.5 py-0.5 font-medium text-amber-800">{{ __('hub.dashboard.sev_mid') }}: {{ $sev['mid'] ?? 0 }}</span>
                        </div>
                    </div>
                </div>

                {{-- Center: donut + line --}}
                <div class="flex flex-col gap-4 xl:col-span-5">
                    <div class="hub-card hub-card--lift flex min-h-[280px] flex-col p-6">
                        <h2 class="text-sm font-semibold text-slate-800">{{ __('hub.dashboard.chart_severity_title') }}</h2>
                        <div class="relative mt-2 flex flex-1 items-center justify-center">
                            <div class="h-52 w-52 max-w-full">
                                <canvas id="hubChartSeverity"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="hub-card hub-card--lift hub-card--neutral-ring flex min-h-[300px] flex-1 flex-col p-6">
                        <h2 class="text-sm font-semibold text-slate-800">{{ __('hub.dashboard.chart_monthly_title') }}</h2>
                        <div class="mt-4 min-h-0 flex-1">
                            <canvas id="hubChartMonthly"></canvas>
                        </div>
                    </div>
                </div>

                {{-- Right: list-style shortcuts (photo-inspired rows) --}}
                <div class="flex flex-col gap-4 xl:col-span-4">
                    <div class="hub-card p-5">
                        <h2 class="text-sm font-semibold text-slate-800">{{ __('hub.dashboard.quick_links') }}</h2>
                        <p class="mt-1 text-xs text-slate-500">{{ __('hub.dashboard.card_vehicle_text') }}</p>
                        <ul class="mt-4 space-y-2">
                            <li>
                                <a href="{{ route('search.index') }}" class="flex items-center gap-3 rounded-2xl border border-slate-100 bg-slate-50/80 px-4 py-3 transition hover:border-blue-200 hover:bg-blue-50/60">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-sm font-bold text-white">V</span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-sm font-semibold text-slate-900">{{ __('hub.dashboard.card_vehicle_title') }}</span>
                                        <span class="block truncate text-xs text-slate-500">{{ __('hub.nav.vehicle_search') }}</span>
                                    </span>
                                    <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('search.index', ['tab' => 'person']) }}" class="flex items-center gap-3 rounded-2xl border border-slate-100 bg-slate-50/80 px-4 py-3 transition hover:border-blue-200 hover:bg-blue-50/60">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-700 text-sm font-bold text-white">P</span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-sm font-semibold text-slate-900">{{ __('hub.dashboard.card_person_title') }}</span>
                                        <span class="block truncate text-xs text-slate-500">{{ __('hub.nav.person_search') }}</span>
                                    </span>
                                    <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('billing.index') }}" class="flex items-center gap-3 rounded-2xl border border-slate-100 bg-slate-50/80 px-4 py-3 transition hover:border-blue-200 hover:bg-blue-50/60">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-sm font-bold text-white">₾</span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-sm font-semibold text-slate-900">{{ __('hub.dashboard.card_billing_title') }}</span>
                                        <span class="block truncate text-xs text-slate-500">{{ __('hub.dashboard.card_billing_text') }}</span>
                                    </span>
                                    <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="rounded-[1.75rem] border border-dashed border-blue-200/80 bg-blue-50/40 p-5 text-center shadow-[0_8px_30px_rgb(30,64,175,0.05)] backdrop-blur-sm">
                        <p class="text-xs font-medium text-blue-800">{{ __('hub.app.name') }}</p>
                        <p class="mt-1 text-xs text-blue-600/90">{{ __('hub.app.country') }}</p>
                    </div>
                </div>
            </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    if (typeof Chart === 'undefined') return;
    const labels = @json($monthlyLabels);
    const monthly = @json($monthlyCounts);
    const totalRevenue = {{ json_encode((float) $totalRevenue) }};
    const sev = @json($severityDist);
    const sevLabels = @json($severityLabels);
    const sevKeys = ['low', 'mid', 'high', 'total'];
    const pieData = sevKeys.map((k) => sev[k] ?? 0);

    const blue = '#2563eb';
    const blueSoft = 'rgba(37, 99, 235, 0.15)';
    const sparkOpts = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { enabled: false } },
        scales: {
            x: { display: false },
            y: { display: false, min: 0 },
        },
        elements: { point: { radius: 0 } },
    };

    const revSpark = labels.map((_, i) => Math.max(0, totalRevenue * (0.82 + (i / Math.max(labels.length - 1, 1)) * 0.18)));
    const ctxRs = document.getElementById('hubSparkRevenue');
    if (ctxRs) {
        new Chart(ctxRs, {
            type: 'line',
            data: {
                labels: labels.map(() => ''),
                datasets: [{
                    data: revSpark,
                    borderColor: blue,
                    backgroundColor: blueSoft,
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2,
                }],
            },
            options: sparkOpts,
        });
    }

    const ctxSm = document.getElementById('hubSparkMonthly');
    if (ctxSm) {
        new Chart(ctxSm, {
            type: 'line',
            data: {
                labels: labels.map(() => ''),
                datasets: [{
                    data: monthly,
                    borderColor: '#0f172a',
                    backgroundColor: 'rgba(15, 23, 42, 0.08)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2,
                }],
            },
            options: sparkOpts,
        });
    }

    const ctxM = document.getElementById('hubChartMonthly');
    if (ctxM) {
        new Chart(ctxM, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'Incidents',
                    data: monthly,
                    borderColor: blue,
                    backgroundColor: blueSoft,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: blue,
                    pointBorderColor: '#fff',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(148, 163, 184, 0.2)' } },
                    x: { grid: { display: false } },
                },
            },
        });
    }

    const ctxP = document.getElementById('hubChartSeverity');
    if (ctxP) {
        new Chart(ctxP, {
            type: 'doughnut',
            data: {
                labels: sevLabels,
                datasets: [{
                    data: pieData,
                    backgroundColor: ['#22c55e', '#f59e0b', '#ea580c', '#dc2626'],
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 6,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 10, padding: 12, font: { size: 11 }, color: '#475569' },
                    },
                },
            },
        });
    }
})();
</script>
@endpush
