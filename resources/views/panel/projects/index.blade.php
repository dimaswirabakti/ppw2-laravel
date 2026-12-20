<x-layouts.admin title="Project saya">
    <x-ui.page-header title="Project saya" :description="auth()->user()->isAdmin() ? 'Semua project di situs.' : 'Project milikmu. Admin yang menerbitkannya.'">
        <x-slot:actions>
            @if ($trashedCount > 0)
                <x-ui.button :href="route('panel.trashed-projects.index')" variant="secondary">
                    <x-ui.icon name="trash" class="size-4" />Trash ({{ $trashedCount }})
                </x-ui.button>
            @endif
            <x-ui.button :href="route('panel.projects.create')">
                <x-ui.icon name="plus" class="size-4" />Tambah project
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.search-filter-bar :action="route('panel.projects.index')" :search="request('search', '')" placeholder="Judul atau deskripsi" :active="$hasFilter">
        <div class="min-w-36">
            <label for="category" class="mb-1.5 block text-sm font-medium text-ink">Kategori</label>
            <x-ui.select name="category">
                <option value="">Semua</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </x-ui.select>
        </div>
        <div class="min-w-36">
            <label for="status" class="mb-1.5 block text-sm font-medium text-ink">Status</label>
            <x-ui.select name="status">
                <option value="">Semua</option>
                @foreach (App\Enums\ProjectStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </x-ui.select>
        </div>
        <div class="min-w-36">
            <label for="sort" class="mb-1.5 block text-sm font-medium text-ink">Urutkan</label>
            <x-ui.select name="sort">
                @foreach (App\Models\Project::SORTS as $key => $label)
                    <option value="{{ $key }}" @selected(request('sort', 'latest') === $key)>{{ $label }}</option>
                @endforeach
            </x-ui.select>
        </div>
    </x-ui.search-filter-bar>

    @if ($projects->isEmpty())
        <x-ui.empty-state icon="folder" :title="$hasFilter ? 'Tidak ada hasil' : 'Belum ada project'" :description="$hasFilter ? 'Coba kata kunci lain atau hapus filter.' : 'Buat project pertamamu.'">
            @if ($hasFilter)
                <x-ui.button :href="route('panel.projects.index')" variant="secondary">Tampilkan semua</x-ui.button>
            @else
                <x-ui.button :href="route('panel.projects.create')">Tambah project</x-ui.button>
            @endif
        </x-ui.empty-state>
    @else
        <x-ui.table>
            <x-slot:head>
                <th scope="col">Judul</th>
                <th scope="col">Kategori</th>
                @can('access-admin')
                    <th scope="col">Pemilik</th>
                @endcan
                <th scope="col">Status</th>
                <th scope="col"><span class="sr-only">Aksi</span></th>
            </x-slot:head>
            @foreach ($projects as $project)
                <tr>
                    <td class="font-medium text-ink">
                        <a href="{{ route('panel.projects.edit', $project) }}" class="underline-offset-4 hover:underline">{{ $project->title }}</a>
                        @if ($project->is_featured)
                            <x-ui.badge tone="accent" class="ml-1">Unggulan</x-ui.badge>
                        @endif
                    </td>
                    <td class="text-muted">{{ $project->category?->name ?? '-' }}</td>
                    @can('access-admin')
                        <td class="text-muted">{{ $project->user->name }}</td>
                    @endcan
                    <td>
                        <x-ui.badge :tone="$project->status === App\Enums\ProjectStatus::Published ? 'success' : 'warning'">{{ $project->status->label() }}</x-ui.badge>
                    </td>
                    <td>
                        <div class="flex justify-end gap-1">
                            <x-ui.button :href="route('panel.projects.edit', $project)" variant="ghost">
                                <x-ui.icon name="pencil" class="size-4" />Ubah
                            </x-ui.button>
                            <x-ui.confirm-delete
                                :action="route('panel.projects.destroy', $project)"
                                title="Pindahkan ke Trash?"
                                :message="'Project '.$project->title.' bisa dipulihkan dari Trash.'"
                                label="Hapus"
                            />
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-ui.table>

        {{ $projects->links() }}
    @endif
</x-layouts.admin>
