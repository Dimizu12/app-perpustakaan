{{-- File: resources/views/members/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Member')

@section('content')
    <x-ui.page-header title="Edit member" :subtitle="$member['name']">
        <a href="{{ route('members.index') }}" class="btn btn-ghost">
            <x-ui.icon name="arrow-left" class="h-4 w-4" />
            <span>Back to members</span>
        </a>
    </x-ui.page-header>

    <form action="{{ route('members.update', $member['id']) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <x-ui.card title="Member details" subtitle="Update contact and identification information.">
            <div class="form-grid">
                <x-ui.field label="Name" name="name">
                    <input type="text" name="name" id="name" value="{{ old('name', $member['name']) }}" required>
                </x-ui.field>

                <x-ui.field label="NIM" name="nim">
                    <input type="text" name="nim" id="nim" value="{{ old('nim', $member['nim']) }}" required>
                </x-ui.field>

                <x-ui.field label="Email" name="email">
                    <input type="email" name="email" id="email" value="{{ old('email', $member['email']) }}" autocomplete="email" required>
                </x-ui.field>

                <x-ui.field label="Phone number" name="phone_num">
                    <input type="text" name="phone_num" id="phone_num" value="{{ old('phone_num', $member['phone_num']) }}" required>
                </x-ui.field>

                <x-ui.field label="Address" name="address" class="field-full">
                    <textarea name="address" id="address" rows="3" required>{{ old('address', $member['address']) }}</textarea>
                </x-ui.field>

                <x-ui.field label="Status" name="status">
                    <select name="status" id="status" required>
                        <option value="active" @selected(old('status', $member['status']) === 'active')>Active</option>
                        <option value="non-active" @selected(old('status', $member['status']) === 'non-active')>Non-active</option>
                    </select>
                </x-ui.field>
            </div>
        </x-ui.card>

        <div class="form-actions">
            <a href="{{ route('members.index') }}" class="btn btn-ghost">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <x-ui.icon name="check" class="h-4 w-4" />
                <span>Update member</span>
            </button>
        </div>
    </form>
@endsection
