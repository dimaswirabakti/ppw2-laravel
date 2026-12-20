@props(['project'])

<article class="group relative flex flex-col overflow-hidden rounded-lg border border-line bg-surface transition-colors hover:border-line-strong">
    @if ($project->thumbnail_url)
        <img src="{{ $project->thumbnail_url }}" alt="" loading="lazy" class="aspect-[16/10] w-full object-cover">
    @else
        <div class="flex aspect-[16/10] w-full items-center justify-center bg-canvas text-line-strong" aria-hidden="true">
            <x-ui.icon name="image" class="size-10" />
        </div>
    @endif

    <div class="flex flex-1 flex-col p-5">
        <div class="flex flex-wrap items-center gap-2">
            @if ($project->category)
                <x-ui.badge tone="accent">{{ $project->category->name }}</x-ui.badge>
            @endif
            @if ($project->project_date)
                <span class="text-xs text-subtle">{{ $project->project_date->translatedFormat('M Y') }}</span>
            @endif
        </div>

        <h3 class="mt-3 text-lg font-semibold leading-snug text-ink">
            <a href="{{ route('projects.show', $project) }}" class="rounded-sm after:absolute after:inset-0 hover:underline hover:underline-offset-4">
                {{ $project->title }}
            </a>
        </h3>

        @if ($project->short_description)
            <p class="mt-2 line-clamp-3 text-sm text-muted">{{ $project->short_description }}</p>
        @endif
    </div>
</article>
