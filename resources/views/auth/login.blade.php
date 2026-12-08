{{-- File: resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Campus Digital Library</title>
    <script>
        if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-body">
    <main class="auth-card">
        <div class="auth-brand">
            <span class="auth-mark" aria-hidden="true">📚</span>
            <span>Campus Digital Library</span>
        </div>

        <h1 class="auth-title">Library Login</h1>
        <p class="auth-subtitle">Sign in to manage books, members, and loans.</p>

        @if (session('success'))
            <div class="alert alert-success mt-5" role="status">
                <x-ui.icon name="check" class="mt-0.5 h-5 w-5 shrink-0" />
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="auth-form">
            @csrf

            <x-ui.field label="Email" name="email">
                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    autofocus
                    required
                >
            </x-ui.field>

            <x-ui.field label="Password" name="password">
                <input
                    type="password"
                    name="password"
                    id="password"
                    autocomplete="current-password"
                    required
                >
            </x-ui.field>

            <div class="auth-row">
                <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                    <input type="checkbox" name="remember" id="remember">
                    <span>Remember me</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <x-ui.icon name="arrow-right" class="h-4 w-4" />
                <span>Sign in</span>
            </button>
        </form>

        <p class="auth-footer">Internal staff access only.</p>
    </main>
</body>
</html>
