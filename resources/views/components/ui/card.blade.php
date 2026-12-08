@props(['title' => null, 'subtitle' => null])

<section {{ $attributes->merge(['class' => 'card']) }}>
    @if ($title)
        <header class="card-header">
            <div>
                <h2 class="card-title">{{ $title }}</h2>
                @if ($subtitle)
                    <p class="card-subtitle">{{ $subtitle }}</p>
                @endif
            </div>

            @isset($actions)
                <div class="card-actions">{{ $actions }}</div>
            @endisset
        </header>
    @endif

    <div class="card-body">
        {{ $slot }}
    </div>
</section>
