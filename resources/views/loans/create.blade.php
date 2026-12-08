{{-- File: resources/views/loans/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Add Loan')

@section('content')
    <x-ui.page-header title="New loan" subtitle="Record a new borrowing transaction.">
        <a href="{{ route('loans.index') }}" class="btn btn-ghost">
            <x-ui.icon name="arrow-left" class="h-4 w-4" />
            <span>Back to loans</span>
        </a>
    </x-ui.page-header>

    <form action="{{ route('loans.store') }}" method="POST" class="space-y-6">
        @csrf

        <x-ui.card title="Loan details" subtitle="Choose the member and the borrowing period.">
            <div class="form-grid">
                <x-ui.async-combobox
                    label="Member"
                    name="member_id"
                    url="{{ route('lookup.members') }}"
                    placeholder="Search members by name, NIM, or email"
                    :selected="$selectedMemberOption ? [$selectedMemberOption] : []"
                    error-key="member_id"
                    class="field-full"
                    hint="Inactive members appear in results but cannot be selected."
                    empty-message="No members match that search."
                />

                <x-ui.field label="Loan date" name="loan_date">
                    <input type="date" name="loan_date" id="loan_date" value="{{ old('loan_date', now()->toDateString()) }}" required>
                </x-ui.field>

                <x-ui.field label="Return date" name="return_date">
                    <input type="date" name="return_date" id="return_date" value="{{ old('return_date', now()->addDays(7)->toDateString()) }}" required>
                </x-ui.field>

                <div class="field field-full">
                    <span class="field-label">Recorded by</span>
                    <div class="readonly">{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</div>
                    <p class="field-hint">Automatically taken from the logged-in account.</p>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card title="Books to borrow" subtitle="Search the catalogue by title, writer, or ISBN.">
            <x-ui.async-combobox
                name="book_ids"
                url="{{ route('lookup.books') }}"
                :multiple="true"
                :selected="$selectedBookOptions"
                error-key="book_ids"
                placeholder="Search books by title, writer, or ISBN"
                hint="Out-of-stock titles cannot be selected."
                empty-message="No books match that search."
            />
        </x-ui.card>

        <div class="form-actions">
            <a href="{{ route('loans.index') }}" class="btn btn-ghost">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <x-ui.icon name="check" class="h-4 w-4" />
                <span>Save loan</span>
            </button>
        </div>
    </form>
@endsection
