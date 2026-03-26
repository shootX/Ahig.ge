<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if (filled(config('hub.frontend_bearer_token')))
        <meta name="api-bearer-token" content="{{ config('hub.frontend_bearer_token') }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Georgian:wght@100..900&display=swap" rel="stylesheet">
    <title>@yield('title', __('hub.layout_default_title'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 via-white to-blue-50/50 font-sans antialiased text-slate-900">
    <div class="flex min-h-screen">
        <aside class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-white/10 bg-gradient-to-b from-slate-900 to-blue-950 text-slate-100 shadow-[4px_0_24px_rgba(15,23,42,0.12)]">
            <div class="border-b border-white/10 px-5 py-6">
                <span class="text-lg font-semibold tracking-tight text-white">{{ __('hub.app.name') }}</span>
                <p class="mt-1 text-xs text-blue-200/70">{{ __('hub.app.country') }}</p>
            </div>
            <nav class="flex-1 space-y-1.5 px-3 py-4 text-sm font-medium">
                @if (auth()->user()->isPlatformStaff())
                    <a href="{{ route('search.index') }}"
                       class="block rounded-2xl px-3 py-2.5 transition {{ request()->routeIs('search.index') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">{{ __('hub.nav.hub_search') }}</a>
                    <a href="{{ route('admin.users.index') }}"
                       class="block rounded-2xl px-3 py-2.5 transition {{ request()->routeIs('admin.users.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">{{ __('hub.nav.users_list') }}</a>
                    <a href="{{ route('billing.index') }}"
                       class="block rounded-2xl px-3 py-2.5 transition {{ request()->routeIs('billing.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">{{ __('hub.nav.billing') }}</a>
                    <a href="{{ route('settings.index') }}"
                       class="block rounded-2xl px-3 py-2.5 transition {{ request()->routeIs('settings.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">{{ __('hub.nav.settings') }}</a>
                @else
                    <a href="{{ route('dashboard') }}"
                       class="block rounded-2xl px-3 py-2.5 transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">{{ __('hub.nav.dashboard') }}</a>
                    <a href="{{ route('search.index') }}"
                       class="block rounded-2xl px-3 py-2.5 transition {{ request()->routeIs('search.index') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">{{ __('hub.nav.hub_search') }}</a>
                    <a href="{{ route('billing.index') }}"
                       class="block rounded-2xl px-3 py-2.5 transition {{ request()->routeIs('billing.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">{{ __('hub.nav.billing') }}</a>
                    <a href="{{ route('settings.index') }}"
                       class="block rounded-2xl px-3 py-2.5 transition {{ request()->routeIs('settings.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">{{ __('hub.nav.settings') }}</a>
                @endif
            </nav>
            <div class="border-t border-white/10 p-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-2xl bg-white/10 px-3 py-2.5 text-left text-sm text-slate-200 transition hover:bg-white/15 hover:text-white">
                        {{ __('hub.nav.logout') }}
                    </button>
                </form>
            </div>
        </aside>

        <div class="ml-64 flex min-h-screen flex-1 flex-col">
            <header class="sticky top-0 z-30 border-b border-blue-100/40 bg-white/75 shadow-[0_4px_24px_rgba(37,99,235,0.06)] backdrop-blur-lg">
                <div class="flex flex-wrap items-center justify-between gap-4 px-6 py-4 lg:px-8">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-500">{{ __('hub.header.signed_in_as') }}</p>
                        <p class="text-lg font-semibold text-slate-900">{{ $layoutUser->name ?? '—' }}</p>
                        <p class="text-sm text-slate-600">{{ $layoutCompany->name ?? __('hub.header.no_company') }}</p>
                    </div>
                    <div class="rounded-2xl border border-white/70 bg-white/90 px-5 py-3 text-right shadow-[0_8px_30px_rgb(30,64,175,0.08)] ring-1 ring-blue-100/50 backdrop-blur-md"
                         x-data="{
                             total: {{ json_encode($layoutLiveTotalGel) }},
                             fixed: {{ json_encode($layoutMonthlyFixedGel) }},
                             variable: {{ json_encode($layoutVariableGel) }},
                             init() {
                                 window.addEventListener('hub:balance-update', (e) => {
                                     const d = e.detail;
                                     if (!d) return;
                                     if (typeof d.variable_gel === 'number') this.variable = d.variable_gel;
                                     if (typeof d.monthly_fixed_gel === 'number') this.fixed = d.monthly_fixed_gel;
                                     if (typeof d.live_total_gel === 'number') this.total = d.live_total_gel;
                                     else this.total = this.fixed + this.variable;
                                 });
                             }
                         }">
                        <p class="text-xs font-medium uppercase tracking-wide text-blue-700">{{ __('hub.header.live_balance') }}</p>
                        <p class="text-2xl font-bold text-slate-900 tabular-nums">
                            <span x-text="Number(total).toLocaleString(document.documentElement.lang || 'ka-GE', { minimumFractionDigits: 2, maximumFractionDigits: 2 })"></span>
                            <span class="text-base font-semibold text-blue-600"> GEL</span>
                        </p>
                        <p class="mt-1 text-xs text-blue-600/90">
                            <span x-text="Number(fixed).toLocaleString(document.documentElement.lang || 'ka-GE', { maximumFractionDigits: 0 })"></span> {{ __('hub.header.gel_fixed_part') }}
                            <span x-text="Number(variable).toLocaleString(document.documentElement.lang || 'ka-GE', { minimumFractionDigits: 2, maximumFractionDigits: 2 })"></span> {{ __('hub.header.gel_usage_part') }}
                        </p>
                    </div>
                </div>
            </header>

            <main class="flex-1 bg-gradient-to-br from-slate-50/80 via-transparent to-blue-50/30 p-6 lg:p-8">
                @if (session('status'))
                    <div class="mb-6 rounded-2xl border border-emerald-200/80 bg-emerald-50/90 px-4 py-3 text-sm font-medium text-emerald-900 shadow-sm backdrop-blur-sm">
                        {{ session('status') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-6 rounded-2xl border border-red-200/80 bg-red-50/90 px-4 py-3 text-sm font-medium text-red-900 shadow-sm backdrop-blur-sm">
                        {{ session('error') }}
                    </div>
                @endif
                @if (auth()->check() && ! auth()->user()->hasVerifiedEmail())
                    <div class="mb-6 flex flex-col gap-3 rounded-2xl border border-amber-200/80 bg-amber-50/90 px-4 py-3 text-sm text-amber-950 shadow-sm backdrop-blur-sm sm:flex-row sm:items-center sm:justify-between">
                        <span>{{ __('hub.register.verify_text') }}</span>
                        <form method="POST" action="{{ route('verification.send') }}" class="shrink-0">
                            @csrf
                            <button type="submit" class="rounded-xl bg-amber-600 px-3 py-2 text-xs font-semibold text-white hover:bg-amber-500">
                                {{ __('hub.register.verify_resend') }}
                            </button>
                        </form>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('scripts')
</body>
</html>
