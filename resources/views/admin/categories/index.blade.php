<x-layouts.admin title="Kategori">
    <x-ui.page-header title="Kategori" description="Dipakai sebagai filter di halaman proyek. Menghapus kategori tidak menghapus project-nya.">
        <x-slot:actions>
            <x-ui.button :href="route('admin.categories.create')"><x-ui.icon name="plus" class="size-4" />Tambah</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($categories->isEmpty())
        <x-ui.empty-state icon="folder" title="Belum ada kategori">
            <x-ui.button :href="route('admin.categories.create')">Tambah kategori</x-ui.button>
        </x-ui.empty-state>
    @else
        <x-ui.table>
            <x-slot:head>
                <th scope="col">Nama</th>
                <th scope="col">Slug</th>
                <th scope="col">Project</th>
                <th scope="col"><span class="sr-only">Aksi</span></th>
            </x-slot:head>
            @foreach ($categories as $category)
                <tr>
                    <td class="font-medium text-ink"><a href="{{ route('admin.categories.edit', $category) }}" class="underline-offset-4 hover:underline">{{ $category->name }}</a></td>
                    <td class="text-muted">{{ $category->slug }}</td>
                    <td class="tabular-nums text-muted">{{ $category->projects_count }}</td>
                    <td>
                        <div class="flex justify-end gap-1">
                            <x-ui.button :href="route('admin.categories.edit', $category)" variant="ghost"><x-ui.icon name="pencil" class="size-4" />Ubah</x-ui.button>
                            <x-ui.confirm-delete
                                :action="route('admin.categories.destroy', $category)"
                                title="Hapus kategori ini?"
                                :message="$category->projects_count > 0 ? $category->projects_count.' project memakai kategori ini dan akan menjadi tanpa kategori.' : 'Tindakan ini tidak bisa dibatalkan.'"
                            />
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-ui.table>
    @endif
</x-layouts.admin>
