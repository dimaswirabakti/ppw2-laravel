<x-layouts.app :title="$project->title">
    <x-ui.breadcrumb :items="[
        ['label' => 'Beranda', 'href' => route('home')],
        ['label' => 'Proyek', 'href' => route('projects.index')],
        ['label' => $project->title],
    ]" />

    <article class="mt-6 max-w-3xl">
        <div class="flex flex-wrap items-center gap-2">
            @if ($project->category)
                <x-ui.badge tone="accent">{{ $project->category->name }}</x-ui.badge>
            @endif
            @if ($project->project_date)
                <span class="text-sm text-subtle">{{ $project->project_date->translatedFormat('j F Y') }}</span>
            @endif
        </div>

        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-ink sm:text-4xl">{{ $project->title }}</h1>

        @if ($project->short_description)
            <p class="mt-3 text-lg text-muted">{{ $project->short_description }}</p>
        @endif

        @if ($project->thumbnail_url)
            <img src="{{ $project->thumbnail_url }}" alt="Tangkapan layar {{ $project->title }}" class="mt-8 w-full rounded-lg border border-line">
        @endif

        <div class="mt-8 max-w-prose whitespace-pre-line text-base text-ink">{{ $project->description }}</div>

        @if ($project->project_url || $project->repository_url)
            <div class="mt-8 flex flex-wrap gap-3">
                @if ($project->project_url)
                    <x-ui.button :href="$project->project_url" rel="noopener noreferrer" target="_blank">
                        Buka demo <x-ui.icon name="external" class="size-4" />
                    </x-ui.button>
                @endif
                @if ($project->repository_url)
                    <x-ui.button :href="$project->repository_url" variant="secondary" rel="noopener noreferrer" target="_blank">
                        Repositori <x-ui.icon name="external" class="size-4" />
                    </x-ui.button>
                @endif
            </div>
        @endif

        @if ($project->technologies->isNotEmpty() || $project->skills->isNotEmpty())
            <dl class="mt-10 space-y-5 border-t border-line pt-6">
                @if ($project->technologies->isNotEmpty())
                    <div>
                        <dt class="text-sm font-medium text-muted">Teknologi</dt>
                        <dd class="mt-2 flex flex-wrap gap-2">
                            @foreach ($project->technologies as $technology)
                                <x-ui.badge>{{ $technology->name }}</x-ui.badge>
                            @endforeach
                        </dd>
                    </div>
                @endif
                @if ($project->skills->isNotEmpty())
                    <div>
                        <dt class="text-sm font-medium text-muted">Skill yang dipakai</dt>
                        <dd class="mt-2 flex flex-wrap gap-2">
                            @foreach ($project->skills as $skill)
                                <x-ui.badge>{{ $skill->name }}</x-ui.badge>
                            @endforeach
                        </dd>
                    </div>
                @endif
            </dl>
        @endif

        @if ($project->images->isNotEmpty())
            <section class="mt-10" aria-labelledby="galeri">
                <h2 id="galeri" class="text-xl font-semibold text-ink">Galeri</h2>
                <ul class="mt-4 grid gap-4 sm:grid-cols-2">
                    @foreach ($project->images as $image)
                        <li>
                            <figure>
                                <img src="{{ $image->url }}" alt="{{ $image->caption ?? 'Gambar '.$loop->iteration.' dari '.$project->title }}" loading="lazy" class="w-full rounded-lg border border-line">
                                @if ($image->caption)
                                    <figcaption class="mt-2 text-sm text-muted">{{ $image->caption }}</figcaption>
                                @endif
                            </figure>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </article>
</x-layouts.app>
