<x-layouts.admin title="Ubah project" :breadcrumbs="[['label' => 'Project saya', 'href' => route('panel.projects.index')], ['label' => $project->title]]">
    <x-ui.page-header title="Ubah project" />
    @include('panel.projects._form', ['action' => route('panel.projects.update', $project)])

    <section aria-labelledby="galeri" class="space-y-4">
        <div>
            <h2 id="galeri" class="text-lg font-semibold text-ink">Galeri</h2>
            <p class="mt-1 text-sm text-muted">{{ $project->images->count() }} dari {{ App\Http\Requests\StoreProjectImageRequest::MAX_IMAGES }} gambar.</p>
        </div>

        @if ($project->images->isNotEmpty())
            <ul class="grid gap-4 sm:grid-cols-2">
                @foreach ($project->images as $image)
                    <li class="overflow-hidden rounded-lg border border-line bg-surface">
                        <img src="{{ $image->url }}" alt="{{ $image->caption ?? 'Gambar galeri '.$loop->iteration }}" loading="lazy" class="aspect-[16/10] w-full object-cover">
                        <div class="space-y-3 p-4">
                            <form method="POST" action="{{ route('panel.projects.images.update', [$project, $image]) }}" class="flex gap-2">
                                @csrf
                                @method('PUT')
                                <label for="caption-{{ $image->id }}" class="sr-only">Keterangan</label>
                                <input id="caption-{{ $image->id }}" type="text" name="caption" value="{{ $image->caption }}" placeholder="Keterangan gambar" maxlength="150" class="block min-h-11 min-w-0 flex-1 rounded-md border border-line-strong bg-surface px-3 text-base text-ink placeholder:text-subtle">
                                <x-ui.button type="submit" variant="secondary">Simpan</x-ui.button>
                            </form>
                            <x-ui.confirm-delete :action="route('panel.projects.images.destroy', [$project, $image])" title="Hapus gambar ini?" message="File gambar ikut dihapus dari server." />
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <x-ui.empty-state icon="image" title="Galeri masih kosong" description="Tambahkan tangkapan layar atau foto proyek." />
        @endif

        @if ($project->images->count() < App\Http\Requests\StoreProjectImageRequest::MAX_IMAGES)
            <form method="POST" action="{{ route('panel.projects.images.store', $project) }}" enctype="multipart/form-data">
                @csrf
                <x-ui.card class="space-y-5">
                    <x-ui.field name="images" label="Tambah gambar" hint="JPG, PNG, atau WebP. Maksimal 2 MB per file, lebar minimal 800 px. Bisa pilih beberapa sekaligus.">
                        <input type="file" id="images" name="images[]" multiple accept="image/jpeg,image/png,image/webp" aria-describedby="images-hint images-error" class="min-h-11 max-w-full text-sm text-muted file:mr-3 file:min-h-11 file:cursor-pointer file:rounded-md file:border file:border-line-strong file:bg-surface file:px-4 file:text-sm file:font-medium file:text-ink hover:file:bg-canvas">
                    </x-ui.field>
                    @error('images.*')
                        <p class="text-sm font-medium text-danger">{{ $message }}</p>
                    @enderror
                    <x-ui.field name="caption" label="Keterangan" :optional="true" hint="Dipakai untuk semua gambar yang diunggah sekarang.">
                        <x-ui.input name="caption" maxlength="150" />
                    </x-ui.field>
                    <x-ui.button type="submit" data-loading-text="Mengunggah...">
                        <x-ui.icon name="upload" class="size-4" />Unggah
                    </x-ui.button>
                </x-ui.card>
            </form>
        @endif
    </section>
</x-layouts.admin>
