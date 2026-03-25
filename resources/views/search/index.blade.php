@extends('layouts.app')

@section('title', __('hub.search.page_title'))

@section('content')
    <div class="mx-auto max-w-3xl" x-data="hubSearch(@js(trans('hub.search')))">
        <h1 class="text-center text-2xl font-bold tracking-tight text-slate-900">{{ __('hub.search.heading') }}</h1>
        <p class="mt-1 text-center text-sm text-slate-500">{{ __('hub.search.subtitle') }}</p>

        <div class="hub-card hub-card--lift mt-8 p-6 sm:p-8">
            <div class="flex flex-wrap justify-center gap-2 rounded-2xl bg-slate-100/80 p-1.5 ring-1 ring-slate-200/60">
                <button type="button"
                        @click="searchType = 'vin'"
                        :class="searchType === 'vin' ? 'bg-white text-blue-700 shadow-md shadow-blue-900/5 ring-1 ring-blue-100/80' : 'text-slate-600 hover:text-slate-900'"
                        class="rounded-xl px-4 py-2 text-sm font-medium transition">
                    {{ __('hub.search.by_vin') }}
                </button>
                <button type="button"
                        @click="searchType = 'plate'"
                        :class="searchType === 'plate' ? 'bg-white text-blue-700 shadow-md shadow-blue-900/5 ring-1 ring-blue-100/80' : 'text-slate-600 hover:text-slate-900'"
                        class="rounded-xl px-4 py-2 text-sm font-medium transition">
                    {{ __('hub.search.by_plate') }}
                </button>
                <button type="button"
                        @click="searchType = 'person_id'"
                        :class="searchType === 'person_id' ? 'bg-white text-blue-700 shadow-md shadow-blue-900/5 ring-1 ring-blue-100/80' : 'text-slate-600 hover:text-slate-900'"
                        class="rounded-xl px-4 py-2 text-sm font-medium transition">
                    {{ __('hub.search.by_person_id') }}
                </button>
            </div>

            <div class="mt-8">
                <label class="block text-sm font-medium text-slate-700" x-text="labelForType()"></label>
                <div class="mt-2 flex flex-col gap-3 sm:flex-row">
                    <input type="text" x-model="query"
                           class="block w-full flex-1 rounded-2xl border border-slate-200 bg-white/80 px-4 py-3.5 text-lg shadow-sm backdrop-blur-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                           :placeholder="placeholderForType()"
                           @keydown.enter.prevent="performSearch()">
                    <button type="button"
                            @click="performSearch()"
                            :disabled="loading"
                            class="inline-flex min-w-[8.5rem] items-center justify-center rounded-2xl bg-blue-600 px-8 py-3.5 text-base font-semibold text-white shadow-lg shadow-blue-600/25 hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60">
                        <span x-text="loading ? strings.searching : strings.search_button"></span>
                    </button>
                </div>

                <div x-show="loading" x-cloak class="mt-6 space-y-3 rounded-2xl border border-slate-100 bg-slate-50/90 p-5 backdrop-blur-sm" aria-hidden="true">
                    <div class="h-4 w-full max-w-md animate-pulse rounded-md bg-slate-200"></div>
                    <div class="h-4 w-full max-w-lg animate-pulse rounded-md bg-slate-200"></div>
                    <div class="h-4 w-full max-w-sm animate-pulse rounded-md bg-slate-200"></div>
                    <div class="mt-4 grid max-w-md grid-cols-3 gap-3">
                        <div class="h-16 animate-pulse rounded-xl bg-slate-200"></div>
                        <div class="h-16 animate-pulse rounded-xl bg-slate-200"></div>
                        <div class="h-16 animate-pulse rounded-xl bg-slate-200"></div>
                    </div>
                </div>

                <div x-show="error" x-cloak class="mt-4 rounded-2xl border border-red-200/80 bg-red-50/90 px-4 py-3 text-sm font-medium text-red-800 backdrop-blur-sm" x-text="error"></div>
            </div>
        </div>

        <div class="mt-10">
            <h2 class="text-lg font-semibold text-slate-900">{{ __('hub.search.recent_heading') }}</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2" x-show="recent.length" x-cloak>
                <template x-for="item in recent" :key="item.key">
                    <div class="hub-card p-4">
                        <p class="font-mono text-sm font-semibold text-slate-900" x-text="item.label"></p>
                        <p class="mt-1 text-xs text-slate-500" x-text="item.sub"></p>
                        <p class="mt-2 text-xs uppercase tracking-wide text-slate-400" x-text="new Date(item.ts).toLocaleString(document.documentElement.lang || 'ka-GE')"></p>
                    </div>
                </template>
            </div>
            <p class="mt-4 text-sm text-slate-500" x-show="!recent.length">{{ __('hub.search.no_recent') }}</p>
        </div>
    </div>
@endsection
