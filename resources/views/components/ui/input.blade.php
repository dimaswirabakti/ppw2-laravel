@props(['name', 'type' => 'text', 'value' => null])

<input
    type="{{ $type }}"
    id="{{ $name }}"
    name="{{ $name }}"
    @if ($type !== 'password' && $type !== 'file') value="{{ old($name, $value) }}" @endif
    @if ($errors->has($name)) aria-invalid="true" @endif
    aria-describedby="{{ $name }}-hint {{ $name }}-error"
    {{ $attributes->class([
        'block min-h-11 w-full rounded-md border bg-surface px-3 text-base text-ink placeholder:text-subtle',
        'border-line-strong' => ! $errors->has($name),
        'border-danger' => $errors->has($name),
    ]) }}
>
