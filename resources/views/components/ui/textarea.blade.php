@props(['name', 'value' => null, 'rows' => 5])

<textarea
    id="{{ $name }}"
    name="{{ $name }}"
    rows="{{ $rows }}"
    @if ($errors->has($name)) aria-invalid="true" @endif
    aria-describedby="{{ $name }}-hint {{ $name }}-error"
    {{ $attributes->class([
        'block w-full rounded-md border bg-surface px-3 py-2 text-base text-ink placeholder:text-subtle',
        'border-line-strong' => ! $errors->has($name),
        'border-danger' => $errors->has($name),
    ]) }}
>{{ old($name, $value) }}</textarea>
