@extends('layouts.app')

@section('title', __('hub.admin.users_page_title'))

@section('content')
    @php
        $roleLabels = trans('hub.admin.roles');
        $roleColors = [
            'super_admin' => 'bg-violet-100 text-violet-800 ring-violet-200/60',
            'moderator' => 'bg-sky-100 text-sky-800 ring-sky-200/60',
            'company_admin' => 'bg-slate-100 text-slate-700 ring-slate-200/60',
        ];
    @endphp

    <div class="mx-auto max-w-7xl">

        {{-- Header --}}
        <div class="mb-8 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ __('hub.admin.users_heading') }}</h1>
                <p class="mt-1 max-w-xl text-sm text-slate-500">{{ __('hub.admin.users_subtitle') }}</p>
            </div>
            <a href="{{ route('admin.users.create') }}"
               class="inline-flex shrink-0 items-center justify-center gap-2.5 rounded-2xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 transition hover:bg-blue-500 hover:shadow-blue-500/30 active:scale-[0.97]">
                <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                {{ __('hub.admin.users_add') }}
            </a>
        </div>

        {{-- Stat cards --}}
        <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200/80 bg-white/80 p-4 shadow-sm backdrop-blur-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ __('hub.admin.stat_total') }}</p>
                <p class="mt-1.5 text-2xl font-bold tabular-nums text-slate-900">{{ number_format($totalCount) }}</p>
            </div>
            <div class="rounded-2xl border border-emerald-200/60 bg-emerald-50/60 p-4 shadow-sm backdrop-blur-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">{{ __('hub.admin.stat_active') }}</p>
                <p class="mt-1.5 text-2xl font-bold tabular-nums text-emerald-900">{{ number_format($activeCount) }}</p>
            </div>
            <div class="rounded-2xl border border-amber-200/60 bg-amber-50/60 p-4 shadow-sm backdrop-blur-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-amber-700">{{ __('hub.admin.stat_blocked') }}</p>
                <p class="mt-1.5 text-2xl font-bold tabular-nums text-amber-900">{{ number_format($blockedCount) }}</p>
            </div>
            <div class="rounded-2xl border border-red-200/60 bg-red-50/50 p-4 shadow-sm backdrop-blur-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-red-700">{{ __('hub.admin.stat_deleted') }}</p>
                <p class="mt-1.5 text-2xl font-bold tabular-nums text-red-900">{{ number_format($deletedCount) }}</p>
            </div>
        </div>

        {{-- Search --}}
        <form method="get" action="{{ route('admin.users.index') }}" class="mb-6">
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input type="search" name="q" value="{{ $searchQ }}"
                       placeholder="{{ __('hub.admin.users_search_placeholder') }}"
                       class="w-full rounded-2xl border border-slate-200/90 bg-white/90 py-3.5 pl-12 pr-4 text-sm shadow-sm backdrop-blur-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
        </form>

        {{-- Table --}}
        <div class="overflow-hidden rounded-[1.75rem] border border-white/70 bg-white/95 shadow-[0_16px_48px_rgba(30,64,175,0.07)] ring-1 ring-blue-100/30 backdrop-blur-md">
            <div class="overflow-x-auto">
                <table class="min-w-[960px] w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/80">
                            <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('hub.admin.users_th_user') }}</th>
                            <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('hub.admin.users_th_role') }}</th>
                            <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('hub.admin.users_th_company') }}</th>
                            <th class="px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('hub.admin.users_th_status') }}</th>
                            <th class="hidden lg:table-cell px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('hub.admin.users_th_created') }}</th>
                            <th class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">{{ __('hub.admin.users_th_actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100/80">
                        @forelse ($users as $u)
                            @php
                                $initials = collect(explode(' ', $u->name))->map(fn($w) => mb_substr($w, 0, 1))->take(2)->implode('');
                                $avatarBg = $u->trashed() ? 'bg-red-100 text-red-600' : ($u->is_active ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700');
                            @endphp
                            <tr class="{{ $u->trashed() ? 'bg-red-50/30' : '' }} transition-colors hover:bg-blue-50/40">
                                {{-- User cell --}}
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3.5">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $avatarBg }} text-sm font-bold">
                                            {{ $initials }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-slate-900">{{ $u->name }}</p>
                                            <p class="mt-0.5 truncate text-xs text-slate-500">{{ $u->email }}</p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Role --}}
                                <td class="px-5 py-4">
                                    @if ($u->role)
                                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 {{ $roleColors[$u->role] ?? 'bg-slate-100 text-slate-700 ring-slate-200/60' }}">
                                            {{ $roleLabels[$u->role] ?? $u->role }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>

                                {{-- Company --}}
                                <td class="px-5 py-4 text-slate-600">
                                    @if ($u->company)
                                        <span class="inline-flex items-center gap-1.5">
                                            <span class="h-2 w-2 shrink-0 rounded-full bg-blue-500"></span>
                                            {{ $u->company->name }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>

                                {{-- Status --}}
                                <td class="px-5 py-4">
                                    @if ($u->trashed())
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-800">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                            {{ __('hub.admin.status_deleted') }}
                                        </span>
                                    @elseif ($u->is_active)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            {{ __('hub.admin.status_active') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-900">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            {{ __('hub.admin.status_blocked') }}
                                        </span>
                                    @endif
                                </td>

                                {{-- Created --}}
                                <td class="hidden lg:table-cell px-5 py-4 text-xs tabular-nums text-slate-500">
                                    {{ $u->created_at?->timezone(config('app.timezone'))->format('d M Y') }}
                                    <br>
                                    <span class="text-slate-400">{{ $u->created_at?->timezone(config('app.timezone'))->format('H:i') }}</span>
                                </td>

                                {{-- Actions --}}
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap items-center justify-end gap-1.5">
                                        @if ($u->trashed())
                                            <form method="post" action="{{ route('admin.users.restore', $u->id) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-500 active:scale-95">
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a5 5 0 010 10H7"/><path stroke-linecap="round" stroke-linejoin="round" d="M7 6l-4 4 4 4"/></svg>
                                                    {{ __('hub.admin.action_restore') }}
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('admin.users.edit', $u) }}"
                                               class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-blue-300 hover:bg-blue-50/60 hover:text-blue-800 active:scale-95">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                                {{ __('hub.admin.action_edit') }}
                                            </a>

                                            @if ($u->company_id)
                                                <a href="{{ route('admin.users.invoices', $u) }}"
                                                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-blue-300 hover:bg-blue-50/60 hover:text-blue-800 active:scale-95">
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                    {{ __('hub.admin.action_invoices') }}
                                                </a>
                                            @endif

                                            @if ($u->id !== auth()->id())
                                                <form method="post" action="{{ route('admin.users.toggle-active', $u) }}" class="inline">
                                                    @csrf
                                                    @if ($u->is_active)
                                                        <button type="submit"
                                                                class="inline-flex items-center gap-1.5 rounded-xl bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-800 ring-1 ring-amber-200/80 transition hover:bg-amber-100 active:scale-95">
                                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                                            {{ __('hub.admin.action_block') }}
                                                        </button>
                                                    @else
                                                        <button type="submit"
                                                                class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-200/80 transition hover:bg-emerald-100 active:scale-95">
                                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                            {{ __('hub.admin.action_activate') }}
                                                        </button>
                                                    @endif
                                                </form>

                                                <form method="post" action="{{ route('admin.users.destroy', $u) }}" class="inline"
                                                      onsubmit="return confirm(@json(__('hub.admin.confirm_delete')))">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="inline-flex items-center gap-1.5 rounded-xl bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 ring-1 ring-red-200/80 transition hover:bg-red-100 active:scale-95">
                                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        {{ __('hub.admin.action_delete') }}
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-20 text-center">
                                    <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128H5.228A2 2 0 013.228 17.128V7.128A2 2 0 015.228 5.128h13.544M12 9.128a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <p class="mt-4 text-sm font-medium text-slate-500">{{ __('hub.admin.users_empty') }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if ($users->hasPages())
            <div class="mt-8 flex justify-center">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
