<x-layouts.app title="Tentang">
    <x-ui.page-header title="Tentang" description="Mahasiswa D4 Teknik Rekayasa Perangkat Lunak, Universitas Gadjah Mada." />

    <section class="mt-12" aria-labelledby="pengalaman">
        <h2 id="pengalaman" class="text-xl font-semibold text-ink">Pengalaman</h2>
        @if ($experiences->isEmpty())
            <p class="mt-4 text-sm text-muted">Belum ada data pengalaman.</p>
        @else
            <ol class="mt-5 space-y-6 border-l border-line pl-6">
                @foreach ($experiences as $experience)
                    <li class="relative">
                        <span class="absolute -left-[1.78rem] top-2 size-2.5 rounded-full border-2 border-surface bg-accent"></span>
                        <p class="text-sm text-subtle">{{ $experience->start_date->translatedFormat('M Y') }} - {{ $experience->end_date?->translatedFormat('M Y') ?? 'sekarang' }}</p>
                        <h3 class="mt-1 font-semibold text-ink">{{ $experience->position }}</h3>
                        <p class="text-sm text-muted">{{ $experience->company }}</p>
                        @if ($experience->description)
                            <p class="mt-2 max-w-prose text-sm text-ink">{{ $experience->description }}</p>
                        @endif
                    </li>
                @endforeach
            </ol>
        @endif
    </section>

    <section class="mt-12" aria-labelledby="pendidikan">
        <h2 id="pendidikan" class="text-xl font-semibold text-ink">Pendidikan</h2>
        @if ($educations->isEmpty())
            <p class="mt-4 text-sm text-muted">Belum ada data pendidikan.</p>
        @else
            <ol class="mt-5 space-y-6 border-l border-line pl-6">
                @foreach ($educations as $education)
                    <li class="relative">
                        <span class="absolute -left-[1.78rem] top-2 size-2.5 rounded-full border-2 border-surface bg-accent"></span>
                        <p class="text-sm text-subtle">{{ $education->start_year }} - {{ $education->end_year ?? 'sekarang' }}</p>
                        <h3 class="mt-1 font-semibold text-ink">{{ $education->institution }}</h3>
                        <p class="text-sm text-muted">{{ $education->degree }}{{ $education->major ? ', '.$education->major : '' }}</p>
                    </li>
                @endforeach
            </ol>
        @endif
    </section>

    <section class="mt-12" aria-labelledby="skill">
        <h2 id="skill" class="text-xl font-semibold text-ink">Skill</h2>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach ($skills as $skill)
                <li><x-ui.badge class="px-3 py-1.5 text-sm">{{ $skill->name }}</x-ui.badge></li>
            @endforeach
        </ul>
    </section>
</x-layouts.app>
