{{-- File: resources/views/books/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Book Details')

@section('content')
    <x-ui.page-header title="Book details" subtitle="Catalogue record and availability.">
        <a href="{{ route('books.index') }}" class="btn btn-ghost">
            <x-ui.icon name="arrow-left" class="h-4 w-4" />
            <span>Back to books</span>
        </a>
        <a href="{{ route('books.edit', $book['id']) }}" class="btn btn-primary">
            <x-ui.icon name="pencil" class="h-4 w-4" />
            <span>Edit book</span>
        </a>
    </x-ui.page-header>

    <div class="detail-layout">
        <div class="card p-5">
            @if ($book['cover_url'])
                <img src="{{ $book['cover_url'] }}" alt="Cover for {{ $book['title'] }}" class="cover-large">
            @else
                <div class="cover-placeholder">
                    <x-ui.icon name="book" class="h-10 w-10" />
                </div>
            @endif

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span class="chip">{{ $book['category']['category_name'] ?? 'Uncategorized' }}</span>
                @if ($book['stock'] < 1)
                    <x-ui.badge tone="danger">Out of stock</x-ui.badge>
                @elseif ($book['stock'] <= 2)
                    <x-ui.badge tone="warning">{{ $book['stock'] }} left</x-ui.badge>
                @else
                    <x-ui.badge tone="success">{{ $book['stock'] }} in stock</x-ui.badge>
                @endif
            </div>
        </div>

        <x-ui.card title="About this book">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ $book['title'] }}</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">by {{ $book['writer'] }}</p>
            </div>

            <dl class="detail-list mt-5">
                <div class="detail-row">
                    <dt class="detail-label">Publisher</dt>
                    <dd class="detail-value">{{ $book['publisher'] }}</dd>
                </div>
                <div class="detail-row">
                    <dt class="detail-label">Publication year</dt>
                    <dd class="detail-value">{{ $book['publication_year'] }}</dd>
                </div>
                <div class="detail-row">
                    <dt class="detail-label">ISBN</dt>
                    <dd class="detail-value">{{ $book['isbn'] ?: '—' }}</dd>
                </div>
                <div class="detail-row">
                    <dt class="detail-label">Stock</dt>
                    <dd class="detail-value">{{ $book['stock'] }} {{ \Illuminate\Support\Str::plural('copy', $book['stock']) }}</dd>
                </div>
                <div class="detail-row">
                    <dt class="detail-label">Category</dt>
                    <dd class="detail-value">{{ $book['category']['category_name'] ?? 'Uncategorized' }}</dd>
                </div>
            </dl>
        </x-ui.card>
    </div>
@endsection
