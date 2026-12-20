@props(['for', 'optional' => false])

<label for="{{ $for }}" {{ $attributes->class('block text-sm font-medium text-ink') }}>
    {{ $slot }}
    @if ($optional)
        <span class="font-normal text-subtle">(opsional)</span>
    @endif
</label>
