{{-- File: resources/views/users/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Add Staff')

@section('content')
    <x-ui.page-header title="Add staff" subtitle="Create a new account for a library team member.">
        <a href="{{ route('users.index') }}" class="btn btn-ghost">
            <x-ui.icon name="arrow-left" class="h-4 w-4" />
            <span>Back to staff</span>
        </a>
    </x-ui.page-header>

    <form action="{{ route('users.store') }}" method="POST" class="space-y-6">
        @csrf

        <x-ui.card title="Staff details">
            <div class="form-grid">
                <x-ui.field label="Name" name="name">
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required>
                </x-ui.field>

                <x-ui.field label="Email" name="email">
                    <input type="email" name="email" id="email" value="{{ old('email') }}" autocomplete="email" required>
                </x-ui.field>

                <x-ui.field label="Role" name="role">
                    <select name="role" id="role" required>
                        <option value="">Select a role</option>
                        <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                        <option value="officer" @selected(old('role') === 'officer')>Officer</option>
                    </select>
                </x-ui.field>

                <div></div>

                <x-ui.field label="Password" name="password" hint="At least 8 characters.">
                    <input type="password" name="password" id="password" autocomplete="new-password" required>
                </x-ui.field>

                <x-ui.field label="Confirm password" name="password_confirmation">
                    <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password" required>
                </x-ui.field>
            </div>
        </x-ui.card>

        <div class="form-actions">
            <a href="{{ route('users.index') }}" class="btn btn-ghost">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <x-ui.icon name="check" class="h-4 w-4" />
                <span>Save staff</span>
            </button>
        </div>
    </form>
@endsection
