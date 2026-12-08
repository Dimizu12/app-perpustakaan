@props(['label', 'value', 'meta' => null, 'icon' => 'dashboard', 'tone' => 'default'])

<div class="stat-card">
    <div class="stat-top">
        <span class="stat-label">{{ $label }}</span>
        <span class="stat-icon stat-icon-{{ $tone }}">
            <x-ui.icon :name="$icon" class="h-4 w-4" />
        </span>
    </div>

    <p class="stat-value">{{ $value }}</p>

    @if ($meta)
        <p class="stat-meta">{{ $meta }}</p>
    @endif
</div>
