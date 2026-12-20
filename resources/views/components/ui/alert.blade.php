@props(['type' => 'info'])

@php
    $styles = [
        'success' => ['border-success/30 bg-success-soft text-success', 'check-circle'],
        'danger' => ['border-danger/30 bg-danger-soft text-danger', 'alert'],
        'warning' => ['border-warning/30 bg-warning-soft text-warning', 'alert'],
        'info' => ['border-accent-line bg-accent-soft text-accent', 'info'],
    ];
    [$classes, $icon] = $styles[$type];
@endphp

<div {{ $attributes->class(['flex items-start gap-3 rounded-md border p-4 text-sm', $classes]) }}>
    <x-ui.icon :name="$icon" class="mt-0.5 size-5" />
    <div class="min-w-0">{{ $slot }}</div>
</div>
