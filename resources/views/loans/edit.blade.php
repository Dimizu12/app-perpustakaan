{{-- File: resources/views/loans/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Loan')

@section('content')
    <x-ui.page-header title="Edit loan" subtitle="Adjust the borrowing dates for this active loan.">
        <a href="{{ route('loans.index') }}" class="btn btn-ghost">
            <x-ui.icon name="arrow-left" class="h-4 w-4" />
            <span>Back to loans</span>
        </a>
    </x-ui.page-header>

    <form action="{{ route('loans.update', $loan['id']) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <x-ui.card title="Loan details" subtitle="Member and officer information cannot be changed.">
            <div class="form-grid">
                <div class="field">
                    <span class="field-label">Member</span>
                    <div class="readonly">{{ $loan['member']['name'] }} ({{ $loan['member']['nim'] }})</div>
                </div>

                <div class="field">
                    <span class="field-label">Officer</span>
                    <div class="readonly">{{ $loan['user']['name'] }}</div>
                </div>

                <div class="field field-full">
                    <span class="field-label">Books</span>
                    <div class="readonly">
                        @foreach ($loan['loanItems'] as $item)
                            <span class="block">{{ $item['book']['title'] }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="field">
                    <span class="field-label">Status</span>
                    <div class="readonly">{{ ucfirst($loan['status']) }}</div>
                </div>

                <x-ui.field label="Loan date" name="loan_date">
                    <input type="date" name="loan_date" id="loan_date" value="{{ old('loan_date', $loan['loan_date']?->toDateString()) }}" required>
                </x-ui.field>

                <x-ui.field label="Return date" name="return_date">
                    <input type="date" name="return_date" id="return_date" value="{{ old('return_date', $loan['return_date']?->toDateString()) }}" required>
                </x-ui.field>
            </div>
        </x-ui.card>

        <div class="form-actions">
            <a href="{{ route('loans.index') }}" class="btn btn-ghost">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <x-ui.icon name="check" class="h-4 w-4" />
                <span>Update loan</span>
            </button>
        </div>
    </form>
@endsection
