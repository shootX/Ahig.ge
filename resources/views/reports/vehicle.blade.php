@extends('layouts.app')

@php
    $v = $report['vehicle'];
    $badges = $report['badges'];
    $timeline = $report['timeline'];
    $incidentCount = count($report['incidents']);
    $severityClass = fn (?string $sev) => match ($sev) {
        'low' => 'bg-emerald-100 text-emerald-800',
        'mid' => 'bg-amber-100 text-amber-800',
        'high' => 'bg-orange-100 text-orange-800',
        'total' => 'bg-red-100 text-red-800',
        default => 'bg-slate-100 text-slate-700',
    };
@endphp

@section('title', __('hub.reports.vehicle_page_title', ['vin' => $v['vin']]))

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="hub-card hub-card--lift p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ __('hub.reports.dossier') }}</h1>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('reports.vehicle.pdf', ['vin' => $v['vin']]) }}"
                       class="inline-flex items-center rounded-2xl border border-slate-200/80 bg-white/80 px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm ring-1 ring-slate-100 hover:bg-blue-50/50">
                        {{ __('hub.reports.download_pdf_report') }}
                    </a>
                    <a href="{{ route('search.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-500">{{ __('hub.reports.new_search') }}</a>
                </div>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="hub-inner px-4 py-3">
                    <p class="text-xs font-medium uppercase text-slate-500">{{ __('hub.reports.vin') }}</p>
                    <p class="mt-1 font-mono text-sm font-semibold text-slate-900">{{ $v['vin'] }}</p>
                </div>
                <div class="hub-inner px-4 py-3">
                    <p class="text-xs font-medium uppercase text-slate-500">{{ __('hub.reports.plate') }}</p>
                    <p class="mt-1 text-sm font-semibold text-slate-900">{{ $v['plate_number'] }}</p>
                </div>
                <div class="hub-inner px-4 py-3">
                    <p class="text-xs font-medium uppercase text-slate-500">{{ __('hub.reports.reg_date') }}</p>
                    <p class="mt-1 text-sm font-semibold text-slate-900">{{ $v['first_registration_date'] ?? '—' }}</p>
                </div>
                <div class="hub-inner px-4 py-3">
                    <p class="text-xs font-medium uppercase text-slate-500">{{ __('hub.reports.year') }}</p>
                    <p class="mt-1 text-sm font-semibold text-slate-900">{{ $v['manufacture_year'] ?? '—' }}</p>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap gap-2">
                @if ($badges['odometer_fraud'] === true)
                    <span class="rounded px-2 py-1 text-xs font-semibold bg-red-100 text-red-800">{{ __('hub.reports.odometer_fraud') }}</span>
                @elseif ($badges['odometer_fraud'] === false)
                    <span class="rounded px-2 py-1 text-xs font-semibold bg-emerald-100 text-emerald-800">{{ __('hub.reports.odometer_ok') }}</span>
                @endif
                @if ($badges['max_historical_odometer'] !== null)
                    <span class="rounded px-2 py-1 text-xs font-semibold bg-slate-100 text-slate-700">
                        {{ __('hub.reports.max_odometer', ['value' => $badges['max_historical_odometer']]) }}
                    </span>
                @endif
            </div>
        </div>

        @if ($incidentCount === 0)
            <div class="mt-6 rounded-2xl border border-emerald-200/80 bg-emerald-50/90 px-5 py-4 text-center shadow-[0_4px_20px_rgba(16,185,129,0.08)] backdrop-blur-sm">
                <p class="text-sm font-semibold text-emerald-900">{{ __('hub.reports.incidents_clean') }}</p>
            </div>
        @endif

        <div class="mt-10">
            <h2 class="text-lg font-semibold text-slate-900">{{ __('hub.reports.timeline') }}</h2>
            <div class="relative mt-6 border-l-2 border-blue-200 pl-8">
                @forelse ($timeline as $row)
                    <div class="relative mb-10 last:mb-0">
                        <span class="absolute -left-[1.15rem] top-1.5 h-3 w-3 rounded-full border-2 border-white bg-blue-500 shadow ring-2 ring-blue-100"></span>

                        @if ($row['kind'] === 'incident')
                            @php $i = $row['payload']; @endphp
                            <div class="hub-card p-4 shadow-[0_4px_20px_rgba(37,99,235,0.05)]">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-bold uppercase tracking-wide text-blue-600">{{ __('hub.reports.incident') }}</span>
                                    <span class="rounded px-2 py-0.5 text-xs font-medium {{ $severityClass($i['severity'] ?? null) }}">{{ $i['severity'] ?? '—' }}</span>
                                </div>
                                <p class="mt-2 text-sm text-slate-600">{{ $i['incident_date'] ?? '—' }}</p>
                                <p class="mt-1 text-sm text-slate-700">
                                    {{ __('hub.reports.payout') }}: <span class="font-medium">{{ $i['payout_type'] ?? '—' }}</span>
                                    @if (($i['odometer'] ?? null) !== null)
                                        · {{ __('hub.reports.odometer') }} {{ $i['odometer'] }}
                                    @endif
                                </p>
                                <p class="mt-1 text-sm text-slate-700">
                                    {{ __('hub.reports.driver') }}:
                                    @if (! empty($i['driver_id']))
                                        <a href="{{ route('reports.person', $i['driver_id']) }}" class="font-medium text-blue-600 hover:underline">{{ $i['driver_name'] ?? ('ID '.$i['driver_id']) }}</a>
                                    @else
                                        <span class="text-slate-500">—</span>
                                    @endif
                                </p>
                                @if (! empty($i['description']))
                                    <p class="mt-2 text-sm text-slate-600">{{ $i['description'] }}</p>
                                @endif
                                <p class="mt-1 text-xs text-slate-400">{{ $i['provider_alias'] ?? '' }}</p>
                            </div>
                        @else
                            @php $s = $row['payload']; @endphp
                            <div class="rounded-2xl border border-emerald-100/80 bg-emerald-50/60 p-4 shadow-sm backdrop-blur-sm">
                                <span class="text-xs font-bold uppercase tracking-wide text-emerald-700">{{ __('hub.reports.service') }}</span>
                                <p class="mt-2 font-medium text-slate-900">{{ $s->service_name }}</p>
                                <p class="mt-1 text-sm text-slate-600">{{ $s->service_date?->toDateString() }}</p>
                                @if ($s->odometer !== null)
                                    <p class="mt-1 text-sm text-slate-700">{{ __('hub.reports.odometer') }} {{ $s->odometer }}</p>
                                @endif
                                @if ($s->description)
                                    <p class="mt-2 text-sm text-slate-600">{{ $s->description }}</p>
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-slate-500">{{ __('hub.reports.no_timeline') }}</p>
                @endforelse
            </div>
        </div>

        @php
            $allPhotos = [];
            foreach ($report['incidents'] as $inc) {
                $photos = $inc['photos'] ?? [];
                if (is_array($photos)) {
                    foreach ($photos as $url) {
                        if ($url) {
                            $allPhotos[] = $url;
                        }
                    }
                }
            }
        @endphp

        @if (count($allPhotos))
            <div class="mt-12">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('hub.reports.incident_photos') }}</h2>
                <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ($allPhotos as $src)
                        <a href="{{ $src }}" target="_blank" rel="noopener" class="group aspect-square overflow-hidden rounded-2xl border border-slate-200/80 bg-slate-100 ring-1 ring-slate-100">
                            <img src="{{ $src }}" alt="{{ __('hub.reports.incident_photos') }}" class="h-full w-full object-cover transition group-hover:scale-105">
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
