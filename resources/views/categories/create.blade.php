{{-- File: resources/views/categories/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Add Category')

@section('content')
    <x-ui.page-header title="Add category" subtitle="Create a new subject area for the collection.">
        <a href="{{ route('categories.index') }}" class="btn btn-ghost">
            <x-ui.icon name="arrow-left" class="h-4 w-4" />
            <span>Back to categories</span>
        </a>
    </x-ui.page-header>

    <form action="{{ route('categories.store') }}" method="POST" class="space-y-6">
        @csrf

        <x-ui.card title="Category details">
            <div class="form-grid">
                <x-ui.field label="Category name" name="category_name">
                    <input type="text" name="category_name" id="category_name" value="{{ old('category_name') }}" required>
                </x-ui.field>

                <x-ui.field label="Description" name="description" class="field-full" hint="Optional. A short note about what belongs here.">
                    <textarea name="description" id="description" rows="4">{{ old('description') }}</textarea>
                </x-ui.field>
            </div>
        </x-ui.card>

        <div class="form-actions">
            <a href="{{ route('categories.index') }}" class="btn btn-ghost">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <x-ui.icon name="check" class="h-4 w-4" />
                <span>Save category</span>
            </button>
        </div>
    </form>
@endsection
