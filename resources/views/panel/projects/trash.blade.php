<x-layouts.admin title="Trash project" :breadcrumbs="[['label' => 'Project saya', 'href' => route('panel.projects.index')], ['label' => 'Trash']]">
    <x-ui.page-header title="Trash" description="Project yang dihapus bisa dipulihkan. Hapus permanen juga menghapus semua gambarnya." />

    @if ($projects->isEmpty())
        <x-ui.empty-state icon="trash" title="Trash kosong" description="Project yang kamu hapus akan muncul di sini.">
            <x-ui.button :href="route('panel.projects.index')" variant="secondary">Kembali ke project</x-ui.button>
        </x-ui.empty-state>
    @else
        <x-ui.table>
            <x-slot:head>
                <th scope="col">Judul</th>
                @can('access-admin')
                    <th scope="col">Pemilik</th>
                @endcan
                <th scope="col">Dihapus</th>
                <th scope="col"><span class="sr-only">Aksi</span></th>
            </x-slot:head>
            @foreach ($projects as $project)
                <tr>
                    <td class="font-medium text-ink">{{ $project->title }}</td>
                    @can('access-admin')
                        <td class="text-muted">{{ $project->user->name }}</td>
                    @endcan
                    <td class="text-muted">{{ $project->deleted_at->translatedFormat('j M Y') }}</td>
                    <td>
                        <div class="flex justify-end gap-1">
                            <form method="POST" action="{{ route('panel.trashed-projects.update', $project) }}">
                                @csrf
                                @method('PUT')
                                <x-ui.button type="submit" variant="secondary">Pulihkan</x-ui.button>
                            </form>
                            <x-ui.confirm-delete
                                :action="route('panel.trashed-projects.destroy', $project)"
                                title="Hapus permanen?"
                                message="Project dan semua gambarnya dihapus selamanya. Tidak bisa dibatalkan."
                                label="Hapus permanen"
                            />
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-ui.table>

        {{ $projects->links() }}
    @endif
</x-layouts.admin>
