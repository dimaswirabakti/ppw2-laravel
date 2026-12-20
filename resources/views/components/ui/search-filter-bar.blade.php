{{-- GET form: values come from the query string so they stay filled after submit. Filters go in the slot. --}}
@props(['action', 'search' => '', 'placeholder' => 'Cari...', 'active' => false])

<form method="GET" action="{{ $action }}" role="search" class="rounded-lg border border-line bg-surface p-4">
    <div class="flex flex-wrap items-end gap-3">
        <div class="min-w-48 flex-1">
            <label for="search" class="mb-1.5 block text-sm font-medium text-ink">Cari</label>
            <input
                type="search"
                id="search"
                name="search"
                value="{{ $search }}"
                placeholder="{{ $placeholder }}"
                class="block min-h-11 w-full rounded-md border border-line-strong bg-surface px-3 text-base text-ink placeholder:text-subtle"
            >
        </div>
        {{ $slot }}
        <div class="flex items-center gap-2">
            <x-ui.button type="submit">
                <x-ui.icon name="search" class="size-4" />
                Terapkan
            </x-ui.button>
            @if ($active)
                <x-ui.button :href="$action" variant="ghost">Reset</x-ui.button>
            @endif
        </div>
    </div>
</form>
