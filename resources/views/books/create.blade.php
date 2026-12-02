{{-- File: resources/views/books/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Add Book')

@section('content')
    <h1>Add Book</h1>
    <p><a href="{{ route('books.index') }}">&larr; Back to book list</a></p>

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <label for="title">Title</label>
        <input type="text" name="title" id="title" value="{{ old('title') }}">
        @error('title')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="writer">Writer</label>
        <input type="text" name="writer" id="writer" value="{{ old('writer') }}">
        @error('writer')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="publisher">Publisher</label>
        <input type="text" name="publisher" id="publisher" value="{{ old('publisher') }}">
        @error('publisher')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="publication_year">Publication Year</label>
        <input type="number" name="publication_year" id="publication_year" value="{{ old('publication_year') }}">
        @error('publication_year')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="isbn">ISBN (optional)</label>
        <input type="text" name="isbn" id="isbn" value="{{ old('isbn') }}">
        @error('isbn')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="stock">Stock</label>
        <input type="number" name="stock" id="stock" value="{{ old('stock', 1) }}">
        @error('stock')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="category_id">Category</label>
        <select name="category_id" id="category_id">
            <option value="">-- Select Category --</option>
            @foreach ($categories as $category)
                <option value="{{ $category['id'] }}" @selected(old('category_id') == $category['id'])>
                    {{ $category['category_name'] }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn">Save</button>
    </form>
@endsection
