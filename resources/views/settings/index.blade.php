@extends('layouts.app')

@section('title', __('hub.settings.page_title'))

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ __('hub.settings.heading') }}</h1>
        <p class="mt-1 text-slate-500">{{ __('hub.settings.subtitle') }}</p>

        <div class="hub-card hub-card--lift mt-8 p-6">
            <h2 class="font-semibold text-slate-900">{{ __('hub.settings.profile') }}</h2>
            <p class="mt-2 text-sm text-slate-600">{{ __('hub.settings.name') }}: {{ auth()->user()->name }}</p>
            <p class="text-sm text-slate-600">{{ __('hub.settings.email') }}: {{ auth()->user()->email }}</p>
            @if (filled(auth()->user()->contact_email))
                <p class="text-sm text-slate-600">{{ __('hub.register.fields.contact_email') }}: {{ auth()->user()->contact_email }}</p>
            @endif
        </div>
    </div>
@endsection
