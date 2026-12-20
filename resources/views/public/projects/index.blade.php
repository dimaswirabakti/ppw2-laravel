<x-layouts.app title="Proyek">
    <x-ui.page-header title="Proyek" description="Daftar proyek yang sudah terbit. Cari, saring, atau urutkan sesuai kebutuhan." />

    <div class="mt-8">
        <x-ui.search-filter-bar :action="route('projects.index')" :search="request('search', '')" placeholder="Judul atau deskripsi" :active="$hasFilter">
            <div class="min-w-40">
                <label for="category" class="mb-1.5 block text-sm font-medium text-ink">Kategori</label>
                <x-ui.select name="category">
                    <option value="">Semua</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </x-ui.select>
            </div>
            <div class="min-w-40">
                <label for="technology" class="mb-1.5 block text-sm font-medium text-ink">Teknologi</label>
                <x-ui.select name="technology">
                    <option value="">Semua</option>
                    @foreach ($technologies as $technology)
                        <option value="{{ $technology->slug }}" @selected(request('technology') === $technology->slug)>{{ $technology->name }}</option>
                    @endforeach
                </x-ui.select>
            </div>
            <div class="min-w-40">
                <label for="sort" class="mb-1.5 block text-sm font-medium text-ink">Urutkan</label>
                <x-ui.select name="sort">
                    @foreach (App\Models\Project::SORTS as $key => $label)
                        <option value="{{ $key }}" @selected(request('sort', 'latest') === $key)>{{ $label }}</option>
                    @endforeach
                </x-ui.select>
            </div>
        </x-ui.search-filter-bar>
    </div>

    <div class="mt-8">
        @if ($projects->isEmpty())
            <x-ui.empty-state icon="search" title="Tidak ada hasil" description="Tidak ada proyek yang cocok dengan pencarian ini. Coba kata kunci lain atau hapus filter.">
                @if ($hasFilter || request()->filled('page'))
                    <x-ui.button :href="route('projects.index')" variant="secondary">Tampilkan semua proyek</x-ui.button>
                @endif
            </x-ui.empty-state>
        @else
            <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $project)
                    <li class="flex"><div class="flex-1 [&>article]:h-full"><x-ui.project-card :project="$project" /></div></li>
                @endforeach
            </ul>

            <div class="mt-10">{{ $projects->links() }}</div>
        @endif
    </div>
</x-layouts.app>
