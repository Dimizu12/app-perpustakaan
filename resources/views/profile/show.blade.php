{{-- File: resources/views/profile/show.blade.php --}}
@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <h1>My Profile</h1>

    <table class="info">
        <tr>
            <th>Name</th>
            <td>{{ auth()->user()->name }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ auth()->user()->email }}</td>
        </tr>
        <tr>
            <th>Role</th>
            <td>{{ ucfirst(auth()->user()->role) }}</td>
        </tr>
    </table>

    <h2>Change Password</h2>

    <form action="{{ route('profile.password') }}" method="POST">
        @csrf
        @method('PUT')

        <label for="current_password">Current Password</label>
        <input type="password" name="current_password" id="current_password">
        @error('current_password')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="password">New Password</label>
        <input type="password" name="password" id="password">
        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="password_confirmation">Confirm New Password</label>
        <input type="password" name="password_confirmation" id="password_confirmation">
        @error('password_confirmation')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn">Update Password</button>
    </form>
@endsection
