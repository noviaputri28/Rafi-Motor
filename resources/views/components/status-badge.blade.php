@props(['status'])

@php
    $label = is_object($status) && method_exists($status, 'label') ? $status->label() : (string) $status;
    $color = is_object($status) && method_exists($status, 'color') ? $status->color() : 'bg-slate-100 text-slate-700';
@endphp

<span {{ $attributes->merge(['class' => 'badge '.$color]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-80" aria-hidden="true"></span>
    {{ $label }}
</span>
