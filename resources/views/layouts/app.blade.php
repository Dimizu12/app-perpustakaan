{{-- File: resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en" class="{{ auth()->check() && auth()->user()->theme === 'dark' ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Campus Digital Library')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>

    @include('partials.navbar')

    <main id="main" class="app-main">
        @include('partials.alert')

        @yield('content')
    </main>

    <footer class="site-footer">
        <span>&copy; {{ date('Y') }} Campus Digital Library</span>
        <span>Quiet tools for everyday library work.</span>
    </footer>

    @stack('scripts')
</body>
</html>
