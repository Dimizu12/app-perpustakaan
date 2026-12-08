{{-- File: resources/views/users/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Staff')

@section('content')
    <x-ui.page-header title="Edit staff" :subtitle="$user['name']">
        <a href="{{ route('users.index') }}" class="btn btn-ghost">
            <x-ui.icon name="arrow-left" class="h-4 w-4" />
            <span>Back to staff</span>
        </a>
    </x-ui.page-header>

    <form action="{{ route('users.update', $user['id']) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <x-ui.card title="Staff details">
            <div class="form-grid">
                <x-ui.field label="Name" name="name">
                    <input type="text" name="name" id="name" value="{{ old('name', $user['name']) }}" required>
                </x-ui.field>

                <x-ui.field label="Email" name="email">
                    <input type="email" name="email" id="email" value="{{ old('email', $user['email']) }}" autocomplete="email" required>
                </x-ui.field>

                <x-ui.field label="Role" name="role">
                    <select name="role" id="role" required>
                        <option value="admin" @selected(old('role', $user['role']) === 'admin')>Admin</option>
                        <option value="officer" @selected(old('role', $user['role']) === 'officer')>Officer</option>
                    </select>
                </x-ui.field>

                <div></div>

                <x-ui.field label="New password" name="password" hint="Leave blank to keep the current password.">
                    <input type="password" name="password" id="password" autocomplete="new-password">
                </x-ui.field>

                <x-ui.field label="Confirm new password" name="password_confirmation">
                    <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password">
                </x-ui.field>
            </div>
        </x-ui.card>

        <div class="form-actions">
            <a href="{{ route('users.index') }}" class="btn btn-ghost">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <x-ui.icon name="check" class="h-4 w-4" />
                <span>Update staff</span>
            </button>
        </div>
    </form>
@endsection
