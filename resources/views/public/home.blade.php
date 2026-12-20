<x-layouts.app title="Beranda">
    <section class="max-w-2xl" aria-labelledby="judul">
        <h1 id="judul" class="text-4xl font-semibold tracking-tight text-ink sm:text-5xl">Selamat Datang</h1>
        <p class="mt-5 text-lg text-muted">
            Mahasiswa Teknologi Rekayasa Perangkat Lunak, Universitas Gadjah Mada.
        </p>
        <div class="mt-8 flex flex-wrap gap-3">
            <x-ui.button :href="route('projects.index')">
                Lihat semua proyek
                <x-ui.icon name="arrow-right" class="size-4" />
            </x-ui.button>
        </div>
    </section>

    <section class="mt-16" aria-labelledby="unggulan">
        <div class="flex items-baseline justify-between gap-4">
            <h2 id="unggulan" class="text-xl font-semibold text-ink">Proyek unggulan</h2>
            <a href="{{ route('projects.index') }}" class="text-sm font-medium text-accent underline-offset-4 hover:underline">Semua proyek</a>
        </div>

        @if ($featured->isEmpty())
            <x-ui.empty-state class="mt-6" icon="folder" title="Belum ada proyek unggulan" description="Proyek yang ditandai unggulan oleh admin akan tampil di sini." />
        @else
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($featured as $project)
                    <x-ui.project-card :project="$project" />
                @endforeach
            </div>
        @endif
    </section>

    <section class="mt-16" aria-labelledby="skill">
        <h2 id="skill" class="text-xl font-semibold text-ink">Skill</h2>

        @if ($skills->isEmpty())
            <p class="mt-4 text-sm text-muted">Belum ada skill.</p>
        @else
            <ul class="mt-4 flex flex-wrap gap-2">
                @foreach ($skills as $skill)
                    <li><x-ui.badge class="px-3 py-1.5 text-sm">{{ $skill->name }}</x-ui.badge></li>
                @endforeach
            </ul>
        @endif
    </section>
</x-layouts.app>
