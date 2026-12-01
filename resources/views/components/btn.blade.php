@props([
    'href' => null,
    'icon' => null,
    'variant' => 'ghost',
    'type' => 'submit',
])

@php
    $class = match ($variant) {
        'primary' => 'btn btn-primary',
        'soft' => 'btn btn-soft',
        'danger' => 'btn btn-danger',
        default => 'btn btn-ghost',
    };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $class]) }}>
        @if ($icon)<x-icon :name="$icon" />@endif
        <span>{{ $slot }}</span>
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $class]) }}>
        @if ($icon)<x-icon :name="$icon" />@endif
        <span>{{ $slot }}</span>
    </button>
@endif
