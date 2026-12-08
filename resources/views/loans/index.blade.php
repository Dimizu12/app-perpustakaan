{{-- File: resources/views/loans/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Loan List')

@php
    $sortUrl = function (string $column): string {
        $direction = request('sort') === $column && request('direction') === 'asc' ? 'desc' : 'asc';
        return route('loans.index', array_merge(
            request()->except('page', 'sort', 'direction'),
            ['sort' => $column, 'direction' => $direction]
        ));
    };
@endphp

@section('content')
    <x-ui.page-header title="Loans" subtitle="Track active loans, returns, overdue items, and fines.">
        <a href="{{ route('loans.create') }}" class="btn btn-primary">
            <x-ui.icon name="plus" class="h-4 w-4" />
            <span>New loan</span>
        </a>
    </x-ui.page-header>

    <form method="GET" action="{{ route('loans.index') }}" class="filter-bar">
        <select name="status" class="select">
            <option value="">All statuses</option>
            <option value="borrowed" @selected(request('status') === 'borrowed')>Borrowed</option>
            <option value="returned" @selected(request('status') === 'returned')>Returned</option>
            <option value="late" @selected(request('status') === 'late')>Late</option>
        </select>

        <x-ui.async-combobox
            name="user_id"
            url="{{ route('lookup.staff') }}"
            :selected="$selectedStaffOption ? [$selectedStaffOption] : []"
            placeholder="Filter by staff"
            :auto-submit="true"
            empty-message="No staff match that search."
            class="w-full md:w-56"
        />

        <input type="date" name="from" class="input" value="{{ request('from') }}" aria-label="Loan date from">
        <input type="date" name="to" class="input" value="{{ request('to') }}" aria-label="Loan date to">

        <div class="filter-actions">
            <button type="submit" class="btn btn-secondary">
                <x-ui.icon name="filter" class="h-4 w-4" />
                <span>Filter</span>
            </button>

            <a href="{{ route('loans.index') }}" class="btn btn-ghost">Reset</a>
        </div>
    </form>

    <div class="table-card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Books</th>
                        <th>
                            <a href="{{ $sortUrl('loan_date') }}" class="sort-link">
                                Loan date
                                @if (request('sort') === 'loan_date')
                                    <span class="sort-indicator">{{ request('direction') === 'desc' ? '↓' : '↑' }}</span>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ $sortUrl('return_date') }}" class="sort-link">
                                Due date
                                @if (request('sort') === 'return_date')
                                    <span class="sort-indicator">{{ request('direction') === 'desc' ? '↓' : '↑' }}</span>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ $sortUrl('status') }}" class="sort-link">
                                Status
                                @if (request('sort') === 'status')
                                    <span class="sort-indicator">{{ request('direction') === 'desc' ? '↓' : '↑' }}</span>
                                @endif
                            </a>
                        </th>
                        <th>Fine</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loans as $loan)
                        @php
                            $titles = collect($loan['loanItems'])
                                ->map(fn ($item) => $item['book']['title'] ?? null)
                                ->filter()
                                ->values();
                        @endphp
                        <tr>
                            <td data-label="Member" class="cell-primary">
                                <div class="cell-stack">
                                    <span class="cell-title">{{ $loan['member']['name'] ?? '—' }}</span>
                                    <span class="cell-muted">by {{ $loan['user']['name'] ?? '—' }}</span>
                                </div>
                            </td>
                            <td data-label="Books" class="cell-primary">
                                <div class="cell-stack">
                                    @if ($titles->isNotEmpty())
                                        @foreach ($titles->take(2) as $title)
                                            <span class="cell-title">{{ $title }}</span>
                                        @endforeach
                                        @if ($titles->count() > 2)
                                            <span class="cell-muted">+{{ $titles->count() - 2 }} more</span>
                                        @endif
                                    @else
                                        <span class="cell-muted">—</span>
                                    @endif
                                </div>
                            </td>
                            <td data-label="Loan date" class="whitespace-nowrap">{{ $loan['loan_date']?->toDateString() ?? '—' }}</td>
                            <td data-label="Due date" class="whitespace-nowrap">{{ $loan['return_date']?->toDateString() ?? '—' }}</td>
                            <td data-label="Status">
                                @if ($loan['is_overdue'] && $loan['status'] !== 'returned')
                                    <x-ui.badge tone="danger">Overdue</x-ui.badge>
                                @elseif ($loan['status'] === 'returned')
                                    <x-ui.badge tone="success">Returned</x-ui.badge>
                                @elseif ($loan['status'] === 'late')
                                    <x-ui.badge tone="danger">Late</x-ui.badge>
                                @else
                                    <x-ui.badge tone="warning">Borrowed</x-ui.badge>
                                @endif
                            </td>
                            <td data-label="Fine">
                                @if ((float) $loan['fine_amount'] > 0)
                                    <div class="cell-stack">
                                        <span class="cell-title">{{ number_format((float) $loan['fine_amount'], 2) }}</span>
                                        @if ($loan['fine_paid'])
                                            <span class="cell-muted">Paid</span>
                                        @else
                                            <span class="cell-muted">Unpaid</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="cell-muted">—</span>
                                @endif
                            </td>
                            <td data-label="Actions">
                                <div class="row-actions">
                                    <a href="{{ route('loans.show', $loan['id']) }}" class="icon-btn" title="View loan" aria-label="View loan {{ $loan['id'] }}">
                                        <x-ui.icon name="eye" class="h-4 w-4" />
                                    </a>

                                    @if ($loan['date_returned'] === null)
                                        <a href="{{ route('loans.edit', $loan['id']) }}" class="icon-btn" title="Edit loan" aria-label="Edit loan {{ $loan['id'] }}">
                                            <x-ui.icon name="pencil" class="h-4 w-4" />
                                        </a>

                                        <form class="inline" action="{{ route('loans.return', $loan['id']) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="icon-btn" title="Return books" aria-label="Return loan {{ $loan['id'] }}">
                                                <x-ui.icon name="loan" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    @endif

                                    @can('payFine', $loan)
                                        @if ((float) $loan['fine_amount'] > 0 && ! $loan['fine_paid'])
                                            <form class="inline" action="{{ route('loans.payFine', $loan['id']) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="icon-btn" title="Mark fine paid" aria-label="Mark fine paid for loan {{ $loan['id'] }}">
                                                    <x-ui.icon name="cash" class="h-4 w-4" />
                                                </button>
                                            </form>
                                        @endif
                                    @endcan

                                    <form class="inline" action="{{ route('loans.destroy', $loan['id']) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn icon-btn-danger" title="Delete loan" aria-label="Delete loan {{ $loan['id'] }}">
                                            <x-ui.icon name="trash" class="h-4 w-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" data-label="">
                                <x-ui.empty-state
                                    icon="loan"
                                    title="No loans found"
                                    description="Try a different filter or create a new loan."
                                >
                                    <a href="{{ route('loans.create') }}" class="btn btn-primary">New loan</a>
                                </x-ui.empty-state>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="pagination-wrap">
        {{ $loans->links() }}
    </div>
@endsection
