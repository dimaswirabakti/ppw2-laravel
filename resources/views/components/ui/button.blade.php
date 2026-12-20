@props(['variant' => 'primary', 'href' => null, 'type' => 'button'])

@php
    $base = 'inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-md px-4 text-sm font-medium transition-colors disabled:pointer-events-none disabled:opacity-60';

    $variants = [
        'primary' => 'bg-accent text-white hover:bg-accent-hover',
        'secondary' => 'border border-line-strong bg-surface text-ink hover:bg-canvas',
        'danger' => 'bg-danger text-white hover:bg-danger-hover',
        'ghost' => 'text-muted hover:bg-line/60 hover:text-ink',
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class([$base, $variants[$variant]]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class([$base, $variants[$variant]]) }}>{{ $slot }}</button>
@endif
