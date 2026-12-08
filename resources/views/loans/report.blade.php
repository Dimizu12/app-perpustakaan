{{-- File: resources/views/loans/report.blade.php --}}
@extends('layouts.app')

@section('title', 'Loan Report')

@section('content')
    <x-ui.page-header title="Loan report" subtitle="Every loan fetched from the internal API, ready to review or export.">
        <a href="{{ route('loans.report.csv') }}" class="btn btn-secondary">
            <x-ui.icon name="archive" class="h-4 w-4" />
            <span>Export CSV</span>
        </a>
        <a href="{{ route('loans.report.pdf') }}" class="btn btn-secondary">
            <x-ui.icon name="book" class="h-4 w-4" />
            <span>Export PDF</span>
        </a>
    </x-ui.page-header>

    @if (! empty($error))
        <div class="alert alert-error" role="alert">
            <x-ui.icon name="alert" class="mt-0.5 h-5 w-5 shrink-0" />
            <span>{{ $error }}</span>
        </div>
    @endif

    <div class="table-card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Member</th>
                        <th>Officer</th>
                        <th>Books</th>
                        <th>Loan date</th>
                        <th>Due date</th>
                        <th>Fine</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loans as $loan)
                        <tr>
                            <td data-label="ID" class="text-slate-500">{{ $loan['id'] }}</td>
                            <td data-label="Member" class="cell-primary"><span class="cell-title">{{ $loan['member']['name'] ?? '—' }}</span></td>
                            <td data-label="Officer">{{ $loan['officer']['name'] ?? '—' }}</td>
                            <td data-label="Books" class="cell-primary">
                                <div class="cell-stack">
                                    @foreach ($loan['books'] ?? [] as $book)
                                        <span>{{ $book['title'] }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td data-label="Loan date" class="whitespace-nowrap">{{ $loan['loan_date'] }}</td>
                            <td data-label="Due date" class="whitespace-nowrap">{{ $loan['return_date'] }}</td>
                            <td data-label="Fine">
                                @if ((float) ($loan['fine_amount'] ?? 0) > 0)
                                    <div class="cell-stack">
                                        <span class="cell-title">{{ number_format((float) $loan['fine_amount'], 2) }}</span>
                                        @if (! empty($loan['fine_paid']))
                                            <span class="cell-muted">Paid</span>
                                        @else
                                            <span class="cell-muted">Unpaid</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="cell-muted">—</span>
                                @endif
                            </td>
                            <td data-label="Status">
                                @if (($loan['status'] ?? null) === 'returned')
                                    <x-ui.badge tone="success">Returned</x-ui.badge>
                                @elseif (! empty($loan['is_overdue']))
                                    <x-ui.badge tone="danger">Overdue</x-ui.badge>
                                @elseif (($loan['status'] ?? null) === 'late')
                                    <x-ui.badge tone="danger">Late</x-ui.badge>
                                @else
                                    <x-ui.badge tone="warning">Borrowed</x-ui.badge>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" data-label="">
                                <x-ui.empty-state
                                    icon="analytics"
                                    title="No loans to report"
                                    description="Loan transactions will appear here once they are created."
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="pagination-wrap">
        @if ($meta && $meta['last_page'] > 1)
            <div class="flex flex-col gap-3 text-sm sm:flex-row sm:items-center sm:justify-between">
                <p class="text-slate-500 dark:text-slate-400">
                    Page {{ $meta['current_page'] }} of {{ $meta['last_page'] }}
                </p>
                <div class="flex items-center gap-2">
                    @if ($meta['current_page'] > 1)
                        <a href="{{ route('loans.report', ['page' => $meta['current_page'] - 1]) }}" class="btn btn-secondary btn-sm">
                            <x-ui.icon name="arrow-left" class="h-4 w-4" />
                            <span>Previous</span>
                        </a>
                    @endif
                    @if ($meta['current_page'] < $meta['last_page'])
                        <a href="{{ route('loans.report', ['page' => $meta['current_page'] + 1]) }}" class="btn btn-secondary btn-sm">
                            <span>Next</span>
                            <x-ui.icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection
