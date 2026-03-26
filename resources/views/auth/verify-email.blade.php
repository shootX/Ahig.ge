@extends('layouts.guest')

@section('title', __('hub.register.verify_title'))

@section('content')
    <div class="hub-card hub-card--lift w-full max-w-md p-8 text-center shadow-[0_16px_48px_rgba(37,99,235,0.12)]">
        <h1 class="text-xl font-bold text-slate-900">{{ __('hub.register.verify_title') }}</h1>
        <p class="mt-3 text-sm text-slate-600">{{ __('hub.register.verify_text') }}</p>

        @if (session('status'))
            <p class="mt-4 text-sm font-medium text-emerald-700">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="mt-6">
            @csrf
            <button type="submit"
                    class="w-full rounded-2xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 hover:bg-blue-500">
                {{ __('hub.register.verify_resend') }}
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button type="submit" class="text-sm text-slate-500 hover:text-slate-800">{{ __('hub.nav.logout') }}</button>
        </form>
    </div>
@endsection
