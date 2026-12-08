{{-- File: resources/views/partials/navbar.blade.php --}}
<header class="site-header">
    <div class="nav-inner">
        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="brand">
            <span class="brand-mark" aria-hidden="true">📚</span>
            <span class="brand-text">
                <span class="hidden sm:inline">Campus Digital Library</span>
                <span class="sm:hidden">Library</span>
            </span>
        </a>

        <button
            type="button"
            class="nav-toggle"
            data-nav-toggle
            aria-controls="primary-nav"
            aria-expanded="false"
        >
            <x-ui.icon name="menu" class="h-5 w-5" data-nav-icon-open />
            <x-ui.icon name="x" class="hidden h-5 w-5" data-nav-icon-close />
            <span class="sr-only">Toggle navigation</span>
        </button>

        <div class="nav-menu" id="primary-nav" data-nav-menu>
            @auth
                <nav class="nav-links" aria-label="Primary">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                        Dashboard
                    </a>
                    <a href="{{ route('books.index') }}" class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" @if (request()->routeIs('books.*')) aria-current="page" @endif>
                        Books
                    </a>
                    <a href="{{ route('members.index') }}" class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}" @if (request()->routeIs('members.*')) aria-current="page" @endif>
                        Members
                    </a>
                    <a href="{{ route('loans.index') }}" class="nav-link {{ request()->routeIs('loans.index', 'loans.create', 'loans.show', 'loans.edit') ? 'active' : '' }}" @if (request()->routeIs('loans.index', 'loans.create', 'loans.show', 'loans.edit')) aria-current="page" @endif>
                        Loans
                    </a>
                    <a href="{{ route('loans.report') }}" class="nav-link {{ request()->routeIs('loans.report*') ? 'active' : '' }}" @if (request()->routeIs('loans.report*')) aria-current="page" @endif>
                        Report
                    </a>

                    @canany(['manage-categories', 'manage-users'])
                        <span class="nav-divider" aria-hidden="true"></span>
                    @endcanany

                    @can('manage-categories')
                        <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" @if (request()->routeIs('categories.*')) aria-current="page" @endif>
                            Categories
                        </a>
                    @endcan

                    @can('manage-users')
                        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" @if (request()->routeIs('users.*')) aria-current="page" @endif>
                            Staff
                        </a>
                    @endcan
                </nav>

                @php
                    $initials = collect(preg_split('/\s+/', trim(auth()->user()->name)))
                        ->filter()
                        ->take(2)
                        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                        ->implode('');
                @endphp

                <div class="nav-user">
                    <form action="{{ route('profile.theme') }}" method="POST" class="theme-form">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="theme" value="{{ auth()->user()->theme === 'dark' ? 'light' : 'dark' }}">
                        <button
                            type="submit"
                            class="icon-btn"
                            aria-label="Switch to {{ auth()->user()->theme === 'dark' ? 'light' : 'dark' }} mode"
                            title="Switch to {{ auth()->user()->theme === 'dark' ? 'light' : 'dark' }} mode"
                        >
                            @if (auth()->user()->theme === 'dark')
                                <x-ui.icon name="sun" class="h-4 w-4" />
                            @else
                                <x-ui.icon name="moon" class="h-4 w-4" />
                            @endif
                        </button>
                    </form>

                    <a href="{{ route('profile.show') }}" class="user-chip">
                        <span class="avatar" aria-hidden="true">{{ $initials }}</span>
                        <span class="user-meta">
                            <span class="user-name">{{ auth()->user()->name }}</span>
                            <span class="user-role">{{ ucfirst(auth()->user()->role) }}</span>
                        </span>
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm" aria-label="Sign out" title="Sign out">
                            <x-ui.icon name="logout" class="h-4 w-4" />
                            <span class="inline lg:hidden xl:inline">Sign out</span>
                        </button>
                    </form>
                </div>
            @endauth

            @guest
                <div class="nav-user">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Sign in</a>
                </div>
            @endguest
        </div>
    </div>
</header>
