@extends('layouts.app')

@section('title', __('hub.reports.person_page_title', ['name' => $driver->full_name]))

@section('content')
    @php
        $score = (int) $driver->risk_score;
        $score = max(0, min(100, $score));
        $hue = (int) round(120 - ($score * 1.2));
        $gaugeDeg = (int) round(($score / 100) * 360);
    @endphp
    <div class="mx-auto max-w-4xl">
        <div class="hub-card hub-card--lift p-6 sm:p-8">
            <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">{{ __('hub.reports.driver_label') }}</p>
                    <h1 class="mt-1 text-3xl font-bold text-slate-900">{{ $driver->full_name }}</h1>
                    <p class="mt-2 font-mono text-sm text-slate-600">{{ __('hub.reports.personal_id') }}: {{ $driver->personal_id }}</p>
                    <a href="{{ route('search.index', ['tab' => 'person']) }}" class="mt-4 inline-block text-sm font-medium text-blue-600 hover:text-blue-500">{{ __('hub.reports.search_again') }}</a>
                </div>

                <div class="flex flex-col items-center">
                    <p class="text-sm font-medium text-slate-600">{{ __('hub.reports.risk_score') }}</p>
                    <div class="relative mt-3 h-36 w-36">
                        <div
                            class="absolute inset-0 rounded-full"
                            style="background: conic-gradient(hsl({{ $hue }}, 70%, 45%) {{ $gaugeDeg }}deg, #e2e8f0 0); mask: radial-gradient(farthest-side, transparent 62%, #000 63%); -webkit-mask: radial-gradient(farthest-side, transparent 62%, #000 63%);">
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-3xl font-bold tabular-nums text-slate-900">{{ $score }}</span>
                        </div>
                    </div>
                    <div class="mt-4 h-2 w-full max-w-xs overflow-hidden rounded-full bg-slate-200">
                        <div class="h-full rounded-full transition-all" style="width: {{ $score }}%; background: hsl({{ $hue }}, 70%, 45%);"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="hub-card hub-card--lift mt-10 overflow-hidden p-0">
            <div class="border-b border-slate-100/80 bg-slate-50/50 px-6 py-4 backdrop-blur-sm">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('hub.reports.linked_vehicles') }}</h2>
                <p class="text-sm text-slate-600">{{ __('hub.reports.linked_vehicles_hint') }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                    <thead class="hub-table-head">
                        <tr>
                            <th class="px-6 py-3">{{ __('hub.reports.vin') }}</th>
                            <th class="px-6 py-3">{{ __('hub.reports.plate') }}</th>
                            <th class="px-6 py-3">{{ __('hub.reports.year') }}</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white/50">
                        @forelse ($vehicles as $vehicle)
                            <tr>
                                <td class="px-6 py-3 font-mono text-slate-900">{{ $vehicle->vin }}</td>
                                <td class="px-6 py-3 text-slate-700">{{ $vehicle->plate_number }}</td>
                                <td class="px-6 py-3 text-slate-600">{{ $vehicle->manufacture_year ?? '—' }}</td>
                                <td class="px-6 py-3 text-right">
                                    <a href="{{ route('reports.vehicle', ['vin' => $vehicle->vin]) }}"
                                       class="font-medium text-blue-600 hover:text-blue-500">{{ __('hub.reports.open_report') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-slate-500">{{ __('hub.reports.no_vehicles') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
