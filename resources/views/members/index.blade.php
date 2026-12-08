{{-- File: resources/views/members/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Member List')

@php
    $sortUrl = function (string $column): string {
        $direction = request('sort') === $column && request('direction') === 'asc' ? 'desc' : 'asc';
        return route('members.index', array_merge(
            request()->except('page', 'sort', 'direction'),
            ['sort' => $column, 'direction' => $direction]
        ));
    };
@endphp

@section('content')
    <x-ui.page-header title="Members" subtitle="Registered borrowers and their contact details.">
        <a href="{{ route('members.create') }}" class="btn btn-primary">
            <x-ui.icon name="plus" class="h-4 w-4" />
            <span>Add member</span>
        </a>
    </x-ui.page-header>

    <form method="GET" action="{{ route('members.index') }}" class="filter-bar">
        <div class="filter-search">
            <x-ui.icon name="search" class="filter-icon" />
            <input
                type="text"
                name="search"
                class="input"
                value="{{ request('search') }}"
                placeholder="Search name, NIM, or email"
            >
        </div>

        <select name="status" class="select">
            <option value="">All statuses</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="non-active" @selected(request('status') === 'non-active')>Non-active</option>
        </select>

        <div class="filter-actions">
            <button type="submit" class="btn btn-secondary">
                <x-ui.icon name="filter" class="h-4 w-4" />
                <span>Filter</span>
            </button>

            <a href="{{ route('members.index') }}" class="btn btn-ghost">Reset</a>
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
                            <a href="{{ $sortUrl('name') }}" class="sort-link">
                                Member
                                @if (request('sort') === 'name')
                                    <span class="sort-indicator">{{ request('direction') === 'desc' ? '↓' : '↑' }}</span>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ $sortUrl('nim') }}" class="sort-link">
                                NIM
                                @if (request('sort') === 'nim')
                                    <span class="sort-indicator">{{ request('direction') === 'desc' ? '↓' : '↑' }}</span>
                                @endif
                            </a>
                        </th>
                        <th>Phone</th>
                        <th>
                            <a href="{{ $sortUrl('status') }}" class="sort-link">
                                Status
                                @if (request('sort') === 'status')
                                    <span class="sort-indicator">{{ request('direction') === 'desc' ? '↓' : '↑' }}</span>
                                @endif
                            </a>
                        </th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($members as $member)
                        @php
                            $initials = collect(preg_split('/\s+/', trim($member['name'])))
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                ->implode('');
                        @endphp
                        <tr>
                            <td data-label="ID" class="text-slate-500">{{ $member['id'] }}</td>
                            <td data-label="Member" class="cell-primary">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="avatar" aria-hidden="true">{{ $initials }}</span>
                                    <div class="cell-stack min-w-0">
                                        <span class="cell-title" title="{{ $member['name'] }}">
                                            {{ \Illuminate\Support\Str::limit($member['name'], 36) }}
                                        </span>
                                        <span class="cell-muted" title="{{ $member['email'] }}">
                                            {{ \Illuminate\Support\Str::limit($member['email'], 34) }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td data-label="NIM" class="text-slate-500">{{ $member['nim'] }}</td>
                            <td data-label="Phone" class="whitespace-nowrap">{{ $member['phone_num'] }}</td>
                            <td data-label="Status">
                                @if ($member['status'] === 'active')
                                    <x-ui.badge tone="success">Active</x-ui.badge>
                                @else
                                    <x-ui.badge tone="neutral">Non-active</x-ui.badge>
                                @endif
                            </td>
                            <td data-label="Actions">
                                <div class="row-actions">
                                    <a href="{{ route('members.show', $member['id']) }}" class="icon-btn" title="View member" aria-label="View {{ $member['name'] }}">
                                        <x-ui.icon name="eye" class="h-4 w-4" />
                                    </a>
                                    <a href="{{ route('members.edit', $member['id']) }}" class="icon-btn" title="Edit member" aria-label="Edit {{ $member['name'] }}">
                                        <x-ui.icon name="pencil" class="h-4 w-4" />
                                    </a>
                                    <form action="{{ route('members.destroy', $member['id']) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn icon-btn-danger" title="Delete member" aria-label="Delete {{ $member['name'] }}">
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
                                    icon="users"
                                    title="No members found"
                                    description="Try a different search or register a new borrower."
                                >
                                    <a href="{{ route('members.create') }}" class="btn btn-primary">Add member</a>
                                </x-ui.empty-state>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="pagination-wrap">
        {{ $members->links() }}
    </div>
@endsection
