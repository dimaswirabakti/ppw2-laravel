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
            <x-ui.stat label="Total project" :value="$stats['total']" />
            <x-ui.stat label="Terbit" :value="$stats['published']" />
            <x-ui.stat label="Draft" :value="$stats['draft']" />
            @can('access-admin')
                <x-ui.stat label="Pesan masuk" :value="$stats['messages']" />
                <x-ui.stat label="Belum dibaca" :value="$stats['unread']" />
            @endcan
        </div>
    </section>

    <section aria-labelledby="terbaru">
        <h2 id="terbaru" class="text-lg font-semibold text-ink">Project terbaru</h2>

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
