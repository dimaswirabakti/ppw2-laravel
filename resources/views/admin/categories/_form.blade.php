<form method="POST" action="{{ $action }}" class="max-w-xl space-y-6">
    @csrf
    @if ($category->exists)
        @method('PUT')
    @endif

    <x-ui.form-errors />

    <x-ui.card>
        <x-ui.field name="name" label="Nama" :hint="$category->exists ? 'Slug ('.$category->slug.') tidak ikut berubah, jadi tautan filter lama tetap berlaku.' : 'Slug dibuat otomatis dari nama.'">
            <x-ui.input name="name" :value="$category->name" required />
        </x-ui.field>
    </x-ui.card>

    <div class="flex gap-3">
        <x-ui.button type="submit" data-loading-text="Menyimpan...">Simpan</x-ui.button>
        <x-ui.button :href="route('admin.categories.index')" variant="secondary">Batal</x-ui.button>
    </div>
</form>
