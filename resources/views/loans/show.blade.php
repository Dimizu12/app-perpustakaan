{{-- File: resources/views/loans/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Loan Details')

@section('content')
    <x-ui.page-header title="Loan details" subtitle="Transaction summary, dates, and fine status.">
        <a href="{{ route('loans.index') }}" class="btn btn-ghost">
            <x-ui.icon name="arrow-left" class="h-4 w-4" />
            <span>Back to loans</span>
        </a>
        @if ($loan['date_returned'] === null)
            <a href="{{ route('loans.edit', $loan['id']) }}" class="btn btn-primary">
                <x-ui.icon name="pencil" class="h-4 w-4" />
                <span>Edit loan</span>
            </a>
        @endif
    </x-ui.page-header>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_300px]">
        <x-ui.card title="Transaction">
            <dl class="detail-list">
                <div class="detail-row">
                    <dt class="detail-label">Member</dt>
                    <dd class="detail-value">
                        {{ $loan['member']['name'] }} ({{ $loan['member']['nim'] }})
                    </dd>
                </div>
                <div class="detail-row">
                    <dt class="detail-label">Officer</dt>
                    <dd class="detail-value">{{ $loan['user']['name'] }}</dd>
                </div>
                <div class="detail-row">
                    <dt class="detail-label">Loan date</dt>
                    <dd class="detail-value">{{ $loan['loan_date']?->toDateString() ?? '—' }}</dd>
                </div>
                <div class="detail-row">
                    <dt class="detail-label">Due date</dt>
                    <dd class="detail-value">{{ $loan['return_date']?->toDateString() ?? '—' }}</dd>
                </div>
                <div class="detail-row">
                    <dt class="detail-label">Date returned</dt>
                    <dd class="detail-value">{{ $loan['date_returned']?->toDateString() ?? 'Not returned yet' }}</dd>
                </div>
                <div class="detail-row">
                    <dt class="detail-label">Status</dt>
                    <dd class="detail-value">
                        @if ($loan['is_overdue'] && $loan['status'] !== 'returned')
                            <x-ui.badge tone="danger">Overdue</x-ui.badge>
                        @elseif ($loan['status'] === 'returned')
                            <x-ui.badge tone="success">Returned</x-ui.badge>
                        @elseif ($loan['status'] === 'late')
                            <x-ui.badge tone="danger">Late</x-ui.badge>
                        @else
                            <x-ui.badge tone="warning">Borrowed</x-ui.badge>
                        @endif
                    </dd>
                </div>
            </dl>
        </x-ui.card>

        <x-ui.card title="Fine">
            <p class="text-3xl font-semibold tracking-tight text-slate-900 dark:text-white">
                {{ number_format((float) $loan['fine_amount'], 2) }}
            </p>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                @if ((float) $loan['fine_amount'] <= 0)
                    No fine on this loan.
                @elseif ($loan['fine_paid'])
                    This fine has been paid.
                @else
                    This fine is still unpaid.
                @endif
            </p>

            @if ((float) $loan['fine_amount'] > 0)
                <div class="mt-4">
                    @if ($loan['fine_paid'])
                        <x-ui.badge tone="success">Paid</x-ui.badge>
                    @else
                        <x-ui.badge tone="warning">Unpaid</x-ui.badge>
                    @endif
                </div>
            @endif

            @can('payFine', $loan)
                @if ((float) $loan['fine_amount'] > 0 && ! $loan['fine_paid'])
                    <form action="{{ route('loans.payFine', $loan['id']) }}" method="POST" class="mt-5">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-primary btn-block">
                            <x-ui.icon name="cash" class="h-4 w-4" />
                            <span>Mark fine paid</span>
                        </button>
                    </form>
                @endif
            @endcan
        </x-ui.card>
    </div>

    <div class="mt-6">
        <x-ui.card title="Borrowed books" subtitle="{{ $loan['loanItems']->count() }} {{ \Illuminate\Support\Str::plural('title', $loan['loanItems']->count()) }} on this loan.">
            <ul class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach ($loan['loanItems'] as $item)
                    <li class="flex items-center justify-between gap-4 py-3 first:pt-0 last:pb-0">
                        <div>
                            <p class="text-sm font-medium text-slate-900 dark:text-white">{{ $item['book']['title'] }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $item['book']['writer'] }}</p>
                        </div>
                        <span class="chip">{{ $item['book']['publication_year'] }}</span>
                    </li>
                @endforeach
            </ul>
        </x-ui.card>
    </div>
@endsection
