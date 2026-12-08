{{-- File: resources/views/profile/show.blade.php --}}
@extends('layouts.app')

@section('title', 'My Profile')

@php
    $initials = collect(preg_split('/\s+/', trim(auth()->user()->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

@section('content')
    <x-ui.page-header title="Profile" subtitle="Manage your account, appearance, and password." />

    <div class="grid gap-6 lg:grid-cols-[320px_minmax(0,1fr)]">
        <x-ui.card title="Account">
            <div class="flex items-center gap-4">
                <span class="avatar h-14 w-14 text-lg" aria-hidden="true">{{ $initials }}</span>
                <div class="min-w-0">
                    <p class="truncate text-base font-semibold text-slate-900 dark:text-white">{{ auth()->user()->name }}</p>
                    <p class="truncate text-sm text-slate-500 dark:text-slate-400">{{ auth()->user()->email }}</p>
                </div>
            </div>

            <div class="mt-5">
                @if (auth()->user()->role === 'admin')
                    <x-ui.badge tone="info">Admin</x-ui.badge>
                @else
                    <x-ui.badge tone="neutral">Officer</x-ui.badge>
                @endif
            </div>
        </x-ui.card>

        <div class="space-y-6">
            <x-ui.card title="Appearance" subtitle="Choose how the library looks for your account.">
                <form action="{{ route('profile.theme') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="theme" value="light">

                    <label class="theme-switch">
                        <input
                            type="checkbox"
                            name="theme"
                            value="dark"
                            @checked(auth()->user()->theme === 'dark')
                            onchange="this.form.submit()"
                        >
                        <span class="theme-switch-track" aria-hidden="true"></span>
                        <span>
                            <span class="block text-sm font-medium text-slate-900 dark:text-white">Dark mode</span>
                            <span class="block text-xs text-slate-500 dark:text-slate-400">Use a low-light theme across the app.</span>
                        </span>
                    </label>
                </form>
            </x-ui.card>

            <x-ui.card title="Change password" subtitle="Use at least 8 characters.">
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-grid">
                        <x-ui.field label="Current password" name="current_password" class="field-full">
                            <input type="password" name="current_password" id="current_password" autocomplete="current-password" required>
                        </x-ui.field>

                        <x-ui.field label="New password" name="password">
                            <input type="password" name="password" id="password" autocomplete="new-password" required>
                        </x-ui.field>

                        <x-ui.field label="Confirm new password" name="password_confirmation">
                            <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password" required>
                        </x-ui.field>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <x-ui.icon name="check" class="h-4 w-4" />
                            <span>Update password</span>
                        </button>
                    </div>
                </form>
            </x-ui.card>
        </div>
    </div>
@endsection
