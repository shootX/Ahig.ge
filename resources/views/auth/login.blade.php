@extends('layouts.guest')

@section('title', __('hub.auth.login_title'))

@section('content')
    <div class="hub-card hub-card--lift w-full max-w-md p-8 shadow-[0_16px_48px_rgba(37,99,235,0.12)]">
        <h1 class="text-center text-2xl font-bold tracking-tight text-slate-900">{{ __('hub.auth.heading') }}</h1>
        <p class="mt-1 text-center text-sm text-slate-500">{{ __('hub.auth.subtitle') }}</p>

        <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">{{ __('hub.auth.email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       class="mt-1 block w-full rounded-2xl border border-slate-200 bg-white/80 px-3 py-2.5 text-slate-900 shadow-sm backdrop-blur-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700">{{ __('hub.auth.password') }}</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       class="mt-1 block w-full rounded-2xl border border-slate-200 bg-white/80 px-3 py-2.5 text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                {{ __('hub.auth.remember') }}
            </label>
            <button type="submit"
                    class="w-full rounded-2xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                {{ __('hub.auth.submit') }}
            </button>

            <p class="text-center text-sm text-slate-600">
                <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-500">{{ __('hub.auth.sign_up_link') }}</a>
            </p>
        </form>
    </div>
@endsection
