{{-- File: resources/views/books/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Book List')

@php
    $sortUrl = function (string $column): string {
        $direction = request('sort') === $column && request('direction') === 'asc' ? 'desc' : 'asc';
        return route('books.index', array_merge(
            request()->except('page', 'sort', 'direction'),
            ['sort' => $column, 'direction' => $direction]
        ));
    };
@endphp

@section('content')
    <x-ui.page-header title="Books" subtitle="Browse and manage the library collection.">
        <a href="{{ route('books.create') }}" class="btn btn-primary">
            <x-ui.icon name="plus" class="h-4 w-4" />
            <span>Add book</span>
        </a>
    </x-ui.page-header>

    <form method="GET" action="{{ route('books.index') }}" class="filter-bar">
        <div class="filter-search">
            <x-ui.icon name="search" class="filter-icon" />
            <input
                type="text"
                name="search"
                class="input"
                value="{{ request('search') }}"
                placeholder="Search title, writer, or publisher"
            >
        </div>

        <select name="category_id" class="select">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category['id'] }}" @selected(request('category_id') == $category['id'])>
                    {{ $category['category_name'] }}
                </option>
            @endforeach
        </select>

        <input
            type="number"
            name="min_stock"
            class="input"
            min="0"
            value="{{ request('min_stock') }}"
            placeholder="Min stock"
        >

        <div class="filter-actions">
            <button type="submit" class="btn btn-secondary">
                <x-ui.icon name="filter" class="h-4 w-4" />
                <span>Filter</span>
            </button>

            <a href="{{ route('books.index') }}" class="btn btn-ghost">Reset</a>
        </div>
    </form>

    <div class="table-card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>
                            <a href="{{ $sortUrl('id') }}" class="sort-link">
                                ID
                                @if (request('sort') === 'id')
                                    <span class="sort-indicator">{{ request('direction') === 'desc' ? '↓' : '↑' }}</span>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ $sortUrl('title') }}" class="sort-link">
                                Book
                                @if (request('sort') === 'title')
                                    <span class="sort-indicator">{{ request('direction') === 'desc' ? '↓' : '↑' }}</span>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ $sortUrl('publication_year') }}" class="sort-link">
                                Year
                                @if (request('sort') === 'publication_year')
                                    <span class="sort-indicator">{{ request('direction') === 'desc' ? '↓' : '↑' }}</span>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ $sortUrl('stock') }}" class="sort-link">
                                Stock
                                @if (request('sort') === 'stock')
                                    <span class="sort-indicator">{{ request('direction') === 'desc' ? '↓' : '↑' }}</span>
                                @endif
                            </a>
                        </th>
                        <th>Category</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                        <tr>
                            <td data-label="ID" class="text-slate-500">{{ $book['id'] }}</td>
                            <td data-label="Book" class="cell-primary">
                                <div class="flex min-w-0 items-center gap-3">
                                    @if ($book['cover_url'])
                                        <img src="{{ $book['cover_url'] }}" alt="" class="cover-thumb">
                                    @else
                                        <span class="cover-thumb flex items-center justify-center text-slate-400 dark:text-slate-500">
                                            <x-ui.icon name="book" class="h-4 w-4" />
                                        </span>
                                    @endif
                                    <div class="cell-stack min-w-0">
                                        <span class="cell-title" title="{{ $book['title'] }}">
                                            {{ \Illuminate\Support\Str::limit($book['title'], 48) }}
                                        </span>
                                        <span class="cell-muted" title="{{ $book['writer'] }} · {{ $book['publisher'] }}">
                                            {{ \Illuminate\Support\Str::limit($book['writer'], 28) }} · {{ \Illuminate\Support\Str::limit($book['publisher'], 24) }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Year" class="text-slate-500">{{ $book['publication_year'] }}</td>
                            <td data-label="Stock">
                                @if ($book['stock'] < 1)
                                    <x-ui.badge tone="danger">Out of stock</x-ui.badge>
                                @elseif ($book['stock'] <= 2)
                                    <x-ui.badge tone="warning">{{ $book['stock'] }} left</x-ui.badge>
                                @else
                                    <x-ui.badge tone="success">{{ $book['stock'] }} in stock</x-ui.badge>
                                @endif
                            </td>
                            <td data-label="Category">
                                <span class="chip">{{ $book['category']['category_name'] ?? 'Uncategorized' }}</span>
                            </td>
                            <td data-label="Actions">
                                <div class="row-actions">
                                    <a href="{{ route('books.show', $book['id']) }}" class="icon-btn" title="View book" aria-label="View {{ $book['title'] }}">
                                        <x-ui.icon name="eye" class="h-4 w-4" />
                                    </a>
                                    <a href="{{ route('books.edit', $book['id']) }}" class="icon-btn" title="Edit book" aria-label="Edit {{ $book['title'] }}">
                                        <x-ui.icon name="pencil" class="h-4 w-4" />
                                    </a>
                                    <form action="{{ route('books.destroy', $book['id']) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn icon-btn-danger" title="Delete book" aria-label="Delete {{ $book['title'] }}">
                                            <x-ui.icon name="trash" class="h-4 w-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" data-label="">
                                <x-ui.empty-state
                                    icon="book"
                                    title="No books found"
                                    description="Try a different search or add a new title to the collection."
                                >
                                    <a href="{{ route('books.create') }}" class="btn btn-primary">Add book</a>
                                </x-ui.empty-state>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="pagination-wrap">
        {{ $books->links() }}
    </div>
@endsection
