@props([
    'label' => null,
    'name',
    'url',
    'multiple' => false,
    'selected' => [],
    'placeholder' => 'Search…',
    'hint' => null,
    'errorKey' => null,
    'autoSubmit' => false,
    'emptyMessage' => 'No matches found.',
    'class' => '',
])

@php
    $errorKey = $errorKey ?? rtrim($name, '[]');
    $inputId = 'combobox-'
        .\Illuminate\Support\Str::slug(str_replace(['[', ']', '_'], '-', $name))
        .'-'.\Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));
    $listId = $inputId.'-results';

    $selected = collect($selected)
        ->filter(fn ($item) => is_array($item) && isset($item['id'], $item['label']))
        ->values();
@endphp

<div
    {{ $attributes->merge(['class' => 'field '.$class]) }}
    data-combobox
    data-url="{{ $url }}"
    data-name="{{ $name }}"
    data-multiple="{{ $multiple ? '1' : '0' }}"
    data-auto-submit="{{ $autoSubmit ? '1' : '0' }}"
    data-empty-message="{{ $emptyMessage }}"
    data-min-chars="2"
>
    @if ($label)
        <label for="{{ $inputId }}" class="field-label">{{ $label }}</label>
    @endif

    <div class="combobox">
        <div class="combobox-chips" data-combobox-chips>
            @foreach ($selected as $item)
                <span class="combobox-chip" data-combobox-chip data-id="{{ $item['id'] }}">
                    <span class="combobox-chip-text">
                        <span class="combobox-chip-label">{{ $item['label'] }}</span>
                        @if (! empty($item['meta']))
                            <span class="combobox-chip-meta">{{ $item['meta'] }}</span>
                        @endif
                    </span>

                    <button
                        type="button"
                        class="combobox-chip-remove"
                        data-combobox-remove
                        aria-label="Remove {{ $item['label'] }}"
                    >
                        <x-ui.icon name="x" class="h-3.5 w-3.5" />
                    </button>

                    <input
                        type="hidden"
                        name="{{ $name }}{{ $multiple ? '[]' : '' }}"
                        value="{{ $item['id'] }}"
                        data-combobox-hidden
                    >
                </span>
            @endforeach
        </div>

        <div class="combobox-control">
            <x-ui.icon name="search" class="combobox-icon" />

            <input
                id="{{ $inputId }}"
                type="text"
                class="input combobox-input"
                data-combobox-input
                placeholder="{{ $placeholder }}"
                autocomplete="off"
                spellcheck="false"
                role="combobox"
                aria-autocomplete="list"
                aria-expanded="false"
                aria-controls="{{ $listId }}"
                @if (! $label) aria-label="{{ $placeholder }}" @endif
            >

            <span class="combobox-spinner hidden" data-combobox-spinner aria-hidden="true"></span>
        </div>

        <div id="{{ $listId }}" class="combobox-results hidden" data-combobox-results role="listbox"></div>
        <p class="sr-only" data-combobox-status aria-live="polite"></p>
        <noscript>
            <p class="field-hint text-amber-600 dark:text-amber-400">JavaScript is required to search this list.</p>
        </noscript>
    </div>

    @if ($hint)
        <p class="field-hint">{{ $hint }}</p>
    @endif

    @error($errorKey)
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>
