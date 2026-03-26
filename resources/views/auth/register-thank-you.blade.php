@extends('layouts.app')

@section('title', __('hub.register.thank_you_page_title'))

@section('content')
    <div class="mx-auto max-w-xl">
        <div class="hub-card hub-card--lift p-6 text-center sm:p-8 sm:text-left">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700 sm:mx-0">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ __('hub.register.thank_you_heading') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ __('hub.register.thank_you_intro') }}</p>

            @if (auth()->user()->hasVerifiedEmail())
                <p class="mt-6 rounded-2xl border border-blue-100 bg-blue-50/80 px-4 py-3 text-sm text-blue-900">{{ __('hub.register.thank_you_verified_note') }}</p>
            @else
                <div class="mt-8 space-y-6 text-left">
                    <div class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4">
                        <h2 class="text-sm font-semibold text-slate-900">{{ __('hub.register.thank_you_email_title') }}</h2>
                        @php
                            $emailHtml = '<span class="font-mono font-semibold text-slate-900 break-all">'.e(auth()->user()->email).'</span>';
                        @endphp
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{!! __('hub.register.thank_you_email_body', ['email' => $emailHtml]) !!}</p>
                        <form method="POST" action="{{ route('verification.send') }}" class="mt-4">
                            @csrf
                            <button type="submit"
                                    class="w-full rounded-2xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-blue-600/20 hover:bg-blue-500 sm:w-auto">
                                {{ __('hub.register.verify_resend') }}
                            </button>
                        </form>
                    </div>

                    <div class="rounded-2xl border border-amber-100 bg-amber-50/60 p-4">
                        <h2 class="text-sm font-semibold text-amber-950">{{ __('hub.register.thank_you_activation_title') }}</h2>
                        <p class="mt-2 text-sm leading-relaxed text-amber-950/90">{{ __('hub.register.thank_you_activation_body') }}</p>
                        @php $support = config('hub.support_email'); @endphp
                        @if (filled($support) && filter_var($support, FILTER_VALIDATE_EMAIL))
                            <a href="mailto:{{ e($support) }}?subject={{ rawurlencode(__('hub.register.thank_you_page_title')) }}"
                               class="mt-4 inline-flex w-full items-center justify-center rounded-2xl border border-amber-200 bg-white px-4 py-2.5 text-sm font-semibold text-amber-950 shadow-sm hover:bg-amber-50 sm:w-auto">
                                {{ __('hub.register.thank_you_contact_cta') }}: {{ $support }}
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            <div class="mt-8 border-t border-slate-100 pt-6">
                <a href="{{ route('dashboard') }}"
                   class="inline-flex w-full items-center justify-center rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-900/15 hover:bg-slate-800 sm:w-auto">
                    {{ __('hub.register.thank_you_continue') }}
                </a>
            </div>
        </div>
    </div>
@endsection
