{{-- File: resources/views/categories/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Category List')

@section('content')
    <x-ui.page-header title="Categories" subtitle="Organize the collection into clear subject areas.">
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            <x-ui.icon name="plus" class="h-4 w-4" />
            <span>Add category</span>
        </a>
    </x-ui.page-header>

    <div class="table-card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td data-label="ID" class="text-slate-500">{{ $category['id'] }}</td>
                            <td data-label="Category" class="cell-primary">
                                <div class="cell-stack">
                                    <span class="cell-title">{{ $category['category_name'] }}</span>
                                    <span class="cell-muted">{{ $category['description'] ?: 'No description' }}</span>
                                </div>
                            </td>
                            <td data-label="Actions">
                                <div class="row-actions">
                                    <a href="{{ route('categories.edit', $category['id']) }}" class="icon-btn" title="Edit category" aria-label="Edit {{ $category['category_name'] }}">
                                        <x-ui.icon name="pencil" class="h-4 w-4" />
                                    </a>
                                    <form action="{{ route('categories.destroy', $category['id']) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn icon-btn-danger" title="Delete category" aria-label="Delete {{ $category['category_name'] }}">
                                            <x-ui.icon name="trash" class="h-4 w-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" data-label="">
                                <x-ui.empty-state
                                    icon="tag"
                                    title="No categories yet"
                                    description="Create a category to start organizing the collection."
                                >
                                    <a href="{{ route('categories.create') }}" class="btn btn-primary">Add category</a>
                                </x-ui.empty-state>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="pagination-wrap">
        {{ $categories->links() }}
    </div>
@endsection
