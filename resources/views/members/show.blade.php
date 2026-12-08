{{-- File: resources/views/members/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Member Details')

@php
    $initials = collect(preg_split('/\s+/', trim($member['name'])))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

@section('content')
    <x-ui.page-header title="Member details" :subtitle="$member['name']">
        <a href="{{ route('members.index') }}" class="btn btn-ghost">
            <x-ui.icon name="arrow-left" class="h-4 w-4" />
            <span>Back to members</span>
        </a>
        <a href="{{ route('members.edit', $member['id']) }}" class="btn btn-primary">
            <x-ui.icon name="pencil" class="h-4 w-4" />
            <span>Edit member</span>
        </a>
    </x-ui.page-header>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
        <div class="space-y-6">
            <div class="card p-5">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <span class="avatar h-12 w-12 text-base" aria-hidden="true">{{ $initials }}</span>
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">{{ $member['name'] }}</h2>
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ $member['nim'] }}</p>
                        </div>
                    </div>

                    @if ($member['status'] === 'active')
                        <x-ui.badge tone="success">Active</x-ui.badge>
                    @else
                        <x-ui.badge tone="neutral">Non-active</x-ui.badge>
                    @endif
                </div>
            </div>

            <x-ui.card title="Contact information">
                <dl class="detail-list">
                    <div class="detail-row">
                        <dt class="detail-label">Email</dt>
                        <dd class="detail-value">{{ $member['email'] }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt class="detail-label">Phone</dt>
                        <dd class="detail-value">{{ $member['phone_num'] }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt class="detail-label">Address</dt>
                        <dd class="detail-value">{{ $member['address'] }}</dd>
                    </div>
                </dl>
            </x-ui.card>
        </div>

        <x-ui.card title="Borrowing summary" subtitle="A quick look at this member's activity.">
            <dl class="detail-list">
                <div class="detail-row">
                    <dt class="detail-label">Total loans</dt>
                    <dd class="detail-value">{{ $member['loans']->count() }}</dd>
                </div>
                <div class="detail-row">
                    <dt class="detail-label">Active loans</dt>
                    <dd class="detail-value">{{ $member['loans']->whereNull('date_returned')->count() }}</dd>
                </div>
                <div class="detail-row">
                    <dt class="detail-label">Total fines</dt>
                    <dd class="detail-value">{{ number_format((float) $member['loans']->sum('fine_amount'), 2) }}</dd>
                </div>
            </dl>
        </x-ui.card>
    </div>

    <div class="mt-8">
        <x-ui.page-header title="Loan history" subtitle="Every loan recorded for this member." />
    </div>

    <div class="table-card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Loan date</th>
                        <th>Due date</th>
                        <th>Officer</th>
                        <th>Books</th>
                        <th>Fine</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($member['loans'] as $loan)
                        <tr>
                            <td data-label="Loan date">{{ $loan['loan_date']?->toDateString() ?? '—' }}</td>
                            <td data-label="Due date">{{ $loan['return_date']?->toDateString() ?? '—' }}</td>
                            <td data-label="Officer">{{ $loan['user']['name'] ?? '—' }}</td>
                            <td data-label="Books">
                                <div class="cell-stack">
                                    @foreach ($loan['loanItems'] as $item)
                                        <span class="cell-title">{{ $item['book']['title'] }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td data-label="Fine">
                                @if ((float) $loan['fine_amount'] > 0)
                                    <span class="cell-title">{{ number_format((float) $loan['fine_amount'], 2) }}</span>
                                @else
                                    <span class="cell-muted">—</span>
                                @endif
                            </td>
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" data-label="">
                                <x-ui.empty-state
                                    icon="loan"
                                    title="No loans yet"
                                    description="This member has not borrowed anything from the library."
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
