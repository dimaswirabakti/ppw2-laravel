@props(['name', 'label', 'hint' => null, 'optional' => false])

<div class="space-y-1.5">
    <x-ui.label :for="$name" :optional="$optional">{{ $label }}</x-ui.label>
    {{ $slot }}
    @if ($hint)
        <p id="{{ $name }}-hint" class="text-sm text-subtle">{{ $hint }}</p>
    @endif
    @error($name)
        <p id="{{ $name }}-error" class="text-sm font-medium text-danger">{{ $message }}</p>
    @enderror
</div>
