@php
    $selectedSkills = old('skills', $project->exists ? $project->skills->pluck('id')->all() : []);
    $selectedTech = old('technologies', $project->exists ? $project->technologies->pluck('id')->all() : []);
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if ($project->exists)
        @method('PUT')
    @endif

    <x-ui.form-errors />

    <x-ui.card class="space-y-5">
        <x-ui.field name="title" label="Judul">
            <x-ui.input name="title" :value="$project->title" required />
        </x-ui.field>

        <x-ui.field name="short_description" label="Deskripsi singkat" :optional="true" hint="Tampil di kartu project. Maksimal 255 karakter.">
            <x-ui.input name="short_description" :value="$project->short_description" />
        </x-ui.field>

        <x-ui.field name="description" label="Deskripsi">
            <x-ui.textarea name="description" :value="$project->description" rows="8" required />
        </x-ui.field>

        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.field name="category_id" label="Kategori" :optional="true">
                <x-ui.select name="category_id">
                    <option value="">Tanpa kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $project->category_id) === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </x-ui.select>
            </x-ui.field>

            <x-ui.field name="project_date" label="Tanggal project" :optional="true">
                <x-ui.input name="project_date" type="date" :value="$project->project_date?->format('Y-m-d')" />
            </x-ui.field>

            <x-ui.field name="project_url" label="Tautan demo" :optional="true">
                <x-ui.input name="project_url" type="url" :value="$project->project_url" placeholder="https://" />
            </x-ui.field>

            <x-ui.field name="repository_url" label="Tautan repositori" :optional="true">
                <x-ui.input name="repository_url" type="url" :value="$project->repository_url" placeholder="https://" />
            </x-ui.field>
        </div>
    </x-ui.card>

    <x-ui.card class="space-y-5">
        <x-ui.field name="thumbnail" label="Thumbnail" :optional="true" hint="JPG, PNG, atau WebP. Maksimal 2 MB, minimal 400x300 px.">
            <x-ui.file-input name="thumbnail" :current="$project->thumbnail_url" />
        </x-ui.field>
    </x-ui.card>

    <x-ui.card class="grid gap-6 sm:grid-cols-2">
        <fieldset>
            <legend class="mb-2 text-sm font-medium text-ink">Teknologi</legend>
            <div class="space-y-1">
                @foreach ($technologies as $technology)
                    <label class="flex min-h-11 cursor-pointer items-center gap-3 text-sm text-ink">
                        <input type="checkbox" name="technologies[]" value="{{ $technology->id }}" class="size-5 rounded-sm accent-accent" @checked(in_array($technology->id, $selectedTech))>
                        {{ $technology->name }}
                    </label>
                @endforeach
            </div>
        </fieldset>
        <fieldset>
            <legend class="mb-2 text-sm font-medium text-ink">Skill yang dipakai</legend>
            <div class="space-y-1">
                @foreach ($skills as $skill)
                    <label class="flex min-h-11 cursor-pointer items-center gap-3 text-sm text-ink">
                        <input type="checkbox" name="skills[]" value="{{ $skill->id }}" class="size-5 rounded-sm accent-accent" @checked(in_array($skill->id, $selectedSkills))>
                        {{ $skill->name }}
                    </label>
                @endforeach
            </div>
        </fieldset>
    </x-ui.card>

    @can('publish', App\Models\Project::class)
        <x-ui.card class="space-y-4">
            <x-ui.field name="status" label="Status">
                <x-ui.select name="status">
                    @foreach (App\Enums\ProjectStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected(old('status', $project->status?->value ?? 'draft') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </x-ui.select>
            </x-ui.field>
            <x-ui.checkbox name="is_featured" :checked="$project->is_featured">Tampilkan sebagai proyek unggulan di beranda</x-ui.checkbox>
        </x-ui.card>
    @else
        <x-ui.alert type="info">Project baru berstatus draft sampai admin menerbitkannya.</x-ui.alert>
    @endcan

    <div class="flex flex-wrap gap-3">
        <x-ui.button type="submit" data-loading-text="Menyimpan...">{{ $project->exists ? 'Simpan perubahan' : 'Simpan project' }}</x-ui.button>
        <x-ui.button :href="route('panel.projects.index')" variant="secondary">Batal</x-ui.button>
    </div>
</form>
