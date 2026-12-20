@props(['title', 'description' => null, 'icon' => 'inbox'])

<div {{ $attributes->class('flex flex-col items-center rounded-lg border border-dashed border-line-strong bg-surface px-6 py-12 text-center') }}>
    <span class="flex size-12 items-center justify-center rounded-full bg-canvas text-subtle">
        <x-ui.icon :name="$icon" class="size-6" />
    </span>
    <h2 class="mt-4 text-lg font-semibold text-ink">{{ $title }}</h2>
    @if ($description)
        <p class="mt-1 max-w-md text-sm text-muted">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
