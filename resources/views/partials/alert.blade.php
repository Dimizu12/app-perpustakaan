{{-- File: resources/views/partials/alert.blade.php --}}
@if (session('success'))
    <div class="toast" role="status" data-toast>
        <x-ui.icon name="check" class="toast-icon h-5 w-5" />
        <span class="flex-1">{{ session('success') }}</span>
        <button type="button" class="toast-close" aria-label="Dismiss message" data-toast-close>
            <x-ui.icon name="x" class="h-4 w-4" />
        </button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <x-ui.icon name="alert" class="mt-0.5 h-5 w-5 shrink-0" />
        <div>
            <p class="font-medium">Please fix the following:</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
