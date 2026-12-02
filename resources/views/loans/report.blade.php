{{-- File: resources/views/loans/report.blade.php --}}
@extends('layouts.app')

@section('title', 'Loan Report')

@section('content')
    <h1>Loan Report</h1>
    <p>Data fetched from <code>GET /api/loans</code>, not from a direct database query.</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Member</th>
                <th>Officer</th>
                <th>Books</th>
                <th>Loan Date</th>
                <th>Return Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td>{{ $loan['id'] }}</td>
                    <td>{{ $loan['member']['name'] }}</td>
                    <td>{{ $loan['officer']['name'] }}</td>
                    <td>
                        @foreach ($loan['books'] as $book)
                            {{ $book['title'] }}@if (!$loop->last), @endif
                        @endforeach
                    </td>
                    <td>{{ $loan['loan_date'] }}</td>
                    <td>{{ $loan['return_date'] }}</td>
                    <td>
                        <span class="badge badge-{{ $loan['status'] }}">{{ ucfirst($loan['status']) }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No loans yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($meta && $meta['last_page'] > 1)
        <p>
            @if ($meta['current_page'] > 1)
                <a href="{{ route('loans.report', ['page' => $meta['current_page'] - 1]) }}">&laquo; Previous</a>
            @endif
            Page {{ $meta['current_page'] }} of {{ $meta['last_page'] }}
            @if ($meta['current_page'] < $meta['last_page'])
                <a href="{{ route('loans.report', ['page' => $meta['current_page'] + 1]) }}">Next &raquo;</a>
            @endif
        </p>
    @endif
@endsection
