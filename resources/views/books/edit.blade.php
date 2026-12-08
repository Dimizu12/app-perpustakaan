{{-- File: resources/views/books/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
    <x-ui.page-header title="Edit book" :subtitle="$book['title']">
        <a href="{{ route('books.index') }}" class="btn btn-ghost">
            <x-ui.icon name="arrow-left" class="h-4 w-4" />
            <span>Back to books</span>
        </a>
    </x-ui.page-header>

    <form action="{{ route('books.update', $book['id']) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <x-ui.card title="Book details" subtitle="Update the catalogue information for this title.">
            <div class="form-grid">
                <x-ui.field label="Title" name="title" class="field-full">
                    <input type="text" name="title" id="title" value="{{ old('title', $book['title']) }}" required>
                </x-ui.field>

                <x-ui.field label="Writer" name="writer">
                    <input type="text" name="writer" id="writer" value="{{ old('writer', $book['writer']) }}" required>
                </x-ui.field>

                <x-ui.field label="Publisher" name="publisher">
                    <input type="text" name="publisher" id="publisher" value="{{ old('publisher', $book['publisher']) }}" required>
                </x-ui.field>

                <x-ui.field label="Publication year" name="publication_year">
                    <input
                        type="number"
                        name="publication_year"
                        id="publication_year"
                        value="{{ old('publication_year', $book['publication_year']) }}"
                        min="1900"
                        max="{{ date('Y') }}"
                        required
                    >
                </x-ui.field>

                <x-ui.field label="ISBN" name="isbn" hint="Optional. Must be unique if provided.">
                    <input type="text" name="isbn" id="isbn" value="{{ old('isbn', $book['isbn']) }}">
                </x-ui.field>
            </div>
        </x-ui.card>

        <x-ui.card title="Inventory" subtitle="Update availability and classification.">
            <div class="form-grid">
                <x-ui.field label="Stock" name="stock" hint="Number of physical copies available to borrow.">
                    <input type="number" name="stock" id="stock" value="{{ old('stock', $book['stock']) }}" min="0" required>
                </x-ui.field>

                <x-ui.field label="Category" name="category_id">
                    <select name="category_id" id="category_id" required>
                        <option value="">Select a category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category['id'] }}" @selected(old('category_id', $book['category_id']) == $category['id'])>
                                {{ $category['category_name'] }}
                            </option>
                        @endforeach
                    </select>
                </x-ui.field>
            </div>
        </x-ui.card>

        <x-ui.card title="Cover image" subtitle="Leave empty to keep the current cover.">
            <div class="grid gap-5 sm:grid-cols-[160px_1fr] sm:items-start">
                <div>
                    @if ($book['cover_url'])
                        <img src="{{ $book['cover_url'] }}" alt="Current cover for {{ $book['title'] }}" class="cover-preview">
                    @else
                        <div class="cover-placeholder max-w-44">
                            <x-ui.icon name="book" class="h-8 w-8" />
                        </div>
                    @endif
                </div>

                <div class="field">
                    <span class="field-label">Replace cover</span>
                    <label class="file-drop" for="cover">
                        <x-ui.icon name="photo" class="h-6 w-6 text-slate-400" />
                        <span class="font-medium text-slate-700 dark:text-slate-300">Choose a new cover</span>
                        <span class="text-xs">JPG, PNG, or WebP up to 2 MB</span>
                        <input type="file" name="cover" id="cover" accept="image/jpeg,image/png,image/webp">
                    </label>
                    @error('cover')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </x-ui.card>

        <div class="form-actions">
            <a href="{{ route('books.index') }}" class="btn btn-ghost">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <x-ui.icon name="check" class="h-4 w-4" />
                <span>Update book</span>
            </button>
        </div>
    </form>
@endsection
