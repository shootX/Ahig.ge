@extends('layouts.app')

@section('title', $mode === 'create' ? __('hub.admin.form_create_title') : __('hub.admin.form_edit_title'))

@section('content')
    @php
        $roleLabels = trans('hub.admin.roles');
    @endphp
    <div class="mx-auto max-w-2xl">
        <div class="mb-8">
            <a href="{{ route('admin.users.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-500">{{ __('hub.admin.form_back') }}</a>
            <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">
                {{ $mode === 'create' ? __('hub.admin.form_create_title') : __('hub.admin.form_edit_title') }}
            </h1>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200/80 bg-red-50/90 px-4 py-3 text-sm text-red-900">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="hub-card hub-card--lift p-6 sm:p-8"
             x-data="{ role: @js(old('role', $user->role ?? 'company_admin')) }">
            <form method="post"
                  action="{{ $mode === 'create' ? route('admin.users.store') : route('admin.users.update', $user) }}"
                  class="space-y-6">
                @csrf
                @if ($mode === 'edit')
                    @method('PUT')
                @endif

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">{{ __('hub.admin.users_th_name') }}</label>
                    <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}"
                           class="mt-2 w-full rounded-2xl border border-slate-200 bg-white/90 px-4 py-3 text-slate-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">{{ __('hub.admin.users_th_email') }}</label>
                    <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}"
                           class="mt-2 w-full rounded-2xl border border-slate-200 bg-white/90 px-4 py-3 text-slate-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>

                <div>
                    <label for="contact_email" class="block text-sm font-medium text-slate-700">{{ __('hub.admin.form_contact_email') }}</label>
                    <input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email', $user->contact_email) }}"
                           class="mt-2 w-full rounded-2xl border border-slate-200 bg-white/90 px-4 py-3 text-slate-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">{{ __('hub.admin.form_password') }}</label>
                        <input id="password" name="password" type="password" {{ $mode === 'create' ? 'required' : '' }}
                               class="mt-2 w-full rounded-2xl border border-slate-200 bg-white/90 px-4 py-3 text-slate-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                               autocomplete="new-password">
                        @if ($mode === 'edit')
                            <p class="mt-1 text-xs text-slate-500">{{ __('hub.admin.form_password_hint_edit') }}</p>
                        @endif
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700">{{ __('hub.admin.form_password_confirm') }}</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" {{ $mode === 'create' ? 'required' : '' }}
                               class="mt-2 w-full rounded-2xl border border-slate-200 bg-white/90 px-4 py-3 text-slate-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                               autocomplete="new-password">
                    </div>
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium text-slate-700">{{ __('hub.admin.form_role') }}</label>
                    <select id="role" name="role" x-model="role"
                            class="mt-2 w-full rounded-2xl border border-slate-200 bg-white/90 px-4 py-3 text-slate-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        @foreach (['super_admin', 'moderator', 'company_admin'] as $r)
                            <option value="{{ $r }}" @selected(old('role', $user->role) === $r)>{{ $roleLabels[$r] ?? $r }}</option>
                        @endforeach
                    </select>
                </div>

                <div x-show="role === 'company_admin'" x-cloak>
                    <label for="company_id" class="block text-sm font-medium text-slate-700">{{ __('hub.admin.form_company') }}</label>
                    <select id="company_id" name="company_id"
                            :required="role === 'company_admin'"
                            :disabled="role !== 'company_admin'"
                            class="mt-2 w-full rounded-2xl border border-slate-200 bg-white/90 px-4 py-3 text-slate-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 disabled:cursor-not-allowed disabled:opacity-50">
                        <option value="">{{ __('hub.admin.form_company_placeholder') }}</option>
                        @foreach ($companies as $c)
                            <option value="{{ $c->id }}" @selected((string) old('company_id', $user->company_id) === (string) $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                @php
                    $__oldActive = old('is_active');
                    if ($__oldActive === null) {
                        $__isActive = $user->exists ? (bool) $user->is_active : true;
                    } else {
                        $__isActive = $__oldActive === '1' || $__oldActive === 1 || $__oldActive === true;
                    }
                @endphp
                <div class="flex items-center gap-3 rounded-2xl border border-slate-100 bg-slate-50/80 px-4 py-3">
                    <input type="hidden" name="is_active" value="0">
                    <input id="is_active" name="is_active" type="checkbox" value="1"
                           class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                           @checked($__isActive)>
                    <label for="is_active" class="text-sm font-medium text-slate-700">{{ __('hub.admin.form_active') }}</label>
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <button type="submit" class="rounded-2xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 hover:bg-blue-500">
                        {{ __('hub.admin.form_save') }}
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="rounded-2xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('hub.admin.form_back') }}</a>
                </div>
            </form>
        </div>
    </div>
@endsection
