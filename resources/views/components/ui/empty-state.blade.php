@props(['icon' => 'book', 'title', 'description' => null])

<div class="empty-state">
    <span class="empty-icon">
        <x-ui.icon :name="$icon" class="h-5 w-5" />
    </span>

    <h3 class="empty-title">{{ $title }}</h3>

    @if ($description)
        <p class="empty-text">{{ $description }}</p>
    @endif

    @if (! $slot->isEmpty())
        <div class="empty-action">{{ $slot }}</div>
    @endif
</div>
