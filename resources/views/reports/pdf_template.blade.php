<!DOCTYPE html>
<html lang="ka">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $report['vehicle']['vin'] ?? 'Vehicle' }}</title>
    <style>
        @page { margin: 22mm 18mm; }
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10.5pt;
            color: #1e293b;
            line-height: 1.45;
        }
        .logo-box {
            width: 120px;
            height: 48px;
            border: 2px dashed #94a3b8;
            text-align: center;
            line-height: 46px;
            font-size: 8pt;
            color: #64748b;
            margin-bottom: 16px;
        }
        h1 { font-size: 16pt; margin: 0 0 4px; color: #312e81; }
        .muted { color: #64748b; font-size: 9pt; margin-bottom: 14px; }
        table.meta { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        table.meta td { padding: 6px 8px; border: 1px solid #e2e8f0; vertical-align: top; }
        table.meta td.k { width: 28%; background: #f8fafc; font-weight: bold; font-size: 8.5pt; }
        .badges { margin: 10px 0 16px; }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            margin-right: 6px;
            margin-bottom: 4px;
            border-radius: 3px;
            font-size: 8.5pt;
            font-weight: bold;
        }
        .b-red { background: #fee2e2; color: #991b1b; }
        .b-green { background: #d1fae5; color: #065f46; }
        .b-gray { background: #f1f5f9; color: #334155; }
        h2 { font-size: 12pt; color: #3730a3; border-bottom: 1px solid #c7d2fe; padding-bottom: 4px; margin: 18px 0 10px; }
        table.timeline { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.timeline th, table.timeline td {
            border: 1px solid #e2e8f0;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        table.timeline th { background: #eef2ff; font-size: 8.5pt; text-transform: uppercase; }
        .t-incident { background: #fafafa; }
        .t-service { background: #f0fdf4; }
        .small { font-size: 8.5pt; color: #64748b; }
    </style>
</head>
<body>
    <div class="logo-box">{{ __('hub.pdf.logo_placeholder') }}</div>
    <h1>{{ __('hub.reports.dossier') }}</h1>
    <p class="muted">{{ $companyName }} · {{ __('hub.pdf.generated') }}: {{ $generatedAt->timezone(config('app.timezone'))->format('Y-m-d H:i') }}</p>

    @php $v = $report['vehicle']; $badges = $report['badges']; @endphp
    <table class="meta">
        <tr><td class="k">VIN</td><td>{{ $v['vin'] }}</td></tr>
        <tr><td class="k">{{ __('hub.reports.plate') }}</td><td>{{ $v['plate_number'] }}</td></tr>
        <tr><td class="k">{{ __('hub.reports.reg_date') }}</td><td>{{ $v['first_registration_date'] ?? '—' }}</td></tr>
        <tr><td class="k">{{ __('hub.reports.year') }}</td><td>{{ $v['manufacture_year'] ?? '—' }}</td></tr>
    </table>

    <div class="badges">
        @if ($badges['odometer_fraud'] === true)
            <span class="badge b-red">{{ __('hub.reports.odometer_fraud') }}</span>
        @elseif ($badges['odometer_fraud'] === false)
            <span class="badge b-green">{{ __('hub.reports.odometer_ok') }}</span>
        @endif
        @if ($badges['max_historical_odometer'] !== null)
            <span class="badge b-gray">{{ __('hub.reports.max_odometer', ['value' => $badges['max_historical_odometer']]) }}</span>
        @endif
    </div>

    <h2>{{ __('hub.reports.timeline') }}</h2>
    @php $timeline = $report['timeline']; @endphp
    @if ($timeline->isEmpty())
        <p class="muted">{{ __('hub.reports.no_timeline') }}</p>
    @else
        <table class="timeline">
            <thead>
                <tr>
                    <th>{{ __('hub.pdf.th_type') }}</th>
                    <th>{{ __('hub.pdf.th_date') }}</th>
                    <th>{{ __('hub.pdf.th_details') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($timeline as $row)
                    @if ($row['kind'] === 'incident')
                        @php $i = $row['payload']; @endphp
                        <tr class="t-incident">
                            <td><strong>{{ __('hub.reports.incident') }}</strong><br><span class="small">{{ $i['severity'] ?? '—' }}</span></td>
                            <td>{{ $i['incident_date'] ?? '—' }}</td>
                            <td>
                                {{ __('hub.reports.payout') }}: {{ $i['payout_type'] ?? '—' }}
                                @if (($i['odometer'] ?? null) !== null)
                                    · {{ __('hub.reports.odometer') }} {{ $i['odometer'] }}
                                @endif
                                <br>{{ __('hub.reports.driver') }}:
                                @if (! empty($i['driver_name']))
                                    {{ $i['driver_name'] }}
                                @elseif (! empty($i['driver_id']))
                                    ID {{ $i['driver_id'] }}
                                @else
                                    —
                                @endif
                                @if (! empty($i['description']))
                                    <br><span class="small">{{ $i['description'] }}</span>
                                @endif
                                @if (! empty($i['provider_alias']))
                                    <br><span class="small">{{ $i['provider_alias'] }}</span>
                                @endif
                            </td>
                        </tr>
                    @else
                        @php $s = $row['payload']; @endphp
                        <tr class="t-service">
                            <td><strong>{{ __('hub.reports.service') }}</strong></td>
                            <td>{{ $s->service_date?->toDateString() ?? '—' }}</td>
                            <td>
                                {{ $s->service_name }}
                                @if ($s->odometer !== null)
                                    <br>{{ __('hub.reports.odometer') }} {{ $s->odometer }}
                                @endif
                                @if ($s->description)
                                    <br><span class="small">{{ $s->description }}</span>
                                @endif
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
