<x-layouts.admin title="Dasbor">
    <x-ui.page-header title="Dasbor" :description="'Halo, '.auth()->user()->name.'.'" />

    @cannot('access-admin')
        <x-ui.alert type="info">
            Project yang kamu buat tetap berstatus draft sampai admin menerbitkannya.
        </x-ui.alert>
    @endcannot

    <section aria-labelledby="ringkasan">
        <h2 id="ringkasan" class="sr-only">Ringkasan</h2>
        <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3">
            @can('access-admin')
                <x-ui.stat label="Total project" :value="$stats['projects']" />
                <x-ui.stat label="Total kategori" :value="$stats['categories']" />
                <x-ui.stat label="Total teknologi" :value="$stats['technologies']" />
                <x-ui.card>
                    <p class="text-sm text-muted">Project terbaru</p>
                    @if ($stats['latest'])
                        <a href="{{ route('panel.projects.edit', $stats['latest']) }}" class="mt-2 block text-base font-semibold leading-snug text-ink underline-offset-4 hover:underline">{{ $stats['latest']->title }}</a>
                        <p class="mt-1 text-sm text-subtle">Dibuat {{ $stats['latest']->created_at->translatedFormat('j F Y') }}</p>
                    @else
                        <p class="mt-2 text-sm text-muted">Belum ada project.</p>
                    @endif
                </x-ui.card>
                <x-ui.stat label="Pesan belum dibaca" :value="$stats['unread']" />
            @else
                <x-ui.stat label="Total project" :value="$stats['total']" />
                <x-ui.stat label="Terbit" :value="$stats['published']" />
                <x-ui.stat label="Draft" :value="$stats['draft']" />
            @endcan
        </div>
    </section>

    <section aria-labelledby="terbaru">
        <h2 id="terbaru" class="text-lg font-semibold text-ink">Lima project terakhir</h2>

        <div class="mt-4">
            @if ($recent->isEmpty())
                <x-ui.empty-state icon="folder" title="Belum ada project" description="Project yang dibuat akan muncul di sini." />
            @else
                <x-ui.table>
                    <x-slot:head>
                        <th scope="col">Judul</th>
                        <th scope="col">Kategori</th>
                        @can('access-admin')
                            <th scope="col">Pemilik</th>
                        @endcan
                        <th scope="col">Status</th>
                    </x-slot:head>
                    @foreach ($recent as $project)
                        <tr>
                            <td class="font-medium text-ink">{{ $project->title }}</td>
                            <td class="text-muted">{{ $project->category?->name ?? '-' }}</td>
                            @can('access-admin')
                                <td class="text-muted">{{ $project->user->name }}</td>
                            @endcan
                            <td>
                                <x-ui.badge :tone="$project->status === App\Enums\ProjectStatus::Published ? 'success' : 'warning'">
                                    {{ $project->status->label() }}
                                </x-ui.badge>
                            </td>
                        </tr>
                    @endforeach
                </x-ui.table>
            @endif
        </div>
    </section>
</x-layouts.admin>
