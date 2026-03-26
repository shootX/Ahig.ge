@extends('layouts.app')

@section('title', __('hub.billing.page_title'))

@section('content')
    <div class="mx-auto max-w-5xl">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ __('hub.billing.heading') }}</h1>
                <p class="mt-1 text-slate-500">{{ __('hub.billing.subtitle') }}</p>
            </div>
            @if (auth()->user()->isPlatformStaff())
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('exports.test_data') }}"
                   class="inline-flex items-center rounded-2xl border border-blue-200/80 bg-blue-50/80 px-4 py-2.5 text-sm font-semibold text-blue-900 shadow-[0_4px_16px_rgba(37,99,235,0.06)] ring-1 ring-blue-100/40 backdrop-blur-sm hover:bg-blue-100/80">
                    {{ __('hub.billing.export_test_data') }}
                </a>
                <a href="{{ route('exports.master') }}"
                   class="inline-flex items-center rounded-2xl border border-slate-200/80 bg-white/90 px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-[0_4px_16px_rgba(37,99,235,0.06)] ring-1 ring-blue-100/30 backdrop-blur-sm hover:bg-blue-50/50 hover:text-blue-800">
                    {{ __('hub.billing.export_excel') }}
                </a>
            </div>
            @endif
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-2">
            <div class="hub-card hub-card--lift overflow-hidden bg-gradient-to-br from-blue-50/90 to-white p-6 ring-blue-200/40">
                <p class="text-sm font-medium text-blue-800">{{ __('hub.billing.monthly_fixed') }}</p>
                <p class="mt-2 text-4xl font-bold tabular-nums text-slate-900">{{ number_format($monthlyFixed, 0) }} <span class="text-xl font-semibold text-blue-600">GEL</span></p>
                <p class="mt-2 text-sm text-blue-700/90">{{ __('hub.billing.monthly_fixed_hint') }}</p>
            </div>
            <div class="hub-card hub-card--lift overflow-hidden bg-gradient-to-br from-amber-50/90 to-white p-6 ring-amber-200/40">
                <p class="text-sm font-medium text-amber-900">{{ __('hub.billing.variable') }}</p>
                <p class="mt-2 text-4xl font-bold tabular-nums text-slate-900">{{ number_format($variableBalance, 2) }} <span class="text-xl font-semibold text-amber-700">GEL</span></p>
                <p class="mt-2 text-sm text-amber-800/90">{{ __('hub.billing.variable_hint', ['calls' => $callsApprox]) }}</p>
            </div>
        </div>

        <div class="hub-card hub-card--lift mt-10 overflow-hidden p-0">
            <div class="border-b border-slate-100/80 bg-slate-50/50 px-6 py-4 backdrop-blur-sm">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('hub.billing.invoices') }}</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                    <thead class="hub-table-head">
                        <tr>
                            <th class="px-6 py-3">{{ __('hub.billing.th_month') }}</th>
                            <th class="px-6 py-3">{{ __('hub.billing.th_total') }}</th>
                            <th class="px-6 py-3">{{ __('hub.billing.th_status') }}</th>
                            <th class="px-6 py-3 text-right">{{ __('hub.billing.th_action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white/50">
                        @forelse ($invoiceRows as $row)
                            <tr>
                                <td class="px-6 py-3 font-medium text-slate-900">{{ $row['month'] }}</td>
                                <td class="px-6 py-3 text-slate-600 tabular-nums">—</td>
                                <td class="px-6 py-3">
                                    <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">{{ __('hub.billing.status_pending') }}</span>
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <a href="{{ route('billing.download', ['month' => $row['month']]) }}"
                                       class="font-medium text-blue-600 hover:text-blue-500">{{ __('hub.billing.download_pdf') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-slate-500">{{ __('hub.billing.no_invoices') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
