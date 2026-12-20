@props(['name', 'checked' => false])

<label for="{{ $name }}" class="flex min-h-11 cursor-pointer items-center gap-3 text-sm text-ink">
    <input type="hidden" name="{{ $name }}" value="0">
    <input
        type="checkbox"
        id="{{ $name }}"
        name="{{ $name }}"
        value="1"
        @checked(old($name, $checked))
        {{ $attributes->class('size-5 rounded-sm border-line-strong accent-accent') }}
    >
    <span>{{ $slot }}</span>
</label>
