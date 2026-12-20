@props(['id', 'title'])

<dialog id="{{ $id }}" aria-labelledby="{{ $id }}-title" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-lg border border-line bg-surface p-0 text-ink shadow-dialog">
    <div class="p-6">
        <h2 id="{{ $id }}-title" class="text-lg font-semibold">{{ $title }}</h2>
        <div class="mt-2 text-sm text-muted">{{ $slot }}</div>
    </div>
    @isset($footer)
        <div class="flex flex-wrap justify-end gap-3 border-t border-line bg-canvas px-6 py-4">{{ $footer }}</div>
    @endisset
</dialog>
