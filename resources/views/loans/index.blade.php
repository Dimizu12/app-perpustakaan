{{-- File: resources/views/loans/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Loan List')

@section('content')
    <h1>Loan List</h1>

    <p><a href="{{ route('loans.create') }}" class="btn">+ Add Loan</a></p>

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
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td>{{ $loan['id'] }}</td>
                    <td>{{ $loan['member']['name'] ?? '-' }}</td>
                    <td>{{ $loan['user']['name'] ?? '-' }}</td>
                    <td>
                        @foreach ($loan['loanItems'] as $item)
                            {{ $item['book']['title'] }}@if (!$loop->last), @endif
                        @endforeach
                    </td>
                    <td>{{ $loan['loan_date'] }}</td>
                    <td>{{ $loan['return_date'] }}</td>
                    <td>
                        <span class="badge badge-{{ $loan['status'] }}">{{ ucfirst($loan['status']) }}</span>
                    </td>
                    <td>
                        <a href="{{ route('loans.show', $loan['id']) }}">Detail</a>
                        |
                        <a href="{{ route('loans.edit', $loan['id']) }}">Edit</a>
                        @if ($loan['status'] === 'borrowed')
                            |
                            <form class="inline" action="{{ route('loans.return', $loan['id']) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit">Return</button>
                            </form>
                        @endif
                        |
                        <form class="inline" action="{{ route('loans.destroy', $loan['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No loans yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $loans->links() }}
@endsection
