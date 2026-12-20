@props(['name', 'accept' => 'image/jpeg,image/png,image/webp', 'current' => null])

<div class="flex flex-wrap items-start gap-4">
    <img
        id="{{ $name }}-preview"
        src="{{ $current }}"
        alt="Pratinjau gambar"
        class="h-24 w-36 rounded-md border border-line object-cover"
        @unless ($current) hidden @endunless
    >
    <input
        type="file"
        id="{{ $name }}"
        name="{{ $name }}"
        accept="{{ $accept }}"
        data-preview="{{ $name }}-preview"
        aria-describedby="{{ $name }}-hint {{ $name }}-error"
        @if ($errors->has($name)) aria-invalid="true" @endif
        {{ $attributes->class('min-h-11 max-w-full text-sm text-muted file:mr-3 file:min-h-11 file:cursor-pointer file:rounded-md file:border file:border-line-strong file:bg-surface file:px-4 file:text-sm file:font-medium file:text-ink hover:file:bg-canvas') }}
    >
</div>
