@props(['tone' => 'neutral'])

@php
    $tones = [
        'neutral' => 'bg-line/70 text-muted',
        'accent' => 'bg-accent-soft text-accent',
        'success' => 'bg-success-soft text-success',
        'warning' => 'bg-warning-soft text-warning',
        'danger' => 'bg-danger-soft text-danger',
    ];
@endphp

<span {{ $attributes->class(['inline-flex items-center rounded-sm px-2 py-0.5 text-xs font-medium', $tones[$tone]]) }}>{{ $slot }}</span>
