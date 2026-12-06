@props(['for' => null, 'value' => null])

<label @if ($for) for="{{ $for }}" @endif {{ $attributes->merge(['class' => 'label']) }}>
    {{ $value ?? $slot }}
</label>
