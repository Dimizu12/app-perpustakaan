{{-- File: resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>
    <p>Library statistics, fetched directly from <code>GET /api/stats</code>.</p>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="value">{{ $stats['total_books'] }}</div>
            <div class="label">Total Books</div>
        </div>
        <div class="stat-card">
            <div class="value">{{ $stats['total_members'] }}</div>
            <div class="label">Total Members</div>
        </div>
        <div class="stat-card">
            <div class="value">{{ $stats['active_loans'] }}</div>
            <div class="label">Active Loans</div>
        </div>
    </div>

    <p style="margin-top: 24px;"><a href="{{ route('loans.report') }}" class="btn">View Loan Report</a></p>
@endsection
