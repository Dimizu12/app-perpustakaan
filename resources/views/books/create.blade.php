{{-- File: resources/views/books/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Add Book')

@section('content')
    <x-ui.page-header title="Add book" subtitle="Add a new title to the library collection.">
        <a href="{{ route('books.index') }}" class="btn btn-ghost">
            <x-ui.icon name="arrow-left" class="h-4 w-4" />
            <span>Back to books</span>
        </a>
    </x-ui.page-header>

    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <x-ui.card title="Book details" subtitle="The information readers will see in the catalogue.">
            <div class="form-grid">
                <x-ui.field label="Title" name="title" class="field-full">
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required>
                </x-ui.field>

                <x-ui.field label="Writer" name="writer">
                    <input type="text" name="writer" id="writer" value="{{ old('writer') }}" required>
                </x-ui.field>

                <x-ui.field label="Publisher" name="publisher">
                    <input type="text" name="publisher" id="publisher" value="{{ old('publisher') }}" required>
                </x-ui.field>

                <x-ui.field label="Publication year" name="publication_year">
                    <input
                        type="number"
                        name="publication_year"
                        id="publication_year"
                        value="{{ old('publication_year') }}"
                        min="1900"
                        max="{{ date('Y') }}"
                        required
                    >
                </x-ui.field>

                <x-ui.field label="ISBN" name="isbn" hint="Optional. Must be unique if provided.">
                    <input type="text" name="isbn" id="isbn" value="{{ old('isbn') }}">
                </x-ui.field>
            </div>
        </x-ui.card>

        <x-ui.card title="Inventory" subtitle="How many copies are available and where the title belongs.">
            <div class="form-grid">
                <x-ui.field label="Stock" name="stock" hint="Number of physical copies available to borrow.">
                    <input type="number" name="stock" id="stock" value="{{ old('stock', 1) }}" min="0" required>
                </x-ui.field>

                <x-ui.field label="Category" name="category_id">
                    <select name="category_id" id="category_id" required>
                        <option value="">Select a category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category['id'] }}" @selected(old('category_id') == $category['id'])>
                                {{ $category['category_name'] }}
                            </option>
                        @endforeach
                    </select>
                </x-ui.field>
            </div>
        </x-ui.card>

        <x-ui.card title="Cover image" subtitle="Optional. A portrait cover looks best.">
            <div class="field">
                <label class="file-drop" for="cover">
                    <x-ui.icon name="photo" class="h-6 w-6 text-slate-400" />
                    <span class="font-medium text-slate-700 dark:text-slate-300">Choose a cover image</span>
                    <span class="text-xs">JPG, PNG, or WebP up to 2 MB</span>
                    <input type="file" name="cover" id="cover" accept="image/jpeg,image/png,image/webp">
                </label>
                @error('cover')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
        </x-ui.card>

        <div class="form-actions">
            <a href="{{ route('books.index') }}" class="btn btn-ghost">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <x-ui.icon name="check" class="h-4 w-4" />
                <span>Save book</span>
            </button>
        </div>
    </form>
@endsection
