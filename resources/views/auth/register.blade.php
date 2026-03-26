@extends('layouts.guest')

@section('title', __('hub.register.page_title'))

@section('content')
    <div class="hub-card hub-card--lift w-full max-w-3xl p-6 shadow-[0_16px_48px_rgba(37,99,235,0.12)] sm:p-8">
        <h1 class="text-center text-2xl font-bold tracking-tight text-slate-900">{{ __('hub.register.heading') }}</h1>
        <p class="mt-1 text-center text-sm text-slate-500">{{ __('hub.register.subtitle') }}</p>

        <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
            @csrf
            <div class="grid gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="legal_name" class="block text-sm font-medium text-slate-700">{{ __('hub.register.fields.legal_name') }}</label>
                    <input id="legal_name" name="legal_name" type="text" value="{{ old('legal_name') }}" required maxlength="255"
                           class="mt-1 block w-full rounded-2xl border border-slate-200 bg-white/80 px-3 py-2.5 text-slate-900 shadow-sm backdrop-blur-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    @error('legal_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="identification_code" class="block text-sm font-medium text-slate-700">{{ __('hub.register.fields.identification_code') }}</label>
                    <input id="identification_code" name="identification_code" type="text" inputmode="numeric" pattern="[0-9]+" value="{{ old('identification_code') }}" required
                           class="mt-1 block w-full rounded-2xl border border-slate-200 bg-white/80 px-3 py-2.5 font-mono text-slate-900 shadow-sm backdrop-blur-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                           autocomplete="off">
                    <p class="mt-1 text-xs text-slate-500">{{ __('hub.register.hints.identification_code') }}</p>
                    @error('identification_code')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="brand_name" class="block text-sm font-medium text-slate-700">{{ __('hub.register.fields.brand_name') }}</label>
                    <input id="brand_name" name="brand_name" type="text" value="{{ old('brand_name') }}" required maxlength="255"
                           class="mt-1 block w-full rounded-2xl border border-slate-200 bg-white/80 px-3 py-2.5 text-slate-900 shadow-sm backdrop-blur-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    @error('brand_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label for="legal_address" class="block text-sm font-medium text-slate-700">{{ __('hub.register.fields.legal_address') }}</label>
                    <input id="legal_address" name="legal_address" type="text" value="{{ old('legal_address') }}" required maxlength="512"
                           class="mt-1 block w-full rounded-2xl border border-slate-200 bg-white/80 px-3 py-2.5 text-slate-900 shadow-sm backdrop-blur-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    @error('legal_address')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label for="contact_person_name" class="block text-sm font-medium text-slate-700">{{ __('hub.register.fields.contact_person_name') }}</label>
                    <input id="contact_person_name" name="contact_person_name" type="text" value="{{ old('contact_person_name') }}" required maxlength="255"
                           class="mt-1 block w-full rounded-2xl border border-slate-200 bg-white/80 px-3 py-2.5 text-slate-900 shadow-sm backdrop-blur-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    @error('contact_person_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-slate-700">{{ __('hub.register.fields.phone') }}</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="32"
                           class="mt-1 block w-full rounded-2xl border border-slate-200 bg-white/80 px-3 py-2.5 text-slate-900 shadow-sm backdrop-blur-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                           autocomplete="tel">
                    @error('phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">{{ __('hub.register.fields.email') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255"
                           class="mt-1 block w-full rounded-2xl border border-slate-200 bg-white/80 px-3 py-2.5 text-slate-900 shadow-sm backdrop-blur-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                           autocomplete="email">
                    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label for="contact_email" class="block text-sm font-medium text-slate-700">{{ __('hub.register.fields.contact_email') }}</label>
                    <input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email') }}" maxlength="255"
                           class="mt-1 block w-full rounded-2xl border border-slate-200 bg-white/80 px-3 py-2.5 text-slate-900 shadow-sm backdrop-blur-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                           autocomplete="email">
                    <p class="mt-1 text-xs text-slate-500">{{ __('hub.register.hints.contact_email') }}</p>
                    @error('contact_email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">{{ __('hub.register.fields.password') }}</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                           class="mt-1 block w-full rounded-2xl border border-slate-200 bg-white/80 px-3 py-2.5 text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700">{{ __('hub.register.password_confirm') }}</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="mt-1 block w-full rounded-2xl border border-slate-200 bg-white/80 px-3 py-2.5 text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>
            </div>

            <button type="submit"
                    class="w-full rounded-2xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                {{ __('hub.register.submit') }}
            </button>

            <p class="text-center text-sm text-slate-600">
                {{ __('hub.auth.has_account') }}
                <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-500">{{ __('hub.auth.submit') }}</a>
            </p>
        </form>
    </div>
@endsection
