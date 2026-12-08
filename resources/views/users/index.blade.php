{{-- File: resources/views/users/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Staff Accounts')

@section('content')
    <x-ui.page-header title="Staff accounts" subtitle="Manage the people who run the library.">
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <x-ui.icon name="plus" class="h-4 w-4" />
            <span>Add staff</span>
        </a>
    </x-ui.page-header>

    <div class="table-card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Staff member</th>
                        <th>Role</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        @php
                            $initials = collect(preg_split('/\s+/', trim($user['name'])))
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                ->implode('');
                        @endphp
                        <tr>
                            <td data-label="ID" class="text-slate-500">{{ $user['id'] }}</td>
                            <td data-label="Staff member" class="cell-primary">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="avatar" aria-hidden="true">{{ $initials }}</span>
                                    <div class="cell-stack min-w-0">
                                        <span class="cell-title" title="{{ $user['name'] }}">{{ $user['name'] }}</span>
                                        <span class="cell-muted" title="{{ $user['email'] }}">{{ $user['email'] }}</span>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Role">
                                @if ($user['role'] === 'admin')
                                    <x-ui.badge tone="info">Admin</x-ui.badge>
                                @else
                                    <x-ui.badge tone="neutral">Officer</x-ui.badge>
                                @endif
                            </td>
                            <td data-label="Actions">
                                <div class="row-actions">
                                    <a href="{{ route('users.edit', $user['id']) }}" class="icon-btn" title="Edit staff" aria-label="Edit {{ $user['name'] }}">
                                        <x-ui.icon name="pencil" class="h-4 w-4" />
                                    </a>
                                    <form action="{{ route('users.destroy', $user['id']) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn icon-btn-danger" title="Delete staff" aria-label="Delete {{ $user['name'] }}">
                                            <x-ui.icon name="trash" class="h-4 w-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" data-label="">
                                <x-ui.empty-state
                                    icon="users"
                                    title="No staff accounts yet"
                                    description="Create an account for the people who manage the library."
                                >
                                    <a href="{{ route('users.create') }}" class="btn btn-primary">Add staff</a>
                                </x-ui.empty-state>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="pagination-wrap">
        {{ $users->links() }}
    </div>
@endsection
