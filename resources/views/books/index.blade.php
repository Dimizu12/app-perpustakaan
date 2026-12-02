{{-- File: resources/views/books/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Book List')

@section('content')
    <h1>Book List</h1>

    <p><a href="{{ route('books.create') }}" class="btn">+ Add Book</a></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Writer</th>
                <th>Publisher</th>
                <th>Year</th>
                <th>Stock</th>
                <th>Category</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td>{{ $book['id'] }}</td>
                    <td>{{ $book['title'] }}</td>
                    <td>{{ $book['writer'] }}</td>
                    <td>{{ $book['publisher'] }}</td>
                    <td>{{ $book['publication_year'] }}</td>
                    <td>{{ $book['stock'] }}</td>
                    <td>{{ $book['category']['category_name'] ?? '-' }}</td>
                    <td>
                        <a href="{{ route('books.show', $book['id']) }}">Detail</a>
                        |
                        <a href="{{ route('books.edit', $book['id']) }}">Edit</a>
                        |
                        <form class="inline" action="{{ route('books.destroy', $book['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No books yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $books->links() }}
@endsection
