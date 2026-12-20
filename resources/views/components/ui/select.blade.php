@props(['name'])

<select
    id="{{ $name }}"
    name="{{ $name }}"
    @if ($errors->has($name)) aria-invalid="true" @endif
    aria-describedby="{{ $name }}-hint {{ $name }}-error"
    {{ $attributes->class([
        'block min-h-11 w-full rounded-md border bg-surface px-3 text-base text-ink',
        'border-line-strong' => ! $errors->has($name),
        'border-danger' => $errors->has($name),
    ]) }}
>
    {{ $slot }}
</select>
