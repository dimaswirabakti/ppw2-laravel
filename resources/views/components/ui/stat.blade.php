@props(['label', 'value'])

<x-ui.card>
    <p class="text-sm text-muted">{{ $label }}</p>
    <p class="mt-1 text-3xl font-semibold tabular-nums text-ink">{{ $value }}</p>
    {{ $slot }}
</x-ui.card>
