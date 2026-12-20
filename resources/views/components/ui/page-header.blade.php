@props(['title', 'description' => null])

<header class="flex flex-wrap items-end justify-between gap-4">
    <div class="min-w-0 max-w-2xl">
        <h1 class="text-2xl font-semibold tracking-tight text-ink sm:text-3xl">{{ $title }}</h1>
        @if ($description)
            <p class="mt-2 text-base text-muted">{{ $description }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="flex flex-wrap items-center gap-3">{{ $actions }}</div>
    @endisset
</header>
