@props(['label', 'name', 'hint' => null, 'class' => ''])

<div {{ $attributes->merge(['class' => 'field '.$class]) }}>
    <label for="{{ $name }}" class="field-label">{{ $label }}</label>

    {{ $slot }}

    @if ($hint)
        <p class="field-hint">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>
